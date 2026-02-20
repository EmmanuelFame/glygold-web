@extends('layouts.marketing')

@section('title', 'Contact | GlyGold')
@section('description', 'Contact GlyGold for store setup, branding, modular packs, and delivery support.')

@section('content')
<section class="grid gap-8 lg:grid-cols-2">
    <div>
        <h1 class="text-4xl font-bold text-white">Contact GlyGold</h1>
        <p class="mt-4 text-slate-300">Tell us what you want to build. We will reply with the right plan, pack scope, and estimated delivery path.</p>
        <p class="mt-6 text-slate-300">Email: <a href="mailto:safecareorganisation@gmail.com" class="text-cyan-200 hover:text-cyan-100">safecareorganisation@gmail.com</a></p>
        <p class="mt-2 text-sm text-slate-400">You can also use the form to discuss branding, themes, integrations, or support.</p>
    </div>

    <div class="space-y-4">
        @if (session('success'))
            <div class="rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('leads.store') }}" class="space-y-3 rounded-2xl border border-white/10 bg-white/5 p-6">
            @csrf

            <div class="hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input id="website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
            </div>

            <input type="text" name="name" value="{{ old('name') }}" placeholder="Name *" class="w-full rounded-lg border border-white/15 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none" required>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Work email" class="w-full rounded-lg border border-white/15 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none">
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone" class="w-full rounded-lg border border-white/15 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none">
            <input type="text" name="company" value="{{ old('company') }}" placeholder="Company" class="w-full rounded-lg border border-white/15 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none">
            <textarea rows="4" name="message" placeholder="How can we help?" class="w-full rounded-lg border border-white/15 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none">{{ old('message') }}</textarea>
            <button type="submit" class="rounded-lg bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Send Message</button>
        </form>
    </div>
</section>
@endsection
