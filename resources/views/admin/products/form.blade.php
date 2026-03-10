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

                {{-- Pterodactyl Configuration --}}
                @if(config('pterodactyl.enabled'))
                <hr>
                <h5 class="mt-3"><i class="fas fa-dragon mr-1 text-primary"></i> Pterodactyl Server Settings</h5>
                <p class="text-muted small">Configure these to auto-create servers on Pterodactyl when orders are provisioned. Leave empty for non-Pterodactyl products.</p>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Node ID</label>
                            <input type="number" name="pterodactyl_node_id" class="form-control" value="{{ old('pterodactyl_node_id', $product->pterodactyl_node_id ?? '') }}" placeholder="e.g. 1">
                            <small class="text-muted">Check the Pterodactyl settings page for available nodes</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nest ID</label>
                            <input type="number" name="pterodactyl_nest_id" class="form-control" value="{{ old('pterodactyl_nest_id', $product->pterodactyl_nest_id ?? '') }}" placeholder="e.g. 1" id="ptero_nest_id" onchange="loadEggs()">
                            <small class="text-muted">Nest containing the egg for this product</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Egg ID</label>
                            <input type="number" name="pterodactyl_egg_id" class="form-control" value="{{ old('pterodactyl_egg_id', $product->pterodactyl_egg_id ?? '') }}" placeholder="e.g. 1" id="ptero_egg_id">
                            <small class="text-muted">The server type (Minecraft, Rust, etc.)</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Docker Image</label>
                            <input type="text" name="pterodactyl_docker_image" class="form-control" value="{{ old('pterodactyl_docker_image', $product->pterodactyl_docker_image ?? '') }}" placeholder="ghcr.io/pterodactyl/yolks:java_17">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Startup Command</label>
                            <input type="text" name="pterodactyl_startup" class="form-control" value="{{ old('pterodactyl_startup', $product->pterodactyl_startup ?? '') }}" placeholder="java -Xms128M -Xmx{{SERVER_MEMORY}}M -jar server.jar">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Environment Variables (JSON)</label>
                    <textarea name="pterodactyl_environment" class="form-control" rows="3" placeholder='{"MINECRAFT_VERSION": "latest", "SERVER_JARFILE": "server.jar"}'>{{ old('pterodactyl_environment', isset($product) && $product->pterodactyl_environment ? json_encode($product->pterodactyl_environment, JSON_PRETTY_PRINT) : '') }}</textarea>
                    <small class="text-muted">JSON object of environment variables required by the egg</small>
                </div>
                <h6 class="mt-3">Resource Limits</h6>
                <div class="row">
                    <div class="col-md-3"><div class="form-group"><label>CPU (%)</label><input type="number" name="pterodactyl_cpu_limit" class="form-control" value="{{ old('pterodactyl_cpu_limit', $product->pterodactyl_cpu_limit ?? 100) }}" min="0"><small class="text-muted">100 = 1 core</small></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Memory (MB)</label><input type="number" name="pterodactyl_memory_limit" class="form-control" value="{{ old('pterodactyl_memory_limit', $product->pterodactyl_memory_limit ?? 1024) }}" min="0"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Disk (MB)</label><input type="number" name="pterodactyl_disk_limit" class="form-control" value="{{ old('pterodactyl_disk_limit', $product->pterodactyl_disk_limit ?? 10240) }}" min="0"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Swap (MB)</label><input type="number" name="pterodactyl_swap_limit" class="form-control" value="{{ old('pterodactyl_swap_limit', $product->pterodactyl_swap_limit ?? 0) }}"></div></div>
                </div>
                <div class="row">
                    <div class="col-md-3"><div class="form-group"><label>IO Weight</label><input type="number" name="pterodactyl_io_limit" class="form-control" value="{{ old('pterodactyl_io_limit', $product->pterodactyl_io_limit ?? 500) }}" min="10" max="1000"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Databases</label><input type="number" name="pterodactyl_database_limit" class="form-control" value="{{ old('pterodactyl_database_limit', $product->pterodactyl_database_limit ?? 1) }}" min="0"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Allocations</label><input type="number" name="pterodactyl_allocation_limit" class="form-control" value="{{ old('pterodactyl_allocation_limit', $product->pterodactyl_allocation_limit ?? 1) }}" min="0"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Backups</label><input type="number" name="pterodactyl_backup_limit" class="form-control" value="{{ old('pterodactyl_backup_limit', $product->pterodactyl_backup_limit ?? 1) }}" min="0"></div></div>
                </div>
                @endif

                <button type="submit" class="btn btn-primary">{{ isset($product) ? 'Update' : 'Create' }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</x-admin-layout>
