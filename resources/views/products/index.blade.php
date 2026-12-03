@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="card" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <h1 style="margin: 0;">Productos</h1>

        @can('create', \App\Models\Product::class)
            <a href="{{ route('products.create') }}" style="font-weight: 600;">+ Nuevo producto</a>
        @endcan
    </div>

    <div class="grid">
        @forelse ($products as $product)
            <div class="card">
                @if ($product->images->first())
                    <img src="{{ $product->images->first()->url }}"
                         alt="{{ $product->name }}"
                         style="width: 100%; height: 160px; object-fit: cover; border-radius: 10px;">
                @endif

                <h3>{{ $product->name }}</h3>
                <p class="muted">{{ $product->categories->pluck('name')->join(', ') }}</p>
                <p><strong>${{ number_format($product->price, 2) }}</strong> · Stock: {{ $product->stock }}</p>
                <p class="muted">Vendedor: {{ $product->seller->name }}</p>

         @can('buy', $product)
                 @if ($product->stock > 0)
        <form method="POST" action="{{ route('products.buy', $product) }}" style="margin-top: 10px;">
            @csrf
            <label>Cantidad
                <input type="number" name="quantity" min="1" max="10" value="1" style="width: 70px;">
            </label>
            <button type="submit">Comprar</button>
        </form>
    @else
        <p class="muted">Sin stock</p>
    @endif
    @error('quantity') <p style="color: #b91c1c;">{{ $message }}</p> @enderror
@endcan

                @can('update', $product)
                    <a href="{{ route('products.edit', $product) }}">Editar</a>
                @endcan

                @can('delete', $product)
                    <form method="POST" action="{{ route('products.destroy', $product) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                @endcan
            </div>
        @empty
            <p>No hay productos todavía.</p>
        @endforelse
    </div>
@endsection