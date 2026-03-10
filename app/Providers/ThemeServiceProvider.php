<?php

namespace App\Providers;

use App\Services\ThemeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ThemeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        ThemeService::registerViews();
        ThemeService::registerComponents();

        $this->registerAssetRoute();
    }

    protected function registerAssetRoute(): void
    {
        Route::get('theme-assets/{path}', function (string $path) {
            $activeTheme = ThemeService::active();
            $filePath = base_path("themes/{$activeTheme}/assets/{$path}");

            if (!file_exists($filePath) || !is_file($filePath)) {
                abort(404);
            }

            // Prevent directory traversal
            $realBase = realpath(base_path("themes/{$activeTheme}/assets"));
            $realFile = realpath($filePath);
            if (!$realBase || !$realFile || !str_starts_with($realFile, $realBase)) {
                abort(404);
            }

            $mimeTypes = [
                'css' => 'text/css',
                'js' => 'application/javascript',
                'json' => 'application/json',
                'png' => 'image/png',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'gif' => 'image/gif',
                'svg' => 'image/svg+xml',
                'ico' => 'image/x-icon',
                'webp' => 'image/webp',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf' => 'font/ttf',
                'eot' => 'application/vnd.ms-fontobject',
                'otf' => 'font/otf',
            ];

            $ext = strtolower(pathinfo($realFile, PATHINFO_EXTENSION));
            $mime = $mimeTypes[$ext] ?? mime_content_type($realFile) ?: 'application/octet-stream';

            return new BinaryFileResponse($realFile, 200, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=86400',
            ]);
        })->where('path', '.*')->name('theme.asset');
    }
}
