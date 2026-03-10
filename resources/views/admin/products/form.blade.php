<x-admin-layout pageTitle="{{ isset($product) ? 'Edit Product' : 'New Product' }}">
    <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        {{-- Provisioning / Extension at the top --}}
        @if(count($extensions ?? []))
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-rocket mr-1"></i> Provisioning</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Server Extension</label>
                    <select name="extension" class="form-control" id="extensionSelect" onchange="onExtensionChange()">
                        <option value="">None — manual provisioning</option>
                        @foreach($extensions as $ext)
                            <option value="{{ $ext->getId() }}" data-icon="{{ $ext->getIcon() }}" {{ old('extension', $product->extension ?? '') === $ext->getId() ? 'selected' : '' }}>
                                {{ $ext->getName() }} — {{ $ext->getDescription() }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Servers are auto-created when orders are provisioned</small>
                </div>

                {{-- Inline extension config: server-side rendered for current extension, AJAX-swapped on change --}}
                <div id="extensionConfigArea">
                    <div class="text-center text-muted py-3" id="extensionConfigLoading" style="display:none;">
                        <i class="fas fa-spinner fa-spin"></i> Loading…
                    </div>
                    <div id="extensionConfigContent">
                        @if(isset($product) && $product->extension)
                            @php $activeExt = \App\Extensions\ExtensionManager::get($product->extension); @endphp
                            @if($activeExt)
                                <hr class="mt-0">
                                @include($activeExt->getProductConfigView($product), [
                                    'ext' => $activeExt,
                                    'config' => $extConfig,
                                    'extData' => $extData,
                                    'product' => $product,
                                ])
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @else
        <input type="hidden" name="extension" value="">
        @endif

        {{-- Product details --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-box mr-1"></i> Product Details</h3></div>
            <div class="card-body">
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

                <h6 class="mt-3 font-weight-bold">Server Specs <small class="text-muted">(display only — shown to customers)</small></h6>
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
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> {{ isset($product) ? 'Update Product' : 'Create Product' }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>

    @if(count($extensions ?? []))
    <script>
    function onExtensionChange() {
        const extId = document.getElementById('extensionSelect').value;
        const container = document.getElementById('extensionConfigContent');
        const loading = document.getElementById('extensionConfigLoading');

        if (!extId) { container.innerHTML = ''; return; }

        loading.style.display = 'block';
        container.innerHTML = '';

        const productId = '{{ $product->id ?? '' }}';
        let url = '/admin/extensions/' + extId + '/product-config';
        if (productId) url += '?product_id=' + productId;

        fetch(url).then(r => r.text()).then(html => {
            loading.style.display = 'none';
            container.innerHTML = '<hr class="mt-0">' + html;
            // innerHTML doesn't execute <script> tags — run them manually
            container.querySelectorAll('script').forEach(function(old) {
                var s = document.createElement('script');
                s.textContent = old.textContent;
                old.replaceWith(s);
            });
        }).catch(() => {
            loading.style.display = 'none';
            container.innerHTML = '<div class="alert alert-danger">Failed to load extension config</div>';
        });
    }
    </script>
    @endif
</x-admin-layout>
