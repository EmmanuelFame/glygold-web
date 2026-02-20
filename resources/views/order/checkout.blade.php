@extends('layouts.marketing')

@section('title', 'Checkout | Invoice ' . $invoice->number)
@section('description', 'Choose payment option for your invoice.')

@section('content')
<section class="mx-auto max-w-4xl space-y-6">
    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
        <h1 class="text-3xl font-bold text-white">Checkout</h1>
        <p class="mt-2 text-slate-300">Invoice {{ $invoice->number }} for {{ $plan->name ?? 'Plan' }}</p>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-slate-200">
            <h2 class="text-lg font-semibold text-white">Invoice Breakdown</h2>
            <p class="mt-3"><span class="text-slate-400">Order ID:</span> {{ $order->id }}</p>
            <p><span class="text-slate-400">Store:</span> {{ $order->store_name }}</p>
            <p><span class="text-slate-400">Currency:</span> {{ $invoice->currency }}</p>
            <p><span class="text-slate-400">Amount:</span> {{ $invoice->currency }} {{ number_format($invoice->amount / 100, 2) }}</p>
            <p><span class="text-slate-400">Status:</span> {{ $invoice->status }}</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-slate-200">
            <h2 class="text-lg font-semibold text-white">Payment Options</h2>

            @if(in_array($invoice->currency, ['NGN','USD'], true))
                <form method="POST" action="{{ route('pay.flutterwave.start', $invoice) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full gg-btn-primary w-full">Pay with Flutterwave</button>
                </form>
            @endif

            @if($invoice->currency === 'RUB')
                @php
                    $inst = \App\Models\Setting::getJson('manual_rub_payment_instructions', [
                        'bank_name' => 'Placeholder Bank',
                        'account_number' => '0000000000',
                        'account_name' => 'GlyGold',
                        'note' => 'Use invoice number as transfer note.',
                    ]);

                    $manual = $invoice->payments->where('provider', 'manual')->sortByDesc('id')->first();
                    $proofPath = data_get($manual, 'meta.proof_path');
                    $proofName = data_get($manual, 'meta.proof_original_name');
                @endphp

                <div class="mt-4 rounded-lg border border-cyan-400/20 bg-cyan-500/10 p-4 text-cyan-100">
                    <p class="font-semibold">Manual RUB transfer</p>
                    <p class="mt-1 text-sm">Bank: {{ $inst['bank_name'] ?? '-' }}</p>
                    <p class="text-sm">Account: {{ $inst['account_number'] ?? '-' }}</p>
                    <p class="text-sm">Beneficiary: {{ $inst['account_name'] ?? '-' }}</p>
                    <p class="mt-2 text-sm">{{ $inst['note'] ?? '' }}</p>
                </div>

                <div class="mt-3 rounded-lg border border-white/10 bg-slate-900/60 p-3 text-sm text-slate-200">
                    <p class="font-semibold">Manual Payment Status</p>
                    @if($manual?->status === 'pending')
                        <p class="text-slate-300">Waiting for receipt upload</p>
                    @elseif($manual?->status === 'submitted')
                        <p class="text-slate-300">Receipt submitted, awaiting admin verification</p>
                    @elseif($manual?->status === 'succeeded')
                        <p class="text-emerald-300">Approved</p>
                    @elseif(in_array($manual?->status, ['failed','rejected'], true))
                        <p class="text-rose-300">Rejected (contact support)</p>
                    @else
                        <p class="text-slate-300">Not started</p>
                    @endif

                    @if($proofPath)
                        <div class="mt-2">
                            <span class="inline-block rounded bg-emerald-500/20 px-2 py-1 text-xs text-emerald-200">Receipt uploaded</span>
                            @if($proofName)
                                <p class="mt-2 text-xs text-slate-300">File: {{ $proofName }}</p>
                            @endif
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($proofPath) }}" target="_blank" class="mt-1 inline-block text-xs text-cyan-200 hover:text-cyan-100">View receipt</a>
                        </div>
                    @endif
                </div>

                <form method="POST" action="{{ route('checkout.manual.init', $invoice) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full gg-btn-primary w-full">I Have Paid (Manual Transfer)</button>
                </form>

                <form method="POST" action="{{ route('checkout.manual.proof', $invoice) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                    @csrf
                    <label class="block text-sm text-slate-300">Upload Receipt (jpg/png/pdf, max 5MB)</label>
                    <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf" class="w-full gg-input">
                    <button type="submit" class="w-full gg-btn w-full">Submit Receipt</button>
                </form>
            @endif
        </div>
    </div>
</section>
@endsection

