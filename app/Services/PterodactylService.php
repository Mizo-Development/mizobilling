<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Service;
use App\Models\Product;

class PterodactylService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('pterodactyl.url'), '/');
        $this->apiKey = config('pterodactyl.api_key');
    }

    public static function isEnabled(): bool
    {
        return config('pterodactyl.enabled')
            && !empty(config('pterodactyl.url'))
            && !empty(config('pterodactyl.api_key'));
    }

    protected function request(string $method, string $endpoint, array $data = [])
    {
        $url = $this->baseUrl . '/api/application' . $endpoint;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->$method($url, $data);

        if ($response->failed()) {
            $body = $response->json();
            $errors = data_get($body, 'errors.0.detail', $response->body());
            Log::error("Pterodactyl API error [{$method} {$endpoint}]: {$errors}", [
                'status' => $response->status(),
                'body' => $body,
            ]);
            throw new \Exception("Pterodactyl API error: {$errors}");
        }

        return $response->json();
    }

    // ── Nodes ──────────────────────────────────────────

    public function listNodes(): array
    {
        $result = $this->request('get', '/nodes');
        return collect($result['data'] ?? [])->map(fn($n) => [
            'id' => $n['attributes']['id'],
            'name' => $n['attributes']['name'],
            'location' => $n['attributes']['location_id'],
            'memory' => $n['attributes']['memory'],
            'disk' => $n['attributes']['disk'],
        ])->all();
    }

    public function getNodeAllocations(int $nodeId): array
    {
        $allocations = [];
        $page = 1;
        do {
            $result = $this->request('get', "/nodes/{$nodeId}/allocations?page={$page}");
            foreach ($result['data'] ?? [] as $a) {
                if (!$a['attributes']['assigned']) {
                    $allocations[] = [
                        'id' => $a['attributes']['id'],
                        'ip' => $a['attributes']['ip'],
                        'port' => $a['attributes']['port'],
                    ];
                }
            }
            $page++;
        } while (($result['meta']['pagination']['current_page'] ?? 0) < ($result['meta']['pagination']['total_pages'] ?? 0));

        return $allocations;
    }

    // ── Nests & Eggs ───────────────────────────────────

    public function listNests(): array
    {
        $result = $this->request('get', '/nests');
        return collect($result['data'] ?? [])->map(fn($n) => [
            'id' => $n['attributes']['id'],
            'name' => $n['attributes']['name'],
            'description' => $n['attributes']['description'] ?? '',
        ])->all();
    }

    public function listEggs(int $nestId): array
    {
        $result = $this->request('get', "/nests/{$nestId}/eggs?include=variables");
        return collect($result['data'] ?? [])->map(fn($e) => [
            'id' => $e['attributes']['id'],
            'name' => $e['attributes']['name'],
            'docker_image' => $e['attributes']['docker_image'],
            'startup' => $e['attributes']['startup'],
            'description' => $e['attributes']['description'] ?? '',
            'variables' => collect($e['attributes']['relationships']['variables']['data'] ?? [])->map(fn($v) => [
                'env_variable' => $v['attributes']['env_variable'],
                'name' => $v['attributes']['name'],
                'default_value' => $v['attributes']['default_value'],
                'description' => $v['attributes']['description'] ?? '',
                'rules' => $v['attributes']['rules'] ?? '',
            ])->all(),
        ])->all();
    }

    public function getEgg(int $nestId, int $eggId): array
    {
        $result = $this->request('get', "/nests/{$nestId}/eggs/{$eggId}?include=variables");
        $e = $result['attributes'];
        return [
            'id' => $e['id'],
            'name' => $e['name'],
            'docker_image' => $e['docker_image'],
            'startup' => $e['startup'],
            'variables' => collect($e['relationships']['variables']['data'] ?? [])->map(fn($v) => [
                'env_variable' => $v['attributes']['env_variable'],
                'name' => $v['attributes']['name'],
                'default_value' => $v['attributes']['default_value'],
            ])->all(),
        ];
    }

    // ── Locations ──────────────────────────────────────

    public function listLocations(): array
    {
        $result = $this->request('get', '/locations');
        return collect($result['data'] ?? [])->map(fn($l) => [
            'id' => $l['attributes']['id'],
            'short' => $l['attributes']['short'],
            'long' => $l['attributes']['long'],
        ])->all();
    }

    // ── Users ──────────────────────────────────────────

    public function findOrCreateUser(string $email, string $username, string $firstName, string $lastName): int
    {
        // Try to find existing user by email
        $result = $this->request('get', '/users?filter[email]=' . urlencode($email));
        if (!empty($result['data'])) {
            return $result['data'][0]['attributes']['id'];
        }

        // Create new user
        $result = $this->request('post', '/users', [
            'email' => $email,
            'username' => $username,
            'first_name' => $firstName,
            'last_name' => $lastName,
        ]);

        return $result['attributes']['id'];
    }

    // ── Servers ────────────────────────────────────────

    public function createServer(Service $service, Product $product, int $pteroUserId): int
    {
        $nodeId = $product->pterodactyl_node_id;
        $allocations = $this->getNodeAllocations($nodeId);

        if (empty($allocations)) {
            throw new \Exception('No available allocations on the selected node.');
        }

        $allocation = $allocations[0];

        $environment = $product->pterodactyl_environment ?? [];
        if (is_string($environment)) {
            $environment = json_decode($environment, true) ?? [];
        }

        $payload = [
            'name' => $service->hostname ?: ($product->name . ' #' . $service->id),
            'user' => $pteroUserId,
            'egg' => $product->pterodactyl_egg_id,
            'docker_image' => $product->pterodactyl_docker_image ?: 'ghcr.io/pterodactyl/yolks:java_17',
            'startup' => $product->pterodactyl_startup ?: '',
            'environment' => $environment,
            'limits' => [
                'memory' => $product->pterodactyl_memory_limit,
                'swap' => $product->pterodactyl_swap_limit,
                'disk' => $product->pterodactyl_disk_limit,
                'io' => $product->pterodactyl_io_limit,
                'cpu' => $product->pterodactyl_cpu_limit,
            ],
            'feature_limits' => [
                'databases' => $product->pterodactyl_database_limit,
                'allocations' => $product->pterodactyl_allocation_limit,
                'backups' => $product->pterodactyl_backup_limit,
            ],
            'allocation' => [
                'default' => $allocation['id'],
            ],
        ];

        $result = $this->request('post', '/servers', $payload);
        $serverId = $result['attributes']['id'];

        // Update service with Pterodactyl server ID and IP info
        $service->update([
            'pterodactyl_server_id' => $serverId,
            'ip_address' => $allocation['ip'] . ':' . $allocation['port'],
        ]);

        Log::info("Pterodactyl server created: ID {$serverId} for service #{$service->id}");

        return $serverId;
    }

    public function suspendServer(int $serverId): void
    {
        $this->request('post', "/servers/{$serverId}/suspend");
        Log::info("Pterodactyl server {$serverId} suspended");
    }

    public function unsuspendServer(int $serverId): void
    {
        $this->request('post', "/servers/{$serverId}/unsuspend");
        Log::info("Pterodactyl server {$serverId} unsuspended");
    }

    public function deleteServer(int $serverId, bool $force = false): void
    {
        $endpoint = "/servers/{$serverId}" . ($force ? '/force' : '');
        $this->request('delete', $endpoint);
        Log::info("Pterodactyl server {$serverId} deleted" . ($force ? ' (forced)' : ''));
    }

    public function getServer(int $serverId): array
    {
        $result = $this->request('get', "/servers/{$serverId}?include=allocations");
        $s = $result['attributes'];
        return [
            'id' => $s['id'],
            'identifier' => $s['identifier'],
            'name' => $s['name'],
            'status' => $s['status'],
            'suspended' => $s['suspended'],
            'limits' => $s['limits'] ?? [],
            'feature_limits' => $s['feature_limits'] ?? [],
            'user' => $s['user'],
        ];
    }

    public function reinstallServer(int $serverId): void
    {
        $this->request('post', "/servers/{$serverId}/reinstall");
        Log::info("Pterodactyl server {$serverId} reinstalled");
    }

    // ── Connection Test ────────────────────────────────

    public function testConnection(): bool
    {
        try {
            $this->request('get', '/nodes');
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
