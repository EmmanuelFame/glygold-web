<!DOCTYPE html>
<html lang="en" data-gg-theme="midnight">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - GlyGold</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/glygold_favicon_64.png') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/glygold_favicon_256.png') }}">
    <link rel="apple-touch-icon" sizes="256x256" href="{{ asset('images/glygold_favicon_256.png') }}">
    @vite(["resources/css/app.css","resources/js/app.js","resources/js/gg-theme.js"])
</head>
<body class="bg-gg-bg text-gg-text antialiased">

@include("components.gg.background")

<div class="min-h-screen">
    <header class="gg-container py-4 md:hidden">
        <div class="gg-panel flex items-center justify-between px-4 py-3">
            <a href="/admin" class="inline-flex items-center">
                <img src="{{ asset('images/glygold_logo.svg') }}" alt="GlyGold" class="h-8 w-auto">
            </a>
            <button type="button" data-nav-toggle="admin-mobile-nav" data-close-outside="true" aria-expanded="false" class="gg-btn-ghost px-3 py-2 text-xs">Menu</button>
        </div>
    </header>

    <div id="admin-mobile-nav" class="fixed inset-0 z-50 hidden bg-slate-950/70 backdrop-blur-sm md:hidden">
        <aside class="m-4 rounded-2xl border border-white/10 bg-slate-950 p-4">
            <div class="mb-3 flex items-center justify-between">
                <span class="text-sm font-semibold text-white">Admin Menu</span>
                <button type="button" data-nav-close class="gg-btn-ghost px-3 py-1.5 text-xs">Close</button>
            </div>
            <nav class="space-y-2 text-sm">
                <a data-nav-close href="/admin" class="gg-btn-ghost w-full justify-start">Dashboard</a>
                <a data-nav-close href="/admin/leads" class="gg-btn-ghost w-full justify-start">Leads</a>
                <a data-nav-close href="/admin/customers" class="gg-btn-ghost w-full justify-start">Customers</a>
                <a data-nav-close href="/admin/plans" class="gg-btn-ghost w-full justify-start">Plans</a>
                <a data-nav-close href="/admin/orders" class="gg-btn-ghost w-full justify-start">Orders</a>
                <a data-nav-close href="/admin/invoices" class="gg-btn-ghost w-full justify-start">Invoices</a>
                <a data-nav-close href="/admin/payments" class="gg-btn-ghost w-full justify-start">Payments</a>
                <a data-nav-close href="/admin/subscriptions" class="gg-btn-ghost w-full justify-start">Subscriptions</a>
                <a data-nav-close href="/admin/settings/payments" class="gg-btn-ghost w-full justify-start">Payment Settings</a>
            </nav>
            <div class="my-3 border-t border-white/10"></div>
            <a data-nav-close href="/" class="gg-btn-ghost w-full justify-start">Home</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="gg-btn-danger w-full justify-start">Logout</button>
            </form>
        </aside>
    </div>

    <div class="flex min-h-[calc(100vh-72px)] md:min-h-screen">

        <aside class="m-6 hidden w-64 flex-col space-y-6 gg-panel p-6 md:flex">
            <a href="/admin" class="inline-flex items-center">
                <img src="{{ asset('images/glygold_logo.svg') }}" alt="GlyGold" class="h-9 w-auto">
            </a>

            <nav class="space-y-2 text-sm">
                <a href="/admin" class="gg-btn-ghost w-full justify-start">Dashboard</a>
                <a href="/admin/leads" class="gg-btn-ghost w-full justify-start">Leads</a>
                <a href="/admin/customers" class="gg-btn-ghost w-full justify-start">Customers</a>
                <a href="/admin/plans" class="gg-btn-ghost w-full justify-start">Plans</a>
                <a href="/admin/orders" class="gg-btn-ghost w-full justify-start">Orders</a>
                <a href="/admin/invoices" class="gg-btn-ghost w-full justify-start">Invoices</a>
                <a href="/admin/payments" class="gg-btn-ghost w-full justify-start">Payments</a>
                <a href="/admin/subscriptions" class="gg-btn-ghost w-full justify-start">Subscriptions</a>
                <a href="/admin/settings/payments" class="gg-btn-ghost w-full justify-start">Payment Settings</a>
            </nav>

            <div class="mt-auto space-y-2 text-xs text-slate-500">
                <a href="/" class="gg-btn-ghost w-full justify-start">Home</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="gg-btn-danger w-full justify-start">Logout</button>
                </form>
                <div class="pt-2">Admin Panel</div>
            </div>
        </aside>

        <main class="flex-1 px-4 pb-6 pt-2 sm:px-6 sm:pb-8 md:p-8">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>
