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
            --wine-light: #6D2932;
            --taupe: #C7B7A3;
            --cream: #E8D8C4;
            --panel: #1d1113;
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
            background: rgba(29,17,19,.96);
            border: 1px solid rgba(232,216,196,.16);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 30px 90px rgba(0,0,0,.48);
        }

        .brand-panel {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: var(--cream);
            background:
                radial-gradient(ellipse at 48% 58%, rgba(199,183,163,.2), transparent 38%),
                linear-gradient(145deg, #6D2932 0%, #561C24 58%, #321419 100%);
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 285px;
            height: 285px;
            border-radius: 50%;
            left: 50%;
            top: 48%;
            transform: translate(-50%, -50%);
            background:
                radial-gradient(circle at 32% 28%, #fff0dc 0%, #C7B7A3 9%, #a77b70 24%, #6D2932 48%, #321419 72%);
            box-shadow: 0 0 38px rgba(232,216,196,.3), 0 0 100px rgba(199,183,163,.2);
            opacity: .82;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            z-index: -1;
            width: 430px;
            height: 90px;
            left: 12%;
            top: 52%;
            transform: rotate(-28deg);
            background: linear-gradient(90deg, transparent, rgba(232,216,196,.2), rgba(232,216,196,.55), transparent);
            filter: blur(16px);
        }

        .brand-content,
        .brand-perks {
            position: relative;
            z-index: 1;
        }

        .brand-badge {
            display: inline-flex;
            padding: 7px 12px;
            border: 1px solid rgba(232,216,196,.3);
            border-radius: 999px;
            color: var(--cream);
            background: rgba(20,10,12,.18);
            font-size: .76rem;
            font-weight: 650;
            letter-spacing: .04em;
        }

        .brand-panel h2 {
            max-width: 360px;
            margin: 24px 0 12px;
            font-size: clamp(1.8rem, 3vw, 2.35rem);
            line-height: 1.13;
            letter-spacing: -.04em;
        }

        .brand-panel p {
            max-width: 350px;
            margin: 0;
            color: rgba(232,216,196,.82);
            font-size: .94rem;
            line-height: 1.65;
        }

        .library-art {
            width: 100%;
            max-width: 330px;
            height: 178px;
            margin: 22px auto 8px;
            display: block;
            filter: drop-shadow(0 15px 18px rgba(0,0,0,.22));
        }

        .brand-perks {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 10px;
            color: rgba(232,216,196,.9);
            font-size: .84rem;
        }

        .brand-perks li::before {
            content: "✦";
            color: var(--taupe);
            margin-right: 9px;
        }

        .form-panel {
            padding: 48px clamp(28px, 5vw, 58px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(145deg, rgba(29,17,19,.98), rgba(18,13,14,.98));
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
                min-height: 280px;
                padding: 27px 25px;
            }

            .brand-panel::before {
                width: 190px;
                height: 190px;
                left: 75%;
                top: 56%;
                opacity: .55;
            }

            .brand-panel h2 {
                max-width: 300px;
                font-size: 1.75rem;
            }

            .library-art {
                max-width: 260px;
                height: 145px;
            }

            .brand-perks {
                margin-top: 20px;
            }

            .form-panel {
                padding: 34px 25px;
            }
        }

        @media (max-width: 390px) {
            .brand-panel {
                min-height: 300px;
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

        <svg class="library-art" viewBox="0 0 360 190" role="img" aria-label="Ilustración de una estantería con libros y un libro abierto">
            <defs>
                <linearGradient id="shelfWood" x1="0" x2="1">
                    <stop offset="0" stop-color="#8d4b45"/>
                    <stop offset="1" stop-color="#c28a68"/>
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
