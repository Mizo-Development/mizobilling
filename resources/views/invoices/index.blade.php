<x-app-layout pageTitle="My Invoices">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">My Invoices</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $invoices->count() }} invoices</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('invoices.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ !$status ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
            All ({{ $counts->sum() }})
        </a>
        @foreach(['sent','paid','overdue','draft','cancelled'] as $s)
            <a href="{{ route('invoices.index', ['status' => $s]) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $status === $s ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                {{ ucfirst($s) }} ({{ $counts->get($s, 0) }})
            </a>
        @endforeach
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-800">
                    <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Invoice</th>
                    <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Date</th>
                    <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Due</th>
                    <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                    <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Amount</th>
                    <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                @forelse($invoices as $inv)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                        <td class="px-6 py-4"><a href="{{ route('invoices.show', $inv) }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">{{ $inv->invoice_number }}</a></td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $inv->issue_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $inv->due_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                {{ $inv->status === 'paid' ? 'bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400' : '' }}
                                {{ $inv->status === 'sent' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400' : '' }}
                                {{ $inv->status === 'overdue' ? 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400' : '' }}
                                {{ $inv->status === 'cancelled' ? 'bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400' : '' }}
                                {{ $inv->status === 'draft' ? 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400' : '' }}">
                                {{ ucfirst($inv->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="text-sm font-medium">${{ number_format($inv->total, 2) }}</div>
                            @if($inv->amount_paid > 0 && $inv->amount_paid < $inv->total)
                                <div class="text-xs text-gray-400 dark:text-gray-500">Paid: ${{ number_format($inv->amount_paid, 2) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right"><a href="{{ route('invoices.show', $inv) }}" class="text-sm text-blue-600 dark:text-blue-400">View →</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400 dark:text-gray-500">No invoices found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
