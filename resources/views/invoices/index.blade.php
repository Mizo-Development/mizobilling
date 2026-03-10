<x-app-layout pageTitle="Invoices">
    <div class="mb-5">
        <h2 class="text-xl font-semibold">Invoices</h2>
        <p class="text-[13px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $invoices->count() }} total</p>
    </div>

    <div class="flex flex-wrap gap-1.5 mb-4">
        <a href="{{ route('invoices.index') }}" class="px-3 py-1.5 rounded-md text-[13px] font-medium {{ !$status ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200/60 dark:hover:bg-gray-700/50' }}">
            All ({{ $counts->sum() }})
        </a>
        @foreach(['sent','paid','overdue','draft','cancelled'] as $s)
            <a href="{{ route('invoices.index', ['status' => $s]) }}" class="px-3 py-1.5 rounded-md text-[13px] font-medium {{ $status === $s ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200/60 dark:hover:bg-gray-700/50' }}">
                {{ ucfirst($s) }} ({{ $counts->get($s, 0) }})
            </a>
        @endforeach
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700/50">
                    <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Invoice</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Due</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="text-right px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse($invoices as $inv)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                        <td class="px-4 py-3"><a href="{{ route('invoices.show', $inv) }}" class="text-[13px] font-medium text-blue-600 dark:text-blue-400">{{ $inv->invoice_number }}</a></td>
                        <td class="px-4 py-3 text-[13px] text-gray-500 dark:text-gray-400">{{ $inv->issue_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3 text-[13px] text-gray-500 dark:text-gray-400">{{ $inv->due_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="text-[12px] font-medium
                                {{ $inv->status === 'paid' ? 'text-green-600 dark:text-green-400' : '' }}
                                {{ $inv->status === 'sent' ? 'text-blue-600 dark:text-blue-400' : '' }}
                                {{ $inv->status === 'overdue' ? 'text-red-600 dark:text-red-400' : '' }}
                                {{ in_array($inv->status, ['cancelled','draft']) ? 'text-gray-500 dark:text-gray-400' : '' }}">
                                {{ ucfirst($inv->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="text-[13px] font-medium">${{ number_format($inv->total, 2) }}</div>
                            @if($inv->amount_paid > 0 && $inv->amount_paid < $inv->total)
                                <div class="text-[11px] text-gray-400 dark:text-gray-500">Paid: ${{ number_format($inv->amount_paid, 2) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('invoices.show', $inv) }}" class="text-[12px] text-gray-500 dark:text-gray-400">View →</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-[13px] text-gray-400 dark:text-gray-500">No invoices found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
