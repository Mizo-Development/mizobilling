<x-admin-layout pageTitle="Dashboard">
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info"><div class="inner"><h3>${{ number_format($stats['revenue'], 2) }}</h3><p>Total Revenue</p></div><div class="icon"><i class="fas fa-dollar-sign"></i></div></div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning"><div class="inner"><h3>${{ number_format($stats['pending'], 2) }}</h3><p>Pending Amount</p></div><div class="icon"><i class="fas fa-clock"></i></div></div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success"><div class="inner"><h3>{{ $stats['activeServices'] }}</h3><p>Active Services</p></div><div class="icon"><i class="fas fa-server"></i></div></div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger"><div class="inner"><h3>{{ $stats['pendingOrders'] }}</h3><p>Pending Orders</p></div><div class="icon"><i class="fas fa-shopping-cart"></i></div></div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Recent Orders</h3></div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead><tr><th>Order</th><th>Customer</th><th>Product</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ $order->product->name }}</td>
                                    <td><span class="badge badge-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'active' ? 'success' : 'secondary') }}">{{ ucfirst($order->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No orders yet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Recent Payments</h3></div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead><tr><th>Invoice</th><th>Customer</th><th>Amount</th><th>Date</th></tr></thead>
                        <tbody>
                            @forelse($recentPayments as $pay)
                                <tr>
                                    <td>{{ $pay->invoice->invoice_number }}</td>
                                    <td>{{ $pay->invoice->user->name ?? '-' }}</td>
                                    <td>${{ number_format($pay->amount, 2) }}</td>
                                    <td>{{ $pay->payment_date->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No payments yet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
