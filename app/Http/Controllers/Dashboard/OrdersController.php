<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Customer;

class OrdersController extends Controller
{
    public function index()
    {
        $customer = Customer::where('user_id', auth()->id())->first();

        $orders = collect();
        if ($customer) {
            $orders = $customer->storeOrders()
                ->with(['plan', 'invoices.payments'])
                ->latest()
                ->paginate(20);
        }

        return view('dashboard.orders', compact('orders', 'customer'));
    }
}