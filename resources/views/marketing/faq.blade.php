@extends('layouts.marketing')

@section('title', 'FAQ | GlyGold')
@section('description', 'Answers about GlyGold delivery, requirements, hosting, payments, and post-launch support.')

@section('content')
<section>
    <h1 class="text-4xl font-bold text-white">Frequently Asked Questions</h1>
    <div class="mt-8 space-y-4">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">How long does delivery take?</h2>
            <p class="mt-2 text-slate-300">Delivery depends on scope and plan, but we are optimized for fast setup with clear milestones from onboarding to handover.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">What do you need from me to start?</h2>
            <p class="mt-2 text-slate-300">We typically need your brand direction, product/catalog details, preferred theme, required packs, and business contact details.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">Do you help with hosting and domain setup?</h2>
            <p class="mt-2 text-slate-300">Yes. We guide hosting/domain setup and align environment requirements for reliable deployment.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">What payment methods are available?</h2>
            <p class="mt-2 text-slate-300">GlyGold supports provider-based payments plus manual proof upload workflows with status tracking and admin moderation.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">Can I track order and payment status?</h2>
            <p class="mt-2 text-slate-300">Yes. Your portal includes orders, invoices, receipt upload, and timeline/status updates across payment and delivery states.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">Do you support multi-store setups?</h2>
            <p class="mt-2 text-slate-300">Current projects focus on robust single-store delivery, with future direction toward multi-store/multi-tenant hosting capability.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">Do you offer post-launch support?</h2>
            <p class="mt-2 text-slate-300">Yes. Support and maintenance options are available after launch based on your selected plan and scope.</p>
        </div>
    </div>
</section>
@endsection
