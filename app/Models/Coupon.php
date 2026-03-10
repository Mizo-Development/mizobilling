<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'max_uses', 'uses',
        'max_uses_per_user', 'recurring', 'product_ids',
        'starts_at', 'expires_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'product_ids' => 'array',
            'recurring' => 'boolean',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function couponUses(): HasMany
    {
        return $this->hasMany(CouponUse::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()));
    }

    /**
     * Check whether this coupon can be used, optionally for a specific user/product.
     */
    public function isValid(?int $userId = null, ?int $productId = null): bool
    {
        if (!$this->is_active) return false;

        if ($this->starts_at && $this->starts_at->isFuture()) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;

        if ($this->max_uses !== null && $this->uses >= $this->max_uses) return false;

        if ($userId !== null && $this->max_uses_per_user !== null) {
            $userUses = $this->couponUses()->where('user_id', $userId)->count();
            if ($userUses >= $this->max_uses_per_user) return false;
        }

        if ($productId !== null && !empty($this->product_ids)) {
            if (!in_array($productId, $this->product_ids)) return false;
        }

        return true;
    }

    /**
     * Calculate discount amount for a given price.
     */
    public function calculateDiscount(float $price): float
    {
        if ($this->type === 'percentage') {
            return round($price * min($this->value, 100) / 100, 2);
        }

        return round(min((float) $this->value, $price), 2);
    }
}
