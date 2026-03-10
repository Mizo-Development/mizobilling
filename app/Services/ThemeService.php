<?php

namespace App\Services;

use App\Models\CustomTheme;
use App\Models\Setting;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

class ThemeService
{
    /**
     * Return all available themes merged: built-in + file-discovered + DB.
     */
    public static function all(): array
    {
        return array_merge(
            static::builtIn(),
            static::discoverFileThemes(),
            static::dbThemes()
        );
    }

    /**
     * The 5 hardcoded built-in themes.
     */
    public static function builtIn(): array
    {
        return [
            'pterodactyl' => [
                'name' => 'Pterodactyl',
                'description' => 'Classic dark panel — blueish grays, cyan accents',
                'preview' => ['bg' => '#131a20', 'card' => '#2d3a45', 'nav' => '#192029', 'accent' => '#0891b2'],
                'overrides' => [],
                'source' => 'built-in',
            ],
            'midnight' => [
                'name' => 'Midnight',
                'description' => 'Deep indigo-purple with violet accents',
                'preview' => ['bg' => '#0f0e23', 'card' => '#282548', 'nav' => '#17153b', 'accent' => '#8b5cf6'],
                'overrides' => [
                    '--color-gray-50' => 'hsl(245, 20%, 97%)',
                    '--color-gray-100' => 'hsl(243, 14%, 90%)',
                    '--color-gray-200' => 'hsl(241, 13%, 80%)',
                    '--color-gray-300' => 'hsl(240, 11%, 65%)',
                    '--color-gray-400' => 'hsl(239, 9%, 52%)',
                    '--color-gray-500' => 'hsl(239, 11%, 42%)',
                    '--color-gray-600' => 'hsl(240, 14%, 34%)',
                    '--color-gray-700' => 'hsl(241, 19%, 27%)',
                    '--color-gray-800' => 'hsl(242, 23%, 21%)',
                    '--color-gray-900' => 'hsl(243, 28%, 15%)',
                    '--color-gray-950' => '#0f0e23',
                    '--color-cyan-400' => '#a78bfa',
                    '--color-cyan-500' => '#8b5cf6',
                    '--color-cyan-600' => '#7c3aed',
                    '--color-cyan-700' => '#6d28d9',
                ],
                'source' => 'built-in',
            ],
            'emerald' => [
                'name' => 'Emerald',
                'description' => 'Green-tinted dark with emerald accents',
                'preview' => ['bg' => '#0a1f18', 'card' => '#1a3d30', 'nav' => '#112b22', 'accent' => '#10b981'],
                'overrides' => [
                    '--color-gray-50' => 'hsl(160, 20%, 97%)',
                    '--color-gray-100' => 'hsl(158, 12%, 90%)',
                    '--color-gray-200' => 'hsl(156, 11%, 80%)',
                    '--color-gray-300' => 'hsl(155, 9%, 65%)',
                    '--color-gray-400' => 'hsl(154, 8%, 52%)',
                    '--color-gray-500' => 'hsl(154, 10%, 42%)',
                    '--color-gray-600' => 'hsl(155, 13%, 34%)',
                    '--color-gray-700' => 'hsl(156, 17%, 26%)',
                    '--color-gray-800' => 'hsl(157, 21%, 20%)',
                    '--color-gray-900' => 'hsl(158, 26%, 14%)',
                    '--color-gray-950' => '#0a1f18',
                    '--color-cyan-400' => '#34d399',
                    '--color-cyan-500' => '#10b981',
                    '--color-cyan-600' => '#059669',
                    '--color-cyan-700' => '#047857',
                ],
                'source' => 'built-in',
            ],
            'rose' => [
                'name' => 'Rose',
                'description' => 'Warm dark tones with rose-pink accents',
                'preview' => ['bg' => '#1f0a13', 'card' => '#3d1a28', 'nav' => '#2b111d', 'accent' => '#f43f5e'],
                'overrides' => [
                    '--color-gray-50' => 'hsl(350, 15%, 97%)',
                    '--color-gray-100' => 'hsl(348, 10%, 90%)',
                    '--color-gray-200' => 'hsl(346, 9%, 80%)',
                    '--color-gray-300' => 'hsl(345, 8%, 65%)',
                    '--color-gray-400' => 'hsl(344, 7%, 52%)',
                    '--color-gray-500' => 'hsl(344, 9%, 42%)',
                    '--color-gray-600' => 'hsl(345, 12%, 34%)',
                    '--color-gray-700' => 'hsl(346, 16%, 27%)',
                    '--color-gray-800' => 'hsl(347, 20%, 21%)',
                    '--color-gray-900' => 'hsl(348, 25%, 15%)',
                    '--color-gray-950' => '#1f0a13',
                    '--color-cyan-400' => '#fb7185',
                    '--color-cyan-500' => '#f43f5e',
                    '--color-cyan-600' => '#e11d48',
                    '--color-cyan-700' => '#be123c',
                ],
                'source' => 'built-in',
            ],
            'slate' => [
                'name' => 'Slate',
                'description' => 'Clean neutral gray with blue accents',
                'preview' => ['bg' => '#0f172a', 'card' => '#1e293b', 'nav' => '#0f172a', 'accent' => '#3b82f6'],
                'overrides' => [
                    '--color-gray-50' => '#f8fafc',
                    '--color-gray-100' => '#f1f5f9',
                    '--color-gray-200' => '#e2e8f0',
                    '--color-gray-300' => '#cbd5e1',
                    '--color-gray-400' => '#94a3b8',
                    '--color-gray-500' => '#64748b',
                    '--color-gray-600' => '#475569',
                    '--color-gray-700' => '#334155',
                    '--color-gray-800' => '#1e293b',
                    '--color-gray-900' => '#0f172a',
                    '--color-gray-950' => '#020617',
                    '--color-cyan-400' => '#60a5fa',
                    '--color-cyan-500' => '#3b82f6',
                    '--color-cyan-600' => '#2563eb',
                    '--color-cyan-700' => '#1d4ed8',
                ],
                'source' => 'built-in',
            ],
        ];
    }

