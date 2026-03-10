<x-app-layout pageTitle="Invoice {{ $invoice->invoice_number }}">
    <div class="mb-4">
        <a href="{{ route('invoices.index') }}" class="text-sm text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">← Back to Invoices</a>
    </div>

    <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden max-w-3xl">
        <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">{{ $invoice->invoice_number }}</h2>
                <p class="text-xs text-gray-500 dark:text-gray-300 mt-0.5">Issued {{ $invoice->issue_date->format('M d, Y') }}</p>
            </div>
            <span class="text-xs font-semibold
                {{ $invoice->status === 'paid' ? 'text-green-500' : '' }}
                {{ $invoice->status === 'sent' ? 'text-yellow-500' : '' }}
                {{ $invoice->status === 'overdue' ? 'text-red-500' : '' }}
                {{ in_array($invoice->status, ['draft','cancelled']) ? 'text-gray-400' : '' }}">
                {{ ucfirst($invoice->status) }}
            </span>
        </div>

        <div class="p-4">
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300 mb-0.5">Bill To</div>
                    <div class="font-medium">{{ $invoice->user->name }}</div>
                    <div class="text-gray-500 dark:text-gray-300">{{ $invoice->user->email }}</div>
                </div>
                <div class="text-right">
                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300 mb-0.5">Due Date</div>
                    <div class="font-medium">{{ $invoice->due_date->format('M d, Y') }}</div>
                </div>
            </div>

            <table class="w-full mb-4">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-950">
                        <th class="text-left py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Description</th>
                        <th class="text-right py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Qty</th>
                        <th class="text-right py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Price</th>
                        <th class="text-right py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                        <tr class="border-b border-gray-100 dark:border-transparent">
                            <td class="py-3 text-sm">{{ $item->description }}</td>
                            <td class="py-3 text-sm text-right text-gray-500 dark:text-gray-300">{{ (int)$item->quantity }}</td>
                            <td class="py-3 text-sm text-right text-gray-500 dark:text-gray-300">${{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-3 text-sm text-right font-medium">${{ number_format($item->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="border-t border-gray-200 dark:border-gray-950 pt-3 space-y-2 text-sm max-w-xs ml-auto">
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-300">Subtotal</span><span>${{ number_format($invoice->subtotal, 2) }}</span></div>
                @if($invoice->tax_amount > 0)
                    <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-300">Tax ({{ $invoice->tax_rate }}%)</span><span>${{ number_format($invoice->tax_amount, 2) }}</span></div>
                @endif
                <div class="flex justify-between font-semibold border-t border-gray-200 dark:border-gray-950 pt-2"><span>Total</span><span>${{ number_format($invoice->total, 2) }}</span></div>
                @if($invoice->amount_paid > 0)
                    <div class="flex justify-between text-green-500"><span>Paid</span><span>-${{ number_format($invoice->amount_paid, 2) }}</span></div>
                    <div class="flex justify-between font-semibold"><span>Balance Due</span><span>${{ number_format($invoice->total - $invoice->amount_paid, 2) }}</span></div>
                @endif
            </div>

            @if($invoice->payments->isNotEmpty())
                <div class="mt-6 border-t border-gray-200 dark:border-gray-950 pt-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200 mb-3">Payment History</h3>
                    <div class="space-y-1">
                        @foreach($invoice->payments as $pay)
                            <div class="flex items-center justify-between text-sm px-4 py-3 border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150">
                                <div>
                                    <span class="font-medium">${{ number_format($pay->amount, 2) }}</span>
                                    <span class="text-gray-500 dark:text-gray-300 ml-2">{{ ucfirst(str_replace('_', ' ', $pay->method)) }}</span>
                                    @if($pay->reference)<span class="text-gray-400 ml-2">#{{ $pay->reference }}</span>@endif
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-300">{{ $pay->payment_date->format('M d, Y') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
