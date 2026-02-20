@extends('admin.layout')

@section('title', 'Admin Customers | GlyGold')
@section('heading', 'Customers')

@section('content')
<div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-slate-300">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">User ID</th>
                    <th class="px-4 py-3">Full Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Country</th>
                    <th class="px-4 py-3">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr class="border-t border-white/10">
                        <td class="px-4 py-3">{{ $customer->id }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $customer->user_id }}</td>
                        <td class="px-4 py-3">{{ $customer->full_name ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $customer->email ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $customer->phone ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $customer->country ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ optional($customer->created_at)->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-400">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $customers->links() }}</div>
@endsection