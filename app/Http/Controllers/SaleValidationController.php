<?php

namespace App\Http\Controllers;

use App\Mail\SaleValidatedBuyerMail;
use App\Mail\SaleValidatedSellerMail;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class SaleValidationController extends Controller
{
    // Solo el gerente puede validar, y la Policy revisa que la venta esté pendiente
    public function approve(Sale $sale): RedirectResponse
    {
        $this->authorize('validateSale', $sale);

        $sale->update([
            'status' => Sale::STATUS_VALID,
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        $sale->loadMissing(['product.seller', 'buyer']);

        Mail::to($sale->product->seller->email)->send(new SaleValidatedSellerMail($sale));
        Mail::to($sale->buyer->email)->send(new SaleValidatedBuyerMail($sale));

        return back()->with('status', 'Venta validada y correos enviados.');
    }
}