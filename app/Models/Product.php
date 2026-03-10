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
        'extension', 'extension_config',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'setup_fee' => 'decimal:2',
            'is_active' => 'boolean',
            'extension_config' => 'array',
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