    /**
     * Scan the themes/ directory for file-based themes with theme.json.
     */
    public static function discoverFileThemes(): array
    {
        $themesDir = base_path('themes');
        $themes = [];

        if (!is_dir($themesDir)) {
            return $themes;
        }

        foreach (File::directories($themesDir) as $dir) {
            $jsonPath = $dir . '/theme.json';
            if (!file_exists($jsonPath)) {
                continue;
            }

            $meta = json_decode(file_get_contents($jsonPath), true);
            if (!$meta || empty($meta['slug'])) {
                continue;
            }

            $slug = $meta['slug'];
            $themes[$slug] = [
                'name' => $meta['name'] ?? $slug,
                'description' => $meta['description'] ?? '',
                'author' => $meta['author'] ?? null,
                'author_url' => $meta['author_url'] ?? null,
                'version' => $meta['version'] ?? '1.0.0',
                'preview' => $meta['preview'] ?? ['bg' => '#131a20', 'card' => '#2d3a45', 'nav' => '#192029', 'accent' => '#0891b2'],
                'hooks' => $meta['hooks'] ?? [],
                'overrides' => [],
                'source' => 'file',
                'path' => $dir,
            ];
        }

        return $themes;
    }

    /**
     * Load themes stored in the custom_themes database table.
     */
    public static function dbThemes(): array
    {
        $themes = [];

        try {
            foreach (CustomTheme::all() as $theme) {
                $themes[$theme->slug] = [
                    'name' => $theme->name,
                    'description' => $theme->description ?? '',
                    'author' => $theme->author ?? null,
                    'preview' => $theme->preview ?? ['bg' => '#131a20', 'card' => '#2d3a45', 'nav' => '#192029', 'accent' => '#0891b2'],
                    'overrides' => [],
                    'source' => 'database',
                    'db_id' => $theme->id,
                    'css_raw' => $theme->css ?? '',
                ];
            }
        } catch (\Exception $e) {
            // Table may not exist yet during migrations
        }

        return $themes;
    }

    /**
     * Get the currently active theme slug.
     */
    public static function active(): string
    {
        return Setting::get('theme', 'pterodactyl');
    }

    /**
     * Generate CSS for the active theme.
     */
    public static function css(): string
    {
        $themes = static::all();
        $key = static::active();
        $theme = $themes[$key] ?? null;

        if (!$theme) {
            return '';
        }

        // Built-in theme: generate CSS from overrides array
        if (($theme['source'] ?? '') === 'built-in') {
            if (empty($theme['overrides'])) {
                return '';
            }
            $props = '';
            foreach ($theme['overrides'] as $prop => $val) {
                $props .= "{$prop}:{$val};";
            }
            return ":root{{$props}}";
        }

        // File-based theme: read theme.css from disk
        if (($theme['source'] ?? '') === 'file') {
            $cssPath = ($theme['path'] ?? base_path("themes/{$key}")) . '/css/theme.css';
            if (file_exists($cssPath)) {
                return file_get_contents($cssPath);
            }
            return '';
        }

        // Database theme: return stored CSS
        if (($theme['source'] ?? '') === 'database') {
            return $theme['css_raw'] ?? '';
        }

        return '';
    }

    /**
     * Prepend the active theme's views directory to the view finder.
     */
    public static function registerViews(): void
    {
        $activeTheme = static::active();
        $allThemes = static::all();
        $theme = $allThemes[$activeTheme] ?? null;

        if (!$theme || ($theme['source'] ?? '') === 'database') {
            return;
        }

        $themePath = base_path("themes/{$activeTheme}/views");
        if (is_dir($themePath)) {
            app('view')->getFinder()->prependLocation($themePath);
        }
    }

    /**
     * Register the active theme's components directory for Blade anonymous components.
     */
    public static function registerComponents(): void
    {
        $activeTheme = static::active();
        $allThemes = static::all();
        $theme = $allThemes[$activeTheme] ?? null;

        if (!$theme || ($theme['source'] ?? '') === 'database') {
            return;
        }

        $componentPath = base_path("themes/{$activeTheme}/components");
        if (is_dir($componentPath)) {
            Blade::anonymousComponentPath($componentPath, 'theme');
        }
    }

    /**
     * Render a named hook point from the active file theme's hooks config.
     */
    public static function renderHook(string $name): string
    {
        $activeTheme = static::active();
        $allThemes = static::all();
        $theme = $allThemes[$activeTheme] ?? null;

        if (!$theme || ($theme['source'] ?? '') !== 'file') {
            return '';
        }

        $hooks = $theme['hooks'] ?? [];
        if (empty($hooks[$name])) {
            return '';
        }

        $partial = $hooks[$name];
        $viewPath = base_path("themes/{$activeTheme}/views/{$partial}");

        if (!file_exists($viewPath)) {
            return '';
        }

        try {
            return View::file($viewPath)->render();
        } catch (\Exception $e) {
            return '';
        }
    }

    /**
     * Generate a URL for a theme's static asset.
     */
    public static function assetUrl(string $path): string
    {
        return url("theme-assets/{$path}");
    }
}
