@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
    <div class="card" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <h1 style="margin: 0;">Usuarios</h1>

        @can('create', \App\Models\User::class)
            <a href="{{ route('users.create') }}" style="font-weight: 600;">+ Nuevo usuario</a>
        @endcan
    </div>

    <div class="card">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <th align="left">Nombre</th>
                <th align="left">Correo</th>
                <th align="left">Rol</th>
                <th align="left">Acciones</th>
            </tr>
            @foreach ($users as $user)
                <tr style="border-top: 1px solid #e5e7eb;">
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        @can('update', $user)
                            <a href="{{ route('users.edit', $user) }}">Editar</a>
                        @endcan

                        @can('delete', $user)
                            <form method="POST" action="{{ route('users.destroy', $user) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection