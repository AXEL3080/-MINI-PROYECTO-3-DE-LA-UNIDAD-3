@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
    <div class="card">
        <h1>Ventas</h1>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <th align="left">Producto</th>
                <th align="left">Comprador</th>
                <th align="left">Cantidad</th>
                <th align="left">Total</th>
                <th align="left">Estado</th>
                <th align="left">Acciones</th>
            </tr>

            @forelse ($sales as $sale)
                <tr style="border-top: 1px solid #e5e7eb;">
                    <td>{{ $sale->product->name }}</td>
                    <td>{{ $sale->buyer->name }}</td>
                    <td>{{ $sale->quantity }}</td>
                    <td>${{ number_format($sale->total, 2) }}</td>
                    <td>{{ $sale->status }}</td>
                    <td>
                        {{-- Solo el gerente, y solo si la venta está pendiente --}}
                        @can('validateSale', $sale)
                            <form method="POST" action="{{ route('sales.approve', $sale) }}" style="display: inline;">
                                @csrf
                                <button type="submit">Validar</button>
                            </form>
                        @endcan

                        {{-- Ticket protegido: solo quien la Policy permite --}}
                        @can('viewTicket', $sale)
                            @if ($sale->receipt_path)
                                <a href="{{ route('sales.ticket', $sale) }}" target="_blank">Ver ticket</a>
                            @endif
                        @endcan

                        {{-- El comprador sube su comprobante si todavía no tiene uno --}}
                        @if ($sale->buyer_id === auth()->id() && ! $sale->receipt_path)
                            <form method="POST" action="{{ route('sales.ticket.store', $sale) }}"
                                  enctype="multipart/form-data" style="display: inline;">
                                @csrf
                                <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png">
                                <button type="submit">Subir comprobante</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay ventas todavía.</td>
                </tr>
            @endforelse
        </table>

        @error('receipt')
            <p style="color: #b91c1c;">{{ $message }}</p>
        @enderror
    </div>
@endsection