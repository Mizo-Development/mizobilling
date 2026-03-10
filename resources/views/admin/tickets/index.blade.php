<x-admin-layout pageTitle="Support Tickets">
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="btn-group">
                <a href="{{ route('admin.tickets.index') }}" class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline-primary' }}">All ({{ $counts->sum() }})</a>
                @foreach(['open','answered','customer-reply','closed'] as $s)
                    <a href="{{ route('admin.tickets.index', ['status' => $s, 'priority' => $priority, 'department' => $department]) }}"
                       class="btn btn-sm {{ $status === $s ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ ucfirst(str_replace('-', ' ', $s)) }} ({{ $counts->get($s, 0) }})
                    </a>
                @endforeach
            </div>

            <div class="btn-group ml-3">
                <a href="{{ route('admin.tickets.index', ['status' => $status, 'department' => $department]) }}" class="btn btn-sm {{ !$priority ? 'btn-secondary' : 'btn-outline-secondary' }}">Any Priority</a>
                @foreach(['low','medium','high'] as $p)
                    <a href="{{ route('admin.tickets.index', ['status' => $status, 'priority' => $p, 'department' => $department]) }}"
                       class="btn btn-sm {{ $priority === $p ? 'btn-secondary' : 'btn-outline-secondary' }}">
                        {{ ucfirst($p) }}
                    </a>
                @endforeach
            </div>

            <div class="btn-group ml-3">
                <a href="{{ route('admin.tickets.index', ['status' => $status, 'priority' => $priority]) }}" class="btn btn-sm {{ !$department ? 'btn-info' : 'btn-outline-info' }}">Any Dept</a>
                @foreach(['general','billing','technical'] as $d)
                    <a href="{{ route('admin.tickets.index', ['status' => $status, 'priority' => $priority, 'department' => $d]) }}"
                       class="btn btn-sm {{ $department === $d ? 'btn-info' : 'btn-outline-info' }}">
                        {{ ucfirst($d) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tickets ({{ $tickets->count() }})</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Customer</th>
                        <th>Department</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Last Reply</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->id }}</td>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket) }}">{{ $ticket->subject }}</a>
                                @if($ticket->latestMessage)
                                    <br><small class="text-muted">{{ Str::limit($ticket->latestMessage->message, 60) }}</small>
                                @endif
                            </td>
                            <td>{{ $ticket->user->name }}</td>
                            <td>{{ ucfirst($ticket->department) }}</td>
                            <td>
                                <span class="badge badge-{{ $ticket->priority === 'high' ? 'danger' : ($ticket->priority === 'medium' ? 'warning' : 'success') }}">
                                    {{ ucfirst($ticket->priority) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $ticket->status === 'open' ? 'warning' : ($ticket->status === 'answered' ? 'success' : ($ticket->status === 'customer-reply' ? 'primary' : 'secondary')) }}">
                                    {{ ucfirst(str_replace('-', ' ', $ticket->status)) }}
                                </span>
                            </td>
                            <td>{{ $ticket->updated_at->diffForHumans() }}</td>
                            <td><a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-sm btn-outline-info">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No tickets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
