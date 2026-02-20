@extends('layouts.marketing')

@section('title', 'My Invoices | GlyGold')
@section('description', 'Track your invoice and payment statuses.')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-white">My Invoices</h1>
        <p class="mt-2 text-slate-300">Review invoice status and payments.</p>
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
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Invoice Status</th>
                        <th class="px-4 py-3">Payment Status</th>
                        <th class="px-4 py-3">Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        @php
                            $payment = $invoice->payments->sortByDesc('id')->first();
                        @endphp
                        <tr class="border-t border-white/10">
                            <td class="px-4 py-3">{{ $invoice->number }}</td>
                            <td class="px-4 py-3">#{{ $invoice->store_order_id ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $invoice->currency }} {{ number_format($invoice->amount / 100, 2) }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $invoice->status }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $payment->status ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ optional($invoice->created_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-400">No invoices yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($invoices instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div>{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
