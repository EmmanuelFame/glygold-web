<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Payment $payment,
        public ?string $fromStatus,
        public string $toStatus
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->payment->loadMissing('invoice.storeOrder');

        $invoice = $this->payment->invoice;
        $status = (string) $this->toStatus;

        $statusMessage = match ($status) {
            'pending' => 'Payment is pending. If this takes too long, please contact admin.',
            'submitted' => 'Your payment proof was submitted and is waiting for admin review.',
            'succeeded' => 'Payment was approved successfully. Your invoice is now treated as paid.',
            'failed' => 'Payment was rejected or failed. Please review and submit another valid payment proof.',
            'rejected' => 'Payment was rejected by admin. Please contact support if you need details.',
            default => 'Your payment status changed. Open your dashboard for full details.',
        };

        return (new MailMessage)
            ->subject('GlyGold Payment Update — #' . $this->payment->id . ' (' . strtoupper($status) . ')')
            ->markdown('emails.notifications.payment-status', [
                'recipientName' => (string) ($notifiable->name ?? 'there'),
                'paymentId' => $this->payment->id,
                'provider' => strtoupper((string) ($this->payment->provider ?? '-')),
                'method' => strtoupper((string) ($this->payment->method ?? '-')),
                'invoiceNumber' => (string) ($invoice?->number ?? ('#' . $this->payment->invoice_id)),
                'amountLabel' => (string) ($this->payment->currency . ' ' . number_format(((int) $this->payment->amount) / 100, 2)),
                'fromStatus' => strtoupper((string) ($this->fromStatus ?? 'N/A')),
                'toStatus' => strtoupper($status),
                'updatedAt' => now()->format('Y-m-d H:i:s T'),
                'statusMessage' => $statusMessage,
                'ordersUrl' => url('/dashboard/orders'),
            ]);
    }
}
