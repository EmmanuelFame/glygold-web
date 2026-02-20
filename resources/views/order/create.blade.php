@extends('layouts.marketing')

@section('title', 'Start Order — ' . ($plan->name ?? 'Plan'))

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10">
    <div class="rounded-2xl border border-white/10 bg-white/5 p-8">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-4xl font-bold tracking-tight text-white">Start Order: {{ $plan->name }}</h1>
                <p class="mt-1 text-slate-300">
                    Base setup fee:
                    <span class="font-semibold text-white">
                        {{ $plan->setup_fee_currency ?? 'NGN' }} {{ number_format(($plan->setup_fee_amount ?? 0) / 100, 2) }}
                    </span>
                    @if($plan->delivery_days)
                        <span class="ml-3 inline-flex items-center rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-xs font-semibold text-slate-200">Delivery: {{ $plan->delivery_days }} days</span>
                    @endif
                </p>
            </div>
            <div class="text-sm text-slate-400">
                Theme slots: <span class="font-semibold text-white">{{ $plan->theme_slots ?? 1 }}</span>
            </div>
        </div>

        <div class="mt-3 text-xs text-slate-400">
            Monthly maintenance base: {{ $plan->monthly_currency ?? 'USD' }} {{ number_format(((int) ($plan->monthly_amount ?? 0)) / 100, 2) }}.
            Choose prepay term below (12 months gets an automatic 10% discount).
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold text-white">What you get</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-200">
                    @foreach(($plan->features_included ?? []) as $feature)
                        <li class="flex gap-2"><span class="text-emerald-300">✓</span><span>{{ $feature }}</span></li>
                    @endforeach
                </ul>

                @if(!empty($plan->support_note))
                    <div class="mt-4 text-xs text-slate-400">
                        Support: {{ $plan->support_note }}
                    </div>
                @endif
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-xl font-semibold text-white">Not included</h2>
                @php $notIncluded = $plan->features_not_included ?? []; @endphp
                @if(is_array($notIncluded) && count($notIncluded))
                    <ul class="mt-3 space-y-2 text-sm text-slate-200">
                        @foreach($notIncluded as $feature)
                            <li class="flex gap-2"><span class="text-amber-300">•</span><span>{{ $feature }}</span></li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-sm text-slate-400">Nothing major, this plan covers most store requirements.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-8 lg:col-span-2">
            <h2 class="mb-6 text-xl font-semibold text-white">Your store details</h2>

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-rose-400/30 bg-rose-500/10 p-4 text-sm text-rose-200">
                    Please fix the errors below.
                </div>
            @endif

            <form method="POST" action="{{ route('order.store', $plan->slug) }}" class="space-y-5">
                @csrf

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Store Name <span class="text-rose-300">*</span></label>
                    <input name="store_name" value="{{ old('store_name') }}" required class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-sm text-slate-200" placeholder="e.g. GarnetCart" />
                    @error('store_name') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Domain (optional)</label>
                    <input name="domain" value="{{ old('domain') }}" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-sm text-slate-200" placeholder="e.g. myshop.com" />
                    @error('domain') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Theme (optional)</label>
                    <input name="theme" value="{{ old('theme') }}" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-sm text-slate-200" placeholder="e.g. Midnight / Beige / Obsidian" />
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Invoice Currency <span class="text-rose-300">*</span></label>
                    <select name="currency" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-sm text-slate-200">
                        <option value="NGN" @selected(old('currency') === 'NGN')>NGN</option>
                        <option value="USD" @selected(old('currency') === 'USD')>USD</option>
                        <option value="RUB" @selected(old('currency') === 'RUB')>RUB</option>
                    </select>
                    @error('currency') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Maintenance Prepay Term <span class="text-rose-300">*</span></label>
                    <select name="maintenance_months" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-sm text-slate-200">
                        @foreach([1, 3, 6, 12] as $months)
                            <option value="{{ $months }}" @selected((int) old('maintenance_months', 1) === $months)>
                                {{ $months }} month{{ $months > 1 ? 's' : '' }}
                                @if($months === 12)
                                    (10% off)
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-400">Maintenance is billed with this setup invoice for your selected prepay term.</p>
                    @error('maintenance_months') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm text-slate-300">Add-ons (optional)</label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach((config('glygold_ai.packs') ?? []) as $pack)
                            @php
                                $packKey = data_get($pack, 'key');
                                $packName = data_get($pack, 'name', $packKey);
                                $packDesc = data_get($pack, 'desc', '');
                            @endphp
                            <label class="flex items-start gap-3 rounded-lg border border-white/10 p-4 text-sm text-slate-200">
                                <input type="checkbox" name="packs[]" value="{{ $packKey }}" @checked(in_array($packKey, old('packs', []), true)) class="mt-1 rounded border-white/15 bg-slate-900" />
                                <span>
                                    <span class="font-semibold text-white">{{ $packName }}</span>
                                    @if($packDesc)
                                        <span class="mt-1 block text-xs text-slate-400">{{ $packDesc }}</span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Notes (optional)</label>
                    <textarea name="notes" rows="4" class="w-full rounded-lg border border-white/15 bg-slate-900 px-3 py-2 text-sm text-slate-200" placeholder="Any requirements, references, preferred style...">{{ old('notes') }}</textarea>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button class="rounded-lg bg-cyan-500 px-4 py-3 font-semibold text-slate-950 hover:bg-cyan-400" type="submit">Continue</button>
                    <a href="{{ route('marketing.pricing') }}" class="rounded-lg border border-white/10 px-4 py-3 text-sm text-slate-200 hover:bg-white/10">Back to pricing</a>
                </div>
            </form>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-8">
            <h2 class="mb-4 text-xl font-semibold text-white">How delivery works</h2>
            <ol class="space-y-3 text-sm text-slate-200">
                <li class="flex gap-2"><span class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-white/10 bg-white/5 text-xs font-semibold text-slate-200">1</span><span>Create order and pay setup + maintenance prepay</span></li>
                <li class="flex gap-2"><span class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-white/10 bg-white/5 text-xs font-semibold text-slate-200">2</span><span>We confirm requirements</span></li>
                <li class="flex gap-2"><span class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-white/10 bg-white/5 text-xs font-semibold text-slate-200">3</span><span>Status updates appear in your dashboard</span></li>
                <li class="flex gap-2"><span class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-white/10 bg-white/5 text-xs font-semibold text-slate-200">4</span><span>Delivery link and notes are shared at completion</span></li>
            </ol>
            <div class="mt-5 rounded-lg border border-white/10 bg-white/5 p-4 text-sm text-slate-300">
                <div class="text-xs text-slate-400">Tip</div>
                If you are unsure which plan fits, ask GlyGold AI on this page.
            </div>
        </div>
    </div>
</div>
@endsection
