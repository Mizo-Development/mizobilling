<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview: {{ $template->name }} — {{ config('app.name') }}</title>
    <style>
        body { margin: 0; padding: 0; background: #e9ecef; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .preview-bar { background: #343a40; color: #fff; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
        .preview-bar h4 { margin: 0; font-size: 14px; }
        .preview-bar .meta { font-size: 12px; color: #adb5bd; }
        .preview-bar a { color: #69b3ff; text-decoration: none; font-size: 13px; }
        .preview-subject { background: #fff; border-bottom: 1px solid #dee2e6; padding: 16px 24px; }
        .preview-subject strong { color: #333; }
        .preview-body { padding: 24px; }
        iframe { border: none; width: 100%; min-height: 600px; background: #fff; border-radius: 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="preview-bar">
        <div>
            <h4><i class="fas fa-eye"></i> Email Preview: {{ $template->name }}</h4>
            <div class="meta">Slug: {{ $template->slug }} &middot; {{ $template->is_active ? 'Active' : 'Disabled' }}</div>
        </div>
        <a href="{{ route('admin.email-templates.edit', $template) }}">&larr; Back to Editor</a>
    </div>

    <div class="preview-subject">
        <strong>Subject:</strong> {{ $subject }}
    </div>

    <div class="preview-body">
        <iframe id="preview-frame" srcdoc="{{ e($body) }}"></iframe>
    </div>

    <script>
        // Auto-resize iframe to content height
        const iframe = document.getElementById('preview-frame');
        iframe.addEventListener('load', function() {
            try {
                iframe.style.height = iframe.contentDocument.documentElement.scrollHeight + 40 + 'px';
            } catch(e) {}
        });
    </script>
</body>
</html>
