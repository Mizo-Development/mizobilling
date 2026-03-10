<?php

namespace App\Extensions\Servers\Pterodactyl;

use App\Extensions\ServerExtension;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PterodactylExtension extends ServerExtension
{
    // ── Identity ───────────────────────────────────────

    public function getId(): string { return 'pterodactyl'; }
    public function getName(): string { return 'Pterodactyl'; }
    public function getDescription(): string { return 'Provision game servers via Pterodactyl Panel'; }
    public function getIcon(): string { return 'fas fa-dragon'; }

    // ── Settings ───────────────────────────────────────

    public function getSettingsFields(): array
    {
        return [
            ['name' => 'enabled', 'label' => 'Enable Pterodactyl', 'type' => 'toggle'],
            ['name' => 'url',     'label' => 'Panel URL', 'type' => 'url', 'placeholder' => 'https://panel.example.com', 'help' => 'Your Pterodactyl panel URL (no trailing slash)'],
            ['name' => 'api_key', 'label' => 'Application API Key', 'type' => 'password', 'placeholder' => 'ptla_xxxxxx...', 'help' => 'Generate at Pterodactyl → Admin → Application API'],
        ];
    }

    public function isConfigured(): bool
    {
        return $this->isEnabled()
            && !empty($this->getSetting('url'))
            && !empty($this->getSetting('api_key'));
    }

    // ── Product configuration ──────────────────────────

    public function getProductConfigFields(): array
    {
        return [
            'node_id', 'nest_id', 'egg_id',
            'docker_image', 'startup', 'environment',
            'cpu_limit', 'memory_limit', 'disk_limit',
            'swap_limit', 'io_limit',
            'database_limit', 'allocation_limit', 'backup_limit',
        ];
    }

    public function getProductConfigData(Product $product = null): array
    {
        $nodes = [];
        $nests = [];
        if ($this->isConfigured()) {
            try {
                $nodes = $this->listNodes();
                $nests = $this->listNests();
            } catch (\Exception $e) {
                // Silently fail — page still renders
            }
        }
        return compact('nodes', 'nests');
    }

    public function validateProductConfig(array $data): array
    {
        $clean = [];
        $clean['node_id'] = (int) ($data['node_id'] ?? 0) ?: null;
        $clean['nest_id'] = (int) ($data['nest_id'] ?? 0) ?: null;
        $clean['egg_id'] = (int) ($data['egg_id'] ?? 0) ?: null;
        $clean['docker_image'] = $data['docker_image'] ?? '';
        $clean['startup'] = $data['startup'] ?? '';

        $env = $data['environment'] ?? '';
        if (is_string($env) && !empty($env)) {
            $decoded = json_decode($env, true);
            $clean['environment'] = is_array($decoded) ? $decoded : [];
        } else {
            $clean['environment'] = is_array($env) ? $env : [];
        }

        $clean['cpu_limit'] = (int) ($data['cpu_limit'] ?? 100);
        $clean['memory_limit'] = (int) ($data['memory_limit'] ?? 1024);
        $clean['disk_limit'] = (int) ($data['disk_limit'] ?? 10240);
        $clean['swap_limit'] = (int) ($data['swap_limit'] ?? 0);
        $clean['io_limit'] = max(10, min(1000, (int) ($data['io_limit'] ?? 500)));
        $clean['database_limit'] = (int) ($data['database_limit'] ?? 1);
        $clean['allocation_limit'] = (int) ($data['allocation_limit'] ?? 1);
        $clean['backup_limit'] = (int) ($data['backup_limit'] ?? 1);

        return $clean;
    }

    // ── Server lifecycle ───────────────────────────────

    public function create(Service $service, Product $product): ?string
    {
        $config = $product->extension_config ?? [];
        $nodeId = $config['node_id'] ?? null;
        $eggId = $config['egg_id'] ?? null;

        if (!$nodeId || !$eggId) {
            throw new \Exception('Product missing Pterodactyl node or egg configuration.');
        }

        $allocations = $this->getNodeAllocations($nodeId);
        if (empty($allocations)) {
            throw new \Exception('No available allocations on the selected node.');
        }
        $alloc = $allocations[0];

        $user = $service->user;
        $nameParts = explode(' ', $user->name, 2);
        $pteroUserId = $this->findOrCreateUser(
            $user->email,
            strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $user->name)) . $user->id,
            $nameParts[0],
            $nameParts[1] ?? $nameParts[0]
        );

        $environment = $config['environment'] ?? [];

        // Auto-fill egg variable defaults if environment is empty
        if (empty($environment)) {
            $nestId = $config['nest_id'] ?? null;
            if ($nestId) {
                $eggData = $this->request('get', "/nests/{$nestId}/eggs/{$eggId}", ['include' => 'variables']);
                foreach ($eggData['attributes']['relationships']['variables']['data'] ?? [] as $v) {
                    $attrs = $v['attributes'];
                    $environment[$attrs['env_variable']] = $attrs['default_value'] ?? '';
                }
            }
        }

        $result = $this->request('post', '/servers', [
            'name' => $service->hostname ?: ($product->name . ' #' . $service->id),
            'user' => $pteroUserId,
            'egg' => $eggId,
            'docker_image' => $config['docker_image'] ?: 'ghcr.io/pterodactyl/yolks:java_17',
            'startup' => $config['startup'] ?? '',
            'environment' => $environment,
            'limits' => [
                'memory' => $config['memory_limit'] ?? 1024,
                'swap' => $config['swap_limit'] ?? 0,
                'disk' => $config['disk_limit'] ?? 10240,
                'io' => $config['io_limit'] ?? 500,
                'cpu' => $config['cpu_limit'] ?? 100,
            ],
            'feature_limits' => [
                'databases' => $config['database_limit'] ?? 1,
                'allocations' => $config['allocation_limit'] ?? 1,
                'backups' => $config['backup_limit'] ?? 1,
            ],
            'allocation' => ['default' => $alloc['id']],
        ]);

        $serverId = $result['attributes']['id'];

        $service->update([
            'external_id' => (string) $serverId,
            'ip_address' => $alloc['ip'] . ':' . $alloc['port'],
        ]);

        Log::info("Pterodactyl server #{$serverId} created for service #{$service->id}");
        return (string) $serverId;
    }

    public function suspend(Service $service): void
    {
        if ($id = $service->external_id) {
            $this->request('post', "/servers/{$id}/suspend");
            Log::info("Pterodactyl server {$id} suspended");
        }
    }

    public function unsuspend(Service $service): void
    {
        if ($id = $service->external_id) {
            $this->request('post', "/servers/{$id}/unsuspend");
            Log::info("Pterodactyl server {$id} unsuspended");
        }
    }

    public function terminate(Service $service): void
    {
        if ($id = $service->external_id) {
            $this->request('delete', "/servers/{$id}");
            Log::info("Pterodactyl server {$id} deleted");
        }
    }

    public function getServerInfo(Service $service): ?array
    {
        if (!$service->external_id) return null;
        try {
            $result = $this->request('get', "/servers/{$service->external_id}?include=allocations");
            $s = $result['attributes'];
            return [
                'id' => $s['id'],
                'identifier' => $s['identifier'],
                'name' => $s['name'],
                'suspended' => $s['suspended'],
                'limits' => $s['limits'] ?? [],
                'feature_limits' => $s['feature_limits'] ?? [],
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // ── Connection test ────────────────────────────────

    public function testConnection(): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Not configured. Add your Panel URL and API key.'];
        }
        try {
            $this->request('get', '/nodes');
            return ['success' => true, 'message' => 'Connected to Pterodactyl successfully!'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // ── Custom API handlers ────────────────────────────

    public function apiHandler(string $action, array $params = []): mixed
    {
        return match ($action) {
            'nests' => $this->listNests(),
            'nodes' => $this->listNodes(),
            'eggs' => $this->listEggs((int) ($params['nest_id'] ?? 0)),
            default => null,
        };
    }

    // ── Pterodactyl API helpers ────────────────────────

    protected function request(string $method, string $endpoint, array $data = [])
    {
        $url = rtrim((string) $this->getSetting('url'), '/') . '/api/application' . $endpoint;
        $apiKey = (string) $this->getSetting('api_key');

        $response = Http::timeout(15)->withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->$method($url, $data);

        if ($response->failed()) {
            $body = $response->json();
            $errors = data_get($body, 'errors.0.detail', $response->body());
            Log::error("Pterodactyl API [{$method} {$endpoint}]: {$errors}");
            throw new \Exception("Pterodactyl: {$errors}");
        }

        return $response->json();
    }

    public function listNodes(): array
    {
        return collect($this->request('get', '/nodes')['data'] ?? [])->map(fn($n) => [
            'id' => $n['attributes']['id'],
            'name' => $n['attributes']['name'],
            'memory' => $n['attributes']['memory'],
            'disk' => $n['attributes']['disk'],
        ])->all();
    }

    public function listNests(): array
    {
        return collect($this->request('get', '/nests')['data'] ?? [])->map(fn($n) => [
            'id' => $n['attributes']['id'],
            'name' => $n['attributes']['name'],
            'description' => $n['attributes']['description'] ?? '',
        ])->all();
    }

    public function listEggs(int $nestId): array
    {
        return collect($this->request('get', "/nests/{$nestId}/eggs?include=variables")['data'] ?? [])->map(fn($e) => [
            'id' => $e['attributes']['id'],
            'name' => $e['attributes']['name'],
            'docker_image' => $e['attributes']['docker_image'],
            'startup' => $e['attributes']['startup'],
            'variables' => collect($e['attributes']['relationships']['variables']['data'] ?? [])->map(fn($v) => [
                'env_variable' => $v['attributes']['env_variable'],
                'name' => $v['attributes']['name'],
                'default_value' => $v['attributes']['default_value'],
            ])->all(),
        ])->all();
    }

    protected function getNodeAllocations(int $nodeId): array
    {
        $page = 1;
        do {
            $result = $this->request('get', "/nodes/{$nodeId}/allocations?page={$page}");
            foreach ($result['data'] ?? [] as $a) {
                if (!$a['attributes']['assigned']) {
                    return [['id' => $a['attributes']['id'], 'ip' => $a['attributes']['ip'], 'port' => $a['attributes']['port']]];
                }
            }
            $page++;
        } while (($result['meta']['pagination']['current_page'] ?? 0) < ($result['meta']['pagination']['total_pages'] ?? 0));
        return [];
    }

    protected function findOrCreateUser(string $email, string $username, string $firstName, string $lastName): int
    {
        $result = $this->request('get', '/users?filter[email]=' . urlencode($email));
        if (!empty($result['data'])) {
            return $result['data'][0]['attributes']['id'];
        }
        $result = $this->request('post', '/users', [
            'email' => $email, 'username' => $username,
            'first_name' => $firstName, 'last_name' => $lastName,
        ]);
        return $result['attributes']['id'];
    }
}
