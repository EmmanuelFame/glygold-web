<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\StoreOrder;
use App\Notifications\PaymentStatusChangedNotification;
use App\Support\PaymentStateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FlutterwaveController extends Controller
{
    public function __construct(private PaymentStateService $stateService)
    {
    }

    public function start(Invoice $invoice, Request $request)
    {
        $invoice->load('customer', 'storeOrder.plan');
        $customer = Customer::where('user_id', $request->user()->id)->first();

        abort_unless($customer && $invoice->customer_id === $customer->id, 403);
        abort_unless(in_array($invoice->currency, ['NGN', 'USD'], true), 422);

        $txRef = 'GG-TX-' . now()->format('YmdHis') . '-' . random_int(1000, 9999);

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'provider' => 'flutterwave',
            'method' => 'card',
            'currency' => $invoice->currency,
            'amount' => (int) $invoice->amount,
            'status' => 'initiated',
            'provider_reference' => $txRef,
            'meta' => ['source' => 'checkout_flutterwave_start'],
        ]);

        $this->notifyPaymentStatus($payment, null, 'initiated');

        if ($invoice->storeOrder) {
            $this->recordEvent($invoice->storeOrder, 'payment_initiated', [
                'payment_id' => $payment->id,
                'tx_ref' => $txRef,
                'currency' => $invoice->currency,
                'provider' => 'flutterwave',
            ], $request->user()->id);
        }

        $baseUrl = rtrim((string) env('FLW_BASE_URL', 'https://api.flutterwave.com/v3'), '/');
        $redirectUrl = (string) env('FLW_REDIRECT_URL', url('/payment/flutterwave/callback'));

        $payload = [
            'tx_ref' => $txRef,
            'amount' => number_format($invoice->amount / 100, 2, '.', ''),
            'currency' => $invoice->currency,
            'redirect_url' => $redirectUrl,
            'customer' => [
                'email' => $invoice->customer->email ?: $request->user()->email,
                'name' => $invoice->customer->full_name ?: $request->user()->name,
            ],
            'customizations' => [
                'title' => 'GlyGold Order Payment',
                'description' => 'Payment for invoice ' . $invoice->number,
            ],
        ];

        $response = Http::withToken((string) env('FLW_SECRET_KEY'))
            ->acceptJson()
            ->post($baseUrl . '/payments', $payload);

        $responseData = $response->json();
        $meta = is_array($payment->meta) ? $payment->meta : [];
        $meta['flutterwave_create_response'] = $responseData;
        $payment->meta = $meta;
        $payment->save();

        $paymentLink = data_get($responseData, 'data.link');

        if (!$response->successful() || !$paymentLink) {
            $fromStatus = (string) $payment->status;
            $payment->status = 'failed';
            $payment->failed_at = now();
            $payment->save();

            $this->notifyPaymentStatus($payment, $fromStatus, 'failed');

            return back()->with('error', 'Unable to initialize Flutterwave payment.');
        }

        return redirect()->away($paymentLink);
    }

    public function callback(Request $request)
    {
        $txRef = (string) $request->query('tx_ref', '');
        $transactionId = (string) $request->query('transaction_id', '');

        if ($txRef === '' || $transactionId === '') {
            return redirect()->route('dashboard.orders')->with('error', 'Missing callback parameters.');
        }

        $payment = Payment::with('invoice.storeOrder')->where('provider_reference', $txRef)->first();

        if (!$payment) {
            return redirect()->route('dashboard.orders')->with('error', 'Payment reference not found.');
        }

        $baseUrl = rtrim((string) env('FLW_BASE_URL', 'https://api.flutterwave.com/v3'), '/');
        $verifyResponse = Http::withToken((string) env('FLW_SECRET_KEY'))
            ->acceptJson()
            ->get($baseUrl . '/transactions/' . $transactionId . '/verify');

        $verifyData = $verifyResponse->json();

        $meta = is_array($payment->meta) ? $payment->meta : [];
        $meta['flutterwave_verify_callback'] = $verifyData;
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

        if (!$isValid) {
            return redirect()->route('dashboard.orders')->with('error', 'Payment verification failed.');
        }

        $this->stateService->markSucceeded($payment, null, ['source' => 'flutterwave_callback']);

        return redirect()->route('dashboard.orders')->with('success', 'Payment successful.');
    }

    private function notifyPaymentStatus(Payment $payment, ?string $from, string $to): void
    {
        $payment->loadMissing('invoice.customer.user');
        $user = $payment->invoice?->customer?->user;
        if (!$user || empty($user->email)) {
            return;
        }

        try {
            $user->notify(new PaymentStatusChangedNotification($payment, $from, $to));
        } catch (\Throwable $e) {
            // keep payment flow safe when mail fails
        }
    }

    private function recordEvent(StoreOrder $order, string $type, array $meta = [], ?int $userId = null): void
    {
        $order->events()->create([
            'type' => $type,
            'meta' => $meta,
            'created_by_user_id' => $userId,
        ]);
    }
}
