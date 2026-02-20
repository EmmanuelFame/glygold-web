@extends('admin.layout')

@section('title', 'Admin Order Detail | GlyGold')
@section('heading', 'Order #' . $order->id)

@section('content')
@if(session('error'))
    <div class="mb-6 rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">{{ session('error') }}</div>
@endif

@if($order->status === 'paid' && ($invoice?->status !== 'paid'))
    <div class="mb-6 rounded-lg border border-amber-400/30 bg-amber-500/10 px-4 py-3 text-sm text-amber-200">
        Warning: order is marked paid but invoice status is {{ $invoice?->status ?? 'missing' }}.
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-3 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
        <h2 class="text-lg font-semibold text-white">Order Summary</h2>
        <p><span class="text-slate-400">Store:</span> {{ $order->store_name ?: '-' }}</p>
        <p><span class="text-slate-400">Plan:</span> {{ $order->plan->name ?? '-' }}</p>
        <p><span class="text-slate-400">Status:</span> {{ $order->status }}</p>
        <p><span class="text-slate-400">Customer:</span> {{ $order->customer?->user?->name ?? $order->customer?->full_name ?? '-' }}</p>
        <p><span class="text-slate-400">Created:</span> {{ optional($order->created_at)->format('Y-m-d H:i') }}</p>
        <p><span class="text-slate-400">Delivered At:</span> {{ optional($order->delivered_at)->format('Y-m-d H:i') ?? '-' }}</p>
    </div>

    <div class="space-y-3 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
        <h2 class="text-lg font-semibold text-white">Invoice & Payment</h2>
        <p><span class="text-slate-400">Invoice:</span> {{ $invoice->number ?? '-' }}</p>
        <p><span class="text-slate-400">Invoice Status:</span> {{ $invoice->status ?? '-' }}</p>
        <p><span class="text-slate-400">Payment Status:</span> {{ $manualPayment->status ?? '-' }}</p>
        <p><span class="text-slate-400">Amount:</span> {{ $invoice->currency ?? $order->setup_fee_currency }} {{ number_format((($invoice->amount ?? $order->setup_fee_amount) / 100), 2) }}</p>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
        <h2 class="mb-3 text-lg font-semibold text-white">Manual Receipt</h2>
        @if($manualPayment && $receiptUrl)
            <p class="text-slate-300">Receipt has been uploaded.</p>
            @if(data_get($manualPayment, 'meta.proof_original_name'))
                <p class="mt-2 text-xs text-slate-400">File: {{ data_get($manualPayment, 'meta.proof_original_name') }}</p>
            @endif
            <a href="{{ $receiptUrl }}" target="_blank" class="mt-3 inline-block rounded-lg border border-cyan-300/30 px-3 py-2 text-xs font-semibold text-cyan-200 hover:bg-cyan-500/10">View receipt</a>
        @else
            <p class="text-slate-400">No receipt uploaded yet.</p>
        @endif
    </div>

    <div class="space-y-6 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
        <div>
            <h2 class="mb-3 text-lg font-semibold text-white">Actions</h2>
            @if($manualPayment && in_array($manualPayment->status, ['pending', 'submitted'], true))
                <div class="flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('admin.payments.approve', $manualPayment) }}">
                        @csrf
                        <button type="submit" class="gg-btn-primary">Approve Payment</button>
                    </form>
                    <form method="POST" action="{{ route('admin.payments.reject', $manualPayment) }}" class="flex flex-1 flex-col gap-2">
                        @csrf
                        <textarea name="reason" rows="2" placeholder="Reason (optional)" class="gg-textarea"></textarea>
                        <button type="submit" class="gg-btn-danger">Reject Payment</button>
                    </form>
                </div>
            @else
                <p class="text-slate-400">No manual payment awaiting moderation.</p>
            @endif
        </div>

        <div>
            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-300">Order Status</h3>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex flex-wrap items-center gap-3">
                @csrf
                <select name="status" class="gg-input">
                    @foreach(['pending','approved','in_progress','delivered','cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg border border-cyan-300/30 px-4 py-2 text-sm font-semibold text-cyan-200 hover:bg-cyan-500/10">Update Status</button>
            </form>
            <p class="mt-2 text-xs text-slate-400">To mark paid, approve payment first.</p>
        </div>

        <div>
            <h3 class="mt-6 mb-3 text-sm font-semibold text-slate-300 uppercase">Delivery</h3>

            <form method="POST" action="{{ route('admin.orders.delivery', $order) }}" class="space-y-3">
                @csrf

                <input type="url" name="delivery_url"
                    value="{{ old('delivery_url', $order->delivery_url) }}"
                    placeholder="https://store-domain.com"
                    class="w-full gg-input">

                <textarea name="delivery_notes"
                    rows="3"
                    placeholder="Delivery notes / credentials"
                    class="w-full gg-input">{{ old('delivery_notes', $order->delivery_notes) }}</textarea>

                <select name="status"
                    class="w-full gg-input">
                    @foreach(['pending','approved','in_progress','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" @selected($order->status === $s)>
                            {{ $s }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                    class="w-full gg-btn-primary w-full">
                    Update Delivery
                </button>
            </form>
        </div>
    </div>
</div>

<div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
    <h2 class="mb-3 text-lg font-semibold text-white">Timeline</h2>
    <div class="space-y-3">
        @forelse($order->events->sortByDesc('id') as $event)
            <div class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                <p class="text-white">{{ $event->type }}</p>
                <p class="text-xs text-slate-400">{{ optional($event->created_at)->format('Y-m-d H:i:s') }} @if($event->user) by {{ $event->user->email }} @endif</p>
                @if($event->meta)
                    <pre class="mt-2 overflow-auto text-xs text-slate-300">{{ json_encode($event->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                @endif
            </div>
        @empty
            <p class="text-slate-400">No events yet.</p>
        @endforelse
    </div>
</div>
@endsection

