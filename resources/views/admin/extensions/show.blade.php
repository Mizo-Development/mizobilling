<x-admin-layout pageTitle="{{ $ext->getName() }} Extension">
    <div class="row">
        <div class="col-md-6">
            {{-- Settings Form --}}
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="{{ $ext->getIcon() }} mr-2"></i>{{ $ext->getName() }} Settings</h3>
                </div>
                <form method="POST" action="{{ route('admin.extensions.save', $ext->getId()) }}">
                    @csrf
                    <div class="card-body">
                        @foreach($ext->getSettingsFields() as $field)
                            <div class="form-group">
                                @if($field['type'] === 'toggle')
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="field_{{ $field['name'] }}" name="{{ $field['name'] }}" value="1" {{ $ext->getSetting($field['name']) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="field_{{ $field['name'] }}">{{ $field['label'] }}</label>
                                    </div>
                                @elseif($field['type'] === 'password')
                                    <label>{{ $field['label'] }}</label>
                                    <div class="input-group">
                                        <input type="password" name="{{ $field['name'] }}" id="field_{{ $field['name'] }}" class="form-control" placeholder="{{ $ext->getSetting($field['name']) ? '••••••' . substr($ext->getSetting($field['name']), -6) . ' (leave blank to keep)' : ($field['placeholder'] ?? '') }}" autocomplete="off">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" onclick="toggleField('field_{{ $field['name'] }}')"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </div>
                                @else
                                    <label>{{ $field['label'] }}</label>
                                    <input type="{{ $field['type'] ?? 'text' }}" name="{{ $field['name'] }}" class="form-control" value="{{ $ext->getSetting($field['name'], '') }}" placeholder="{{ $field['placeholder'] ?? '' }}">
                                @endif
                                @if(!empty($field['help']))
                                    <small class="text-muted">{{ $field['help'] }}</small>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save</button>
                        <button type="button" class="btn btn-outline-info float-right" onclick="testConn()">
                            <i class="fas fa-plug mr-1" id="testIcon"></i> <span id="testText">Test</span>
                        </button>
                        <span id="testResult" class="float-right mr-2 mt-1"></span>
                    </div>
                </form>
            </div>

            {{-- Status --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-signal mr-2"></i>Status</h3></div>
                <div class="card-body">
                    @if($ext->isConfigured())
                        @if($connected)
                            <div class="alert alert-success mb-0"><i class="fas fa-check-circle mr-1"></i> Connected and ready</div>
                        @else
                            <div class="alert alert-danger mb-0"><i class="fas fa-times-circle mr-1"></i> Enabled but cannot connect — check credentials</div>
                        @endif
                    @elseif($ext->isEnabled())
                        <div class="alert alert-warning mb-0"><i class="fas fa-exclamation-triangle mr-1"></i> Enabled but missing credentials</div>
                    @else
                        <div class="alert alert-secondary mb-0"><i class="fas fa-power-off mr-1"></i> Disabled — enable above to get started</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            @if($connected && !empty($extraData))
                @if(!empty($extraData['nodes']))
                <div class="card">
                    <div class="card-header"><h3 class="card-title"><i class="fas fa-network-wired mr-2"></i>Nodes ({{ count($extraData['nodes']) }})</h3></div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0">
                            <thead><tr><th>ID</th><th>Name</th><th>Memory</th><th>Disk</th></tr></thead>
                            <tbody>
                                @foreach($extraData['nodes'] as $n)
                                    <tr><td><code>{{ $n['id'] }}</code></td><td>{{ $n['name'] }}</td><td>{{ number_format($n['memory']) }} MB</td><td>{{ number_format($n['disk']) }} MB</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                @if(!empty($extraData['nests']))
                <div class="card">
                    <div class="card-header"><h3 class="card-title"><i class="fas fa-egg mr-2"></i>Nests ({{ count($extraData['nests']) }})</h3></div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0">
                            <thead><tr><th>ID</th><th>Name</th><th>Description</th></tr></thead>
                            <tbody>
                                @foreach($extraData['nests'] as $n)
                                    <tr><td><code>{{ $n['id'] }}</code></td><td>{{ $n['name'] }}</td><td class="text-muted">{{ Str::limit($n['description'] ?? '', 60) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            @elseif(!$connected)
                <div class="callout callout-info">
                    <h5><i class="{{ $ext->getIcon() }} mr-1"></i> Getting Started</h5>
                    <p>Enable the extension and add your credentials. Once connected, you'll see available resources here and can assign them to products.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
    function toggleField(id) {
        const el = document.getElementById(id);
        el.type = el.type === 'password' ? 'text' : 'password';
    }
    function testConn() {
        document.getElementById('testIcon').className = 'fas fa-spinner fa-spin mr-1';
        document.getElementById('testText').textContent = 'Testing...';
        document.getElementById('testResult').innerHTML = '';
        fetch('{{ route("admin.extensions.test", $ext->getId()) }}')
            .then(r => r.json())
            .then(d => {
                document.getElementById('testIcon').className = 'fas fa-plug mr-1';
                document.getElementById('testText').textContent = 'Test';
                document.getElementById('testResult').innerHTML = d.success
                    ? '<span class="badge badge-success"><i class="fas fa-check"></i> Connected</span>'
                    : '<span class="badge badge-danger">' + d.message + '</span>';
            });
    }
    </script>
</x-admin-layout>
