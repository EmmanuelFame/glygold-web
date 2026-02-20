@extends('admin.layout')

@section('title', 'Edit Plan | GlyGold')
@section('heading', 'Edit Plan: ' . $plan->name)

@section('content')
<form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="max-w-3xl space-y-5 rounded-2xl border border-white/10 bg-white/5 p-6">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        <label class="mb-1 block text-sm text-slate-300">Name</label>
        <input type="text" name="name" value="{{ old('name', $plan->name) }}" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm text-slate-300">Setup Fee (NGN)</label>
            <input type="number" min="0" name="setup_fee_amount" value="{{ old('setup_fee_amount', (int) ($plan->setup_fee_amount / 100)) }}" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">
            <p class="mt-1 text-xs text-slate-400">Currency: NGN (stored as kobo)</p>
        </div>
        <div>
            <label class="mb-1 block text-sm text-slate-300">Monthly Maintenance</label>
            <div class="grid grid-cols-3 gap-2">
                <input type="number" min="0" step="0.01" name="monthly_amount" value="{{ old('monthly_amount', number_format(((int) $plan->monthly_amount) / 100, 2, '.', '')) }}" class="col-span-2 w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">
                <select name="monthly_currency" class="w-full rounded-lg border border-white/15 bg-slate-900 px-2 py-2 text-white focus:border-cyan-400 focus:outline-none">
                    @foreach(['USD','NGN','RUB'] as $ccy)
                        <option value="{{ $ccy }}" @selected(old('monthly_currency', $plan->monthly_currency ?? 'USD') === $ccy)>{{ $ccy }}</option>
                    @endforeach
                </select>
            </div>
            <p class="mt-1 text-xs text-slate-400">Stored in minor units (cents/kobo). Example: 4.00 USD for Basic.</p>
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm text-slate-300">Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $plan->sort_order) }}" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">
    </div>

    <div>
        <label class="mb-1 block text-sm text-slate-300">Features (JSON array or one per line)</label>
        <textarea name="features_json" rows="6" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none">{{ old('features_json', is_array($plan->features_json) ? implode(PHP_EOL, $plan->features_json) : '') }}</textarea>
    </div>

    <label class="inline-flex items-center gap-2 text-sm text-slate-300">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-white/20 bg-slate-900 text-cyan-500 focus:ring-cyan-400">
        Active
    </label>

    <div class="flex gap-3">
        <button type="submit" class="rounded-lg bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Save Changes</button>
        <a href="{{ route('admin.plans') }}" class="rounded-lg border border-white/20 px-4 py-2 text-sm hover:bg-white/10">Cancel</a>
    </div>
</form>
@endsection
