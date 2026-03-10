{{-- Pterodactyl server info partial for service show page --}}
{{-- $serverInfo = getServerInfo() result --}}

<div class="card card-outline card-primary">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-dragon mr-1"></i> Pterodactyl Server</h3></div>
    <div class="card-body">
        <table class="table table-sm table-bordered mb-2">
            <tr><th class="w-25">Server ID</th><td><code>{{ $service->external_id }}</code></td></tr>
            @if(isset($serverInfo['error']))
                <tr><td colspan="2" class="text-danger"><i class="fas fa-exclamation-triangle"></i> {{ $serverInfo['error'] }}</td></tr>
            @elseif($serverInfo)
                <tr><th>Identifier</th><td><code>{{ $serverInfo['identifier'] ?? '-' }}</code></td></tr>
                <tr><th>Name</th><td>{{ $serverInfo['name'] ?? '-' }}</td></tr>
                <tr><th>Status</th><td>
                    @if($serverInfo['suspended'] ?? false)
                        <span class="badge badge-danger">Suspended</span>
                    @else
                        <span class="badge badge-success">Active</span>
                    @endif
                </td></tr>
                @if(!empty($serverInfo['limits']))
                    <tr><th>Memory</th><td>{{ $serverInfo['limits']['memory'] ?? 0 }} MB</td></tr>
                    <tr><th>CPU</th><td>{{ $serverInfo['limits']['cpu'] ?? 0 }}%</td></tr>
                    <tr><th>Disk</th><td>{{ $serverInfo['limits']['disk'] ?? 0 }} MB</td></tr>
                @endif
            @endif
        </table>
        @php $panelUrl = $ext->getSetting('url'); @endphp
        @if($panelUrl)
            <a href="{{ $panelUrl }}/admin/servers/view/{{ $service->external_id }}" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-external-link-alt mr-1"></i> View in Pterodactyl
            </a>
        @endif
    </div>
</div>
