<x-admin-layout pageTitle="Coupons">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Coupons</h3>
            <div class="card-tools"><a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> New Coupon</a></div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Usage</th>
                        <th>Products</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>
                            <td><code>{{ $coupon->code }}</code></td>
                            <td>{{ ucfirst($coupon->type) }}</td>
                            <td>
                                @if($coupon->type === 'percentage')
                                    {{ $coupon->value }}%
                                @else
                                    ${{ number_format($coupon->value, 2) }}
                                @endif
                            </td>
                            <td>{{ $coupon->uses }} / {{ $coupon->max_uses ?? '∞' }}</td>
                            <td>
                                @if($coupon->product_ids)
                                    <span class="badge badge-info">{{ count($coupon->product_ids) }} product(s)</span>
                                @else
                                    <span class="text-muted">All</span>
                                @endif
                            </td>
                            <td>{{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : '—' }}</td>
                            <td>
                                @if($coupon->is_active && (!$coupon->expires_at || $coupon->expires_at->isFuture()))
                                    <span class="badge badge-success">Active</span>
                                @elseif($coupon->expires_at && $coupon->expires_at->isPast())
                                    <span class="badge badge-secondary">Expired</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                                @if($coupon->recurring)
                                    <span class="badge badge-info">Recurring</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" class="d-inline" onsubmit="return confirm('Delete this coupon?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No coupons yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
