<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Iniciar sesión</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label>Correo
                <input type="email" name="email" value="{{ old('email') }}">
            </label>
            @error('email') <p>{{ $message }}</p> @enderror
        </div>
        <div>
            <label>Contraseña
                <input type="password" name="password">
            </label>
            @error('password') <p>{{ $message }}</p> @enderror
        </div>
        <button type="submit">Continuar</button>
    </form>
</body>
</html>