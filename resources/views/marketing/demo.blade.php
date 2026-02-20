@extends('layouts.marketing')

@section('title', 'Demo | GlyGold')
@section('description', 'Explore a live GlyGold demo store and review the customer flow from catalog to checkout.')

@section('content')
<section>
    <h1 class="text-4xl font-bold text-white">Live Demo</h1>
    <p class="mt-4 max-w-3xl text-slate-300">Explore our demo storefront to understand the buying journey, theme quality, and checkout behavior.</p>

    <div class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-6">
        <h2 class="text-xl font-semibold text-white">Demo Store Link</h2>
        <p class="mt-2 text-slate-300">Open the live demo here:</p>
        <a href="http://garnetcart.com" target="_blank" rel="noopener" class="mt-3 inline-block rounded-lg bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Visit http://garnetcart.com</a>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">What to Explore</h2>
            <ul class="mt-3 space-y-2 text-slate-300">
                <li>- Product catalog and collections</li>
                <li>- Product details and visual presentation</li>
                <li>- Cart behavior and checkout steps</li>
                <li>- Account/login customer flow</li>
            </ul>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">Operational Feel</h2>
            <p class="mt-2 text-slate-300">The demo reflects the same quality approach used in live projects: premium styling, conversion-focused UX, and admin-ready architecture behind the scenes.</p>
        </div>
    </div>
</section>
@endsection
