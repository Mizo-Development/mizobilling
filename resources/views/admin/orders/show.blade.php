<x-admin-layout pageTitle="Order {{ $order->order_number }}">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Order Details</h3></div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr><th>Order #</th><td>{{ $order->order_number }}</td></tr>
                        <tr><th>Customer</th><td>{{ $order->user->name }} ({{ $order->user->email }})</td></tr>
                        <tr><th>Product</th><td>{{ $order->product->name }} — {{ $order->product->category->name }}</td></tr>
                        <tr><th>Billing Cycle</th><td>{{ ucfirst(str_replace('_', ' ', $order->billing_cycle)) }}</td></tr>
                        <tr><th>Amount</th><td>${{ number_format($order->amount, 2) }}</td></tr>
                        @if($order->setup_fee > 0)<tr><th>Setup Fee</th><td>${{ number_format($order->setup_fee, 2) }}</td></tr>@endif
                        <tr><th>Total</th><td class="font-weight-bold">${{ number_format($order->amount + $order->setup_fee, 2) }}</td></tr>
                        <tr><th>Status</th><td><span class="badge badge-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'active' ? 'success' : 'secondary') }}">{{ ucfirst($order->status) }}</span></td></tr>
                        <tr><th>Date</th><td>{{ $order->created_at->format('M d, Y H:i') }}</td></tr>
                        @if($order->notes)<tr><th>Notes</th><td>{{ $order->notes }}</td></tr>@endif
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            @if($order->status === 'pending')
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Actions</h3></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mb-2">
                            @csrf @method('PUT')
                            <input type="hidden" name="action" value="provision">
                            <button class="btn btn-success btn-block" onclick="return confirm('Accept & provision this order?')">
                                <i class="fas fa-check mr-1"></i> Accept & Provision
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mb-2">
                            @csrf @method('PUT')
                            <input type="hidden" name="action" value="cancel">
                            <button class="btn btn-secondary btn-block" onclick="return confirm('Cancel?')"><i class="fas fa-times mr-1"></i> Cancel Order</button>
                        </form>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="action" value="fraud">
                            <button class="btn btn-danger btn-block" onclick="return confirm('Mark as fraud?')"><i class="fas fa-ban mr-1"></i> Mark Fraud</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
