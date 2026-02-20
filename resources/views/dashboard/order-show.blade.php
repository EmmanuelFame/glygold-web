@extends('layouts.marketing')

@section('title', 'Order Detail | GlyGold')
@section('description', 'Track your order progress, payment status, and delivery details.')

@section('content')
<section class="mx-auto max-w-4xl space-y-6">
    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
        <h1 class="text-2xl font-bold text-white">Order #{{ $order->id }}</h1>
        <p class="mt-1 text-slate-300">Status: {{ $order->status }}</p>
        <p class="text-sm text-slate-400">Created: {{ optional($order->created_at)->format('Y-m-d H:i') }}</p>
        <p class="text-sm text-slate-400">Delivered At: {{ optional($order->delivered_at)->format('Y-m-d H:i') ?? '-' }}</p>
    </div>

    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-slate-200">
        <h2 class="mb-3 text-lg font-semibold text-white">Invoice & Payment</h2>
        @php
            $invoice = $order->invoices->where('kind', 'setup')->sortByDesc('id')->first() ?? $order->invoices->sortByDesc('id')->first();
            $payment = $invoice?->payments?->sortByDesc('id')->first();
        @endphp
        <p><span class="text-slate-400">Invoice Status:</span> {{ $invoice->status ?? '-' }}</p>
        <p><span class="text-slate-400">Payment Status:</span> {{ $payment->status ?? '-' }}</p>
        <p><span class="text-slate-400">Amount:</span> {{ $invoice->currency ?? $order->setup_fee_currency }} {{ number_format((($invoice->amount ?? $order->setup_fee_amount) / 100), 2) }}</p>
    </div>

    @if($order->delivery_url)
        <div class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 p-6">
            <h2 class="text-lg font-semibold text-white">Your Store is Ready</h2>
            <a href="{{ $order->delivery_url }}" target="_blank" class="mt-3 inline-block rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950">
                Visit Store
            </a>
            @if($order->delivery_notes)
                <p class="mt-3 text-sm text-slate-200 whitespace-pre-line">{{ $order->delivery_notes }}</p>
            @endif
        </div>
    @endif

    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
        <h2 class="mb-4 text-lg font-semibold text-white">Timeline</h2>
        <div class="space-y-3">
            @forelse($order->events->sortByDesc('id') as $event)
                <div class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                    <p class="text-white">{{ $event->type }}</p>
                    <p class="text-xs text-slate-400">{{ optional($event->created_at)->format('Y-m-d H:i:s') }}</p>
                </div>
            @empty
                <p class="text-slate-400">No timeline events yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
