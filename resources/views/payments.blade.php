<x-app-layout pageTitle="Payments">
    <div class="mb-5">
        <h2 class="text-xl font-semibold">Payments</h2>
        <p class="text-[13px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $payments->count() }} total</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700/50">
                    <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Invoice</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Method</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Reference</th>
                    <th class="text-right px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse($payments as $pay)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                        <td class="px-4 py-3 text-[13px] text-gray-500 dark:text-gray-400">{{ $pay->payment_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3"><a href="{{ route('invoices.show', $pay->invoice) }}" class="text-[13px] text-blue-600 dark:text-blue-400 font-medium">{{ $pay->invoice->invoice_number }}</a></td>
                        <td class="px-4 py-3 text-[13px] text-gray-500 dark:text-gray-400">{{ ucfirst(str_replace('_', ' ', $pay->method)) }}</td>
                        <td class="px-4 py-3 text-[13px] text-gray-400 dark:text-gray-500">{{ $pay->reference ?? '-' }}</td>
                        <td class="px-4 py-3 text-right text-[13px] font-medium">${{ number_format($pay->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-[13px] text-gray-400 dark:text-gray-500">No payments recorded</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
