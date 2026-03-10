<x-admin-layout pageTitle="Payments">
    <div class="card">
        <div class="card-header"><h3 class="card-title">All Payments ({{ $payments->count() }})</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Date</th><th>Invoice</th><th>Customer</th><th>Method</th><th>Reference</th><th class="text-right">Amount</th></tr></thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td>{{ $pay->payment_date->format('M d, Y') }}</td>
                            <td><a href="{{ route('admin.invoices.show', $pay->invoice) }}">{{ $pay->invoice->invoice_number }}</a></td>
                            <td>{{ $pay->invoice->user->name ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $pay->method)) }}</td>
                            <td>{{ $pay->reference ?? '-' }}</td>
                            <td class="text-right">${{ number_format($pay->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No payments yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
