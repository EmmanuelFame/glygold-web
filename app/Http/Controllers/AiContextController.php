<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\StoreOrder;
use Illuminate\Http\Request;

class AiContextController extends Controller
{
    /**
     * Public, sanitized context: plans + packs/themes/faq (from config).
     * No auth, no private data.
     */
    public function public(Request $request)
    {
        $plans = Plan::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Plan $p) => [
                'slug' => $p->slug,
                'name' => $p->name,
                'setup_fee_amount' => (int) $p->setup_fee_amount,
                'setup_fee_currency' => $p->setup_fee_currency ?? 'NGN',
                'delivery_days' => $p->delivery_days ?? null,
                'highlights' => $p->highlights ?? null,
            ])
            ->values();

        $cfg = config('glygold_ai');

        return response()->json([
            'ok' => true,
            'facts' => $cfg['facts'] ?? [],
            'plans' => $plans,
            'packs' => $cfg['packs'] ?? [],
            'themes' => $cfg['themes'] ?? [],
            'faq' => $cfg['faq'] ?? [],
        ]);
    }

    /**
     * Auth-only, sanitized "my context": latest order + invoice/payment summary.
     * Read-only. Returns ONLY current user information needed for assistant context.
     */
    public function me(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['ok' => false, 'error' => 'Unauthenticated'], 401);
        }

        $customer = Customer::query()->where('user_id', $user->id)->first();
        if (!$customer) {
            return response()->json([
                'ok' => true,
                'me' => ['has_customer' => false],
                'latest_order' => null,
            ]);
        }

        $order = StoreOrder::query()
            ->where('customer_id', $customer->id)
            ->with([
                'plan',
                'invoices.payments',
            ])
            ->latest()
            ->first();

        if (!$order) {
            return response()->json([
                'ok' => true,
                'me' => ['has_customer' => true],
                'latest_order' => null,
            ]);
        }

        $invoice = $order->invoices
            ->where('kind', 'setup')
            ->sortByDesc('id')
            ->first() ?? $order->invoices->sortByDesc('id')->first();

        $latestPayment = $invoice?->payments?->sortByDesc('id')->first();

        return response()->json([
            'ok' => true,
            'me' => [
                'has_customer' => true,
            ],
            'latest_order' => [
                'id' => $order->id,
                'status' => $order->status,
                'plan' => $order->plan ? [
                    'slug' => $order->plan->slug,
                    'name' => $order->plan->name,
                ] : null,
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
        ]);
    }
}
