<x-admin-layout pageTitle="Invoices">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Invoices ({{ $invoices->count() }})</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Invoice</th><th>Customer</th><th>Date</th><th>Due</th><th>Status</th><th>Total</th><th>Paid</th><th></th></tr></thead>
                <tbody>
                    @foreach($invoices as $inv)
                        <tr>
                            <td>{{ $inv->invoice_number }}</td>
                            <td>{{ $inv->user->name }}</td>
                            <td>{{ $inv->issue_date->format('M d') }}</td>
                            <td>{{ $inv->due_date->format('M d') }}</td>
                            <td><span class="badge badge-{{ $inv->status === 'paid' ? 'success' : ($inv->status === 'overdue' ? 'danger' : ($inv->status === 'sent' ? 'info' : 'secondary')) }}">{{ ucfirst($inv->status) }}</span></td>
                            <td>${{ number_format($inv->total, 2) }}</td>
                            <td>${{ number_format($inv->amount_paid, 2) }}</td>
                            <td><a href="{{ route('admin.invoices.show', $inv) }}" class="btn btn-sm btn-outline-info">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
