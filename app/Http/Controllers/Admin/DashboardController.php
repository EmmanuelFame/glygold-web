<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\StoreOrder;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'leads_today' => Lead::whereDate('created_at', today())->count(),
            'pending_orders' => StoreOrder::where('status', 'pending')->count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}