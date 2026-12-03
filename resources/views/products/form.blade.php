@extends('layouts.app')

@section('title', $product->exists ? 'Editar producto' : 'Nuevo producto')

@section('content')
    <div class="card" style="max-width: 680px; margin: 0 auto;">
        <h1>{{ $product->exists ? 'Editar producto' : 'Nuevo producto' }}</h1>

        <form method="POST"
              enctype="multipart/form-data"
              action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif

            <p>
                <label>Nombre<br>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" style="width: 100%;">
                </label>
                @error('name') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            <p>
                <label>Descripción<br>
                    <textarea name="description" rows="3" style="width: 100%;">{{ old('description', $product->description) }}</textarea>
                </label>
                @error('description') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            <p>
                <label>Precio<br>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}">
                </label>
                @error('price') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            <p>
                <label>Stock<br>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}">
                </label>
                @error('stock') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            @php
                $seleccionadas = old('categories', $product->categories->pluck('id')->all());
            @endphp

            <p>
                Categorías<br>
                @foreach ($categories as $category)
                    <label style="margin-right: 12px;">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                               @checked(in_array($category->id, $seleccionadas))>
                        {{ $category->name }}
                    </label>
                @endforeach
                @error('categories') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
                @error('categories.*') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            <p>
                Imágenes (máximo 5, JPG, PNG o WEBP)<br>
                <input type="file" name="images[]" multiple accept="image/*">
                @error('images') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
                @error('images.*') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            <button type="submit">Guardar</button>
        </form>

        <p><a href="{{ route('products.index') }}">Volver al listado</a></p>
    </div>
@endsection