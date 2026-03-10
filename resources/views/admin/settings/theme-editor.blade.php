<x-admin-layout :pageTitle="$pageTitle">

<form method="POST" action="{{ $theme ? route('admin.themes.update', $theme) : route('admin.themes.store') }}">
    @csrf
    @if($theme) @method('PUT') @endif

    <div class="row">
        <div class="col-lg-8">
            {{-- Theme Details --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Theme Details</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Theme Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $theme->name ?? '') }}" required placeholder="My Custom Theme" oninput="generateSlug(this.value)">
                    </div>
                    <div class="form-group">
                        <label for="slug">Slug <span class="text-danger">*</span></label>
                        <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $theme->slug ?? '') }}" required placeholder="my-custom-theme" pattern="[a-z0-9]+(?:-[a-z0-9]+)*">
                        <small class="form-text text-muted">URL-safe identifier. Lowercase letters, numbers, and hyphens only.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="author">Author</label>
                                <input type="text" name="author" id="author" class="form-control" value="{{ old('author', $theme->author ?? '') }}" placeholder="Your Name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <input type="text" name="description" id="description" class="form-control" value="{{ old('description', $theme->description ?? '') }}" placeholder="A short description of this theme">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CSS Editor --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-code mr-2"></i>Custom CSS</h3></div>
                <div class="card-body p-0">
                    <textarea name="css" id="css-editor" style="width:100%; min-height: 400px; padding: 16px; font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace; font-size: 13px; line-height: 1.6; background: #1e1e2e; color: #cdd6f4; border: none; resize: vertical; tab-size: 4; outline: none;" placeholder="/* Write your custom CSS here */
