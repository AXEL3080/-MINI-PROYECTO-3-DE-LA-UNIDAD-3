<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;

class DashboardService
{
    public function totalUsuarios(): int
    {
        return User::count();
    }

    // Vendedor = usuario que tiene productos (hasMany)
    public function totalVendedores(): int
    {
        return User::has('products')->count();
    }

    // Comprador = usuario que tiene compras (hasMany)
    public function totalCompradores(): int
    {
        return User::has('purchases')->count();
    }

    // belongsToMany: cuántos productos hay en cada categoría
    public function productosPorCategoria(): Collection
    {
        return Category::withCount('products')->get(['id', 'name']);
    }

    // hasMany + belongsTo: producto con más unidades vendidas y su vendedor
    public function productoMasVendido(): ?Product
    {
        return Product::with('seller')
            ->withSum('sales', 'quantity')
            ->orderByDesc('sales_sum_quantity')
            ->first();
    }

    // hasManyThrough: ventas recibidas por cada vendedor (usuario -> productos -> ventas)
    public function ventasPorVendedor(): Collection
    {
        return User::has('products')
            ->withCount('salesOfMyProducts')
            ->orderByDesc('sales_of_my_products_count')
            ->take(5)
            ->get(['id', 'name']);
    }

    // belongsToMany + belongsTo: comprador con más compras en cada categoría
    public function compradorMasFrecuentePorCategoria(): Collection
    {
        return Category::with('products.sales.buyer')
            ->get()
            ->map(function (Category $categoria) {
                $ventas = $categoria->products->flatMap->sales;

                $grupos = $ventas
                    ->groupBy('buyer_id')
                    ->sortByDesc(fn (Collection $grupo) => $grupo->count());

                $top = $grupos->first();

                return [
                    'categoria' => $categoria->name,
                    'comprador' => $top?->first()->buyer->name ?? 'Sin compras',
                    'compras' => $top?->count() ?? 0,
                ];
            });
    }
}