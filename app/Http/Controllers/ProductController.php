<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\FileStorageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;

class ProductController extends Controller
{
    public function __construct(private FileStorageService $files)
    {
    }

    public function index(): View
    {
        $this->authorize('viewAny', Product::class);

        return view('products.index', [
            'products' => Product::with(['seller', 'categories', 'images'])->latest()->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('products.form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->authorize('create', Product::class);

        $datos = $request->validated();

        $producto = Product::create([
            'user_id' => $request->user()->id,
            'name' => $datos['name'],
            'description' => $datos['description'] ?? null,
            'price' => $datos['price'],
            'stock' => $datos['stock'],
        ]);

        $producto->categories()->sync($datos['categories']);
        $this->guardarImagenes($producto, $request->file('images', []));

        return redirect()->route('products.index')->with('status', 'Producto creado correctamente.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $datos = $request->validated();

        $product->update([
            'name' => $datos['name'],
            'description' => $datos['description'] ?? null,
            'price' => $datos['price'],
            'stock' => $datos['stock'],
        ]);

        $product->categories()->sync($datos['categories']);
        $this->guardarImagenes($product, $request->file('images', []));

        return redirect()->route('products.index')->with('status', 'Producto actualizado.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        // Un producto con ventas no se puede borrar (protege el historial)
        if ($product->sales()->exists()) {
            return redirect()->route('products.index')
                ->with('status', 'No puedes eliminar un producto que ya tiene ventas.');
        }

        $this->files->deleteProductImages($product);
        $product->delete();

        return redirect()->route('products.index')->with('status', 'Producto eliminado.');
    }

    private function guardarImagenes(Product $producto, array $archivos): void
    {
        foreach ($archivos as $archivo) {
            /** @var UploadedFile $archivo */
            ProductImage::create([
                'product_id' => $producto->id,
                'path' => $this->files->storeProductImage($producto, $archivo),
            ]);
        }
    }
}