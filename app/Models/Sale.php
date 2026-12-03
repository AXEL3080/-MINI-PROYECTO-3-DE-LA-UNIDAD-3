<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    public const STATUS_PENDING = 'pendiente';
    public const STATUS_VALID = 'validada';

    protected $fillable = [
        'product_id', 'buyer_id', 'quantity', 'total',
        'status', 'receipt_path', 'validated_by', 'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'validated_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}