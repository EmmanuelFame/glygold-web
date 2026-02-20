@extends('layouts.marketing')

@section('title', 'My Orders | GlyGold')
@section('description', 'Track your order and payment statuses.')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-white">My Orders</h1>
        <p class="mt-2 text-slate-300">Track order, invoice and payment progress.</p>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">{{ session('error') }}</div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-white/5 text-left text-slate-300">
                    <tr>
                        <th class="px-4 py-3">Order ID</th>
                        <th class="px-4 py-3">Plan</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Currency</th>
                        <th class="px-4 py-3">Order Status</th>
                        <th class="px-4 py-3">Invoice Status</th>
                        <th class="px-4 py-3">Payment Status</th>
                        <th class="px-4 py-3">Created</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $invoice = $order->invoices->where('kind', 'setup')->sortByDesc('id')->first() ?? $order->invoices->sortByDesc('id')->first();
                            $payment = $invoice?->payments?->sortByDesc('id')->first();
                        @endphp
                        <tr class="border-t border-white/10">
                            <td class="px-4 py-3">{{ $order->id }}</td>
                            <td class="px-4 py-3">{{ $order->plan->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ number_format(($invoice->amount ?? $order->setup_fee_amount) / 100, 2) }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $invoice->currency ?? $order->setup_fee_currency }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $order->status }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $invoice->status ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $payment->status ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ optional($order->created_at)->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('dashboard.orders.show', $order) }}" class="rounded border border-cyan-300/30 px-2 py-1 text-xs text-cyan-200 hover:bg-cyan-500/10">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-slate-400">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div>{{ $orders->links() }}</div>
    @endif
</div>
@endsection
