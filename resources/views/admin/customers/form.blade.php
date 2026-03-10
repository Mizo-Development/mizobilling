<x-admin-layout pageTitle="Edit Customer">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required></div></div>
                    <div class="col-md-6"><div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}" required></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}"></div></div>
                    <div class="col-md-6"><div class="form-group"><label>Company</label><input type="text" name="company" class="form-control" value="{{ old('company', $customer->company) }}"></div></div>
                </div>
                <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2">{{ old('address', $customer->address) }}</textarea></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label>City</label><input type="text" name="city" class="form-control" value="{{ old('city', $customer->city) }}"></div></div>
                    <div class="col-md-6"><div class="form-group"><label>Country</label><input type="text" name="country" class="form-control" value="{{ old('country', $customer->country) }}"></div></div>
                </div>
                <div class="custom-control custom-switch mb-3">
                    <input type="checkbox" class="custom-control-input" id="is_admin" name="is_admin" value="1" {{ $customer->is_admin ? 'checked' : '' }}>
                    <label class="custom-control-label" for="is_admin">Administrator</label>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</x-admin-layout>
