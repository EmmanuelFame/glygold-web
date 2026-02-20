<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MaintenanceReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Subscription $subscription,
        public int $daysBefore
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->subscription->loadMissing('plan', 'storeOrder');

        $planName = (string) ($this->subscription->plan?->name ?? 'Plan');
        $storeName = (string) ($this->subscription->storeOrder?->store_name ?? 'Your store');
        $amount = (int) ($this->subscription->monthly_amount ?? 0);
        $currency = (string) ($this->subscription->currency ?? 'USD');

        return (new MailMessage)
            ->subject('GlyGold Maintenance Reminder - ' . $planName)
            ->markdown('emails.notifications.maintenance-reminder', [
                'recipientName' => (string) ($notifiable->name ?? 'there'),
                'planName' => $planName,
                'storeName' => $storeName,
                'daysBefore' => $this->daysBefore,
                'nextBillingAt' => optional($this->subscription->next_billing_at)?->format('Y-m-d H:i:s') . ' UTC',
                'amountLabel' => $currency . ' ' . number_format($amount / 100, 2),
                'dashboardUrl' => url('/dashboard/invoices'),
            ]);
    }
}
