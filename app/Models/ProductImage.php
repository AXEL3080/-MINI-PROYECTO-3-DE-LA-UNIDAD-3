<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    protected $fillable = ['product_id', 'path'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // URL pública generada desde el disco "productos"
    public function getUrlAttribute(): string
    {
        return Storage::disk('productos')->url($this->path);
    }
}