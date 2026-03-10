<x-app-layout pageTitle="Ticket #{{ $ticket->id }}">
    <div class="mb-4">
        <a href="{{ route('tickets.index') }}" class="text-sm text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">← Back to Tickets</a>
    </div>

    <div class="max-w-3xl">
        {{-- Ticket Header --}}
        <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden mb-6">
            <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $ticket->subject }}</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        Opened {{ $ticket->created_at->format('M d, Y \a\t g:i A') }}
                        · {{ ucfirst($ticket->department) }}
                        @if($ticket->service)
                            · {{ $ticket->service->product->name ?? 'Service #'.$ticket->service->id }}
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs font-semibold
                        {{ $ticket->priority === 'high' ? 'text-red-500' : '' }}
                        {{ $ticket->priority === 'medium' ? 'text-yellow-500' : '' }}
                        {{ $ticket->priority === 'low' ? 'text-green-500' : '' }}">
                        {{ ucfirst($ticket->priority) }}
                    </span>
                    <span class="px-2 py-0.5 rounded text-xs font-semibold
                        {{ $ticket->status === 'open' ? 'bg-yellow-500/20 text-yellow-500' : '' }}
                        {{ $ticket->status === 'answered' ? 'bg-green-500/20 text-green-500' : '' }}
                        {{ $ticket->status === 'customer-reply' ? 'bg-blue-500/20 text-blue-500' : '' }}
                        {{ $ticket->status === 'closed' ? 'bg-gray-500/20 text-gray-400' : '' }}">
                        {{ ucfirst(str_replace('-', ' ', $ticket->status)) }}
                    </span>
                </div>
            </div>

            @if($ticket->status !== 'closed')
                <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-600 flex justify-end">
                    <form method="POST" action="{{ route('tickets.close', $ticket) }}">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="text-xs text-gray-400 hover:text-red-500 transition" onclick="return confirm('Close this ticket?')">Close Ticket</button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Messages Thread --}}
        <div class="space-y-4 mb-6">
            @foreach($ticket->messages as $msg)
                <div class="flex {{ $msg->is_staff ? 'justify-start' : 'justify-end' }}">
                    <div class="max-w-[85%] {{ $msg->is_staff ? 'bg-blue-600/15 border-blue-500/30' : 'bg-white dark:bg-gray-700 border-gray-200 dark:border-gray-600' }} border rounded shadow-sm overflow-hidden">
                        <div class="px-4 py-2 {{ $msg->is_staff ? 'bg-blue-600/10' : 'bg-gray-50 dark:bg-gray-800' }} border-b {{ $msg->is_staff ? 'border-blue-500/20' : 'border-gray-200 dark:border-gray-600' }} flex items-center justify-between gap-4">
                            <span class="text-xs font-semibold {{ $msg->is_staff ? 'text-blue-400' : 'text-gray-600 dark:text-gray-300' }}">
                                {{ $msg->user->name }}
                                @if($msg->is_staff)
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-blue-500/20 text-blue-400 text-[10px] uppercase font-bold">Staff</span>
                                @endif
                            </span>
                            <span class="text-[11px] text-gray-400">{{ $msg->created_at->format('M d, Y g:i A') }}</span>
                        </div>
                        <div class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200 whitespace-pre-wrap">{{ $msg->message }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Reply Form --}}
        @if($ticket->status !== 'closed')
            <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
                <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">Reply</h3>
                </div>
                <form method="POST" action="{{ route('tickets.reply', $ticket) }}" class="p-4">
                    @csrf
                    <textarea name="message" rows="4" required
                        class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm px-3 py-2 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent"
                        placeholder="Type your reply..."></textarea>
                    <div class="flex justify-end mt-3">
                        <button type="submit" class="px-6 py-2 rounded text-sm font-semibold bg-cyan-600 text-white hover:bg-cyan-500 transition">Send Reply</button>
                    </div>
                </form>
            </div>
        @else
            <div class="text-center py-6 text-sm text-gray-400">This ticket is closed.</div>
        @endif
    </div>
</x-app-layout>
