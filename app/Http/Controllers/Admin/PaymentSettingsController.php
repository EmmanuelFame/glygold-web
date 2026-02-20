<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class PaymentSettingsController extends Controller
{
    public function edit()
    {
        $data = Setting::getJson('manual_rub_payment_instructions', [
            'bank_name' => '',
            'account_number' => '',
            'account_name' => '',
            'note' => '',
        ]);

        $maintenanceReminder = Setting::getJson('maintenance_reminder_settings', [
            'enabled' => true,
            'days_before' => [14, 7, 3, 1],
        ]);

        return view('admin.settings.payments', compact('data', 'maintenanceReminder'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'bank_name' => ['nullable', 'string', 'max:120'],
            'account_number' => ['nullable', 'string', 'max:120'],
            'account_name' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
            'maintenance_reminders_enabled' => ['nullable', 'boolean'],
            'maintenance_reminder_days' => ['nullable', 'string', 'max:100'],
        ]);

        Setting::putJson('manual_rub_payment_instructions', [
            'bank_name' => $data['bank_name'] ?? '',
            'account_number' => $data['account_number'] ?? '',
            'account_name' => $data['account_name'] ?? '',
            'note' => $data['note'] ?? '',
        ]);

        $daysInput = (string) ($data['maintenance_reminder_days'] ?? '14,7,3,1');
        $daysBefore = collect(explode(',', $daysInput))
            ->map(fn (string $v) => (int) trim($v))
            ->filter(fn (int $v) => $v >= 0 && $v <= 365)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        if (count($daysBefore) === 0) {
            $daysBefore = [14, 7, 3, 1];
        }

        Setting::putJson('maintenance_reminder_settings', [
            'enabled' => (bool) $request->boolean('maintenance_reminders_enabled'),
            'days_before' => $daysBefore,
        ]);

        return back()->with('success', 'Payment and reminder settings updated.');
    }
}
