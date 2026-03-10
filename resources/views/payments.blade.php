<x-app-layout pageTitle="Payments">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Payments</h2>
        <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">{{ $payments->count() }} total</p>
    </div>

    <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-950">
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Date</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Invoice</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Method</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Reference</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $pay)
                    <tr class="border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150">
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-300">{{ $pay->payment_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3"><a href="{{ route('invoices.show', $pay->invoice) }}" class="text-sm text-cyan-600 dark:text-cyan-400 hover:underline font-medium">{{ $pay->invoice->invoice_number }}</a></td>
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-300">{{ ucfirst(str_replace('_', ' ', $pay->method)) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-400">{{ $pay->reference ?? '-' }}</td>
                        <td class="px-4 py-3 text-right text-sm font-medium">${{ number_format($pay->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-gray-400">No payments recorded</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
