@extends('admin.layout')

@section('title', 'Admin Leads | GlyGold')
@section('heading', 'Leads')

@section('content')
<div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <form method="GET" action="{{ route('admin.leads') }}" class="flex w-full gap-2 sm:max-w-xl">
        <input type="text" name="q" value="{{ $q }}" placeholder="Search name, email, phone, company, message" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-sm text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none">
        <button type="submit" class="rounded-lg bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Search</button>
        <a href="{{ route('admin.leads') }}" class="rounded-lg border border-white/15 px-4 py-2 text-sm hover:bg-white/10">Clear</a>
    </form>
</div>

<div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-slate-300">
                <tr>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Company</th>
                    <th class="px-4 py-3">Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($leads as $lead)
                    <tr class="border-t border-white/10">
                        <td class="px-4 py-3 text-slate-300">{{ optional($lead->created_at)->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-3">{{ $lead->name }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $lead->email ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $lead->phone ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $lead->company ?: '-' }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ \Illuminate\Support\Str::limit((string) $lead->message, 90) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-400">No leads found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $leads->links() }}</div>
@endsection