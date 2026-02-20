@extends("admin.layout")

@section("content")
<div class="gg-container py-14 space-y-12">

    <div class="gg-animate">
        <h1 class="gg-h1">Admin Dashboard</h1>
        <p class="gg-muted mt-2">Platform overview and system activity.</p>
    </div>

    <div class="grid md:grid-cols-4 gap-6">
        @php
            $users = \App\Models\User::count();
            $orders = \App\Models\StoreOrder::count();
            $invoices = \App\Models\Invoice::count();
            $leads = \App\Models\Lead::count();
        @endphp

        @foreach([
            ["label"=>"Users","value"=>$users],
            ["label"=>"Orders","value"=>$orders],
            ["label"=>"Invoices","value"=>$invoices],
            ["label"=>"Leads","value"=>$leads],
        ] as $stat)
            <div class="gg-card gg-hover-lift gg-animate">
                <div class="gg-muted text-xs uppercase tracking-wide">
                    {{ $stat["label"] }}
                </div>
                <div class="gg-stat-number text-3xl font-bold mt-3">
                    {{ number_format($stat["value"]) }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="gg-card gg-animate">
        <h2 class="gg-h2 mb-6">Recent Orders</h2>

        <div class="gg-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Store</th>
                        <th>Status</th>
                        <th>Plan</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\StoreOrder::latest()->limit(6)->get() as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->store_name }}</td>
                            <td>
                                <span class="{{ \App\Support\GgStatus::badge($order->status) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ $order->plan?->name }}</td>
                            <td>{{ $order->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
