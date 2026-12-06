<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión — Biblioteca Digital</title>
    <style>
        :root {
            --bg-dark: #180b0e;
            --card-bg: #ffffff;
            --primary: #7f1d2d;
            --primary-hover: #641525;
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
            background: radial-gradient(circle at 15% 10%, #5b1d2b 0%, #241014 48%, #10090b 100%);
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
            background:
                linear-gradient(155deg, rgba(83, 25, 38, .96) 0%, rgba(48, 14, 23, .98) 58%, rgba(28, 12, 17, 1) 100%),
                repeating-linear-gradient(90deg, transparent 0 78px, rgba(255,255,255,.025) 79px 81px);
            color: #fff;
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: 610px;
            padding: 78px 48px 42px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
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
            max-width: 440px;
            margin: 30px 0 14px;
            font-size: clamp(2rem, 3.2vw, 2.8rem);
            letter-spacing: -0.045em;
            line-height: 1.08;
            position: relative;
            z-index: 2;
        }

        .brand-panel p {
            max-width: 390px;
            margin: 0;
            color: #ead5d0;
            font-size: 1.02rem;
            line-height: 1.65;
            position: relative;
            z-index: 2;
        }

        .library-art {
            position: absolute;
            z-index: 1;
            width: min(94%, 430px);
            height: auto;
            right: -28px;
            bottom: 58px;
            margin: 0;
            opacity: .92;
            filter: drop-shadow(0 18px 24px rgba(0, 0, 0, .3));
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            z-index: 0;
            width: 340px;
            height: 340px;
            right: -100px;
            bottom: 5px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(202, 143, 128, .25), rgba(202, 143, 128, 0) 68%);
            pointer-events: none;
        }

        .brand-perks {
            list-style: none;
            padding: 0;
            position: relative;
            z-index: 2;
            margin: auto 0 0;
            padding-top: 18px;
            display: grid;
            gap: 10px;
            font-size: 0.88rem;
            color: #f4e8e2;
        }

        .brand-perks li::before {
            content: "✓ ";
            color: #e6b78d;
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
            box-shadow: 0 0 0 3px rgba(127, 29, 45, 0.14);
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
            border: 1px solid #ead2d5;
            background: #fbf2f2;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
        }

        .register-link:hover {
            background: #f5e5e7;
        }

        @media (max-width: 760px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }
            .brand-panel {
                min-height: 470px;
                padding: 38px 28px 28px;
            }
            .library-art {
                width: min(82%, 340px);
                right: -20px;
                bottom: 42px;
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

        <svg class="library-art" viewBox="0 0 360 190" role="img" aria-label="Ilustración de una estantería con libros y un libro abierto">
            <defs>
                <linearGradient id="shelfWood" x1="0" x2="1">
                    <stop offset="0" stop-color="#8d4b45"/>
                    <stop offset="1" stop-color="#c28a68"/>
                </linearGradient>
                <linearGradient id="bookRed" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#b65c5b"/>
                    <stop offset="1" stop-color="#682331"/>
                </linearGradient>
                <linearGradient id="paper" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#fff5df"/>
                    <stop offset="1" stop-color="#d9bfa0"/>
                </linearGradient>
            </defs>
            <rect x="22" y="16" width="316" height="112" rx="9" fill="#2b1119" stroke="#a66c63" stroke-width="3"/>
            <path d="M32 69 H328 M32 118 H328" stroke="url(#shelfWood)" stroke-width="8" stroke-linecap="round"/>
            <g stroke="#e3b58e" stroke-width="2">
                <rect x="42" y="28" width="22" height="38" rx="3" fill="#8f3544"/>
                <rect x="68" y="22" width="29" height="44" rx="3" fill="#c17a61"/>
                <rect x="101" y="31" width="19" height="35" rx="3" fill="#653044"/>
                <rect x="124" y="19" width="31" height="47" rx="3" fill="#a94f4b"/>
                <rect x="160" y="27" width="24" height="39" rx="3" fill="#d09a70"/>
                <rect x="189" y="22" width="27" height="44" rx="3" fill="#743044"/>
                <rect x="221" y="30" width="20" height="36" rx="3" fill="#b65c5b"/>
                <rect x="246" y="19" width="32" height="47" rx="3" fill="#8e4b3d"/>
                <rect x="283" y="27" width="30" height="39" rx="3" fill="#c58b69"/>
                <rect x="48" y="76" width="28" height="40" rx="3" fill="#bd725d"/>
                <rect x="81" y="82" width="20" height="34" rx="3" fill="#653044"/>
                <rect x="106" y="74" width="31" height="42" rx="3" fill="#9e3f4a"/>
                <rect x="142" y="79" width="23" height="37" rx="3" fill="#d09a70"/>
                <rect x="170" y="73" width="30" height="43" rx="3" fill="#743044"/>
                <rect x="205" y="80" width="22" height="36" rx="3" fill="#b65c5b"/>
                <rect x="232" y="74" width="33" height="42" rx="3" fill="#8e4b3d"/>
                <rect x="270" y="80" width="21" height="36" rx="3" fill="#d09a70"/>
                <rect x="296" y="73" width="23" height="43" rx="3" fill="#9e3f4a"/>
            </g>
            <path d="M18 130 H342 L330 140 H30 Z" fill="url(#shelfWood)"/>
            <g transform="translate(87 123)">
                <path d="M0 14 Q40 -1 91 17 V57 Q43 40 0 55 Z" fill="url(#paper)" stroke="#d8b68f" stroke-width="2"/>
                <path d="M91 17 Q141 -1 182 14 V55 Q137 40 91 57 Z" fill="#f8e8ce" stroke="#d8b68f" stroke-width="2"/>
                <path d="M91 17 V57" stroke="#b98c6d" stroke-width="2"/>
                <path d="M14 24 Q47 15 76 27 M14 34 Q48 25 76 37 M106 27 Q137 15 168 24 M106 37 Q137 25 168 34" fill="none" stroke="#c6a486" stroke-width="2" stroke-linecap="round"/>
                <path d="M4 59 Q45 48 91 64 Q137 48 178 59" fill="none" stroke="#e4c5a2" stroke-width="4" stroke-linecap="round"/>
            </g>
        </svg>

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