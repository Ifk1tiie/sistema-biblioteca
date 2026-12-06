<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Crear cuenta — Biblioteca Digital</title>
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

        * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }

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
            padding: 38px 38px;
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

        .brand-top, .brand-perks { position: relative; z-index: 1; }
        .brand-name { display: inline-flex; align-items: center; gap: 10px; font-size: 1.02rem; font-weight: 700; letter-spacing: -.02em; }
        .brand-mark { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 11px; color: var(--wine); background: var(--cream); font-size: 1.1rem; }
        .brand-badge {
            display: inline-flex;
            margin-top: 30px;
            padding: 7px 12px;
            border: 1px solid rgba(232,216,196,.3);
            border-radius: 999px;
            color: var(--cream);
            background: rgba(20,10,12,.18);
            font-size: .76rem;
            font-weight: 650;
            letter-spacing: .04em;
        }
        .brand-panel h2 { max-width: 360px; margin: 18px 0 10px; font-size: clamp(1.8rem, 3vw, 2.35rem); line-height: 1.13; letter-spacing: -.04em; }
        .brand-panel p { max-width: 350px; margin: 0; color: rgba(232,216,196,.82); font-size: .94rem; line-height: 1.65; }
        .brand-perks { list-style: none; padding: 0; margin: 0; display: grid; gap: 9px; color: rgba(232,216,196,.9); font-size: .82rem; }
        .brand-perks li::before { content: "✦"; color: var(--taupe); margin-right: 9px; }

        .form-panel {
            padding: 48px clamp(28px, 5vw, 58px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(145deg, rgba(29,17,19,.98), rgba(18,13,14,.98));
        }
        .form-header { margin-bottom: 28px; }
        .form-header .eyebrow { display: block; margin-bottom: 12px; color: var(--taupe); font-size: .75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .form-header h1 { margin: 0 0 9px; color: var(--cream); font-size: clamp(1.8rem, 3vw, 2.2rem); letter-spacing: -.04em; }
        .form-header p { margin: 0; color: var(--muted); font-size: .9rem; line-height: 1.5; }

        .alert-error { margin-bottom: 18px; padding: 12px 14px; border: 1px solid var(--danger-border); border-radius: 12px; color: var(--danger-text); background: var(--danger-bg); font-size: .85rem; }
        .alert-error ul { margin: 0; padding-left: 18px; }
        .field { margin-bottom: 17px; }
        .field label { display: block; margin-bottom: 7px; color: var(--cream); font-size: .82rem; font-weight: 600; }
        .input-wrap { position: relative; }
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
        .input-wrap input::placeholder { color: rgba(199,183,163,.58); }
        .input-wrap input:focus { border-color: var(--taupe); background: rgba(232,216,196,.11); box-shadow: 0 0 0 3px rgba(199,183,163,.13); }
        .toggle-pass { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); padding: 5px 7px; border: 0; color: var(--taupe); background: transparent; font-size: .78rem; font-weight: 650; cursor: pointer; }
        .toggle-pass:hover { color: var(--cream); }
        .form-options { display: flex; align-items: center; justify-content: space-between; margin: 1px 0 20px; color: var(--muted); font-size: .82rem; }
        .remember-label { display: inline-flex; align-items: center; gap: 8px; cursor: pointer; }
        .remember-label input { accent-color: var(--taupe); }
        .hint { display: block; margin-top: 6px; color: var(--muted); font-size: .76rem; }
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
        .btn-submit:hover { background: var(--taupe); }
        .btn-submit:active { transform: scale(.99); }
        .register-box, .login-box { margin-top: 25px; padding-top: 20px; border-top: 1px solid var(--border); color: var(--muted); text-align: center; font-size: .84rem; }
        .register-link, .login-link { display: inline-block; margin-top: 8px; color: var(--cream); font-weight: 700; text-decoration: none; }
        .register-link:hover, .login-link:hover { color: var(--taupe); text-decoration: underline; }

        @media (max-width: 760px) {
            body { padding: 14px; }
            .auth-shell { max-width: 520px; grid-template-columns: 1fr; min-height: 0; }
            .brand-panel { min-height: 280px; padding: 27px 25px; }
            .brand-panel::before { width: 190px; height: 190px; left: 75%; top: 56%; opacity: .55; }
            .brand-panel h2 { max-width: 300px; font-size: 1.75rem; }
            .brand-perks { margin-top: 30px; }
            .form-panel { padding: 34px 25px; }
        }
        @media (max-width: 390px) {
            .brand-panel { min-height: 300px; }
            .form-panel { padding: 30px 20px; }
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