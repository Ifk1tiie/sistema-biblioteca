<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión — Biblioteca Digital</title>
    <style>
        :root {
            --bg-dark: #0b1120;
            --card-bg: #ffffff;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #991b1b;
        }

        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: radial-gradient(circle at top left, #1e3a8a 0%, var(--bg-dark) 55%, #020617 100%);
            color: var(--text-main);
        }

        .auth-shell {
            width: 100%;
            max-width: 880px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            background: var(--card-bg);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.42);
        }

        .brand-panel {
            background: linear-gradient(155deg, #1d4ed8 0%, #0f172a 100%);
            color: #fff;
            padding: 40px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            width: fit-content;
        }

        .brand-panel h2 {
            margin: 22px 0 10px;
            font-size: 1.85rem;
            line-height: 1.2;
        }

        .brand-panel p {
            margin: 0;
            color: #cbd5e1;
            font-size: 0.95rem;
            line-height: 1.55;
        }

        .brand-perks {
            list-style: none;
            padding: 0;
            margin: 28px 0 0;
            display: grid;
            gap: 10px;
            font-size: 0.88rem;
            color: #e2e8f0;
        }

        .brand-perks li::before {
            content: "✓ ";
            color: #60a5fa;
            font-weight: 700;
            margin-right: 4px;
        }

        .form-panel {
            padding: 40px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header h1 {
            margin: 0 0 6px;
            font-size: 1.55rem;
            color: var(--text-main);
        }

        .form-header p {
            margin: 0 0 24px;
            color: var(--text-muted);
            font-size: 0.92rem;
        }

        .alert-error {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 0.86rem;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            font-size: 0.95rem;
            color: var(--text-main);
            background: #f8fafc;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }

        .input-wrap input:focus {
            outline: none;
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .toggle-pass {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: 0;
            color: var(--text-muted);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            padding: 4px 6px;
        }

        .toggle-pass:hover {
            color: var(--primary);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 0.86rem;
            color: var(--text-muted);
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }

        .btn-submit {
            width: 100%;
            padding: 12px 16px;
            border: 0;
            border-radius: 11px;
            background: var(--primary);
            color: #fff;
            font-size: 0.96rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s, transform 0.08s;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .register-box {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .register-link {
            display: inline-block;
            margin-top: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
        }

        .register-link:hover {
            background: #dbeafe;
        }

        @media (max-width: 760px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }
            .brand-panel {
                padding: 28px 24px;
            }
            .form-panel {
                padding: 28px 24px;
            }
        }
    </style>
</head>
<body>
<div class="auth-shell">
    <aside class="brand-panel">
        <div>
            <span class="brand-badge">Biblioteca Digital</span>
            <h2>Tu espacio de lectura y control de libros</h2>
            <p>Consulta el catálogo disponible, revisa categorías y administra el inventario de forma segura.</p>
        </div>

        <ul class="brand-perks">
            <li>Búsqueda rápida por título, autor y categoría</li>
            <li>Disponibilidad de ejemplares en tiempo real</li>
            <li>Acceso protegido por roles y permisos</li>
        </ul>
    </aside>

    <main class="form-panel">
        <div class="form-header">
            <h1>Iniciar sesión</h1>
            <p>Ingresa tus datos para acceder a tu cuenta.</p>
        </div>

        @if ($errors->any())
            <div class="alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <div class="field">
                <label for="email">Correo electrónico</label>
                <div class="input-wrap">
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="correo@ejemplo.com"
                        maxlength="191"
                        required
                        autofocus
                        autocomplete="email"
                    >
                </div>
            </div>

            <div class="field">
                <label for="password">Contraseña</label>
                <div class="input-wrap">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        maxlength="255"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-pass" id="togglePassword">Mostrar</button>
                </div>
            </div>

            <div class="form-options">
                <label class="remember-label">
                    <input type="checkbox" name="remember" value="1">
                    Recordar sesión
                </label>
            </div>

            <button type="submit" class="btn-submit">Entrar</button>
        </form>

        @if (Route::has('register'))
            <div class="register-box">
                <span>¿No tienes cuenta todavía?</span><br>
                <a href="{{ route('register') }}" class="register-link">Crear una cuenta nueva</a>
            </div>
        @endif
    </main>
</div>

<script>
    (function () {
        const btn = document.getElementById('togglePassword');
        const input = document.getElementById('password');
        if (!btn || !input) return;

        btn.addEventListener('click', function () {
            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            btn.textContent = isPassword ? 'Ocultar' : 'Mostrar';
        });
    })();
</script>
</body>
</html>