<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión — Biblioteca Digital</title>

    <style>
        :root {
            --wine: #561C24;
            --taupe: #C7B7A3;
            --cream: #E8D8C4;
            --text: #f8eee4;
            --muted: #c7b7a3;
            --border: rgba(232, 216, 196, .18);
            --danger-bg: rgba(153, 27, 27, .2);
            --danger-border: rgba(248, 113, 113, .45);
            --danger-text: #ffd7d7;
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
            padding: 32px 20px;
            color: var(--text);
            background:
                radial-gradient(ellipse at 18% 15%, rgba(109,41,50,.55), transparent 42%),
                radial-gradient(ellipse at 85% 90%, rgba(86,28,36,.42), transparent 38%),
                #120d0e;
        }

        .auth-shell {
            width: 100%;
            max-width: 980px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1.02fr 1fr;
            background: #1d1113;
            border: 1px solid rgba(232,216,196,.16);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 30px 90px rgba(0,0,0,.48);
        }

        /* PANEL IZQUIERDO CON IMAGEN DE FONDO */
        .brand-panel {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: 610px;
            padding: 48px 42px 38px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            background-image:
                linear-gradient(
                    160deg,
                    rgba(86, 28, 36, .82) 0%,
                    rgba(72, 24, 34, .65) 38%,
                    rgba(35, 14, 20, .70) 72%,
                    rgba(18, 13, 14, .88) 100%
                ),
                url("{{ asset('images/biblioteca.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-badge {
            display: inline-flex;
            padding: 7px 12px;
            border: 1px solid rgba(232,216,196,.4);
            border-radius: 999px;
            color: var(--cream);
            background: rgba(20,10,12,.25);
            font-size: .76rem;
            font-weight: 650;
            letter-spacing: .04em;
            backdrop-filter: blur(5px);
        }

        .brand-panel h2 {
            max-width: 440px;
            margin: 30px 0 14px;
            font-size: clamp(2rem, 3.2vw, 2.65rem);
            letter-spacing: -.045em;
            line-height: 1.08;
            color: #fffaf5;
        }

        .brand-panel p {
            max-width: 390px;
            margin: 0;
            color: #f0dfd9;
            font-size: .96rem;
            line-height: 1.65;
        }

        .brand-perks {
            list-style: none;
            padding: 0;
            margin: 28px 0 0;
            position: relative;
            z-index: 2;
            display: grid;
            gap: 12px;
            color: #f5e8dc;
            font-size: .84rem;
            text-shadow: 0 2px 8px rgba(0,0,0,.75);
        }

        .brand-perks li::before {
            content: "✦";
            color: var(--cream);
            margin-right: 10px;
        }

        /* PANEL DEL FORMULARIO */
        .form-panel {
            padding: 48px clamp(28px, 5vw, 58px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(145deg, #1d1113, #120d0e);
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-header .eyebrow {
            display: block;
            margin-bottom: 12px;
            color: var(--taupe);
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .form-header h1 {
            margin: 0 0 9px;
            color: var(--cream);
            font-size: clamp(1.8rem, 3vw, 2.2rem);
            letter-spacing: -.04em;
        }

        .form-header p {
            margin: 0;
            color: var(--muted);
            font-size: .9rem;
            line-height: 1.5;
        }

        .alert-error {
            margin-bottom: 18px;
            padding: 12px 14px;
            border: 1px solid var(--danger-border);
            border-radius: 12px;
            color: var(--danger-text);
            background: var(--danger-bg);
            font-size: .85rem;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .field {
            margin-bottom: 19px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: var(--cream);
            font-size: .82rem;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input {
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            color: var(--cream);
            background: rgba(232,216,196,.07);
            font-size: .9rem;
            transition: border-color .18s, background .18s, box-shadow .18s;
        }

        .input-wrap input::placeholder {
            color: rgba(199,183,163,.58);
        }

        .input-wrap input:focus {
            border-color: var(--taupe);
            background: rgba(232,216,196,.11);
            box-shadow: 0 0 0 3px rgba(199,183,163,.13);
        }

        .toggle-pass {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            padding: 5px 7px;
            border: 0;
            color: var(--taupe);
            background: transparent;
            font-size: .78rem;
            font-weight: 650;
            cursor: pointer;
        }

        .toggle-pass:hover {
            color: var(--cream);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 1px 0 20px;
            color: var(--muted);
            font-size: .82rem;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-label input {
            accent-color: var(--taupe);
        }

        .btn-submit {
            width: 100%;
            min-height: 47px;
            margin-top: 7px;
            padding: 12px 16px;
            border: 0;
            border-radius: 11px;
            color: var(--wine);
            background: var(--cream);
            font-size: .92rem;
            font-weight: 750;
            cursor: pointer;
            transition: background .18s, transform .1s;
        }

        .btn-submit:hover {
            background: var(--taupe);
        }

        .btn-submit:active {
            transform: scale(.99);
        }

        .register-box {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            text-align: center;
            font-size: .84rem;
        }

        .register-link {
            display: inline-block;
            margin-top: 8px;
            color: var(--cream);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            color: var(--taupe);
            text-decoration: underline;
        }

        @media (max-width: 760px) {
            body {
                padding: 14px;
            }

            .auth-shell {
                max-width: 520px;
                grid-template-columns: 1fr;
                min-height: 0;
            }

            .brand-panel {
                min-height: 520px;
                padding: 38px 28px 30px;
                background-position: center;
            }

            .brand-panel h2 {
                max-width: 340px;
                font-size: 1.85rem;
            }

            .brand-perks {
                margin-top: 25px;
            }

            .form-panel {
                padding: 34px 25px;
            }
        }

        @media (max-width: 390px) {
            .brand-panel {
                min-height: 480px;
                padding: 30px 22px 26px;
            }

            .form-panel {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>
<div class="auth-shell">

    <aside class="brand-panel">
        <div class="brand-content">
            <span class="brand-badge">Biblioteca Digital</span>

            <h2>Tu espacio de lectura y control de libros</h2>

            <p>
                Consulta el catálogo disponible, revisa categorías y
                administra el inventario de forma segura.
            </p>
        </div>

        <ul class="brand-perks">
            <li>Búsqueda rápida por título, autor y categoría</li>
            <li>Disponibilidad de ejemplares en tiempo real</li>
            <li>Acceso protegido por roles y permisos</li>
        </ul>
    </aside>

    <main class="form-panel">
        <div class="form-header">
            <span class="eyebrow">Bienvenido</span>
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

                    <button type="button" class="toggle-pass" id="togglePassword">
                        Mostrar
                    </button>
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
                <a href="{{ route('register') }}" class="register-link">
                    Activar mi cuenta
                </a>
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
