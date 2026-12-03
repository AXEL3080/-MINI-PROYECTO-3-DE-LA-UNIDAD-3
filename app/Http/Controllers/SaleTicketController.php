<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReceiptRequest;
use App\Models\Sale;
use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;


class SaleTicketController extends Controller
{
    public function __construct(private FileStorageService $files)
    {
    }

    // Ver el ticket protegido: la Policy decide quién puede verlo
    public function show(Sale $sale): StreamedResponse
    {
        $this->authorize('viewTicket', $sale);

        abort_unless($sale->receipt_path, 404, 'Esta venta no tiene comprobante.');

        return $this->files->receiptResponse($sale->receipt_path);
    }

    // Subir el comprobante al disco privado
    public function store(StoreReceiptRequest $request, Sale $sale): RedirectResponse
    {
        $this->authorize('uploadReceipt', $sale);

        $path = $this->files->storeReceipt($sale, $request->file('receipt'));
        $sale->update(['receipt_path' => $path]);

        return back()->with('status', 'Comprobante subido correctamente.');
    }
}
