<x-app-layout>
    <div class="gg-container py-12 space-y-8">

        <div>
            <h1 class="gg-h1">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="gg-muted mt-2">Manage your store, orders, and billing from here.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="gg-card gg-hover-lift gg-animate">
                <div class="text-sm gg-muted">Active Orders</div>
                <div class="text-3xl font-bold mt-2">-</div>
            </div>

            <div class="gg-card gg-hover-lift gg-animate">
                <div class="text-sm gg-muted">Invoices</div>
                <div class="text-3xl font-bold mt-2">-</div>
            </div>

            <div class="gg-card gg-hover-lift gg-animate">
                <div class="text-sm gg-muted">Plan</div>
                <div class="text-3xl font-bold mt-2">-</div>
            </div>
        </div>

        <div class="gg-card gg-hover-lift gg-animate">
            <h2 class="gg-h2 mb-4">Quick Actions</h2>
            <div class="flex flex-wrap gap-4">
                <a href="/pricing" class="gg-btn-primary">Start New Order</a>
                <a href="/portal/orders" class="gg-btn">View Orders</a>
                <a href="/portal/invoices" class="gg-btn">View Invoices</a>
                @if(auth()->user()?->is_admin)
                    <a href="/admin" class="gg-btn">Admin Panel</a>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>
