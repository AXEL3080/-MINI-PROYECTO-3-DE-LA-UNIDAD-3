<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'administrador';
    public const ROLE_MANAGER = 'gerente';
    public const ROLE_CUSTOMER = 'cliente';

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Productos que este usuario publica como vendedor
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Compras que este usuario ha hecho como comprador
    public function purchases(): HasMany
    {
        return $this->hasMany(Sale::class, 'buyer_id');
    }

    // Ventas de los productos de este vendedor (hasManyThrough: usuario -> productos -> ventas)
    public function salesOfMyProducts(): HasManyThrough
    {
        return $this->hasManyThrough(Sale::class, Product::class, 'user_id', 'product_id');
    }
    public function isAdmin(): bool
    {
    return $this->role === self::ROLE_ADMIN;
    }

    public function isManager(): bool
    {
    return $this->role === self::ROLE_MANAGER;
    }

    public function isCustomer(): bool
    {
    return $this->role === self::ROLE_CUSTOMER;
    }


    }
