@extends('layouts.marketing')

@section('title', 'GlyGold | E-commerce Engine & Store Building Service')
@section('description', 'Launch premium online stores quickly with GlyGold: fast delivery, modular packs, polished themes, and tracked order/payment workflows.')

@section('content')
<section class="grid gap-10 lg:grid-cols-2 lg:items-center">
    <div>
        <p class="mb-4 inline-flex rounded-full border border-cyan-400/40 bg-cyan-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-cyan-200">Store Engine + Delivery Service</p>
        <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl">Build and launch your store fast with GlyGold.</h1>
        <p class="mt-6 max-w-xl text-lg text-slate-300">GlyGold is an e-commerce engine and store-building service focused on speed, aesthetics, and ease of use. We deliver setup, branding, premium themes, and modular packs that grow with your business.</p>
        <div class="mt-8 flex flex-wrap gap-4">
            <a href="/pricing" class="rounded-lg bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-400">View Pricing</a>
            <a href="/demo" class="rounded-lg border border-white/20 px-5 py-3 text-sm font-semibold text-white hover:border-white/40">Live Demo</a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <p class="text-3xl font-bold text-white">Fast Delivery</p>
            <p class="mt-2 text-sm text-slate-300">Store setup, branding, and selected packs delivered in a clear timeline.</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <p class="text-3xl font-bold text-white">Premium Themes</p>
            <p class="mt-2 text-sm text-slate-300">Light, Dark, Beige, and Slate styles with brand customization.</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 sm:col-span-2">
            <p class="text-3xl font-bold text-white">Modular Packs + Portal</p>
            <p class="mt-2 text-sm text-slate-300">Core, Auth, Social Auth, Admin, Analytics, API, and optional AI website assistant with order/invoice/proof/status tracking.</p>
        </div>
    </div>
</section>
@endsection
