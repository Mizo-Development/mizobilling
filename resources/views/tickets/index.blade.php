<x-app-layout pageTitle="Support Tickets">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold">Support Tickets</h2>
            <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">{{ $tickets->count() }} ticket{{ $tickets->count() !== 1 ? 's' : '' }}</p>
        </div>
        <a href="{{ route('tickets.create') }}" class="px-4 py-2 rounded text-sm font-semibold bg-cyan-600 text-white hover:bg-cyan-500 transition">+ New Ticket</a>
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('tickets.index') }}" class="px-4 py-2 text-sm font-semibold rounded {{ !$status ? 'bg-cyan-600 text-white' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
            All ({{ $counts->sum() }})
        </a>
        @foreach(['open','answered','customer-reply','closed'] as $s)
            <a href="{{ route('tickets.index', ['status' => $s]) }}" class="px-4 py-2 text-sm font-semibold rounded {{ $status === $s ? 'bg-cyan-600 text-white' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
                {{ ucfirst(str_replace('-', ' ', $s)) }} ({{ $counts->get($s, 0) }})
            </a>
        @endforeach
    </div>

    <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-950">
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">#</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Subject</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Department</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Priority</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Last Reply</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr class="border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150">
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-300">{{ $ticket->id }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-sm font-medium text-cyan-600 dark:text-cyan-400 hover:underline">{{ $ticket->subject }}</a>
                            @if($ticket->latestMessage)
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5 truncate max-w-xs">{{ Str::limit($ticket->latestMessage->message, 60) }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-300">{{ ucfirst($ticket->department) }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-semibold
                                {{ $ticket->priority === 'high' ? 'text-red-500' : '' }}
                                {{ $ticket->priority === 'medium' ? 'text-yellow-500' : '' }}
                                {{ $ticket->priority === 'low' ? 'text-green-500' : '' }}">
                                {{ ucfirst($ticket->priority) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-semibold
                                {{ $ticket->status === 'open' ? 'text-yellow-500' : '' }}
                                {{ $ticket->status === 'answered' ? 'text-green-500' : '' }}
                                {{ $ticket->status === 'customer-reply' ? 'text-blue-500' : '' }}
                                {{ $ticket->status === 'closed' ? 'text-gray-400' : '' }}">
                                {{ ucfirst(str_replace('-', ' ', $ticket->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-300">{{ $ticket->updated_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('tickets.show', $ticket) }}" class="text-sm text-cyan-600 dark:text-cyan-400 hover:underline">View →</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-gray-400">No tickets found. <a href="{{ route('tickets.create') }}" class="text-cyan-600 dark:text-cyan-400 hover:underline">Create one?</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
