<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 18 productos: 3 por cada uno de los 6 vendedores
        $productos = [
            ['Audífonos inalámbricos', 'Electrónica', 899.00],
            ['Smartwatch deportivo', 'Electrónica', 1499.00],
            ['Cargador rápido USB-C', 'Electrónica', 349.00],
            ['Playera básica de algodón', 'Ropa', 199.00],
            ['Chamarra impermeable', 'Ropa', 1150.00],
            ['Mochila para laptop', 'Ropa', 680.00],
            ['Tenis para correr', 'Deportes', 1299.00],
            ['Mancuernas de 5 kg', 'Deportes', 650.00],
            ['Balón de fútbol', 'Deportes', 420.00],
            ['Lámpara de escritorio', 'Hogar', 480.00],
            ['Juego de sábanas', 'Hogar', 720.00],
            ['Cafetera de prensa francesa', 'Hogar', 390.00],
            ['Termo de acero inoxidable', 'Hogar', 295.00],
            ['Novela de ciencia ficción', 'Libros', 260.00],
            ['Libro de programación', 'Libros', 550.00],
            ['Rompecabezas de 1000 piezas', 'Juguetes', 310.00],
            ['Carro de control remoto', 'Juguetes', 760.00],
            ['Muñeco de colección', 'Juguetes', 240.00],
        ];

        $vendedores = User::where('email', 'like', 'vendedor%@ecommerce.test')
            ->orderBy('id')
            ->get();

        // Cada bloque de 3 productos pertenece a un vendedor distinto
        $bloques = array_chunk($productos, 3);

        foreach ($vendedores as $indice => $vendedor) {
            foreach ($bloques[$indice] as [$nombre, $categoria, $precio]) {
                $producto = Product::create([
                    'user_id' => $vendedor->id,
                    'name' => $nombre,
                    'description' => "Producto de la categoría {$categoria}: {$nombre}.",
                    'price' => $precio,
                    'stock' => random_int(5, 30),
                ]);

                // Cada producto tiene al menos una categoría
                $producto->categories()->attach(
                    Category::where('name', $categoria)->value('id')
                );
            }
        }
    }
}