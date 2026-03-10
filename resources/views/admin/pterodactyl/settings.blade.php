<x-admin-layout pageTitle="Pterodactyl Integration">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-dragon mr-2"></i>Connection Status</h3>
                </div>
                <div class="card-body">
                    @if(config('pterodactyl.enabled'))
                        @if($connected)
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle mr-1"></i> Connected to <strong>{{ config('pterodactyl.url') }}</strong>
                            </div>
                        @else
                            <div class="alert alert-danger">
                                <i class="fas fa-times-circle mr-1"></i> Cannot connect to <strong>{{ config('pterodactyl.url') }}</strong>
                                <br><small>Check your PTERODACTYL_URL and PTERODACTYL_API_KEY in the .env file.</small>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Pterodactyl integration is <strong>disabled</strong>.
                            <br><small>Set <code>PTERODACTYL_ENABLED=true</code> in your .env file to enable it.</small>
                        </div>
                    @endif

                    <h5 class="mt-4">Configuration</h5>
                    <table class="table table-sm table-bordered">
                        <tr><td class="font-weight-bold w-50">Enabled</td><td><span class="badge badge-{{ config('pterodactyl.enabled') ? 'success' : 'secondary' }}">{{ config('pterodactyl.enabled') ? 'Yes' : 'No' }}</span></td></tr>
                        <tr><td class="font-weight-bold">Panel URL</td><td>{{ config('pterodactyl.url') ?: '—' }}</td></tr>
                        <tr><td class="font-weight-bold">API Key</td><td>{{ config('pterodactyl.api_key') ? '••••' . substr(config('pterodactyl.api_key'), -6) : '—' }}</td></tr>
                    </table>

                    <div class="mt-3">
                        <button id="testBtn" class="btn btn-primary" onclick="testConnection()">
                            <i class="fas fa-plug mr-1"></i> Test Connection
                        </button>
                        <span id="testResult" class="ml-2"></span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cog mr-2"></i>Setup Guide</h3>
                </div>
                <div class="card-body">
                    <p>To integrate with Pterodactyl Panel, add these settings to your <code>.env</code> file:</p>
                    <pre class="bg-dark text-light p-3 rounded"><code>PTERODACTYL_ENABLED=true
PTERODACTYL_URL=https://panel.example.com
PTERODACTYL_API_KEY=ptla_your_api_key_here</code></pre>
                    <p class="mt-2 text-muted"><small>
                        <i class="fas fa-info-circle mr-1"></i>
                        Generate an <strong>Application API key</strong> in Pterodactyl at
                        <em>Admin → Application API</em>. Grant Read & Write permissions for all resources.
                    </small></p>
                    <p class="text-muted"><small>After updating .env, run: <code>php artisan config:cache</code></small></p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            @if($connected)
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-network-wired mr-2"></i>Available Nodes</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0">
                            <thead><tr><th>ID</th><th>Name</th><th>Memory</th><th>Disk</th></tr></thead>
                            <tbody>
                                @forelse($nodes as $node)
                                    <tr>
                                        <td>{{ $node['id'] }}</td>
                                        <td>{{ $node['name'] }}</td>
                                        <td>{{ number_format($node['memory']) }} MB</td>
                                        <td>{{ number_format($node['disk']) }} MB</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">No nodes found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-egg mr-2"></i>Available Nests</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0">
                            <thead><tr><th>ID</th><th>Name</th><th>Description</th></tr></thead>
                            <tbody>
                                @forelse($nests as $nest)
                                    <tr>
                                        <td>{{ $nest['id'] }}</td>
                                        <td>{{ $nest['name'] }}</td>
                                        <td class="text-muted">{{ Str::limit($nest['description'], 50) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">No nests found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>How It Works</h3>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0">
                            <li>Create a <strong>Product</strong> and configure its Pterodactyl settings (egg, node, limits)</li>
                            <li>When a customer places an order, an admin <strong>provisions</strong> it</li>
                            <li>MizoBilling automatically creates a server on your Pterodactyl panel</li>
                            <li><strong>Suspend/Unsuspend/Terminate</strong> actions sync with Pterodactyl</li>
                        </ol>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
    function testConnection() {
        const btn = document.getElementById('testBtn');
        const result = document.getElementById('testResult');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Testing...';
        result.innerHTML = '';

        fetch('{{ route("admin.pterodactyl.test") }}')
            .then(r => r.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-plug mr-1"></i> Test Connection';
                result.innerHTML = data.success
                    ? '<span class="text-success"><i class="fas fa-check"></i> ' + data.message + '</span>'
                    : '<span class="text-danger"><i class="fas fa-times"></i> ' + data.message + '</span>';
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-plug mr-1"></i> Test Connection';
                result.innerHTML = '<span class="text-danger"><i class="fas fa-times"></i> Request failed</span>';
            });
    }
    </script>
</x-admin-layout>
