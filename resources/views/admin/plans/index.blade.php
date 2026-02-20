@extends('admin.layout')

@section('title', 'Admin Plans | GlyGold')
@section('heading', 'Plans')

@section('content')
<div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-slate-300">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Setup Fee</th>
                    <th class="px-4 py-3">Monthly Fee</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3">Sort</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($plans as $plan)
                    <tr class="border-t border-white/10">
                        <td class="px-4 py-3">{{ $plan->name }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $plan->slug }}</td>
                        <td class="px-4 py-3 text-slate-300">NGN {{ number_format($plan->setup_fee_amount / 100, 0) }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ ($plan->monthly_currency ?? 'USD') . ' ' . number_format(((int) $plan->monthly_amount) / 100, 2) }}</td>

                        <td class="px-4 py-3">
                            @if($plan->is_active)
                                <span class="rounded bg-emerald-500/20 px-2 py-1 text-xs text-emerald-200">Yes</span>
                            @else
                                <span class="rounded bg-rose-500/20 px-2 py-1 text-xs text-rose-200">No</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-300">{{ $plan->sort_order }}</td>
                        <td class="px-4 py-3"><a href="{{ route('admin.plans.edit', $plan) }}" class="text-cyan-300 hover:text-cyan-200">Edit</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-400">No plans found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $plans->links() }}</div>
@endsection
