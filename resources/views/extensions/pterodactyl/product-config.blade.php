{{-- Pterodactyl product configuration partial --}}
{{-- $ext = PterodactylExtension, $config = current extension_config, $extData = getProductConfigData() --}}
@php $nodes = $extData['nodes'] ?? []; $nests = $extData['nests'] ?? []; @endphp

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>Node</label>
            <select name="ext[node_id]" class="form-control" id="ptero_node_id">
                <option value="">— Select Node —</option>
                @foreach($nodes as $node)
                    <option value="{{ $node['id'] }}" {{ ($config['node_id'] ?? '') == $node['id'] ? 'selected' : '' }}>
                        {{ $node['name'] }} ({{ number_format($node['memory']) }}MB / {{ number_format($node['disk']) }}MB)
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Nest</label>
            <select name="ext[nest_id]" class="form-control" id="ptero_nest_id" onchange="loadPteroEggs()">
                <option value="">— Select Nest —</option>
                @foreach($nests as $nest)
                    <option value="{{ $nest['id'] }}" {{ ($config['nest_id'] ?? '') == $nest['id'] ? 'selected' : '' }}>
                        {{ $nest['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Egg</label>
            <select name="ext[egg_id]" class="form-control" id="ptero_egg_id" onchange="onEggChange()">
                <option value="">— Pick a nest first —</option>
            </select>
            <input type="hidden" id="ptero_egg_id_current" value="{{ $config['egg_id'] ?? '' }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Docker Image</label>
            <input type="text" name="ext[docker_image]" class="form-control" id="ptero_docker_image" value="{{ $config['docker_image'] ?? '' }}" placeholder="Auto-filled from egg">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Startup Command</label>
            <input type="text" name="ext[startup]" class="form-control" id="ptero_startup" value="{{ $config['startup'] ?? '' }}" placeholder="Auto-filled from egg">
        </div>
    </div>
</div>

<div class="form-group">
    <label>Environment Variables <small class="text-muted">(JSON)</small></label>
    <textarea name="ext[environment]" class="form-control" rows="3" id="ptero_env" placeholder='{"MINECRAFT_VERSION": "latest"}'>{{ !empty($config['environment']) ? json_encode($config['environment'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '' }}</textarea>
</div>

<h6 class="mt-3 font-weight-bold">Resource Limits</h6>
<div class="row">
    <div class="col-md-3"><div class="form-group"><label>CPU (%)</label><input type="number" name="ext[cpu_limit]" class="form-control" value="{{ $config['cpu_limit'] ?? 100 }}" min="0"><small class="text-muted">100 = 1 core</small></div></div>
    <div class="col-md-3"><div class="form-group"><label>Memory (MB)</label><input type="number" name="ext[memory_limit]" class="form-control" value="{{ $config['memory_limit'] ?? 1024 }}" min="0"></div></div>
    <div class="col-md-3"><div class="form-group"><label>Disk (MB)</label><input type="number" name="ext[disk_limit]" class="form-control" value="{{ $config['disk_limit'] ?? 10240 }}" min="0"></div></div>
    <div class="col-md-3"><div class="form-group"><label>Swap (MB)</label><input type="number" name="ext[swap_limit]" class="form-control" value="{{ $config['swap_limit'] ?? 0 }}"></div></div>
</div>
<div class="row">
    <div class="col-md-3"><div class="form-group"><label>IO Weight</label><input type="number" name="ext[io_limit]" class="form-control" value="{{ $config['io_limit'] ?? 500 }}" min="10" max="1000"></div></div>
    <div class="col-md-3"><div class="form-group"><label>Databases</label><input type="number" name="ext[database_limit]" class="form-control" value="{{ $config['database_limit'] ?? 1 }}" min="0"></div></div>
    <div class="col-md-3"><div class="form-group"><label>Allocations</label><input type="number" name="ext[allocation_limit]" class="form-control" value="{{ $config['allocation_limit'] ?? 1 }}" min="0"></div></div>
    <div class="col-md-3"><div class="form-group"><label>Backups</label><input type="number" name="ext[backup_limit]" class="form-control" value="{{ $config['backup_limit'] ?? 1 }}" min="0"></div></div>
</div>

<script>
function loadPteroEggs() {
    const nestId = document.getElementById('ptero_nest_id').value;
    const eggSel = document.getElementById('ptero_egg_id');
    eggSel.innerHTML = '<option>Loading...</option>';
    if (!nestId) { eggSel.innerHTML = '<option value="">— Pick a nest first —</option>'; return; }

    fetch('{{ route("admin.extensions.api", ["id" => "pterodactyl"]) }}?action=eggs&nest_id=' + nestId)
        .then(r => r.json())
        .then(eggs => {
            const current = document.getElementById('ptero_egg_id_current').value;
            eggSel.innerHTML = '<option value="">— Select Egg —</option>';
            eggs.forEach(e => {
                const opt = document.createElement('option');
                opt.value = e.id;
                opt.textContent = e.name;
                opt.dataset.docker = e.docker_image || '';
                opt.dataset.startup = e.startup || '';
                opt.dataset.vars = JSON.stringify(
                    (e.variables || []).reduce((o, v) => { o[v.env_variable] = v.default_value; return o; }, {})
                );
                if (String(e.id) === String(current)) opt.selected = true;
                eggSel.appendChild(opt);
            });
            if (current) onEggChange();
        })
        .catch(() => { eggSel.innerHTML = '<option value="">Error loading eggs</option>'; });
}

function onEggChange() {
    const sel = document.getElementById('ptero_egg_id');
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) return;
    const dockerInput = document.getElementById('ptero_docker_image');
    const startupInput = document.getElementById('ptero_startup');
    const envInput = document.getElementById('ptero_env');
    if (!dockerInput.value && opt.dataset.docker) dockerInput.value = opt.dataset.docker;
    if (!startupInput.value && opt.dataset.startup) startupInput.value = opt.dataset.startup;
    if (!envInput.value.trim() && opt.dataset.vars) {
        try { envInput.value = JSON.stringify(JSON.parse(opt.dataset.vars), null, 2); } catch(e) {}
    }
}

// Auto-load eggs if nest is already selected (edit mode)
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('ptero_nest_id').value) loadPteroEggs();
});
</script>
