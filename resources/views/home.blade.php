@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="card" style="margin-bottom: 24px;">
        <h1>Hola, {{ auth()->user()->name }}</h1>
        <p class="muted">Elige un módulo para continuar.</p>
    </div>

    <div class="grid">
        
    @can('viewAny', \App\Models\User::class)
    <a class="card module" href="{{ route('users.index') }}">
        <div class="icon">👥</div>
        <h3>Usuarios</h3>
        <p>Administra cuentas y roles.</p>
    </a>
@endcan
        {{-- Cada tarjeta aparece solo si la Policy lo permite --}}
        @can('viewDashboard', \App\Models\User::class)
            <a class="card module" href="{{ route('dashboard') }}">
                <div class="icon">📊</div>
                <h3>Dashboard</h3>
                <p>Totales, productos más vendidos y compradores frecuentes.</p>
            </a>
        @endcan

        @can('viewAny', \App\Models\Product::class)
            <a class="card module" href="{{ route('products.index') }}">
                <div class="icon">📦</div>
                <h3>Productos</h3>
                <p>Consulta el catálogo y administra tus productos.</p>
            </a>
        @endcan

        @can('create', \App\Models\Category::class)
            <a class="card module" href="{{ route('categories.index') }}">
                <div class="icon">🏷️</div>
                <h3>Categorías</h3>
                <p>Crea, edita y elimina las categorías de tus productos.</p>
            </a>
        @endcan

        @can('viewAny', \App\Models\Sale::class)
            <a class="card module" href="{{ route('sales.index') }}">
                <div class="icon">🧾</div>
                <h3>Ventas</h3>
                <p>Consulta ventas, valida pagos y revisa comprobantes.</p>
            </a>
        @endcan
    </div>
@endsection