<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Crear cuenta — Biblioteca Digital</title>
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
            max-width: 900px;
            display: grid;
            grid-template-columns: 1.02fr 1fr;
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
            font-size: 1.8rem;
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
            padding: 36px 36px;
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
            margin: 0 0 20px;
            color: var(--text-muted);
            font-size: 0.92rem;
        }

        .alert-error {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 0.86rem;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .field {
            margin-bottom: 14px;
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
            padding: 10px 14px;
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

        .hint {
            display: block;
            margin-top: 5px;
            font-size: 0.78rem;
            color: var(--text-muted);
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
            margin-top: 6px;
            transition: background 0.15s, transform 0.08s;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .login-box {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .login-link {
            display: inline-block;
            margin-top: 6px;
            padding: 8px 16px;
            border-radius: 10px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
        }

        .login-link:hover {
            background: #dbeafe;
        }

        @media (max-width: 760px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }
            .brand-panel,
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
            <span class="brand-badge">Registro de Lector</span>
            <h2>Únete a la biblioteca en segundos</h2>
            <p>Crea tu cuenta estándar para consultar títulos, revisar existencias y explorar categorías.</p>
        </div>

        <ul class="brand-perks">
            <li>Cuenta asignada automáticamente al rol Lector</li>
            <li>Acceso inmediato al catálogo actualizado</li>
            <li>Validación segura de datos y contraseñas</li>
        </ul>
    </aside>

    <main class="form-panel">
        <div class="form-header">
            <h1>Crear cuenta</h1>
            <p>Completa tus datos para registrarte.</p>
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

        <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf

            <div class="field">
                <label for="name">Nombre completo</label>
                <div class="input-wrap">
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Tu nombre"
                        minlength="2"
                        maxlength="120"
                        required
                        autofocus
                        autocomplete="name"
                    >
                </div>
            </div>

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
                        minlength="8"
                        maxlength="255"
                        required
                        autocomplete="new-password"
                    >
                    <button type="button" class="toggle-pass" id="togglePassword">Mostrar</button>
                </div>
                <span class="hint">Mínimo 8 caracteres.</span>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirmar contraseña</label>
                <div class="input-wrap">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="••••••••"
                        minlength="8"
                        maxlength="255"
                        required
                        autocomplete="new-password"
                    >
                </div>
            </div>

            <button type="submit" class="btn-submit">Registrarme</button>
        </form>

        <div class="login-box">
            <span>¿Ya tienes una cuenta?</span><br>
            <a href="{{ route('login') }}" class="login-link">Iniciar sesión</a>
        </div>
    </main>
</div>

<script>
    (function () {
        const btn = document.getElementById('togglePassword');
        const pass = document.getElementById('password');
        const confirmPass = document.getElementById('password_confirmation');
        if (!btn || !pass) return;

        btn.addEventListener('click', function () {
            const nextType = pass.getAttribute('type') === 'password' ? 'text' : 'password';
            pass.setAttribute('type', nextType);
            if (confirmPass) {
                confirmPass.setAttribute('type', nextType);
            }
            btn.textContent = nextType === 'text' ? 'Ocultar' : 'Mostrar';
        });
    })();
</script>
</body>
</html>