:root {
    --color-gray-950: #0a1628;
    --color-cyan-500: #38bdf8;
}">{{ old('css', $theme->css ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Preview Colors --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-eye mr-2"></i>Preview Colors</h3></div>
                <div class="card-body">
                    <p class="text-muted mb-3" style="font-size: 12px;">These colors are shown in the theme selector card preview. They don't affect the actual theme styling.</p>

                    @php
                        $preview = old('preview', $theme->preview ?? []);
                    @endphp

                    <div class="form-group">
                        <label for="preview_bg">Background</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text p-0 border-0" style="width: 38px; overflow: hidden;">
                                    <input type="color" value="{{ old('preview_bg', $preview['bg'] ?? '#131a20') }}" onchange="document.getElementById('preview_bg').value=this.value; updatePreview();" style="width: 50px; height: 38px; border: none; cursor: pointer; margin: -5px;">
                                </span>
                            </div>
                            <input type="text" name="preview_bg" id="preview_bg" class="form-control" value="{{ old('preview_bg', $preview['bg'] ?? '#131a20') }}" placeholder="#131a20" oninput="updatePreview()">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="preview_card">Card</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text p-0 border-0" style="width: 38px; overflow: hidden;">
                                    <input type="color" value="{{ old('preview_card', $preview['card'] ?? '#2d3a45') }}" onchange="document.getElementById('preview_card').value=this.value; updatePreview();" style="width: 50px; height: 38px; border: none; cursor: pointer; margin: -5px;">
                                </span>
                            </div>
                            <input type="text" name="preview_card" id="preview_card" class="form-control" value="{{ old('preview_card', $preview['card'] ?? '#2d3a45') }}" placeholder="#2d3a45" oninput="updatePreview()">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="preview_nav">Navigation</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text p-0 border-0" style="width: 38px; overflow: hidden;">
                                    <input type="color" value="{{ old('preview_nav', $preview['nav'] ?? '#192029') }}" onchange="document.getElementById('preview_nav').value=this.value; updatePreview();" style="width: 50px; height: 38px; border: none; cursor: pointer; margin: -5px;">
                                </span>
                            </div>
                            <input type="text" name="preview_nav" id="preview_nav" class="form-control" value="{{ old('preview_nav', $preview['nav'] ?? '#192029') }}" placeholder="#192029" oninput="updatePreview()">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="preview_accent">Accent</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text p-0 border-0" style="width: 38px; overflow: hidden;">
                                    <input type="color" value="{{ old('preview_accent', $preview['accent'] ?? '#0891b2') }}" onchange="document.getElementById('preview_accent').value=this.value; updatePreview();" style="width: 50px; height: 38px; border: none; cursor: pointer; margin: -5px;">
                                </span>
                            </div>
                            <input type="text" name="preview_accent" id="preview_accent" class="form-control" value="{{ old('preview_accent', $preview['accent'] ?? '#0891b2') }}" placeholder="#0891b2" oninput="updatePreview()">
                        </div>
                    </div>

                    {{-- Live Preview Card --}}
                    <label class="mb-1">Preview</label>
                    <div id="theme-preview" class="rounded overflow-hidden" style="height: 80px; background: {{ $preview['bg'] ?? '#131a20' }};">
                        <div id="preview-nav" style="height: 22px; background: {{ $preview['nav'] ?? '#192029' }}; padding: 4px 8px; display: flex; align-items: center; gap: 4px;">
                            <div id="preview-accent-dot" style="width: 10px; height: 10px; border-radius: 2px; background: {{ $preview['accent'] ?? '#0891b2' }};"></div>
                            <div style="width: 35px; height: 4px; border-radius: 2px; background: rgba(255,255,255,0.3);"></div>
                        </div>
                        <div style="padding: 6px 8px; display: flex; gap: 4px;">
                            <div id="preview-card1" style="flex: 1; height: 36px; border-radius: 3px; background: {{ $preview['card'] ?? '#2d3a45' }};"></div>
                            <div id="preview-card2" style="flex: 1; height: 36px; border-radius: 3px; background: {{ $preview['card'] ?? '#2d3a45' }};"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Available CSS Variables --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-list mr-2"></i>CSS Variables Reference</h3></div>
                <div class="card-body" style="font-size: 12px;">
                    <p class="text-muted mb-2">Override these CSS variables in your custom CSS to change the theme colors:</p>
                    <div style="background: #f4f6f9; border-radius: 4px; padding: 10px; font-family: monospace; font-size: 11px; line-height: 1.8;">
                        <strong class="d-block mb-1">Gray palette:</strong>
                        --color-gray-50<br>
                        --color-gray-100<br>
                        --color-gray-200<br>
                        --color-gray-300<br>
                        --color-gray-400<br>
                        --color-gray-500<br>
                        --color-gray-600<br>
                        --color-gray-700<br>
                        --color-gray-800<br>
                        --color-gray-900<br>
                        --color-gray-950<br>
                        <strong class="d-block mt-2 mb-1">Accent colors:</strong>
                        --color-cyan-400<br>
                        --color-cyan-500<br>
                        --color-cyan-600<br>
                        --color-cyan-700
                    </div>
                    <p class="text-muted mt-2 mb-0">Wrap overrides in <code>:root { }</code>. You can also add any custom CSS rules.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> {{ $theme ? 'Update Theme' : 'Create Theme' }}</button>
        <a href="{{ route('admin.settings.index') }}" class="btn btn-default ml-2">Cancel</a>
    </div>
</form>

<script>
function generateSlug(name) {
    var slugField = document.getElementById('slug');
    @if(!$theme)
    slugField.value = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
    @endif
}

function updatePreview() {
    var bg = document.getElementById('preview_bg').value;
    var card = document.getElementById('preview_card').value;
    var nav = document.getElementById('preview_nav').value;
    var accent = document.getElementById('preview_accent').value;

    document.getElementById('theme-preview').style.background = bg;
    document.getElementById('preview-nav').style.background = nav;
    document.getElementById('preview-accent-dot').style.background = accent;
    document.getElementById('preview-card1').style.background = card;
    document.getElementById('preview-card2').style.background = card;
}

// Handle Tab key in CSS editor
document.getElementById('css-editor').addEventListener('keydown', function(e) {
    if (e.key === 'Tab') {
        e.preventDefault();
        var start = this.selectionStart;
        var end = this.selectionEnd;
        this.value = this.value.substring(0, start) + '    ' + this.value.substring(end);
        this.selectionStart = this.selectionEnd = start + 4;
    }
});
</script>

</x-admin-layout>
