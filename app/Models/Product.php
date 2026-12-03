<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['user_id', 'name', 'description', 'price', 'stock'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    // belongsTo: el producto pertenece a un vendedor
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // belongsToMany: categorías del producto
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    // hasMany: imágenes del producto
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    // hasMany: ventas del producto
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}