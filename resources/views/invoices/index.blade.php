<x-app-layout pageTitle="Invoices">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Invoices</h2>
        <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">{{ $invoices->count() }} total</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('invoices.index') }}" class="px-4 py-2 text-sm font-semibold rounded {{ !$status ? 'bg-cyan-600 text-white' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
            All ({{ $counts->sum() }})
        </a>
        @foreach(['sent','paid','overdue','draft','cancelled'] as $s)
            <a href="{{ route('invoices.index', ['status' => $s]) }}" class="px-4 py-2 text-sm font-semibold rounded {{ $status === $s ? 'bg-cyan-600 text-white' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
                {{ ucfirst($s) }} ({{ $counts->get($s, 0) }})
            </a>
        @endforeach
    </div>

    <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-950">
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Invoice</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Date</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Due</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Status</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Amount</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    <tr class="border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150">
                        <td class="px-4 py-3"><a href="{{ route('invoices.show', $inv) }}" class="text-sm font-medium text-cyan-600 dark:text-cyan-400 hover:underline">{{ $inv->invoice_number }}</a></td>
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-300">{{ $inv->issue_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-300">{{ $inv->due_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-semibold
                                {{ $inv->status === 'paid' ? 'text-green-500' : '' }}
                                {{ $inv->status === 'sent' ? 'text-yellow-500' : '' }}
                                {{ $inv->status === 'overdue' ? 'text-red-500' : '' }}
                                {{ in_array($inv->status, ['cancelled','draft']) ? 'text-gray-400' : '' }}">
                                {{ ucfirst($inv->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="text-sm font-medium">${{ number_format($inv->total, 2) }}</div>
                            @if($inv->amount_paid > 0 && $inv->amount_paid < $inv->total)
                                <div class="text-xs text-gray-400">Paid: ${{ number_format($inv->amount_paid, 2) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('invoices.show', $inv) }}" class="text-sm text-cyan-600 dark:text-cyan-400 hover:underline">View →</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-gray-400">No invoices found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
