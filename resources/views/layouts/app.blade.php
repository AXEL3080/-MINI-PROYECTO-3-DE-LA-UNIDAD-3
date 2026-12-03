<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inicio') · {{ config('app.name') }}</title>
    <style>
        :root {
            --primary: #4f46e5;
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .brand { color: #fff; text-decoration: none; font-weight: 700; font-size: 1.25rem; }
        .user { display: flex; align-items: center; gap: 12px; font-size: .95rem; flex-wrap: wrap; }
        .badge {
            background: rgba(255, 255, 255, .2);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: .8rem;
            text-transform: capitalize;
        }
        .btn-logout {
            background: #fff;
            color: var(--primary);
            border: 0;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        main { max-width: 1100px; margin: 32px auto; padding: 0 20px; }
        .card {
            background: var(--card);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
        }
        .module {
            text-decoration: none;
            color: inherit;
            display: block;
            transition: transform .15s, box-shadow .15s;
        }
        .module:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(0, 0, 0, .1); }
        .module h3 { margin: 12px 0 6px; }
        .module p { margin: 0; color: var(--muted); font-size: .92rem; }
        .icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #eef2ff;
            font-size: 1.5rem;
        }
        .status {
            background: #ecfdf5;
            color: #047857;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .muted { color: var(--muted); }
        h1 { margin: 0 0 8px; }
    </style>
</head>
<body>
    <header>
        <a class="brand" href="{{ url('/') }}">{{ config('app.name') }}</a>

        <div class="user">
            <span>{{ auth()->user()->name }}</span>
            <span class="badge">{{ auth()->user()->role }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>