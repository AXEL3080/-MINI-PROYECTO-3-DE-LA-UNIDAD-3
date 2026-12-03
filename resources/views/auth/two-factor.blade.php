<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Verificación en dos pasos</title>
</head>
<body>
    <h1>Verificación en dos pasos</h1>
    <p>Ingresa el código de 6 dígitos que enviamos a tu correo. Expira en 5 minutos.</p>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf
        <input type="text" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code">
        @error('code') <p>{{ $message }}</p> @enderror
        <button type="submit">Verificar</button>
    </form>

    <form method="POST" action="{{ route('two-factor.resend') }}">
        @csrf
        <button type="submit">Reenviar código</button>
    </form>
</body>
</html>