@extends('admin.layout')

@section('title', 'Admin Invoices | GlyGold')
@section('heading', 'Invoices')

@section('content')
<div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-slate-300">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Number</th>
                    <th class="px-4 py-3">Customer ID</th>
                    <th class="px-4 py-3">Order ID</th>
                    <th class="px-4 py-3">Kind</th>
                    <th class="px-4 py-3">Amount</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $invoice)
                    <tr class="border-t border-white/10">
                        <td class="px-4 py-3">{{ $invoice->id }}</td>
                        <td class="px-4 py-3">{{ $invoice->number }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $invoice->customer_id }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $invoice->store_order_id ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $invoice->kind }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $invoice->currency }} {{ number_format($invoice->amount / 100, 2) }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $invoice->status }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ optional($invoice->created_at)->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-slate-400">No invoices found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $invoices->links() }}</div>
@endsection