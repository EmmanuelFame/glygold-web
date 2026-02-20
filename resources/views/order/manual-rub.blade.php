@extends('layouts.marketing')

@section('title', 'RUB Payment Instructions')
@section('description', 'Manual RUB payment instructions for your order.')

@section('content')
<div class="mx-auto max-w-3xl space-y-6 rounded-2xl border border-white/10 bg-white/5 p-6">
    <h1 class="text-3xl font-bold text-white">Manual RUB Payment</h1>
    <p class="text-slate-300">Please complete your RUB transfer using the instructions below. Awaiting admin approval after transfer.</p>

    <div class="grid gap-3 text-sm text-slate-200 sm:grid-cols-2">
        <p><span class="text-slate-400">Order ID:</span> {{ $storeOrder->id }}</p>
        <p><span class="text-slate-400">Invoice:</span> {{ $invoice->number }}</p>
        <p><span class="text-slate-400">Payment Ref:</span> {{ $payment->provider_reference }}</p>
        <p><span class="text-slate-400">Amount:</span> {{ $invoice->currency }} {{ number_format($invoice->amount / 100, 2) }}</p>
    </div>

    <div class="rounded-xl border border-cyan-400/20 bg-cyan-500/10 p-4 text-sm text-cyan-100">
        <p>Bank: Placeholder Bank Name</p>
        <p>Account: 0000000000</p>
        <p>Beneficiary: GlyGold LLC</p>
        <p class="mt-2">Use payment reference <strong>{{ $payment->provider_reference }}</strong> in your transfer note.</p>
    </div>

    <a href="{{ route('dashboard.orders') }}" class="inline-block rounded-lg bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Go to My Orders</a>
</div>
@endsection