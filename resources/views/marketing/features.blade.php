@extends('layouts.marketing')

@section('title', 'Features | GlyGold')
@section('description', 'Explore GlyGold capabilities: store setup, themes, payments, tracking, admin tools, analytics, API, and optional AI website assistant.')

@section('content')
<section>
    <h1 class="text-4xl font-bold text-white">Features</h1>
    <p class="mt-4 max-w-3xl text-slate-300">GlyGold combines an e-commerce engine with hands-on delivery so your team can launch fast and scale cleanly.</p>

    <div class="mt-10 grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">Store Setup</h2>
            <p class="mt-2 text-slate-300">End-to-end setup for storefront, catalog, product pages, and launch-ready structure.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">Themes & Branding</h2>
            <p class="mt-2 text-slate-300">Choose Light, Dark, Beige, or Slate, then align typography, colors, and UI tone to your brand.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">Payments & Order Tracking</h2>
            <p class="mt-2 text-slate-300">Integrated payment flow with invoices, receipt/proof upload, payment moderation, and status updates.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">Admin Dashboard</h2>
            <p class="mt-2 text-slate-300">Manage plans, leads, customers, orders, invoices, and payment approvals from one control panel.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">Analytics</h2>
            <p class="mt-2 text-slate-300">Performance-oriented reporting modules for operational and growth visibility.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">API & Integrations</h2>
            <p class="mt-2 text-slate-300">API-ready architecture for connecting payment providers, services, and business workflows.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">Optional AI Website Assistant</h2>
            <p class="mt-2 text-slate-300">Deploy an AI assistant on the GlyGold website for product guidance, FAQs, and conversion support.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold text-white">Support & Maintenance</h2>
            <p class="mt-2 text-slate-300">Structured support during build and post-launch maintenance options based on your plan.</p>
        </div>
    </div>
</section>
@endsection
