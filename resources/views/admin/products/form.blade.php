<x-admin-layout pageTitle="{{ isset($product) ? 'Edit Product' : 'New Product' }}">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}">
                @csrf
                @if(isset($product)) @method('PUT') @endif
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required></div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group"><label>Category</label>
                            <select name="category_id" class="form-control" required>
                                @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $product->description ?? '') }}</textarea></div>
                <div class="row">
                    <div class="col-md-4"><div class="form-group"><label>Price</label><input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price ?? '0') }}" required></div></div>
                    <div class="col-md-4"><div class="form-group"><label>Setup Fee</label><input type="number" step="0.01" name="setup_fee" class="form-control" value="{{ old('setup_fee', $product->setup_fee ?? '0') }}"></div></div>
                    <div class="col-md-4"><div class="form-group"><label>Billing Cycle</label>
                        <select name="billing_cycle" class="form-control">
                            @foreach(['monthly'=>'Monthly','quarterly'=>'Quarterly','semi_annually'=>'Semi-Annually','annually'=>'Annually','biennially'=>'Biennially','triennially'=>'Triennially','onetime'=>'One Time'] as $v => $l)
                                <option value="{{ $v }}" {{ old('billing_cycle', $product->billing_cycle ?? 'monthly') === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div></div>
                </div>
                <h5 class="mt-3">Server Specs</h5>
                <div class="row">
                    <div class="col-md-3"><div class="form-group"><label>CPU</label><input type="text" name="cpu" class="form-control" value="{{ old('cpu', $product->cpu ?? '') }}" placeholder="e.g. 4 vCores"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>RAM</label><input type="text" name="ram" class="form-control" value="{{ old('ram', $product->ram ?? '') }}" placeholder="e.g. 8 GB"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Disk</label><input type="text" name="disk" class="form-control" value="{{ old('disk', $product->disk ?? '') }}" placeholder="e.g. 100 GB SSD"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Bandwidth</label><input type="text" name="bandwidth" class="form-control" value="{{ old('bandwidth', $product->bandwidth ?? '') }}" placeholder="e.g. 1 TB"></div></div>
                </div>
                <div class="row">
                    <div class="col-md-4"><div class="form-group"><label>Stock (-1 = unlimited)</label><input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? -1) }}"></div></div>
                    <div class="col-md-4"><div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $product->sort_order ?? 0) }}"></div></div>
                    <div class="col-md-4"><div class="form-group"><label>&nbsp;</label><div class="custom-control custom-switch mt-2"><input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}><label class="custom-control-label" for="is_active">Active</label></div></div></div>
                </div>
                <button type="submit" class="btn btn-primary">{{ isset($product) ? 'Update' : 'Create' }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</x-admin-layout>
