<p>Hola {{ $sale->product->seller->name }},</p>
<p>Se validó una venta de tu producto.</p>
<ul>
    <li>Producto vendido: {{ $sale->product->name }}</li>
    <li>Cantidad: {{ $sale->quantity }}</li>
    <li>Total: ${{ number_format($sale->total, 2) }}</li>
    <li>Comprador: {{ $sale->buyer->name }}</li>
    <li>Correo del comprador: {{ $sale->buyer->email }}</li>
    <li>Fecha de validación: {{ $sale->validated_at?->format('d/m/Y H:i') }}</li>
</ul>
