<?php
 
namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Contracts\View\View;
use App\Http\Requests\BuySaleRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Sale::class);

        $user = auth()->user();

        $ventas = Sale::with(['product.seller', 'buyer'])
            ->when(! $user->can('viewAll', Sale::class), function ($query) use ($user) {
                // Sin permiso total: solo ventas donde compró o vendió
                $query->where('buyer_id', $user->id)
                    ->orWhereHas('product', fn ($producto) => $producto->where('user_id', $user->id));
            })
            ->latest()
            ->get();

        return view('sales.index', ['sales' => $ventas]);
    }

    // Comprar: el cliente compra un producto de otro cliente
    public function store(BuySaleRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('buy', $product);

        $cantidad = $request->integer('quantity');

        DB::transaction(function () use ($request, $product, $cantidad) {
            // Bloquea la fila para que dos compras simultáneas no lean el mismo stock
            $producto = Product::lockForUpdate()->findOrFail($product->id);

            if ($cantidad > $producto->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Solo quedan {$producto->stock} unidades disponibles.",
                ]);
            }

            Sale::create([
                'product_id' => $producto->id,
                'buyer_id' => $request->user()->id,
                'quantity' => $cantidad,
                'total' => $producto->price * $cantidad,
                'status' => Sale::STATUS_PENDING,
            ]);

            $producto->decrement('stock', $cantidad);
        });

        return redirect()->route('sales.index')
            ->with('status', 'Compra registrada. Sube tu comprobante para que el gerente la valide.');
    }
}
