<x-admin-layout pageTitle="Services">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Services ({{ $services->count() }})</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Customer</th><th>Product</th><th>IP</th><th>Status</th><th>Amount</th><th>Next Due</th><th></th></tr></thead>
                <tbody>
                    @foreach($services as $svc)
                        <tr>
                            <td>{{ $svc->user->name }}</td>
                            <td>{{ $svc->product->name }}</td>
                            <td>{{ $svc->ip_address ?? '-' }}</td>
                            <td><span class="badge badge-{{ $svc->status === 'active' ? 'success' : ($svc->status === 'suspended' ? 'danger' : ($svc->status === 'pending' ? 'warning' : 'secondary')) }}">{{ ucfirst($svc->status) }}</span></td>
                            <td>${{ number_format($svc->amount, 2) }}</td>
                            <td>{{ $svc->next_due_date?->format('M d, Y') ?? '-' }}</td>
                            <td><a href="{{ route('admin.services.show', $svc) }}" class="btn btn-sm btn-outline-info">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
