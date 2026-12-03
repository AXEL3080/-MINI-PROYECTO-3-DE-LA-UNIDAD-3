<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Categorías</title>
</head>
<body>
    <p><a href="{{ url('/') }}">Inicio</a></p>
    <h1>Categorías</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    {{-- Muestra el error de destroy() (categoría con productos) --}}
    @if ($errors->any())
        <div role="alert" style="border:1px solid #c00; color:#c00; padding:8px; margin-bottom:12px;">
            @foreach ($errors->all() as $error)
                <p style="margin:0;">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Política en la vista: el botón solo aparece si el usuario puede crear --}}
    @can('create', \App\Models\Category::class)
        <p><a href="{{ route('categories.create') }}">Nueva categoría</a></p>
    @endcan

    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Productos</th>
            <th>Acciones</th>
        </tr>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products_count }}</td>
                <td>
                    @can('update', $category)
                        <a href="{{ route('categories.edit', $category) }}">Editar</a>
                    @endcan

                    @can('delete', $category)
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
