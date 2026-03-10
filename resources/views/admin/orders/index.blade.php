<x-admin-layout pageTitle="Orders">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Orders ({{ $orders->count() }})</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Order</th><th>Customer</th><th>Product</th><th>Amount</th><th>Status</th><th>Date</th><th></th></tr></thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->product->name }}</td>
                            <td>${{ number_format($order->amount + $order->setup_fee, 2) }}</td>
                            <td><span class="badge badge-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'active' ? 'success' : 'secondary') }}">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-info">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
