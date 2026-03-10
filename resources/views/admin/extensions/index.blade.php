<x-admin-layout pageTitle="Extensions">
    <div class="row">
        @forelse($extensions as $ext)
            <div class="col-md-4">
                <div class="card card-outline {{ $ext->isConfigured() ? 'card-success' : ($ext->isEnabled() ? 'card-warning' : 'card-secondary') }}">
                    <div class="card-header">
                        <h3 class="card-title"><i class="{{ $ext->getIcon() }} mr-2"></i>{{ $ext->getName() }}</h3>
                        <div class="card-tools">
                            @if($ext->isConfigured())
                                <span class="badge badge-success">Active</span>
                            @elseif($ext->isEnabled())
                                <span class="badge badge-warning">Needs Config</span>
                            @else
                                <span class="badge badge-secondary">Disabled</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <p>{{ $ext->getDescription() }}</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.extensions.show', $ext->getId()) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-cog mr-1"></i> Configure
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="callout callout-info">
                    <p>No extensions installed. Extensions are auto-discovered from <code>app/Extensions/Servers/</code>.</p>
                </div>
            </div>
        @endforelse
    </div>
</x-admin-layout>
