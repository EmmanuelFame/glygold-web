<!DOCTYPE html>
<html lang="en" data-gg-theme="midnight" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', 'GlyGold website')">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/glygold_favicon_64.png') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/glygold_favicon_256.png') }}">
    <link rel="apple-touch-icon" sizes="256x256" href="{{ asset('images/glygold_favicon_256.png') }}">
    <meta property="og:image" content="{{ asset('images/glygold_master.png') }}">
    @vite(["resources/css/app.css","resources/js/app.js","resources/js/gg-theme.js"])
</head>
<body class="min-h-screen bg-gg-bg text-gg-text antialiased">

@include("components.gg.background")

<div class="gg-container py-4 sm:py-6">

    <nav class="gg-navbar gap-3 px-4 py-3 sm:px-6 sm:py-4">
        <div class="flex items-center gap-3 sm:gap-6">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/glygold_logo.svg') }}" alt="GlyGold" class="h-8 w-auto sm:h-9">
            </a>
            <a href="/features" class="gg-link hidden md:block">Features</a>
            <a href="/pricing" class="gg-link hidden md:block">Pricing</a>
            <a href="/demo" class="gg-link hidden md:block">Demo</a>
            <a href="/faq" class="gg-link hidden md:block">FAQ</a>
        </div>

        <div class="hidden items-center gap-3 md:flex">
            <button data-gg-toggle="midnight" class="gg-btn-ghost text-xs">Midnight</button>
            <button data-gg-toggle="obsidian" class="gg-btn-ghost text-xs">Obsidian</button>
            <button data-gg-toggle="beige" class="gg-btn-ghost text-xs">Beige</button>

            @auth
                <a href="/dashboard" class="gg-btn">Dashboard</a>
            @else
                <a href="/login" class="gg-btn-ghost">Login</a>
                <a href="/register" class="gg-btn-primary">Register</a>
            @endauth
        </div>

        <button type="button" data-nav-toggle="marketing-mobile-nav" data-close-outside="true" aria-expanded="false" class="gg-btn-ghost px-3 py-2 md:hidden" aria-label="Open menu">
            Menu
        </button>
    </nav>

    <div id="marketing-mobile-nav" class="hidden md:hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm">
        <div class="mx-4 mt-4 rounded-2xl border border-white/10 bg-slate-950 p-4 shadow-2xl">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-white">Navigation</span>
                <button type="button" data-nav-close class="gg-btn-ghost px-3 py-1.5 text-xs">Close</button>
            </div>

            <div class="space-y-2 text-sm">
                <a data-nav-close href="/" class="gg-btn-ghost w-full justify-start">Home</a>
                <a data-nav-close href="/features" class="gg-btn-ghost w-full justify-start">Features</a>
                <a data-nav-close href="/pricing" class="gg-btn-ghost w-full justify-start">Pricing</a>
                <a data-nav-close href="/demo" class="gg-btn-ghost w-full justify-start">Demo</a>
                <a data-nav-close href="/faq" class="gg-btn-ghost w-full justify-start">FAQ</a>
                <a data-nav-close href="/contact" class="gg-btn-ghost w-full justify-start">Contact</a>
            </div>

            <div class="my-4 border-t border-white/10"></div>

            <div class="grid grid-cols-3 gap-2">
                <button data-gg-toggle="midnight" class="gg-btn-ghost text-xs">Midnight</button>
                <button data-gg-toggle="obsidian" class="gg-btn-ghost text-xs">Obsidian</button>
                <button data-gg-toggle="beige" class="gg-btn-ghost text-xs">Beige</button>
            </div>

            <div class="mt-4 space-y-2">
                @auth
                    <a data-nav-close href="/dashboard" class="gg-btn w-full">Dashboard</a>
                @else
                    <a data-nav-close href="/login" class="gg-btn-ghost w-full">Login</a>
                    <a data-nav-close href="/register" class="gg-btn-primary w-full">Register</a>
                @endauth
            </div>
        </div>
    </div>

    <main class="mt-8 sm:mt-12">
        @yield('content')
    </main>

    <footer class="gg-footer mt-14 px-4 py-8 sm:mt-20 sm:px-6 sm:py-10">
        <div class="grid gap-8 sm:gap-10 md:grid-cols-3">
            <div>
                <div class="mb-3 flex items-center gap-2">
                    <img src="{{ asset('images/glygold_favicon_64.png') }}" alt="GlyGold" class="h-7 w-7 rounded-lg object-cover" style="height:28px;width:28px;">
                    <span class="font-semibold text-white">GlyGold</span>
                </div>
                <p class="max-w-md">Laravel-first modular e-commerce scaffolding engine built for ambitious founders.</p>
            </div>

            <div>
                <div class="mb-3 font-semibold text-white">Product</div>
                <ul class="space-y-2">
                    <li><a href="/features" class="gg-link">Features</a></li>
                    <li><a href="/pricing" class="gg-link">Pricing</a></li>
                    <li><a href="/demo" class="gg-link">Demo</a></li>
                </ul>
            </div>

            <div>
                <div class="mb-3 font-semibold text-white">Company</div>
                <ul class="space-y-2">
                    <li><a href="/contact" class="gg-link">Contact</a></li>
                    <li><a href="/terms" class="gg-link">Terms</a></li>
                    <li><a href="/privacy" class="gg-link">Privacy</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-8 border-t border-white/10 pt-4 text-center text-xs text-slate-500 sm:mt-10 sm:pt-6 sm:text-left">
            © {{ date('Y') }} GlyGold. All rights reserved.
        </div>
    </footer>

</div>
<x-ai-widget />
</body>
</html>
