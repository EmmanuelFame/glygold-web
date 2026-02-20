<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\StoreOrder;
use App\Models\Subscription;
use App\Notifications\OrderStatusChangedNotification;
use App\Notifications\PaymentStatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create(Plan $plan)
    {
        return view('order.create', compact('plan'));
    }

    public function store(Request $request, Plan $plan)
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'domain' => ['nullable', 'string', 'max:190'],
            'theme' => ['nullable', 'string', 'max:120'],
            'packs' => ['nullable', 'array'],
            'packs.*' => ['string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'currency' => ['required', 'in:NGN,USD,RUB'],
            'maintenance_months' => ['required', 'integer', 'in:1,3,6,12'],
        ]);

        $user = $request->user();
        $invoiceCurrency = (string) $data['currency'];
        $maintenanceMonths = (int) $data['maintenance_months'];
        $maintenanceDiscountPercent = $maintenanceMonths === 12 ? 10 : 0;

        $customer = Customer::firstOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $user->name,
                'email' => $user->email,
            ]
        );

        $setupAmount = $this->convertCurrencyMinor(
            (int) $plan->setup_fee_amount,
            (string) ($plan->setup_fee_currency ?? 'NGN'),
            $invoiceCurrency
        );

        $maintenanceMonthly = $this->convertCurrencyMinor(
            (int) $plan->monthly_amount,
            (string) ($plan->monthly_currency ?? 'USD'),
            $invoiceCurrency
        );

        $maintenanceSubtotal = $maintenanceMonthly * $maintenanceMonths;
        $maintenanceDiscountAmount = $maintenanceDiscountPercent > 0
            ? (int) round($maintenanceSubtotal * ($maintenanceDiscountPercent / 100))
            : 0;
        $maintenanceTotal = max(0, $maintenanceSubtotal - $maintenanceDiscountAmount);

        $storeOrder = StoreOrder::create([
            'customer_id' => $customer->id,
            'plan_id' => $plan->id,
            'store_name' => $data['store_name'],
            'store_slug' => Str::slug($data['store_name']) ?: null,
            'status' => 'pending',
            'setup_fee_amount' => (int) $plan->setup_fee_amount,
            'setup_fee_currency' => (string) ($plan->setup_fee_currency ?? 'NGN'),
            'maintenance_months_prepay' => $maintenanceMonths,
            'maintenance_discount_percent' => $maintenanceDiscountPercent,
            'maintenance_monthly_amount' => $maintenanceMonthly,
            'maintenance_currency' => $invoiceCurrency,
            'notes' => $data['notes'] ?? null,
        ]);

        $invoice = Invoice::create([
            'customer_id' => $customer->id,
            'store_order_id' => $storeOrder->id,
            'number' => $this->generateInvoiceNumber(),
            'kind' => 'setup',
            'amount' => $setupAmount + $maintenanceTotal,
            'currency' => $invoiceCurrency,
            'status' => 'unpaid',
        ]);

        Subscription::create([
            'customer_id' => $customer->id,
            'plan_id' => $plan->id,
            'store_order_id' => $storeOrder->id,
            'status' => 'inactive',
            'currency' => $invoiceCurrency,
            'monthly_amount' => $maintenanceMonthly,
        ]);

        $this->recordEvent($storeOrder, 'created', [
            'plan_slug' => $plan->slug,
            'currency' => $invoice->currency,
            'amount' => $invoice->amount,
            'setup_amount' => $setupAmount,
            'maintenance_months' => $maintenanceMonths,
            'maintenance_monthly_amount' => $maintenanceMonthly,
            'maintenance_discount_percent' => $maintenanceDiscountPercent,
            'maintenance_discount_amount' => $maintenanceDiscountAmount,
            'maintenance_total' => $maintenanceTotal,
            'invoice_id' => $invoice->id,
        ], $user->id);

        $this->notifyOrderStatus($storeOrder, null, 'pending');

        return redirect()->route('checkout.show', $invoice);
    }

    public function checkout(Invoice $invoice)
    {
        $invoice->load('storeOrder.plan', 'payments');
        $customer = Customer::where('user_id', auth()->id())->first();

        abort_unless($customer && $invoice->customer_id === $customer->id, 403);

        return view('order.checkout', [
            'invoice' => $invoice,
            'order' => $invoice->storeOrder,
            'plan' => $invoice->storeOrder?->plan,
        ]);
    }

    public function manualInit(Request $request, Invoice $invoice)
    {
        $invoice->load('storeOrder');
        $customer = Customer::where('user_id', auth()->id())->first();
        abort_unless($customer && $invoice->customer_id === $customer->id, 403);
        abort_unless($invoice->currency === 'RUB', 422);

        $payment = $invoice->payments()
            ->where('provider', 'manual')
            ->where('method', 'bank_transfer')
            ->whereIn('status', ['pending', 'submitted'])
            ->latest()
            ->first();

        if (!$payment) {
            $payment = $invoice->payments()->create([
                'provider' => 'manual',
                'method' => 'bank_transfer',
                'currency' => 'RUB',
                'amount' => (int) $invoice->amount,
                'status' => 'pending',
                'provider_reference' => 'RUB-' . now()->format('YmdHis') . '-' . random_int(1000, 9999),
                'meta' => [],
            ]);
        }

        $fromStatus = (string) $payment->status;

        $meta = is_array($payment->meta) ? $payment->meta : [];
        $meta['source'] = 'checkout_manual_init';
        $payment->meta = $meta;
        $payment->status = 'submitted';
        $payment->save();

        if ($invoice->storeOrder) {
            $this->recordEvent($invoice->storeOrder, 'manual_payment_declared', [
                'payment_id' => $payment->id,
                'provider_reference' => $payment->provider_reference,
                'currency' => 'RUB',
                'provider' => 'manual',
            ], auth()->id());
        }

        if ($fromStatus !== 'submitted') {
            $this->notifyPaymentStatus($payment, $fromStatus, 'submitted');
        }

        return back()->with('success', 'Marked as paid, awaiting verification.');
    }

    public function manualProof(Request $request, Invoice $invoice)
    {
        $invoice->load('storeOrder');
        $customer = Customer::where('user_id', auth()->id())->first();
        abort_unless($customer && $invoice->customer_id === $customer->id, 403);
        abort_unless($invoice->currency === 'RUB', 422);

        $data = $request->validate([
            'receipt' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,pdf'],
        ]);

        $payment = $invoice->payments()
            ->where('provider', 'manual')
            ->where('method', 'bank_transfer')
            ->whereIn('status', ['pending', 'submitted'])
            ->latest()
            ->first();

        if (!$payment) {
            $payment = $invoice->payments()->create([
                'provider' => 'manual',
                'method' => 'bank_transfer',
                'currency' => 'RUB',
                'amount' => (int) $invoice->amount,
                'status' => 'pending',
                'provider_reference' => 'RUB-' . now()->format('YmdHis') . '-' . random_int(1000, 9999),
                'meta' => [],
            ]);
        }

        $fromStatus = (string) $payment->status;

        $path = $data['receipt']->store('receipts/' . $invoice->number, 'public');

        $meta = is_array($payment->meta) ? $payment->meta : [];
        $meta['proof_path'] = $path;
        $meta['proof_original_name'] = $data['receipt']->getClientOriginalName();
        $meta['proof_uploaded_at'] = now()->toIso8601String();
        $meta['proof_uploaded_by_user_id'] = auth()->id();

        $payment->meta = $meta;
        $payment->status = 'submitted';
        $payment->save();

        if ($invoice->storeOrder) {
            $this->recordEvent($invoice->storeOrder, 'manual_receipt_uploaded', [
                'payment_id' => $payment->id,
                'proof_path' => $path,
            ], auth()->id());
        }

        if ($fromStatus !== 'submitted') {
            $this->notifyPaymentStatus($payment, $fromStatus, 'submitted');
        }

        return back()->with('success', 'Receipt submitted. Awaiting admin verification.');
    }

    // Backward compatibility for existing route
    public function manual(Request $request, Invoice $invoice)
    {
        return $this->manualInit($request, $invoice);
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $number = 'GG-' . now()->format('Ymd') . '-' . random_int(1000, 9999);
        } while (Invoice::where('number', $number)->exists());

        return $number;
    }

    private function convertCurrencyMinor(int $amountMinor, string $fromCurrency, string $toCurrency): int
    {
        $from = strtoupper($fromCurrency);
        $to = strtoupper($toCurrency);

        if ($from === $to) {
            return max(0, $amountMinor);
        }

        $fromMajor = $amountMinor / 100;
        $ngnPerUsd = max(0.0001, (float) env('FX_NGN_PER_USD', 1350));
        $ngnPerRub = max(0.0001, (float) env('FX_NGN_PER_RUB', 17));

        $ngnMajor = match ($from) {
            'NGN' => $fromMajor,
            'USD' => $fromMajor * $ngnPerUsd,
            'RUB' => $fromMajor * $ngnPerRub,
            default => $fromMajor,
        };

        $targetMajor = match ($to) {
            'NGN' => $ngnMajor,
            'USD' => $ngnMajor / $ngnPerUsd,
            'RUB' => $ngnMajor / $ngnPerRub,
            default => $ngnMajor,
        };

        return max(0, (int) round($targetMajor * 100));
    }

    private function notifyOrderStatus(StoreOrder $order, ?string $from, string $to): void
    {
        $order->loadMissing('customer.user');
        $user = $order->customer?->user;
        if (!$user || empty($user->email)) {
            return;
        }

        try {
            $user->notify(new OrderStatusChangedNotification($order, $from, $to));
        } catch (\Throwable $e) {
            // keep core checkout flow safe even when mail fails
        }
    }

    private function notifyPaymentStatus(\App\Models\Payment $payment, ?string $from, string $to): void
    {
        $payment->loadMissing('invoice.customer.user');
        $user = $payment->invoice?->customer?->user;
        if (!$user || empty($user->email)) {
            return;
        }

        try {
            $user->notify(new PaymentStatusChangedNotification($payment, $from, $to));
        } catch (\Throwable $e) {
            // keep core checkout flow safe even when mail fails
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
