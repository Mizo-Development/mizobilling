<x-admin-layout pageTitle="Invoice {{ $invoice->invoice_number }}">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Invoice Details</h3></div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Bill To:</strong><br>
                            {{ $invoice->user->name }}<br>
                            {{ $invoice->user->email }}
                        </div>
                        <div class="col-md-6 text-right">
                            <strong>Status:</strong> <span class="badge badge-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'overdue' ? 'danger' : 'info') }}">{{ ucfirst($invoice->status) }}</span><br>
                            <strong>Issue:</strong> {{ $invoice->issue_date->format('M d, Y') }}<br>
                            <strong>Due:</strong> {{ $invoice->due_date->format('M d, Y') }}
                        </div>
                    </div>
                    <table class="table table-bordered">
                        <thead><tr><th>Description</th><th class="text-right">Qty</th><th class="text-right">Price</th><th class="text-right">Amount</th></tr></thead>
                        <tbody>
                            @foreach($invoice->items as $item)
                                <tr><td>{{ $item->description }}</td><td class="text-right">{{ (int)$item->quantity }}</td><td class="text-right">${{ number_format($item->unit_price, 2) }}</td><td class="text-right">${{ number_format($item->amount, 2) }}</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-right"><strong>Subtotal</strong></td><td class="text-right">${{ number_format($invoice->subtotal, 2) }}</td></tr>
                            @if($invoice->tax_amount > 0)
                                <tr><td colspan="3" class="text-right">Tax ({{ $invoice->tax_rate }}%)</td><td class="text-right">${{ number_format($invoice->tax_amount, 2) }}</td></tr>
                            @endif
                            <tr><td colspan="3" class="text-right"><strong>Total</strong></td><td class="text-right"><strong>${{ number_format($invoice->total, 2) }}</strong></td></tr>
                            <tr><td colspan="3" class="text-right">Paid</td><td class="text-right text-success">${{ number_format($invoice->amount_paid, 2) }}</td></tr>
                            <tr><td colspan="3" class="text-right"><strong>Balance</strong></td><td class="text-right"><strong>${{ number_format($invoice->total - $invoice->amount_paid, 2) }}</strong></td></tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if($invoice->payments->isNotEmpty())
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Payments</h3></div>
                    <div class="card-body p-0">
                        <table class="table table-striped">
                            <thead><tr><th>Date</th><th>Method</th><th>Reference</th><th class="text-right">Amount</th></tr></thead>
                            <tbody>
                                @foreach($invoice->payments as $p)
                                    <tr><td>{{ $p->payment_date->format('M d, Y') }}</td><td>{{ ucfirst(str_replace('_', ' ', $p->method)) }}</td><td>{{ $p->reference ?? '-' }}</td><td class="text-right">${{ number_format($p->amount, 2) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-4">
            @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Record Payment</h3></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.invoices.payment', $invoice) }}">
                            @csrf
                            <div class="form-group"><label>Amount</label><input type="number" step="0.01" name="amount" class="form-control" value="{{ number_format($invoice->total - $invoice->amount_paid, 2, '.', '') }}" required></div>
                            <div class="form-group"><label>Date</label><input type="date" name="payment_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required></div>
                            <div class="form-group"><label>Method</label>
                                <select name="method" class="form-control">
                                    @foreach(['bank_transfer'=>'Bank Transfer','credit_card'=>'Credit Card','paypal'=>'PayPal','stripe'=>'Stripe','crypto'=>'Crypto','cash'=>'Cash','other'=>'Other'] as $v => $l)
                                        <option value="{{ $v }}">{{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group"><label>Reference</label><input type="text" name="reference" class="form-control"></div>
                            <button type="submit" class="btn btn-success btn-block">Record Payment</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
