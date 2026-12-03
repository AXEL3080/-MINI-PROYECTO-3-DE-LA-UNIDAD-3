@extends('layouts.app')

@section('title', $user->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1>{{ $user->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h1>

        <form method="POST"
              action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <p>
                <label>Nombre<br>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" style="width: 100%;">
                </label>
                @error('name') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            <p>
                <label>Correo<br>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" style="width: 100%;">
                </label>
                @error('email') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            <p>
                <label>Contraseña {{ $user->exists ? '(déjala vacía para no cambiarla)' : '' }}<br>
                    <input type="password" name="password" style="width: 100%;">
                </label>
                @error('password') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
            </p>

            {{-- El campo de rol solo aparece si la Policy permite cambiarlo --}}
            @can('changeRole', $user)
                <p>
                    <label>Rol<br>
                        <select name="role" style="width: 100%;">
                            @foreach (['administrador' => 'Administrador', 'gerente' => 'Gerente', 'cliente' => 'Cliente'] as $valor => $texto)
                                <option value="{{ $valor }}" @selected(old('role', $user->role) === $valor)>{{ $texto }}</option>
                            @endforeach
                        </select>
                    </label>
                    @error('role') <br><small style="color: #b91c1c;">{{ $message }}</small> @enderror
                </p>
            @endcan

            <button type="submit">Guardar</button>
        </form>

        <p><a href="{{ route('users.index') }}">Volver al listado</a></p>
    </div>
@endsection