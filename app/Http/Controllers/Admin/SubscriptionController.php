<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceReminderLog;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    public function index()
    {
        $upcoming = Subscription::query()
            ->with(['customer.user', 'plan', 'storeOrder'])
            ->where('status', 'active')
            ->whereNotNull('next_billing_at')
            ->orderBy('next_billing_at')
            ->paginate(20, ['*'], 'upcoming_page');

        $history = MaintenanceReminderLog::query()
            ->with(['subscription.plan', 'subscription.storeOrder', 'customer.user'])
            ->latest('id')
            ->paginate(30, ['*'], 'history_page');

        return view('admin.subscriptions.index', compact('upcoming', 'history'));
    }
}
