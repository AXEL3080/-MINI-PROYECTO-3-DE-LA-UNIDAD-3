<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Product $product): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    // Solo el vendedor dueño del producto
    public function update(User $user, Product $product): bool
    {
        return $user->isCustomer() && $product->user_id === $user->id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }

    // Comprar: cliente, y no puede comprar su propio producto
    public function buy(User $user, Product $product): bool
    {
        return $user->isCustomer() && $product->user_id !== $user->id;
    }
}