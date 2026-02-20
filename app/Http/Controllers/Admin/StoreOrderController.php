<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreOrder;
use App\Notifications\OrderStatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreOrderController extends Controller
{
    public function index()
    {
        $orders = StoreOrder::with(['invoices.payments'])->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(StoreOrder $order)
    {
        $order->load([
            'customer.user',
            'plan',
            'invoices.payments',
            'events.user',
        ]);

        $invoice = $order->invoices
            ->where('kind', 'setup')
            ->sortByDesc('id')
            ->first() ?? $order->invoices->sortByDesc('id')->first();

        $manualPayment = $invoice?->payments
            ?->where('provider', 'manual')
            ->sortByDesc('id')
            ->first();

        $manualPaymentId = $manualPayment?->id;
        $receiptPath = data_get($manualPayment, 'meta.proof_path');
        $receiptUrl = $receiptPath ? Storage::disk('public')->url($receiptPath) : null;

        return view('admin.orders.show', compact('order', 'invoice', 'manualPayment', 'manualPaymentId', 'receiptUrl'));
    }

    public function updateStatus(Request $request, StoreOrder $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,in_progress,delivered,cancelled'],
        ]);

        $from = (string) $order->status;
        $to = (string) $data['status'];

        if ($from !== $to) {
            $order->status = $to;
            if ($to !== 'delivered') {
                $order->delivered_at = null;
            } elseif (!$order->delivered_at) {
                $order->delivered_at = now();
            }
            $order->save();

            $order->events()->create([
                'type' => 'status_changed',
                'meta' => ['from' => $from, 'to' => $to],
                'created_by_user_id' => auth()->id(),
            ]);

            $this->notifyOrderStatus($order, $from, $to);
        }

        return back()->with('success', 'Order status updated.');
    }

    public function updateDelivery(Request $request, StoreOrder $order)
    {
        $data = $request->validate([
            'delivery_url' => ['nullable', 'url'],
            'delivery_notes' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,approved,in_progress,delivered,cancelled'],
        ]);

        $from = (string) $order->status;
        $to = (string) $data['status'];

        $order->update([
            'delivery_url' => $data['delivery_url'] ?? null,
            'delivery_notes' => $data['delivery_notes'] ?? null,
            'status' => $to,
            'delivered_at' => $to === 'delivered' ? now() : null,
        ]);

        $order->events()->create([
            'type' => 'delivery_updated',
            'meta' => [
                'from' => $from,
                'to' => $to,
                'delivery_url' => $data['delivery_url'] ?? null,
            ],
            'created_by_user_id' => auth()->id(),
        ]);

        if ($from !== $to) {
            $order->events()->create([
                'type' => 'status_changed',
                'meta' => ['from' => $from, 'to' => $to],
                'created_by_user_id' => auth()->id(),
            ]);

            $this->notifyOrderStatus($order, $from, $to);
        }

        return back()->with('success', 'Delivery updated.');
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
            // keep status update successful even if mail fails
        }
    }
}
