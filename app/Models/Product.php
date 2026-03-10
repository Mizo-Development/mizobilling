<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'price', 'setup_fee',
        'billing_cycle', 'cpu', 'ram', 'disk', 'bandwidth',
        'stock', 'is_active', 'sort_order',
        'pterodactyl_egg_id', 'pterodactyl_nest_id', 'pterodactyl_node_id',
        'pterodactyl_docker_image', 'pterodactyl_startup', 'pterodactyl_environment',
        'pterodactyl_cpu_limit', 'pterodactyl_memory_limit', 'pterodactyl_disk_limit',
        'pterodactyl_io_limit', 'pterodactyl_swap_limit',
        'pterodactyl_database_limit', 'pterodactyl_allocation_limit', 'pterodactyl_backup_limit',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'setup_fee' => 'decimal:2',
            'is_active' => 'boolean',
            'pterodactyl_environment' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function inStock(): bool
    {
        return $this->stock === -1 || $this->stock > 0;
    }

    public function stockDisplay(): string
    {
        return $this->stock === -1 ? '∞' : (string) $this->stock;
    }
}
