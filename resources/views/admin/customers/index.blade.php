<x-admin-layout pageTitle="Customers">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Customers ({{ $customers->count() }})</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Name</th><th>Email</th><th>Services</th><th>Invoices</th><th>Admin</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach($customers as $c)
                        <tr>
                            <td>{{ $c->name }}</td>
                            <td>{{ $c->email }}</td>
                            <td>{{ $c->services_count }}</td>
                            <td>{{ $c->invoices_count }}</td>
                            <td>{!! $c->is_admin ? '<span class="badge badge-info">Admin</span>' : '' !!}</td>
                            <td>
                                <a href="{{ route('admin.customers.edit', $c) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.customers.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
