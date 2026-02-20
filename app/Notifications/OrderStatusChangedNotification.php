<?php

namespace App\Notifications;

use App\Models\StoreOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public StoreOrder $order,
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
        $this->order->loadMissing('plan');

        $status = (string) $this->toStatus;

        $statusMessage = match ($status) {
            'pending' => 'We received your order and queued it for confirmation.',
            'approved' => 'Your order has been approved and work can begin.',
            'in_progress' => 'Your store is currently being worked on.',
            'delivered' => 'Your order has been delivered. Please review your delivery details in the dashboard.',
            'cancelled' => 'This order was cancelled. If this looks wrong, contact admin immediately.',
            'paid' => 'Payment has been confirmed and your order is now marked as paid.',
            default => 'Your order status changed. Open your dashboard for full details.',
        };

        return (new MailMessage)
            ->subject('GlyGold Order Update — #' . $this->order->id . ' (' . strtoupper($status) . ')')
            ->markdown('emails.notifications.order-status', [
                'recipientName' => (string) ($notifiable->name ?? 'there'),
                'orderId' => $this->order->id,
                'storeName' => (string) ($this->order->store_name ?: ('Order #' . $this->order->id)),
                'planName' => (string) ($this->order->plan?->name ?? '-'),
                'fromStatus' => strtoupper((string) ($this->fromStatus ?? 'N/A')),
                'toStatus' => strtoupper($status),
                'updatedAt' => now()->format('Y-m-d H:i:s T'),
                'statusMessage' => $statusMessage,
                'ordersUrl' => url('/dashboard/orders'),
            ]);
    }
}
