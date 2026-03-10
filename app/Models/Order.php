<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'product_id', 'billing_cycle',
        'amount', 'setup_fee', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'setup_fee' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function nextOrderNumber(): string
    {
        $last = static::orderBy('id', 'desc')->value('order_number');
        $num = $last ? ((int) substr($last, 4)) + 1 : 1001;
        return 'ORD-' . $num;
    }
}
