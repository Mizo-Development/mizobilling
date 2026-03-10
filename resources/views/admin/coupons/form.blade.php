<x-admin-layout pageTitle="{{ isset($coupon) ? 'Edit Coupon' : 'New Coupon' }}">
    <form method="POST" action="{{ isset($coupon) ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">
        @csrf
        @if(isset($coupon)) @method('PUT') @endif

        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-tag mr-1"></i> Coupon Details</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Code</label>
                            <input type="text" name="code" class="form-control text-uppercase" value="{{ old('code', $coupon->code ?? '') }}" required placeholder="e.g. SAVE20">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Type</label>
                            <select name="type" class="form-control" required>
                                <option value="percentage" {{ old('type', $coupon->type ?? '') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Value</label>
                            <input type="number" step="0.01" name="value" class="form-control" value="{{ old('value', $coupon->value ?? '') }}" required placeholder="e.g. 20">
                            <small class="text-muted">Percentage (0–100) or fixed dollar amount</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Max Total Uses</label>
                            <input type="number" name="max_uses" class="form-control" value="{{ old('max_uses', $coupon->max_uses ?? '') }}" placeholder="Leave empty for unlimited">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Max Uses Per User</label>
                            <input type="number" name="max_uses_per_user" class="form-control" value="{{ old('max_uses_per_user', $coupon->max_uses_per_user ?? '') }}" placeholder="Leave empty for unlimited">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="checkbox" class="custom-control-input" id="recurring" name="recurring" value="1" {{ old('recurring', $coupon->recurring ?? false) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="recurring">Apply to renewals</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Starts At</label>
                            <input type="datetime-local" name="starts_at" class="form-control" value="{{ old('starts_at', isset($coupon) && $coupon->starts_at ? $coupon->starts_at->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Expires At</label>
                            <input type="datetime-local" name="expires_at" class="form-control" value="{{ old('expires_at', isset($coupon) && $coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Restrict to Products</label>
                    <select name="product_ids[]" class="form-control" multiple size="6">
                        @php $selectedIds = old('product_ids', isset($coupon) ? ($coupon->product_ids ?? []) : []); @endphp
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ in_array($product->id, $selectedIds) ? 'selected' : '' }}>
                                {{ $product->name }} — ${{ number_format($product->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl/Cmd to select multiple. Leave empty for all products.</small>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> {{ isset($coupon) ? 'Update Coupon' : 'Create Coupon' }}</button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</x-admin-layout>
