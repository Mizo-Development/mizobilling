<x-app-layout pageTitle="Invoice {{ $invoice->invoice_number }}">
    <div class="mb-4">
        <a href="{{ route('invoices.index') }}" class="text-[13px] text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">← Back to Invoices</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-5 max-w-3xl">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-lg font-semibold">{{ $invoice->invoice_number }}</h2>
                <p class="text-[13px] text-gray-500 dark:text-gray-400 mt-0.5">Issued {{ $invoice->issue_date->format('M d, Y') }}</p>
            </div>
            <span class="text-[12px] font-medium
                {{ $invoice->status === 'paid' ? 'text-green-600 dark:text-green-400' : '' }}
                {{ $invoice->status === 'sent' ? 'text-blue-600 dark:text-blue-400' : '' }}
                {{ $invoice->status === 'overdue' ? 'text-red-600 dark:text-red-400' : '' }}
                {{ in_array($invoice->status, ['draft','cancelled']) ? 'text-gray-500 dark:text-gray-400' : '' }}">
                {{ ucfirst($invoice->status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6 text-[13px]">
            <div>
                <div class="text-[11px] text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-0.5">Bill To</div>
                <div class="font-medium">{{ $invoice->user->name }}</div>
                <div class="text-gray-500 dark:text-gray-400">{{ $invoice->user->email }}</div>
            </div>
            <div class="text-right">
                <div class="text-[11px] text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-0.5">Due Date</div>
                <div class="font-medium">{{ $invoice->due_date->format('M d, Y') }}</div>
            </div>
        </div>

        <table class="w-full mb-4">
            <thead>
                <tr class="border-b border-gray-200 dark:border-gray-700/50">
                    <th class="text-left py-2 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Description</th>
                    <th class="text-right py-2 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Qty</th>
                    <th class="text-right py-2 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Price</th>
                    <th class="text-right py-2 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @foreach($invoice->items as $item)
                    <tr>
                        <td class="py-2.5 text-[13px]">{{ $item->description }}</td>
                        <td class="py-2.5 text-[13px] text-right text-gray-500 dark:text-gray-400">{{ (int)$item->quantity }}</td>
                        <td class="py-2.5 text-[13px] text-right text-gray-500 dark:text-gray-400">${{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-2.5 text-[13px] text-right font-medium">${{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t border-gray-200 dark:border-gray-700/50 pt-3 space-y-1.5 text-[13px] max-w-xs ml-auto">
            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Subtotal</span><span>${{ number_format($invoice->subtotal, 2) }}</span></div>
            @if($invoice->tax_amount > 0)
                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Tax ({{ $invoice->tax_rate }}%)</span><span>${{ number_format($invoice->tax_amount, 2) }}</span></div>
            @endif
            <div class="flex justify-between font-semibold border-t border-gray-200 dark:border-gray-700/50 pt-2"><span>Total</span><span>${{ number_format($invoice->total, 2) }}</span></div>
            @if($invoice->amount_paid > 0)
                <div class="flex justify-between text-green-600 dark:text-green-400"><span>Paid</span><span>-${{ number_format($invoice->amount_paid, 2) }}</span></div>
                <div class="flex justify-between font-semibold"><span>Balance Due</span><span>${{ number_format($invoice->total - $invoice->amount_paid, 2) }}</span></div>
            @endif
        </div>

        @if($invoice->payments->isNotEmpty())
            <div class="mt-6 border-t border-gray-200 dark:border-gray-700/50 pt-4">
                <h3 class="text-[13px] font-medium mb-2">Payment History</h3>
                <div class="space-y-1.5">
                    @foreach($invoice->payments as $pay)
                        <div class="flex items-center justify-between text-[13px] bg-gray-50 dark:bg-gray-700/30 rounded-md px-3 py-2">
                            <div>
                                <span class="font-medium">${{ number_format($pay->amount, 2) }}</span>
                                <span class="text-gray-500 dark:text-gray-400 ml-1.5">{{ ucfirst(str_replace('_', ' ', $pay->method)) }}</span>
                                @if($pay->reference)<span class="text-gray-400 dark:text-gray-500 ml-1.5">#{{ $pay->reference }}</span>@endif
                            </div>
                            <span class="text-gray-500 dark:text-gray-400">{{ $pay->payment_date->format('M d, Y') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
