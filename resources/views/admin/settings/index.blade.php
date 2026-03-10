<x-admin-layout pageTitle="Settings">

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')

    {{-- Company Name --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-building mr-2"></i>Branding</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label for="company_name">Company Name</label>
                <input type="text" name="company_name" id="company_name" class="form-control" value="{{ $companyName }}" placeholder="{{ config('app.name') }}">
                <small class="form-text text-muted">Displayed in the navigation bar and login page.</small>
            </div>
        </div>
    </div>

    {{-- Theme Selector --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-palette mr-2"></i>Theme</h3>
            <a href="{{ route('admin.themes.create') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-plus mr-1"></i> Create Custom Theme
            </a>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">Select a theme for the client area. Built-in themes change the color palette, file themes can override views and components, and custom themes let you write your own CSS.</p>

            <div class="row">
                @foreach($themes as $key => $theme)
                <div class="col-lg-4 col-md-6 mb-3">
                    <label class="d-block mb-0" style="cursor:pointer;">
                        <input type="radio" name="theme" value="{{ $key }}" class="d-none theme-radio" {{ $activeTheme === $key ? 'checked' : '' }}>
                        <div class="card mb-0 theme-card {{ $activeTheme === $key ? 'border-primary' : '' }}" style="border-width: 2px; transition: all 0.15s ease;">
                            {{-- Preview --}}
                            <div class="rounded-top overflow-hidden" style="height: 100px; background: {{ $theme['preview']['bg'] ?? '#131a20' }}; position: relative;">
                                {{-- Nav bar preview --}}
                                <div style="height: 28px; background: {{ $theme['preview']['nav'] ?? '#192029' }}; padding: 6px 12px; display: flex; align-items: center; gap: 6px;">
                                    <div style="width: 14px; height: 14px; border-radius: 3px; background: {{ $theme['preview']['accent'] ?? '#0891b2' }};"></div>
                                    <div style="width: 50px; height: 6px; border-radius: 2px; background: rgba(255,255,255,0.3);"></div>
                                    <div style="flex:1;"></div>
                                    <div style="width: 6px; height: 6px; border-radius: 50%; background: rgba(255,255,255,0.25);"></div>
                                    <div style="width: 6px; height: 6px; border-radius: 50%; background: rgba(255,255,255,0.25);"></div>
                                </div>
                                {{-- Content preview --}}
                                <div style="padding: 8px 12px; display: flex; gap: 6px;">
                                    <div style="flex: 1; height: 50px; border-radius: 4px; background: {{ $theme['preview']['card'] ?? '#2d3a45' }};"></div>
                                    <div style="flex: 1; height: 50px; border-radius: 4px; background: {{ $theme['preview']['card'] ?? '#2d3a45' }};"></div>
                                </div>
                                {{-- Active indicator --}}
                                @if($activeTheme === $key)
                                    <div style="position: absolute; top: 6px; right: 6px; width: 20px; height: 20px; border-radius: 50%; background: {{ $theme['preview']['accent'] ?? '#0891b2' }}; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-check text-white" style="font-size: 10px;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body py-2 px-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0 font-weight-bold">{{ $theme['name'] }}</h6>
                                    <div class="d-flex align-items-center gap-1">
                                        @if(($theme['source'] ?? '') === 'built-in')
                                            <span class="badge badge-secondary" style="font-size: 10px;">Built-in</span>
                                        @elseif(($theme['source'] ?? '') === 'file')
                                            <span class="badge badge-info" style="font-size: 10px;">Installed from files</span>
                                        @elseif(($theme['source'] ?? '') === 'database')
                                            <span class="badge badge-success" style="font-size: 10px;">Custom</span>
                                        @endif
                                    </div>
                                </div>
                                <small class="text-muted">{{ $theme['description'] }}</small>
                                @if(($theme['source'] ?? '') === 'database' && !empty($theme['db_id']))
                                    <div class="mt-2 d-flex gap-1">
                                        <a href="{{ route('admin.themes.edit', $theme['db_id']) }}" class="btn btn-xs btn-outline-secondary" onclick="event.preventDefault(); window.location.href=this.href;">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.themes.destroy', $theme['db_id']) }}" class="d-inline" onsubmit="return confirm('Delete this theme?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger" onclick="event.stopPropagation();">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                                @if(($theme['source'] ?? '') === 'file' && !empty($theme['author']))
                                    <small class="text-muted d-block mt-1">by {{ $theme['author'] }}</small>
                                @endif
                            </div>
                        </div>
                    </label>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mb-4">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Settings</button>
    </div>
</form>

<script>
document.querySelectorAll('.theme-radio').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.theme-card').forEach(function(card) {
            card.classList.remove('border-primary');
            card.style.borderColor = '';
            var check = card.querySelector('.fa-check');
            if (check) check.closest('div[style*="position: absolute"]')?.remove();
        });
        if (this.checked) {
            this.closest('label').querySelector('.theme-card').classList.add('border-primary');
        }
    });
});
</script>

</x-admin-layout>
