<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Categoría</title>
</head>
<body>
    <h1>{{ $category->exists ? 'Editar categoría' : 'Nueva categoría' }}</h1>

    <form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <div>
            <label>Nombre
                <input type="text" name="name" value="{{ old('name', $category->name) }}">
            </label>
            @error('name') <p>{{ $message }}</p> @enderror
        </div>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('categories.index') }}">Volver al listado</a></p>
</body>
</html>