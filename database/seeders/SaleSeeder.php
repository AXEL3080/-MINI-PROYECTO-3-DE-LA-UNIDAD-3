<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $compradores = User::where('email', 'like', 'comprador%@ecommerce.test')->get();
        $gerente = User::where('role', User::ROLE_MANAGER)->first();
        $productos = Product::all();

        foreach ($compradores as $comprador) {
            // Cada comprador compra de 2 a 4 productos que NO son suyos
            $compras = $productos
                ->where('user_id', '!=', $comprador->id)
                ->random(rand(2, 4));

            foreach ($compras as $producto) {
                $cantidad = rand(1, 3);
                $validada = rand(0, 1) === 1;

                Sale::create([
                    'product_id' => $producto->id,
                    'buyer_id' => $comprador->id,
                    'quantity' => $cantidad,
                    'total' => $producto->price * $cantidad,
                    'status' => $validada ? Sale::STATUS_VALID : Sale::STATUS_PENDING,
                    'validated_by' => $validada ? $gerente->id : null,
                    'validated_at' => $validada ? now() : null,
                ]);
            }
        }
    }
}