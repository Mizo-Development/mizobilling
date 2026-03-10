<x-admin-layout pageTitle="Products">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Products</h3>
            <div class="card-tools"><a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> New Product</a></div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Cycle</th><th>Stock</th><th>Active</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach($products as $prod)
                        <tr>
                            <td>{{ $prod->name }}</td>
                            <td>{{ $prod->category->name }}</td>
                            <td>${{ number_format($prod->price, 2) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $prod->billing_cycle)) }}</td>
                            <td>{{ $prod->stockDisplay() }}</td>
                            <td>{!! $prod->is_active ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-secondary">No</span>' !!}</td>
                            <td>
                                <a href="{{ route('admin.products.edit', $prod) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.products.destroy', $prod) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
