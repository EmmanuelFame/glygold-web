<?php

namespace App\Http\Controllers;

use App\Support\GlyGoldAiSystemPrompt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AiChatController extends Controller
{
    private const MEMORY_KEY = 'ai_memory_v3';
    private const MAX_USER_CHARS = 700;
    private const MAX_CONTEXT_CHARS = 1200;
    private const MAX_SYS_CHARS = 2000;
    private const MAX_MEM_TURNS = 3;
    private const MAX_MEM_CHARS = 400;

    private const RATE_LIMIT_MAX = 25;
    private const RATE_LIMIT_WINDOW = 60;

    public function health()
    {
        $base = rtrim(config('glygold_ai.base_url'), '/');

        try {
            $r = Http::connectTimeout(2)->timeout(3)->get($base . '/health');

            return response()->json([
                'ok' => $r->successful(),
                'status' => $r->status(),
                'body' => Str::limit((string) $r->body(), 200),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 200);
        }
    }

    public function chat(Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $key = 'ai-chat:' . ($request->ip() ?? 'unknown');
        if (RateLimiter::tooManyAttempts($key, self::RATE_LIMIT_MAX)) {
            $retryAfter = RateLimiter::availableIn($key);

            return response()->json([
                'ok' => false,
                'error' => 'Too many requests. Please try again shortly.',
                'retry_after' => $retryAfter,
            ], 200);
        }
        RateLimiter::hit($key, self::RATE_LIMIT_WINDOW);

        $base = rtrim(config('glygold_ai.base_url'), '/');
        $userMsg = $this->truncate($this->utf8Clean($data['message']), self::MAX_USER_CHARS);

        if ($this->isOutOfScope($userMsg)) {
            return response()->json([
                'ok' => true,
                'reply' => [
                    'answer' => 'I can only help with GlyGold plans, packs, ordering, payments, and tracking. Please contact admin: ' . (string) config('glygold_ai.admin_email', 'admin@glygold.local'),
                    'tags' => ['out_of_scope'],
                    'suggested_next' => 'contact_admin',
                ],
            ]);
        }

        $publicCtx = $this->publicContext();
        $meCtx = $request->user() ? $this->meContext($request) : null;

        $ctx = ['public' => $publicCtx];
        if ($meCtx) {
            $ctx['me'] = $meCtx;
        }

        $ctxJson = json_encode($ctx, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $ctxJson = is_string($ctxJson) ? $this->truncate($ctxJson, self::MAX_CONTEXT_CHARS) : '';

        $system = $this->truncate(
            $this->utf8Clean(GlyGoldAiSystemPrompt::build(['context' => $ctxJson])),
            self::MAX_SYS_CHARS
        );

        $messages = [
            ['role' => 'system', 'content' => $system],
        ];

        $memoryJson = $this->getRecentMemory($request);
        if ($memoryJson !== '') {
            $messages[] = ['role' => 'system', 'content' => 'Use prior turns for continuity, but never repeat raw context: ' . $memoryJson];
        }

        $messages[] = ['role' => 'user', 'content' => $userMsg];

        try {
            $resp = Http::connectTimeout(3)
                ->timeout(12)
                ->acceptJson()
                ->post($base . '/v1/chat/completions', [
                    'messages' => $messages,
                    'temperature' => 0.2,
                    'max_tokens' => 220,
                ]);
        } catch (\Throwable $e) {
            $fallback = $this->buildFallbackReply($userMsg, $publicCtx);

            return response()->json([
                'ok' => true,
                'reply' => $fallback,
                'meta' => ['fallback' => true, 'reason' => 'upstream_timeout'],
            ]);
        }

        if (!$resp->successful()) {
            $fallback = $this->buildFallbackReply($userMsg, $publicCtx);

            return response()->json([
                'ok' => true,
                'reply' => $fallback,
                'meta' => ['fallback' => true, 'reason' => 'upstream_' . $resp->status()],
            ]);
        }

        $raw = data_get($resp->json(), 'choices.0.message.content');
        $text = is_string($raw) ? trim($this->utf8Clean($raw)) : '';

        $reply = $this->normalizeAiJson($text, $userMsg, $publicCtx);
        $reply['answer'] = $this->scrubLeaks((string) ($reply['answer'] ?? ''));

        $this->pushMemory($request, [
            'u' => $userMsg,
            'a' => $reply['answer'] ?? '',
            't' => $reply['tags'] ?? [],
            'n' => $reply['suggested_next'] ?? 'none',
        ]);

        return response()->json([
            'ok' => true,
            'reply' => $reply,
        ]);
    }

    private function publicContext(): array
    {
        $plans = \App\Models\Plan::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($p) => [
                'slug' => $p->slug,
                'name' => $p->name,
                'setup_fee_amount' => (int) $p->setup_fee_amount,
                'setup_fee_currency' => $p->setup_fee_currency ?? 'NGN',
            ])->values()->all();

        $cfg = config('glygold_ai', []);

        return [
            'facts' => $cfg['facts'] ?? [],
            'plans' => $plans,
            'packs' => $cfg['packs'] ?? [],
            'themes' => $cfg['themes'] ?? [],
            'faq' => $cfg['faq'] ?? [],
        ];
    }

    private function meContext(Request $request): ?array
    {
        $user = $request->user();
        if (!$user) {
            return null;
        }

        $customer = \App\Models\Customer::query()->where('user_id', $user->id)->first();
        if (!$customer) {
            return ['has_customer' => false];
        }

        $order = \App\Models\StoreOrder::query()
            ->where('customer_id', $customer->id)
            ->with(['plan', 'invoices.payments'])
            ->latest()
            ->first();

        if (!$order) {
            return ['has_customer' => true, 'latest_order' => null];
        }

        $invoice = $order->invoices
            ->where('kind', 'setup')
            ->sortByDesc('id')
            ->first() ?? $order->invoices->sortByDesc('id')->first();

        $latestPayment = $invoice?->payments?->sortByDesc('id')->first();

        return [
            'has_customer' => true,
            'latest_order' => [
                'id' => $order->id,
                'status' => $order->status,
                'plan' => $order->plan?->name,
                'invoice' => $invoice ? [
                    'status' => $invoice->status,
                    'currency' => $invoice->currency,
                    'amount' => (int) $invoice->amount,
                ] : null,
                'latest_payment' => $latestPayment ? [
                    'status' => $latestPayment->status,
                    'has_receipt' => (bool) data_get($latestPayment->meta, 'proof_path'),
                ] : null,
            ],
        ];
    }

    private function normalizeAiJson(string $text, string $userMsg, array $publicCtx): array
    {
        $fallback = $this->buildFallbackReply($userMsg, $publicCtx);
        $trim = trim($text);

        if (Str::startsWith($trim, '{') && Str::endsWith($trim, '}')) {
            $decoded = json_decode($trim, true);
            if (is_array($decoded)) {
                $ans = $decoded['answer'] ?? null;
                $tags = $decoded['tags'] ?? null;
                $next = $decoded['suggested_next'] ?? null;
                $allowedNext = ['none', 'pricing', 'order', 'contact_admin'];

                return [
                    'answer' => is_string($ans) && trim($ans) !== '' ? $this->utf8Clean($ans) : $fallback['answer'],
                    'tags' => is_array($tags) ? array_values(array_slice($tags, 0, 6)) : $fallback['tags'],
                    'suggested_next' => (is_string($next) && in_array($next, $allowedNext, true)) ? $next : $fallback['suggested_next'],
                ];
            }
        }

        return $fallback;
    }

    private function buildFallbackReply(string $userMsg, array $publicCtx): array
    {
        $q = mb_strtolower($userMsg);
        $plans = is_array($publicCtx['plans'] ?? null) ? $publicCtx['plans'] : [];

        if (str_contains($q, 'price') || str_contains($q, 'pricing') || str_contains($q, 'cost') || str_contains($q, 'plan')) {
            $lines = [];
            foreach (array_slice($plans, 0, 3) as $plan) {
                $amount = (int) ($plan['setup_fee_amount'] ?? 0);
                $currency = (string) ($plan['setup_fee_currency'] ?? 'NGN');
                $name = (string) ($plan['name'] ?? 'Plan');
                $lines[] = $name . ': ' . $currency . ' ' . number_format($amount / 100, 2);
            }

            $answer = empty($lines)
                ? 'You can view current plan pricing on the Pricing page.'
                : 'Current plans: ' . implode(' | ', $lines) . '. For full details, open the Pricing page.';

            return [
                'answer' => $answer,
                'tags' => ['pricing'],
                'suggested_next' => 'pricing',
            ];
        }

        if (str_contains($q, 'order') || str_contains($q, 'buy') || str_contains($q, 'start') || str_contains($q, 'checkout')) {
            return [
                'answer' => 'To start, open Pricing, choose a plan, submit your store request, then continue to checkout for payment.',
                'tags' => ['ordering'],
                'suggested_next' => 'order',
            ];
        }

        if (str_contains($q, 'payment') || str_contains($q, 'flutterwave') || str_contains($q, 'rub')) {
            return [
                'answer' => 'Payments support Flutterwave for NGN/USD and manual transfer flow for RUB. You can track status from your dashboard orders page.',
                'tags' => ['payments'],
                'suggested_next' => 'pricing',
            ];
        }

        return [
            'answer' => 'GlyGold helps you launch modular Laravel e-commerce stores quickly. Ask about plans, packs, ordering, payments, or tracking.',
            'tags' => ['general'],
            'suggested_next' => 'none',
        ];
    }

    private function isOutOfScope(string $msg): bool
    {
        $q = mb_strtolower($msg);
        $keys = config('glygold_ai.out_of_scope_keywords', []);

        if (!is_array($keys)) {
            return false;
        }

        foreach ($keys as $k) {
            $k = mb_strtolower((string) $k);
            if ($k !== '' && str_contains($q, $k)) {
                return true;
            }
        }

        return false;
    }

    private function scrubLeaks(string $answer): string
    {
        $a = $answer;

        $patterns = [
            '/RECENT_CONVERSATION_JSON\s*:\s*[\s\S]*/i',
            '/README_EXCERPT\s*:\s*[\s\S]*/i',
            '/INTERNAL CONTEXT\s*\([^)]+\)\s*:\s*[\s\S]*/i',
            '/INTERNAL CONTEXT\s*:\s*[\s\S]*/i',
            '/Recent turns\s*\([^)]+\)\s*:\s*[\s\S]*/i',
            '/Recent turns\s*:\s*[\s\S]*/i',
            '/CONTEXT JSON\s*\([^)]+\)\s*:\s*[\s\S]*/i',
            '/CONTEXT JSON\s*:\s*[\s\S]*/i',
        ];

        foreach ($patterns as $p) {
            $a = preg_replace($p, '', $a) ?? $a;
        }

        $a = trim($a);

        if ($a === '') {
            $a = 'I can help with GlyGold plans, packs, ordering, payments, and tracking.';
        }

        return $a;
    }

    private function getRecentMemory(Request $request): string
    {
        try {
            $arr = $request->session()->get(self::MEMORY_KEY, []);
        } catch (\Throwable $e) {
            return '';
        }

        if (!is_array($arr) || empty($arr)) {
            return '';
        }

        $arr = array_slice($arr, -self::MAX_MEM_TURNS);
        $json = json_encode($arr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if (!is_string($json)) {
            return '';
        }

        return $this->truncate($json, self::MAX_MEM_CHARS);
    }

    private function pushMemory(Request $request, array $turn): void
    {
        try {
            $arr = $request->session()->get(self::MEMORY_KEY, []);
            if (!is_array($arr)) {
                $arr = [];
            }
            $arr[] = $turn;
            $arr = array_slice($arr, -self::MAX_MEM_TURNS);
            $request->session()->put(self::MEMORY_KEY, $arr);
        } catch (\Throwable $e) {
            // no-op
        }
    }

    private function truncate(string $s, int $maxChars): string
    {
        if ($maxChars <= 0) {
            return '';
        }
        if (mb_strlen($s) <= $maxChars) {
            return $s;
        }

        return mb_substr($s, 0, $maxChars);
    }

    private function utf8Clean(string $s): string
    {
        if (!mb_check_encoding($s, 'UTF-8')) {
            $s = mb_convert_encoding($s, 'UTF-8', 'UTF-8');
        }

        return str_replace("\0", '', $s);
    }
}

