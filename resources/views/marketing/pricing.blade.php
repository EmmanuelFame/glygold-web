@extends('layouts.marketing')

@section('title', 'Pricing | GlyGold')
@section('description', 'Choose your GlyGold plan with live feature sets from admin and checkout support for NGN, USD, and RUB.')

@section('content')
<section>
    @php
        $fxUsd = (float) env('FX_NGN_PER_USD', 1350);
        $fxRub = (float) env('FX_NGN_PER_RUB', 17);
    @endphp

    <h1 class="text-4xl font-bold text-white">Pricing</h1>
    <p class="mt-4 max-w-3xl text-slate-300">Each plan is admin-managed. Setup prices are shown in NGN, USD, and RUB for your checkout flow.</p>

    <div class="mt-10 grid gap-6 lg:grid-cols-3">
        @forelse ($plans as $plan)
            @php
                $isPremium = $plan->slug === 'premium';

                $setupNgn = ((int) $plan->setup_fee_amount) / 100;
                $setupUsd = $fxUsd > 0 ? $setupNgn / $fxUsd : 0;
                $setupRub = $fxRub > 0 ? $setupNgn / $fxRub : 0;

                $monthlyBase = ((int) $plan->monthly_amount) / 100;
                $monthlyCurrency = strtoupper((string) ($plan->monthly_currency ?? 'USD'));

                if ($monthlyCurrency === 'NGN') {
                    $monthlyNgn = $monthlyBase;
                    $monthlyUsd = $fxUsd > 0 ? $monthlyNgn / $fxUsd : 0;
                    $monthlyRub = $fxRub > 0 ? $monthlyNgn / $fxRub : 0;
                } elseif ($monthlyCurrency === 'RUB') {
                    $monthlyRub = $monthlyBase;
                    $monthlyNgn = $monthlyRub * $fxRub;
                    $monthlyUsd = $fxUsd > 0 ? $monthlyNgn / $fxUsd : 0;
                } else {
                    $monthlyUsd = $monthlyBase;
                    $monthlyNgn = $monthlyUsd * $fxUsd;
                    $monthlyRub = $fxRub > 0 ? $monthlyNgn / $fxRub : 0;
                }

                $features = [];
                if (is_array($plan->features_included) && count($plan->features_included)) {
                    $features = $plan->features_included;
                } elseif (is_array($plan->features_json) && count($plan->features_json)) {
                    $features = $plan->features_json;
                }
            @endphp

            <div class="rounded-2xl border p-6 {{ $isPremium ? 'border-cyan-400/40 bg-cyan-500/10' : 'border-white/10 bg-white/5' }}">
                <p class="text-sm {{ $isPremium ? 'text-cyan-200' : 'text-slate-300' }}">{{ $plan->name }}</p>
                <p class="mt-4 text-3xl font-bold text-white">NGN {{ number_format($setupNgn, 0) }}</p>
                <p class="mt-1 text-sm text-slate-300">USD {{ number_format($setupUsd, 2) }} <span class="text-slate-400">(Flutterwave)</span></p>
                <p class="mt-1 text-sm text-slate-300">RUB {{ number_format($setupRub, 2) }} <span class="text-slate-400">(Manual transfer + proof upload)</span></p>

                @if(((int) $plan->monthly_amount) > 0)
                    <p class="mt-3 text-xs text-slate-400">
                        Monthly maintenance: USD {{ number_format($monthlyUsd, 2) }} · NGN {{ number_format($monthlyNgn, 0) }} · RUB {{ number_format($monthlyRub, 2) }}
                    </p>
                @endif

                @if($plan->delivery_days)
                    <p class="mt-1 text-xs text-slate-400">Estimated delivery: {{ $plan->delivery_days }} days</p>
                @endif

                @if (count($features))
                    <ul class="mt-4 space-y-1 text-sm text-slate-300">
                        @foreach ($features as $feature)
                            <li>- {{ $feature }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-slate-400">Feature details are available after plan selection.</p>
                @endif

                @auth
                    <a href="{{ route('order.create', $plan->slug) }}" class="mt-6 inline-block rounded-lg bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Get Started</a>
                @else
                    <a href="/login" class="mt-6 inline-block rounded-lg bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Login to Start</a>
                @endauth
            </div>
        @empty
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-slate-300 lg:col-span-3">
                No active plans are available right now.
            </div>
        @endforelse
    </div>

    <p class="mt-8 text-sm text-slate-400">
        Need help choosing? Email <a href="mailto:safecareorganisation@gmail.com" class="text-cyan-200 hover:text-cyan-100">safecareorganisation@gmail.com</a>.
    </p>
</section>
@endsection
