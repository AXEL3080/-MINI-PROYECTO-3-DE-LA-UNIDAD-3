<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $nombres = ['Electrónica', 'Ropa', 'Hogar', 'Deportes', 'Libros', 'Juguetes'];

        foreach ($nombres as $nombre) {
            Category::firstOrCreate(['name' => $nombre]);
        }
    }
}