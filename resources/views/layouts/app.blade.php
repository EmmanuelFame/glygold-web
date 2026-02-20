<!DOCTYPE html>
<html lang="en" data-gg-theme="midnight">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/glygold_favicon_64.png') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/glygold_favicon_256.png') }}">
    <link rel="apple-touch-icon" sizes="256x256" href="{{ asset('images/glygold_favicon_256.png') }}">
    @vite(["resources/css/app.css","resources/js/app.js","resources/js/gg-theme.js","resources/js/gg-toast.js"])
</head>
<body class="bg-gg-bg text-gg-text">

@include("components.gg.background")

<div class="min-h-screen">
    <header class="gg-container py-4 md:hidden">
        <div class="gg-panel flex items-center justify-between px-4 py-3">
            <a href="/dashboard" class="inline-flex items-center">
                <img src="{{ asset('images/glygold_logo.svg') }}" alt="GlyGold" class="h-8 w-auto">
            </a>
            <button type="button" data-nav-toggle="portal-mobile-nav" data-close-outside="true" aria-expanded="false" class="gg-btn-ghost px-3 py-2 text-xs">Menu</button>
        </div>
    </header>

    <div id="portal-mobile-nav" class="fixed inset-0 z-50 hidden bg-slate-950/70 backdrop-blur-sm md:hidden">
        <aside class="m-4 rounded-2xl border border-white/10 bg-slate-950 p-4">
            <div class="mb-3 flex items-center justify-between">
                <span class="text-sm font-semibold text-white">Portal Menu</span>
                <button type="button" data-nav-close class="gg-btn-ghost px-3 py-1.5 text-xs">Close</button>
            </div>

            <nav class="space-y-2 text-sm">
                <a data-nav-close href="/dashboard" class="gg-btn-ghost w-full justify-start">Dashboard</a>
                <a data-nav-close href="/dashboard/orders" class="gg-btn-ghost w-full justify-start">Orders</a>
                <a data-nav-close href="/dashboard/invoices" class="gg-btn-ghost w-full justify-start">Invoices</a>
                @if(auth()->user()?->is_admin)
                    <a data-nav-close href="/admin" class="gg-btn-ghost w-full justify-start">Admin</a>
                @endif
            </nav>

            <div class="my-3 border-t border-white/10"></div>
            <div class="text-xs text-slate-400">{{ auth()->user()->email }}</div>
        </aside>
    </div>

    <div class="flex min-h-[calc(100vh-72px)] md:min-h-screen">
        <aside class="m-6 hidden w-60 flex-col space-y-6 gg-panel p-6 md:flex">
            <a href="/dashboard" class="inline-flex items-center">
                <img src="{{ asset('images/glygold_logo.svg') }}" alt="GlyGold" class="h-9 w-auto">
            </a>

            <nav class="space-y-2 text-sm">
                <a href="/dashboard" class="gg-btn-ghost w-full justify-start">Dashboard</a>
                <a href="/dashboard/orders" class="gg-btn-ghost w-full justify-start">Orders</a>
                <a href="/dashboard/invoices" class="gg-btn-ghost w-full justify-start">Invoices</a>
                @if(auth()->user()?->is_admin)
                    <a href="/admin" class="gg-btn-ghost w-full justify-start">Admin</a>
                @endif
            </nav>

            <div class="mt-auto text-xs text-slate-500">
                {{ auth()->user()->email }}
            </div>
        </aside>

        <main class="flex-1 px-4 pb-6 pt-2 sm:px-6 sm:pb-8 md:p-10">
            {{ $slot }}
        </main>

    </div>
</div>

</body>
</html>
