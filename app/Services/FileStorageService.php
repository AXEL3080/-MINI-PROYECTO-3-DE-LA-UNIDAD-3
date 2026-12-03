<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileStorageService
{
    // Disco público: varias imágenes por producto
    public function storeProductImage(Product $product, UploadedFile $file): string
    {
        return $file->store((string) $product->id, 'productos');
    }

    // Disco privado: comprobante de la venta
    public function storeReceipt(Sale $sale, UploadedFile $file): string
    {
        return $file->store((string) $sale->id, 'comprobantes');
    }

    // Entrega el archivo privado solo a través de la aplicación
    public function receiptResponse(string $path): StreamedResponse
    {
        return Storage::disk('comprobantes')->response($path);
    }

    // URL pública de una imagen de producto
    public function productImageUrl(string $path): string
    {
        return Storage::disk('productos')->url($path);
    }
}