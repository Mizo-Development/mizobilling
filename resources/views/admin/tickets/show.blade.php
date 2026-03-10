<x-admin-layout pageTitle="Ticket #{{ $ticket->id }}">
    <a href="{{ route('admin.tickets.index') }}" class="btn btn-sm btn-outline-secondary mb-3"><i class="fas fa-arrow-left mr-1"></i> Back to Tickets</a>

    {{-- Ticket Info Card --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">{{ $ticket->subject }}</h3>
            <div>
                <span class="badge badge-{{ $ticket->priority === 'high' ? 'danger' : ($ticket->priority === 'medium' ? 'warning' : 'success') }} mr-1">
                    {{ ucfirst($ticket->priority) }} Priority
                </span>
                <span class="badge badge-{{ $ticket->status === 'open' ? 'warning' : ($ticket->status === 'answered' ? 'success' : ($ticket->status === 'customer-reply' ? 'primary' : 'secondary')) }}">
                    {{ ucfirst(str_replace('-', ' ', $ticket->status)) }}
                </span>
            </div>
        </div>
        <div class="card-body py-2">
            <div class="row text-sm">
                <div class="col-md-3"><strong>Customer:</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})</div>
                <div class="col-md-3"><strong>Department:</strong> {{ ucfirst($ticket->department) }}</div>
                <div class="col-md-3"><strong>Service:</strong> {{ $ticket->service ? ($ticket->service->product->name ?? 'Service #'.$ticket->service->id) : 'None' }}</div>
                <div class="col-md-3"><strong>Opened:</strong> {{ $ticket->created_at->format('M d, Y g:i A') }}</div>
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            @if($ticket->status !== 'closed')
                <form method="POST" action="{{ route('admin.tickets.close', $ticket) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Close this ticket?')"><i class="fas fa-times mr-1"></i> Close</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.tickets.reopen', $ticket) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-sm btn-outline-success"><i class="fas fa-redo mr-1"></i> Reopen</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Messages Thread --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Messages ({{ $ticket->messages->count() }})</h3>
        </div>
        <div class="card-body">
            @foreach($ticket->messages as $msg)
                <div class="direct-chat-msg {{ $msg->is_staff ? '' : 'right' }} mb-4">
                    <div class="callout {{ $msg->is_staff ? 'callout-info' : 'callout-default' }} py-2 px-3 mb-0" style="border-radius: 4px;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="{{ $msg->is_staff ? 'text-info' : '' }}">
                                {{ $msg->user->name }}
                                @if($msg->is_staff)
                                    <span class="badge badge-info ml-1">Staff</span>
                                @endif
                            </strong>
                            <small class="text-muted">{{ $msg->created_at->format('M d, Y g:i A') }}</small>
                        </div>
                        <div style="white-space: pre-wrap;">{{ $msg->message }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Staff Reply Form --}}
    @if($ticket->status !== 'closed')
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Staff Reply</h3>
            </div>
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <textarea name="message" class="form-control" rows="5" required placeholder="Type your reply..."></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-info"><i class="fas fa-reply mr-1"></i> Send Reply</button>
                </div>
            </form>
        </div>
    @endif
</x-admin-layout>
