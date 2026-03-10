<x-admin-layout pageTitle="Service #{{ $service->id }}">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Service Info</h3></div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr><th>Customer</th><td>{{ $service->user->name }} ({{ $service->user->email }})</td></tr>
                        <tr><th>Product</th><td>{{ $service->product->name }} — {{ $service->product->category->name }}</td></tr>
                        <tr><th>Status</th><td><span class="badge badge-{{ $service->status === 'active' ? 'success' : ($service->status === 'suspended' ? 'danger' : 'warning') }}">{{ ucfirst($service->status) }}</span></td></tr>
                        <tr><th>Amount</th><td>${{ number_format($service->amount, 2) }}/{{ str_replace('_', ' ', $service->billing_cycle) }}</td></tr>
                        <tr><th>Next Due</th><td>{{ $service->next_due_date?->format('M d, Y') ?? '-' }}</td></tr>
                        @if($service->suspend_reason)<tr><th>Suspend Reason</th><td class="text-danger">{{ $service->suspend_reason }}</td></tr>@endif
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Server Details</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.services.update', $service) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="action" value="update_details">
                        <div class="row">
                            <div class="col-md-6"><div class="form-group"><label>Hostname</label><input type="text" name="hostname" class="form-control" value="{{ $service->hostname }}"></div></div>
                            <div class="col-md-6"><div class="form-group"><label>IP Address</label><input type="text" name="ip_address" class="form-control" value="{{ $service->ip_address }}"></div></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" value="{{ $service->username }}"></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Password</label><input type="text" name="password" class="form-control" value="{{ $service->password }}"></div></div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Save Details</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Actions</h3></div>
                <div class="card-body">
                    @if($service->status === 'pending')
                        <form method="POST" action="{{ route('admin.services.update', $service) }}" class="d-inline">@csrf @method('PUT')<input type="hidden" name="action" value="activate"><button class="btn btn-success">Activate</button></form>
                    @endif
                    @if($service->status === 'active')
                        <button class="btn btn-warning" data-toggle="modal" data-target="#suspendModal">Suspend</button>
                        <form method="POST" action="{{ route('admin.services.update', $service) }}" class="d-inline" onsubmit="return confirm('Terminate?')">@csrf @method('PUT')<input type="hidden" name="action" value="terminate"><button class="btn btn-danger">Terminate</button></form>
                    @endif
                    @if($service->status === 'suspended')
                        <form method="POST" action="{{ route('admin.services.update', $service) }}" class="d-inline">@csrf @method('PUT')<input type="hidden" name="action" value="unsuspend"><button class="btn btn-success">Unsuspend</button></form>
                        <form method="POST" action="{{ route('admin.services.update', $service) }}" class="d-inline" onsubmit="return confirm('Terminate?')">@csrf @method('PUT')<input type="hidden" name="action" value="terminate"><button class="btn btn-danger">Terminate</button></form>
                    @endif
                </div>
            </div>

            @if($ext && $service->external_id)
            @include($ext->getServerInfoView(), ['ext' => $ext, 'service' => $service, 'serverInfo' => $serverInfo])
            @endif
        </div>
    </div>

    {{-- Suspend Modal --}}
    <div class="modal fade" id="suspendModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.services.update', $service) }}" class="modal-content">
                @csrf @method('PUT')
                <input type="hidden" name="action" value="suspend">
                <div class="modal-header"><h5 class="modal-title">Suspend Service</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                <div class="modal-body">
                    <div class="form-group"><label>Reason</label><textarea name="suspend_reason" class="form-control" rows="3" required></textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-warning">Suspend</button></div>
            </form>
        </div>
    </div>
</x-admin-layout>
