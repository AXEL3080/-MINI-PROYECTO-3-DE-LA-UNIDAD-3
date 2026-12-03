<p>Hola {{ $sale->buyer->name }},</p>
<p>Tu compra de <strong>{{ $sale->product->name }}</strong> fue validada.</p>
<p>Correo del vendedor: {{ $sale->product->seller->email }}</p>
<p>Para coordinar la entrega, escribe directamente al vendedor a ese correo.</p>