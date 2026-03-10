<x-app-layout pageTitle="My Payments">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">My Payments</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $payments->count() }} payments</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Invoice</th>
                    <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Method</th>
                    <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Reference</th>
                    <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($payments as $pay)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $pay->payment_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4"><a href="{{ route('invoices.show', $pay->invoice) }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">{{ $pay->invoice->invoice_number }}</a></td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $pay->method)) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-400">{{ $pay->reference ?? '-' }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium">${{ number_format($pay->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-sm text-gray-400">No payments recorded</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
