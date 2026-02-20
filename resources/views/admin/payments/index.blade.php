@extends('admin.layout')

@section('title', 'Admin Payments | GlyGold')
@section('heading', 'Payments')

@section('content')
<div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-slate-300">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Provider</th>
                    <th class="px-4 py-3">Method</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Invoice</th>
                    <th class="px-4 py-3">Amount</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr class="border-t border-white/10">
                        <td class="px-4 py-3">{{ $payment->id }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $payment->provider }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $payment->method }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $payment->status }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $payment->invoice_id }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $payment->currency }} {{ number_format($payment->amount / 100, 2) }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ optional($payment->created_at)->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="rounded border border-cyan-300/30 px-2 py-1 text-xs text-cyan-200 hover:bg-cyan-500/10">View</a>
                                @if($payment->provider === 'manual' && in_array($payment->status, ['pending', 'submitted'], true))
                                    <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                                        @csrf
                                        <button type="submit" class="rounded border border-emerald-300/30 px-2 py-1 text-xs text-emerald-200 hover:bg-emerald-500/10">Approve</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-slate-400">No payments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $payments->links() }}</div>
@endsection
