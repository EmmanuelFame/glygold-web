<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\StoreOrder;
use App\Models\Subscription;
use App\Notifications\OrderStatusChangedNotification;
use App\Notifications\PaymentStatusChangedNotification;
use Illuminate\Support\Facades\DB;

class PaymentStateService
{
    public function markSucceeded(Payment $payment, ?int $actorId = null, array $eventMeta = []): void
    {
        DB::transaction(function () use ($payment, $actorId, $eventMeta) {
            $lockedInvoice = Invoice::query()->whereKey($payment->invoice_id)->lockForUpdate()->first();
            if (!$lockedInvoice) {
                return;
            }

            $lockedPayment = Payment::query()
                ->whereKey($payment->id)
                ->where('invoice_id', $lockedInvoice->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedPayment) {
                return;
            }

            $fromPaymentStatus = (string) $lockedPayment->status;
            $newlySucceeded = $fromPaymentStatus !== 'succeeded';

            if ($newlySucceeded) {
                $lockedPayment->status = 'succeeded';
                $lockedPayment->succeeded_at = now();
                $lockedPayment->failed_at = null;
                $lockedPayment->save();
            }

            if ($lockedInvoice->status !== 'paid') {
                $lockedInvoice->status = 'paid';
                $lockedInvoice->paid_at = now();
                $lockedInvoice->save();
            }

            $order = $lockedInvoice->storeOrder;
            if (!$order) {
                $this->notifyPaymentStatus($lockedPayment, $fromPaymentStatus, 'succeeded');
                return;
            }

            if ($newlySucceeded) {
                $this->recordEvent($order, 'payment_approved', array_merge([
                    'payment_id' => $lockedPayment->id,
                    'provider' => $lockedPayment->provider,
                    'invoice_id' => $lockedInvoice->id,
                ], $eventMeta), $actorId);
            }

            $fromOrderStatus = (string) $order->status;
            if ($fromOrderStatus !== 'paid') {
                $order->status = 'paid';
                $order->save();

                $this->recordEvent($order, 'status_changed', [
                    'from' => $fromOrderStatus,
                    'to' => 'paid',
                ], $actorId);
            }

            if ($newlySucceeded) {
                $subscription = Subscription::query()
                    ->where('store_order_id', $order->id)
                    ->where('customer_id', $order->customer_id)
                    ->where('plan_id', $order->plan_id)
                    ->latest('id')
                    ->first();

                if ($subscription && $subscription->status !== 'active') {
                    $months = max(1, (int) ($order->maintenance_months_prepay ?? 1));
                    $subscription->status = 'active';
                    $subscription->started_at = now();
                    $subscription->cancelled_at = null;
                    $subscription->next_billing_at = now()->copy()->addMonths($months);
                    $subscription->save();

                    $this->recordEvent($order, 'subscription_activated', [
                        'subscription_id' => $subscription->id,
                        'months_prepay' => $months,
                        'next_billing_at' => optional($subscription->next_billing_at)->toIso8601String(),
                        'maintenance_discount_percent' => (int) ($order->maintenance_discount_percent ?? 0),
                    ], $actorId);
                }
            }

            if ($newlySucceeded) {
                $this->notifyPaymentStatus($lockedPayment, $fromPaymentStatus, 'succeeded');
            }

            if ($fromOrderStatus !== 'paid') {
                $this->notifyOrderStatus($order, $fromOrderStatus, 'paid');
            }
        });
    }

    public function markRejected(Payment $payment, ?int $actorId = null, ?string $reason = null): void
    {
        DB::transaction(function () use ($payment, $actorId, $reason) {
            $lockedPayment = Payment::query()->whereKey($payment->id)->lockForUpdate()->first();
            if (!$lockedPayment) {
                return;
            }

            $fromStatus = (string) $lockedPayment->status;

            if ($lockedPayment->status !== 'failed') {
                $lockedPayment->status = 'failed';
                $lockedPayment->failed_at = now();
                $lockedPayment->save();
            }

            $order = $lockedPayment->invoice?->storeOrder;
            if ($order) {
                $this->recordEvent($order, 'payment_rejected', [
                    'payment_id' => $lockedPayment->id,
                    'reason' => $reason,
                ], $actorId);
            }

            if ($fromStatus !== 'failed') {
                $this->notifyPaymentStatus($lockedPayment, $fromStatus, 'failed');
            }
        });
    }

    private function notifyOrderStatus(StoreOrder $order, ?string $from, string $to): void
    {
        $user = $order->customer?->user;
        if (!$user || empty($user->email)) {
            return;
        }

        try {
            $user->notify(new OrderStatusChangedNotification($order, $from, $to));
        } catch (\Throwable $e) {
            // swallow mail failures to avoid breaking state transitions
        }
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
            // swallow mail failures to avoid breaking state transitions
        }
    }

    private function recordEvent(StoreOrder $order, string $type, array $meta = [], ?int $actorId = null): void
    {
        $order->events()->create([
            'type' => $type,
            'meta' => $meta,
            'created_by_user_id' => $actorId,
        ]);
    }
}
