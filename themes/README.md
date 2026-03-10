# MizoBilling Theme Development Guide

Create fully custom themes for the MizoBilling client area with view overrides, custom CSS, Blade components, hook-based content injection, and static assets.

## Quick Start

1. Create a directory under `themes/` with your theme slug:
   ```
   themes/my-theme/
   ```
2. Add a `theme.json` metadata file
3. Add your customizations (CSS, views, components, assets)
4. Go to **Admin → Settings** and select your theme

## Directory Structure

```
themes/my-theme/
├── theme.json              # Required: theme metadata
├── css/
│   └── theme.css           # Custom CSS (injected after Vite assets)
├── views/                  # Blade view overrides (mirrors resources/views/)
│   ├── layouts/
│   │   └── app.blade.php   # Override the main layout
│   ├── dashboard.blade.php # Override the dashboard page
│   └── partials/
│       └── my-partial.blade.php
├── components/             # Custom Blade anonymous components
│   └── my-widget.blade.php
└── assets/                 # Static files (images, fonts, JS)
    ├── img/
    │   └── logo.png
    └── fonts/
        └── custom.woff2
```

## theme.json Schema

```json
{
    "name": "My Theme",
    "slug": "my-theme",
    "author": "Your Name",
    "author_url": "https://example.com",
    "version": "1.0.0",
    "description": "A short description of your theme",
    "preview": {
        "bg": "#0a1628",
        "card": "#1a2d4a",
        "nav": "#0f1f38",
        "accent": "#38bdf8"
    },
    "hooks": {
        "after-nav": "partials/announcement.blade.php",
        "before-footer": "partials/sponsors.blade.php"
    }
}
```

### Fields

| Field        | Required | Description                                           |
|-------------|----------|-------------------------------------------------------|
| `name`      | Yes      | Display name shown in the theme selector              |
| `slug`      | Yes      | Unique identifier, must match the directory name      |
| `author`    | No       | Theme author name                                     |
| `author_url`| No       | Link to author's website                              |
| `version`   | No       | Semantic version string                               |
| `description`| No      | Short description shown in the theme selector         |
| `preview`   | No       | Colors for the theme selector preview card            |
| `hooks`     | No       | Map of hook names to Blade partial paths (relative to `views/`) |

### Preview Colors

The `preview` object controls how the theme card looks in the admin settings page:

- `bg` — Background color of the preview
- `card` — Card/content area color
- `nav` — Navigation bar color
- `accent` — Accent color (logo dot, active indicator)

## View Overrides

Place Blade files in `views/` mirroring the structure of `resources/views/`. Your theme views are loaded **before** the default views, so they take priority.

### Example: Override the Dashboard

```
themes/my-theme/views/dashboard.blade.php
```

This will be used instead of `resources/views/dashboard.blade.php`.

### Example: Override the Main Layout

```
themes/my-theme/views/layouts/app.blade.php
```

> **Note:** If you override the main layout, make sure to include the hook render points (see Hook Points below) so other theme features continue to work.

## Custom Components

Place Blade anonymous components in `components/`. They are registered under the `theme` namespace.

### Example

**File:** `themes/my-theme/components/alert-box.blade.php`

```blade
@props(['type' => 'info'])

<div class="alert alert-{{ $type }}">
    {{ $slot }}
</div>
```

**Usage in any Blade view:**

```blade
<x-theme::alert-box type="warning">
    This is a warning message!
</x-theme::alert-box>
```

## Hook Points

Hooks let you inject content at specific positions in the layout without overriding entire views. Define hooks in `theme.json` mapping hook names to partial view paths.

### Available Hook Points

| Hook Name        | Location                              |
|-----------------|---------------------------------------|
| `head`          | Inside `<head>`, before closing tag   |
| `body-start`    | Right after `<body>` opening tag      |
| `after-nav`     | After the navigation bar              |
| `before-content`| Before the main content `{{ $slot }}` |
| `after-content` | After the main content `{{ $slot }}`  |
| `before-footer` | Before the footer                     |
| `body-end`      | Before `</body>` closing tag          |

### Example

**theme.json:**
```json
{
    "hooks": {
        "after-nav": "partials/announcement.blade.php",
        "before-footer": "partials/sponsors.blade.php"
    }
}
```

**themes/my-theme/views/partials/announcement.blade.php:**
```blade
<div class="bg-blue-600 text-white text-center py-2 text-sm">
    🎉 Special offer: 50% off all plans this week!
</div>
```

## CSS Injection

Place your CSS in `css/theme.css`. It is loaded **after** Vite-compiled assets, so it can override any existing CSS variable or add new rules.

### Overriding CSS Variables

The panel uses CSS custom properties for its color palette. Override them in `:root`:

```css
:root {
    /* Gray palette (background, cards, borders) */
    --color-gray-50:  #f0f7ff;
    --color-gray-100: #dbeafe;
    --color-gray-200: #b8d4f0;
    --color-gray-300: #7ba8d4;
    --color-gray-400: #4a7fb5;
    --color-gray-500: #2e6499;
    --color-gray-600: #1e4d7e;
    --color-gray-700: #163a61;
    --color-gray-800: #1a2d4a;
    --color-gray-900: #0f1f38;
    --color-gray-950: #0a1628;

    /* Accent colors (buttons, links, highlights) */
    --color-cyan-400: #7dd3fc;
    --color-cyan-500: #38bdf8;
    --color-cyan-600: #0ea5e9;
    --color-cyan-700: #0284c7;
}
```

You can also add custom rules for specific elements:

```css
/* Rounded cards */
.dark .page-content [class*="bg-gray-800"] {
    border-radius: 12px;
}

/* Gradient navigation */
.dark nav.shadow-md {
    background: linear-gradient(135deg, #0f1f38, #122848) !important;
}
```

## Static Assets

Place images, fonts, JavaScript, or any static files in `assets/`. They are served via the `/theme-assets/` URL path.

### Example

**File:** `themes/my-theme/assets/img/logo.png`

**Access via URL:** `/theme-assets/img/logo.png`

**Usage in Blade:**

```blade
<img src="{{ \App\Services\ThemeService::assetUrl('img/logo.png') }}" alt="Logo">
```

Or directly:

```html
<img src="/theme-assets/img/logo.png" alt="Logo">
```

## Complete Example

See the included `ocean-breeze` theme for a working example that demonstrates:

- Custom CSS color palette overrides
- An announcement bar via the `after-nav` hook
- A custom `<x-theme::info-card>` component
- Proper `theme.json` configuration

```
themes/ocean-breeze/
├── theme.json
├── css/
│   └── theme.css
├── views/
│   └── partials/
│       └── announcement-bar.blade.php
├── components/
│   └── info-card.blade.php
└── assets/
    └── img/
```
