<?php

use App\Models\MaintenanceReminderLog;
use App\Models\Setting;
use App\Models\Subscription;
use App\Notifications\MaintenanceReminderNotification;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('subscriptions:send-maintenance-reminders', function () {
    $settings = Setting::getJson('maintenance_reminder_settings', [
        'enabled' => true,
        'days_before' => [14, 7, 3, 1],
    ]);

    if (!(bool) ($settings['enabled'] ?? true)) {
        $this->info('Maintenance reminders are disabled.');
        return;
    }

    $daysBefore = collect((array) ($settings['days_before'] ?? []))
        ->map(fn ($d) => (int) $d)
        ->filter(fn (int $d) => $d >= 0 && $d <= 365)
        ->unique()
        ->sortDesc()
        ->values();

    if ($daysBefore->isEmpty()) {
        $daysBefore = collect([14, 7, 3, 1]);
    }

    $maxDays = (int) $daysBefore->max();
    $today = now()->startOfDay();
    $cutoff = now()->startOfDay()->addDays($maxDays)->endOfDay();

    $subscriptions = Subscription::query()
        ->where('status', 'active')
        ->whereNotNull('next_billing_at')
        ->whereBetween('next_billing_at', [$today, $cutoff])
        ->with(['customer.user', 'plan', 'storeOrder'])
        ->get();

    $sent = 0;

    foreach ($subscriptions as $subscription) {
        $due = optional($subscription->next_billing_at)?->copy()?->startOfDay();
        if (!$due) {
            continue;
        }

        $days = $today->diffInDays($due, false);
        if (!$daysBefore->contains($days)) {
            continue;
        }

        $user = $subscription->customer?->user;
        if (!$user || empty($user->email)) {
            continue;
        }

        $cacheKey = 'maintenance-reminder:' . $subscription->id . ':' . $days . ':' . $today->format('Ymd');
        if (!Cache::add($cacheKey, true, now()->addDays(2))) {
            continue;
        }

        try {
            $user->notify(new MaintenanceReminderNotification($subscription, $days));
            $sent++;

            MaintenanceReminderLog::query()->create([
                'subscription_id' => $subscription->id,
                'customer_id' => $subscription->customer_id,
                'email' => $user->email,
                'days_before' => $days,
                'due_at' => $subscription->next_billing_at,
                'sent_at' => now(),
                'channel' => 'mail',
                'status' => 'sent',
            ]);
        } catch (\Throwable $e) {
            MaintenanceReminderLog::query()->create([
                'subscription_id' => $subscription->id,
                'customer_id' => $subscription->customer_id,
                'email' => $user->email,
                'days_before' => $days,
                'due_at' => $subscription->next_billing_at,
                'sent_at' => now(),
                'channel' => 'mail',
                'status' => 'failed',
                'error' => mb_substr((string) $e->getMessage(), 0, 500),
            ]);
        }
    }

    $this->info('Maintenance reminders sent: ' . $sent);
})->purpose('Send scheduled maintenance billing reminders to customers');

Schedule::command('subscriptions:send-maintenance-reminders')->dailyAt('09:00');
