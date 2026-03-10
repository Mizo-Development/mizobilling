<?php

namespace App\Extensions;

use App\Models\Product;
use App\Models\Service;

abstract class ServerExtension
{
    // ── Identity ───────────────────────────────────────

    abstract public function getId(): string;
    abstract public function getName(): string;
    abstract public function getDescription(): string;

    public function getIcon(): string
    {
        return 'fas fa-puzzle-piece';
    }

    // ── Settings (stored in `settings` table) ──────────

    abstract public function getSettingsFields(): array;

    public function getSettingKey(string $key): string
    {
        return 'ext.' . $this->getId() . '.' . $key;
    }

    public function getSetting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::get($this->getSettingKey($key), $default);
    }

    public function setSetting(string $key, mixed $value): void
    {
        \App\Models\Setting::set($this->getSettingKey($key), $value);
    }

    public function isEnabled(): bool
    {
        return \App\Models\Setting::getBool($this->getSettingKey('enabled'));
    }

    public function isConfigured(): bool
    {
        return $this->isEnabled();
    }

    public function saveSettings(array $data): void
    {
        foreach ($this->getSettingsFields() as $field) {
            $key = $field['name'];
            if ($field['type'] === 'toggle') {
                $this->setSetting($key, isset($data[$key]) ? '1' : '0');
            } elseif ($field['type'] === 'password') {
                if (!empty($data[$key])) {
                    $this->setSetting($key, $data[$key]);
                }
            } else {
                $this->setSetting($key, $data[$key] ?? '');
            }
        }
    }

    // ── Product configuration ──────────────────────────

    abstract public function getProductConfigFields(): array;

    public function getProductConfigView(Product $product = null): string
    {
        return 'extensions.' . $this->getId() . '.product-config';
    }

    public function getProductConfigData(Product $product = null): array
    {
        return [];
    }

    public function validateProductConfig(array $data): array
    {
        return $data;
    }

    // ── Server lifecycle ───────────────────────────────

    abstract public function create(Service $service, Product $product): ?string;
    abstract public function suspend(Service $service): void;
    abstract public function unsuspend(Service $service): void;
    abstract public function terminate(Service $service): void;

    public function getServerInfo(Service $service): ?array
    {
        return null;
    }

    public function getServerInfoView(): string
    {
        return 'extensions.' . $this->getId() . '.server-info';
    }

    // ── Connection test ────────────────────────────────

    abstract public function testConnection(): array;

    // ── Custom API routes data ─────────────────────────

    public function apiHandler(string $action, array $params = []): mixed
    {
        return null;
    }
}
