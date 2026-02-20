@extends('admin.layout')

@section('title', 'Admin Payment Detail | GlyGold')
@section('heading', 'Payment #' . $payment->id)

@section('content')
@if(session('error'))
    <div class="mb-6 rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">{{ session('error') }}</div>
@endif

<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-3 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
        <h2 class="text-lg font-semibold text-white">Payment</h2>
        <p><span class="text-slate-400">Provider:</span> {{ $payment->provider }}</p>
        <p><span class="text-slate-400">Method:</span> {{ $payment->method }}</p>
        <p><span class="text-slate-400">Status:</span> {{ $payment->status }}</p>
        <p><span class="text-slate-400">Reference:</span> {{ $payment->provider_reference ?: '-' }}</p>
        <p><span class="text-slate-400">Amount:</span> {{ $payment->currency }} {{ number_format($payment->amount / 100, 2) }}</p>
        @php
            $proofPath = data_get($payment->meta, 'proof_path');
            $proofName = data_get($payment->meta, 'proof_original_name');
        @endphp
        @if($payment->provider === 'manual' && $proofPath)
            <p><span class="text-slate-400">Receipt:</span> <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($proofPath) }}" target="_blank" class="text-cyan-200 hover:text-cyan-100">View receipt</a></p>
            @if($proofName)
                <p><span class="text-slate-400">Receipt File:</span> {{ $proofName }}</p>
            @endif
        @endif
    </div>

    <div class="space-y-3 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
        <h2 class="text-lg font-semibold text-white">Invoice / Order</h2>
        <p><span class="text-slate-400">Invoice:</span> {{ $payment->invoice->number ?? '-' }}</p>
        <p><span class="text-slate-400">Invoice Status:</span> {{ $payment->invoice->status ?? '-' }}</p>
        <p><span class="text-slate-400">Order ID:</span> {{ $payment->invoice->storeOrder->id ?? '-' }}</p>
        <p><span class="text-slate-400">Order Status:</span> {{ $payment->invoice->storeOrder->status ?? '-' }}</p>
    </div>
</div>

<div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
    <h2 class="mb-3 text-lg font-semibold text-white">Meta</h2>
    <pre class="overflow-auto rounded-lg bg-slate-900 p-4 text-xs text-slate-300">{{ json_encode($payment->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
</div>

<div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm">
    <h2 class="mb-3 text-lg font-semibold text-white">Order Timeline</h2>
    <div class="space-y-3">
        @forelse($timeline as $event)
            <div class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                <p class="text-white">{{ $event->type }}</p>
                <p class="text-xs text-slate-400">{{ optional($event->created_at)->format('Y-m-d H:i:s') }} @if($event->user) by {{ $event->user->email }} @endif</p>
                @if($event->meta)
                    <pre class="mt-2 overflow-auto text-xs text-slate-300">{{ json_encode($event->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                @endif
            </div>
        @empty
            <p class="text-slate-400">No timeline events yet.</p>
        @endforelse
    </div>
</div>

@if($payment->provider === 'manual' && in_array($payment->status, ['pending', 'submitted'], true))
    <div class="mt-6 flex flex-wrap gap-3">
        <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
            @csrf
            <button type="submit" class="gg-btn-primary">Approve</button>
        </form>
        <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="flex items-center gap-2">
            @csrf
            <input type="text" name="reason" placeholder="Reason (optional)" class="gg-textarea" />
            <button type="submit" class="gg-btn-danger">Reject</button>
        </form>
    </div>
@endif
@endsection

