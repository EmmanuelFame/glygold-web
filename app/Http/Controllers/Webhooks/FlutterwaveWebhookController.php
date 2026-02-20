<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Support\PaymentStateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FlutterwaveWebhookController extends Controller
{
    public function __construct(private PaymentStateService $stateService)
    {
    }

    public function handle(Request $request)
    {
        $expectedHash = (string) env('FLW_SECRET_HASH', '');
        $signature = (string) $request->header('verif-hash', '');

        if ($expectedHash === '' || !hash_equals($expectedHash, $signature)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        if ((string) $request->input('event') !== 'charge.completed') {
            return response()->json(['message' => 'ignored'], 200);
        }

        $txRef = (string) data_get($request->all(), 'data.tx_ref', '');
        $transactionId = (string) data_get($request->all(), 'data.id', '');

        if ($txRef === '' || $transactionId === '') {
            return response()->json(['message' => 'Missing webhook fields'], 200);
        }

        $payment = Payment::with('invoice.storeOrder')->where('provider_reference', $txRef)->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 200);
        }

        $baseUrl = rtrim((string) env('FLW_BASE_URL', 'https://api.flutterwave.com/v3'), '/');
        $verifyResponse = Http::withToken((string) env('FLW_SECRET_KEY'))
            ->acceptJson()
            ->get($baseUrl . '/transactions/' . $transactionId . '/verify');

        $verifyData = $verifyResponse->json();

        $meta = is_array($payment->meta) ? $payment->meta : [];
        $meta['flutterwave_verify_webhook'] = $verifyData;
        $payment->meta = $meta;
        $payment->save();

        $invoice = $payment->invoice;
        $verifiedTxRef = (string) data_get($verifyData, 'data.tx_ref', '');
        $verifiedCurrency = (string) data_get($verifyData, 'data.currency', '');
        $verifiedAmount = (float) data_get($verifyData, 'data.amount', 0);
        $verifiedStatus = strtolower((string) data_get($verifyData, 'data.status', ''));
        $expectedAmountMajor = round(((int) $invoice->amount) / 100, 2);

        $isValid = $verifyResponse->successful()
            && $verifiedTxRef === $payment->provider_reference
            && strtoupper($verifiedCurrency) === strtoupper((string) $invoice->currency)
            && abs($verifiedAmount - $expectedAmountMajor) < 0.0001
            && in_array($verifiedStatus, ['successful', 'completed'], true);

        if ($isValid) {
            $this->stateService->markSucceeded($payment, null, ['source' => 'flutterwave_webhook']);
        }

        return response()->json(['message' => 'ok'], 200);
    }
}
