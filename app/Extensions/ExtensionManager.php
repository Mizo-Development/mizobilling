<?php

namespace App\Extensions;

class ExtensionManager
{
    protected static array $extensions = [];

    public static function register(ServerExtension $extension): void
    {
        static::$extensions[$extension->getId()] = $extension;
    }

    public static function all(): array
    {
        return static::$extensions;
    }

    public static function get(string $id): ?ServerExtension
    {
        return static::$extensions[$id] ?? null;
    }

    public static function enabled(): array
    {
        return array_filter(static::$extensions, fn($ext) => $ext->isEnabled());
    }

    public static function configured(): array
    {
        return array_filter(static::$extensions, fn($ext) => $ext->isConfigured());
    }

    public static function forProduct(\App\Models\Product $product): ?ServerExtension
    {
        if (!$product->extension) return null;
        $ext = static::get($product->extension);
        return ($ext && $ext->isConfigured()) ? $ext : null;
    }

    public static function boot(): void
    {
        // Auto-discover extensions in app/Extensions/Servers/
        $serversPath = app_path('Extensions/Servers');
        if (!is_dir($serversPath)) return;

        foreach (scandir($serversPath) as $dir) {
            if ($dir === '.' || $dir === '..') continue;
            $className = "App\\Extensions\\Servers\\{$dir}\\{$dir}Extension";
            if (class_exists($className)) {
                static::register(new $className());
            }
        }
    }
}
