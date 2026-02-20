@extends('admin.layout')

@section('title', 'Subscriptions | GlyGold')
@section('heading', 'Subscriptions')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
        <h2 class="text-lg font-semibold text-white">Upcoming Billing Dates</h2>
        <p class="mt-1 text-xs text-slate-400">Active subscriptions sorted by next billing date.</p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/10 text-left text-slate-300">
                        <th class="px-3 py-2">Subscription</th>
                        <th class="px-3 py-2">Customer</th>
                        <th class="px-3 py-2">Store</th>
                        <th class="px-3 py-2">Plan</th>
                        <th class="px-3 py-2">Amount</th>
                        <th class="px-3 py-2">Next Billing</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($upcoming as $subscription)
                        <tr class="border-b border-white/5 text-slate-200">
                            <td class="px-3 py-2">#{{ $subscription->id }}</td>
                            <td class="px-3 py-2">{{ $subscription->customer?->user?->email ?? $subscription->customer?->email ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $subscription->storeOrder?->store_name ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $subscription->plan?->name ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $subscription->currency }} {{ number_format(((int) $subscription->monthly_amount) / 100, 2) }}</td>
                            <td class="px-3 py-2">{{ optional($subscription->next_billing_at)->format('Y-m-d H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-4 text-slate-400">No active subscriptions with billing dates found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $upcoming->links() }}</div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
        <h2 class="text-lg font-semibold text-white">Reminder History</h2>
        <p class="mt-1 text-xs text-slate-400">Latest maintenance reminder notification attempts.</p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/10 text-left text-slate-300">
                        <th class="px-3 py-2">When</th>
                        <th class="px-3 py-2">Customer</th>
                        <th class="px-3 py-2">Store</th>
                        <th class="px-3 py-2">Plan</th>
                        <th class="px-3 py-2">Days Before</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2">Error</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $row)
                        <tr class="border-b border-white/5 text-slate-200">
                            <td class="px-3 py-2">{{ optional($row->sent_at ?? $row->created_at)->format('Y-m-d H:i') }}</td>
                            <td class="px-3 py-2">{{ $row->email ?? $row->customer?->user?->email ?? $row->customer?->email ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $row->subscription?->storeOrder?->store_name ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $row->subscription?->plan?->name ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $row->days_before }}</td>
                            <td class="px-3 py-2">
                                @if($row->status === 'sent')
                                    <span class="rounded-full border border-emerald-300/30 bg-emerald-500/10 px-2 py-1 text-xs text-emerald-200">sent</span>
                                @else
                                    <span class="rounded-full border border-rose-300/30 bg-rose-500/10 px-2 py-1 text-xs text-rose-200">{{ $row->status }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-xs text-rose-300">{{ $row->error ? \Illuminate\Support\Str::limit($row->error, 120) : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-4 text-slate-400">No reminder history yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $history->links() }}</div>
    </div>
</div>
@endsection
