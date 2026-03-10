<x-admin-layout :pageTitle="$pageTitle">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-clipboard-list mr-1"></i> Audit Log</h3>
        </div>
        <div class="card-body">
            {{-- Filters --}}
            <form method="GET" action="{{ route('admin.audit-log.index') }}" class="mb-4">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="text-sm">Action</label>
                            <select name="action" class="form-control form-control-sm">
                                <option value="">All Actions</option>
                                @foreach($actions as $action)
                                    <option value="{{ $action }}" {{ $filters['action'] === $action ? 'selected' : '' }}>{{ $action }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="text-sm">From</label>
                            <input type="date" name="from" class="form-control form-control-sm" value="{{ $filters['from'] }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="text-sm">To</label>
                            <input type="date" name="to" class="form-control form-control-sm" value="{{ $filters['to'] }}">
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-group">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter mr-1"></i> Filter</button>
                            <a href="{{ route('admin.audit-log.index') }}" class="btn btn-sm btn-secondary ml-1">Reset</a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-striped table-sm">
                    <thead>
                        <tr>
                            <th style="width: 160px;">Timestamp</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Target</th>
                            <th>Details</th>
                            <th style="width: 120px;">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="text-sm text-muted">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                <td>
                                    @if($log->user)
                                        <span class="text-sm">{{ $log->user->name }}</span>
                                    @else
                                        <span class="text-muted text-sm">System</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ match(explode('.', $log->action)[1] ?? '') {
                                        'create', 'store' => 'success',
                                        'delete', 'destroy' => 'danger',
                                        'update' => 'info',
                                        'suspend', 'close', 'cancel', 'fraud' => 'warning',
                                        default => 'secondary',
                                    } }}">{{ $log->action }}</span>
                                </td>
                                <td class="text-sm">
                                    @if($log->target_type)
                                        {{ class_basename($log->target_type) }} #{{ $log->target_id }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-sm">
                                    @if($log->properties)
                                        <button type="button" class="btn btn-xs btn-outline-secondary" data-toggle="collapse" data-target="#details-{{ $log->id }}">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <div class="collapse mt-1" id="details-{{ $log->id }}">
                                            <pre class="mb-0 p-2 bg-light rounded text-xs" style="max-height: 150px; overflow: auto; font-size: 11px;">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-sm text-muted">{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No audit log entries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
