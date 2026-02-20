@extends('admin.layout')

@section('title', 'Payment Settings | GlyGold')
@section('heading', 'Payment Settings')

@section('content')
    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.payments.update') }}"
          class="max-w-2xl space-y-5 rounded-2xl border border-white/10 bg-white/5 p-6">
        @csrf

        <h2 class="text-lg font-semibold text-white">Manual RUB Instructions</h2>

        <div>
            <label class="mb-1 block text-sm text-slate-300">Bank Name</label>
            <input name="bank_name" value="{{ old('bank_name', $data['bank_name'] ?? '') }}"
                   class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">
        </div>

        <div>
            <label class="mb-1 block text-sm text-slate-300">Account Number</label>
            <input name="account_number" value="{{ old('account_number', $data['account_number'] ?? '') }}"
                   class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">
        </div>

        <div>
            <label class="mb-1 block text-sm text-slate-300">Account Name</label>
            <input name="account_name" value="{{ old('account_name', $data['account_name'] ?? '') }}"
                   class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">
        </div>

        <div>
            <label class="mb-1 block text-sm text-slate-300">Extra Note</label>
            <textarea name="note" rows="4"
                      class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">{{ old('note', $data['note'] ?? '') }}</textarea>
        </div>

        <div class="my-2 border-t border-white/10"></div>
        <h2 class="text-lg font-semibold text-white">Maintenance Reminder Notifications</h2>

        <label class="inline-flex items-center gap-2 text-sm text-slate-200">
            <input type="checkbox" name="maintenance_reminders_enabled" value="1"
                   @checked((bool) old('maintenance_reminders_enabled', $maintenanceReminder['enabled'] ?? true))
                   class="rounded border-white/15 bg-slate-900 text-cyan-400 focus:ring-cyan-400">
            Enable automated maintenance reminders
        </label>

        <div>
            <label class="mb-1 block text-sm text-slate-300">Days Before Due Date (comma separated)</label>
            <input name="maintenance_reminder_days"
                   value="{{ old('maintenance_reminder_days', implode(',', $maintenanceReminder['days_before'] ?? [14,7,3,1])) }}"
                   placeholder="14,7,3,1"
                   class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">
            <p class="mt-1 text-xs text-slate-400">Example: <code>14,7,3,1</code>. System sends once per milestone.</p>
        </div>

        <button class="rounded-lg bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400">
            Save
        </button>
    </form>
@endsection
