<x-app-layout pageTitle="Invoice {{ $invoice->invoice_number }}">
    <div class="mb-6">
        <a href="{{ route('invoices.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">← Back to Invoices</a>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-8 max-w-3xl">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h2 class="text-2xl font-bold">{{ $invoice->invoice_number }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Issued {{ $invoice->issue_date->format('M d, Y') }}</p>
            </div>
            <span class="px-3 py-1 text-sm rounded-full font-medium
                {{ $invoice->status === 'paid' ? 'bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400' : '' }}
                {{ $invoice->status === 'sent' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400' : '' }}
                {{ $invoice->status === 'overdue' ? 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400' : '' }}
                {{ in_array($invoice->status, ['draft','cancelled']) ? 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400' : '' }}">
                {{ ucfirst($invoice->status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8 text-sm">
            <div>
                <div class="text-gray-500 dark:text-gray-400 mb-1">Bill To</div>
                <div class="font-medium">{{ $invoice->user->name }}</div>
                <div class="text-gray-600 dark:text-gray-400">{{ $invoice->user->email }}</div>
            </div>
            <div class="text-right">
                <div class="text-gray-500 dark:text-gray-400 mb-1">Due Date</div>
                <div class="font-medium">{{ $invoice->due_date->format('M d, Y') }}</div>
            </div>
        </div>

        <table class="w-full mb-6">
            <thead>
                <tr class="border-b border-gray-200 dark:border-gray-800">
                    <th class="text-left py-2 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Description</th>
                    <th class="text-right py-2 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Qty</th>
                    <th class="text-right py-2 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Price</th>
                    <th class="text-right py-2 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                @foreach($invoice->items as $item)
                    <tr>
                        <td class="py-3 text-sm">{{ $item->description }}</td>
                        <td class="py-3 text-sm text-right text-gray-600 dark:text-gray-400">{{ (int)$item->quantity }}</td>
                        <td class="py-3 text-sm text-right text-gray-600 dark:text-gray-400">${{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-3 text-sm text-right font-medium">${{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t border-gray-200 dark:border-gray-800 pt-4 space-y-2 text-sm max-w-xs ml-auto">
            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Subtotal</span><span>${{ number_format($invoice->subtotal, 2) }}</span></div>
            @if($invoice->tax_amount > 0)
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Tax ({{ $invoice->tax_rate }}%)</span><span>${{ number_format($invoice->tax_amount, 2) }}</span></div>
            @endif
            <div class="flex justify-between font-bold text-base border-t border-gray-200 dark:border-gray-800 pt-2"><span>Total</span><span>${{ number_format($invoice->total, 2) }}</span></div>
            @if($invoice->amount_paid > 0)
                <div class="flex justify-between text-green-600 dark:text-green-400"><span>Paid</span><span>-${{ number_format($invoice->amount_paid, 2) }}</span></div>
                <div class="flex justify-between font-bold"><span>Balance Due</span><span>${{ number_format($invoice->total - $invoice->amount_paid, 2) }}</span></div>
            @endif
        </div>

        @if($invoice->payments->isNotEmpty())
            <div class="mt-8 border-t border-gray-200 dark:border-gray-800 pt-6">
                <h3 class="font-semibold mb-3">Payment History</h3>
                <div class="space-y-2">
                    @foreach($invoice->payments as $pay)
                        <div class="flex items-center justify-between text-sm bg-gray-50 dark:bg-gray-800 rounded-lg px-4 py-2">
                            <div>
                                <span class="font-medium">${{ number_format($pay->amount, 2) }}</span>
                                <span class="text-gray-500 dark:text-gray-400 ml-2">{{ ucfirst(str_replace('_', ' ', $pay->method)) }}</span>
                                @if($pay->reference)<span class="text-gray-400 dark:text-gray-500 ml-2">#{{ $pay->reference }}</span>@endif
                            </div>
                            <span class="text-gray-500 dark:text-gray-400">{{ $pay->payment_date->format('M d, Y') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
