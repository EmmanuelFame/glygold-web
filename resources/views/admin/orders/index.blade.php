@extends('admin.layout')

@section('title', 'Admin Orders | GlyGold')
@section('heading', 'Orders')

@section('content')
<div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-slate-300">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Store</th>
                    <th class="px-4 py-3">Order Status</th>
                    <th class="px-4 py-3">Invoice Status</th>
                    <th class="px-4 py-3">Payment Status</th>
                    <th class="px-4 py-3">Setup Fee</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php
                        $invoice = $order->invoices->where('kind', 'setup')->sortByDesc('id')->first();
                        $payment = $invoice?->payments?->sortByDesc('id')->first();
                    @endphp
                    <tr class="border-t border-white/10">
                        <td class="px-4 py-3">{{ $order->id }}</td>
                        <td class="px-4 py-3">{{ $order->store_name ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $order->status }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $invoice->status ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $payment->status ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $order->setup_fee_currency }} {{ number_format($order->setup_fee_amount / 100, 2) }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ optional($order->created_at)->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.orders.show', $order) }}" class="rounded border border-cyan-300/30 px-2 py-1 text-xs text-cyan-200 hover:bg-cyan-500/10">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-slate-400">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
