<?php

namespace App\Jobs;

use App\Extensions\ExtensionManager;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProvisionServer implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(
        public Service $service,
        public Product $product,
    ) {}

    public function handle(): void
    {
        $ext = ExtensionManager::forProduct($this->product);
        if (!$ext) return;

        try {
            $ext->create($this->service, $this->product);
            $this->service->update(['status' => 'active']);
            Log::info("ProvisionServer: service #{$this->service->id} provisioned via {$ext->getName()}");
        } catch (\Exception $e) {
            Log::error("ProvisionServer: service #{$this->service->id} failed — {$e->getMessage()}");
            throw $e; // Let queue retry
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::error("ProvisionServer: service #{$this->service->id} permanently failed — {$e->getMessage()}");
        $this->service->update(['status' => 'error']);
    }
}
