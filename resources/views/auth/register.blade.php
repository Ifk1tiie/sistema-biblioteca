<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Activar cuenta — Biblioteca Digital</title>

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
            line-height: 1.6;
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

        .alert-status {
            margin-bottom: 18px;
            padding: 12px 14px;
            border: 1px solid rgba(199,183,163,.35);
            border-radius: 12px;
            color: var(--cream);
            background: rgba(199,183,163,.10);
            font-size: .85rem;
            line-height: 1.5;
        }

        .field {
            margin-bottom: 19px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: var(--cream);
            font-size: .84rem;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input,
        .input-wrap select {
            width: 100%;
            min-height: 47px;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            color: var(--cream);
            background: rgba(232,216,196,.07);
            font-size: .9rem;
            transition: border-color .18s, background .18s, box-shadow .18s;
        }

        .input-wrap select option {
            color: #1d1113;
            background: var(--cream);
        }

        .input-wrap input::placeholder {
            color: rgba(199,183,163,.58);
        }

        .input-wrap input:focus,
        .input-wrap select:focus {
            border-color: var(--taupe);
            background: rgba(232,216,196,.11);
            box-shadow: 0 0 0 3px rgba(199,183,163,.13);
        }

        .hint {
            display: block;
            margin-top: 7px;
            color: var(--muted);
            font-size: .77rem;
            line-height: 1.5;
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

        .login-box {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            text-align: center;
            font-size: .84rem;
        }

        .login-link {
            display: inline-block;
            margin-top: 8px;
            color: var(--cream);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link:hover {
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

            .brand-perks {
                margin-top: 30px;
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
            <span class="brand-badge">Activación segura</span>

            <h2>Bienvenido a la Biblioteca Digital</h2>

            <p>
                Activa tu cuenta institucional para consultar el catálogo,
                revisar la disponibilidad de libros y acceder a los servicios
                de la biblioteca.
            </p>
        </div>

        <ul class="brand-perks">
            <li>Registro exclusivo para estudiantes y docentes</li>
            <li>Verificación mediante correo institucional</li>
            <li>Protección de los datos de tu expediente</li>
        </ul>
    </aside>

    <main class="form-panel">

        <div class="form-header">
            <span class="eyebrow">Biblioteca Digital</span>
            <h1>Activar cuenta</h1>
            <p>
                Ingresa los datos de tu expediente previamente registrado
                y revisado por la administración. Enviaremos un código
                al correo institucional guardado en tu ficha.
            </p>
        </div>

        @if (session('status'))
            <div class="alert-status" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="field">
                <label for="person_type">Tipo de cuenta</label>

                <div class="input-wrap">
                    <select id="person_type" name="person_type" required>
                        <option value="student" @selected(old('person_type', 'student') === 'student')>
                            Estudiante
                        </option>

                        <option value="teacher" @selected(old('person_type') === 'teacher')>
                            Docente
                        </option>
                    </select>
                </div>
            </div>

            <div class="field" id="document_type_field">
                <label for="document_type">Tipo de documento</label>

                <div class="input-wrap">
                    <select id="document_type" name="document_type">
                        <option value="panamanian_id" @selected(old('document_type', 'panamanian_id') === 'panamanian_id')>
                            Cédula panameña
                        </option>

                        <option value="cedula_e" @selected(old('document_type') === 'cedula_e')>
                            Cédula E
                        </option>

                        <option value="foreign_id" @selected(old('document_type') === 'foreign_id')>
                            Documento de identidad extranjero
                        </option>

                        <option value="passport" @selected(old('document_type') === 'passport')>
                            Pasaporte
                        </option>

                        <option value="residence_card" @selected(old('document_type') === 'residence_card')>
                            Carné de residencia
                        </option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="identifier" id="identifier_label">
                    Número de documento
                </label>

                <div class="input-wrap">
                    <input
                        id="identifier"
                        type="text"
                        name="identifier"
                        value="{{ old('identifier') }}"
                        maxlength="40"
                        placeholder="Ejemplo: 8-999-1234"
                        required
                        autocomplete="off"
                    >
                </div>

                <span class="hint" id="identifier_hint">
                    Selecciona el tipo de documento y escribe el número
                    como aparece en él.
                </span>
            </div>

            <button type="submit" class="btn-submit">
                Enviar código de verificación
            </button>
        </form>

        <div class="login-box">
            <span>¿Ya tienes una cuenta?</span><br>

            <a href="{{ route('login') }}" class="login-link">
                Iniciar sesión
            </a>
        </div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const personType = document.getElementById('person_type');
    const documentTypeField = document.getElementById('document_type_field');
    const documentType = document.getElementById('document_type');
    const identifier = document.getElementById('identifier');
    const identifierLabel = document.getElementById('identifier_label');
    const identifierHint = document.getElementById('identifier_hint');

    const documentPatterns = {
        panamanian_id: {
            pattern: '^(?:[0-9]{1,2}-[0-9]{1,4}-[0-9]{1,6}|(?:PE|N|PI|AV|NT|OP)-[A-Z0-9-]{4,25})$',
            placeholder: 'Ejemplo: 8-999-1234',
            hint: 'Escribe tu cédula panameña con el formato y los guiones del documento.'
        },

        cedula_e: {
            pattern: '^E-[A-Z0-9-]{4,25}$',
            placeholder: 'Ejemplo: E-8-123-456',
            hint: 'Escribe tu cédula E con la letra E y los bloques separados por guiones.'
        },

        foreign_id: {
            pattern: '^[A-Z0-9][A-Z0-9-]{4,29}$',
            placeholder: 'Número del documento nacional',
            hint: 'Escribe el número de tu documento nacional extranjero, entre 5 y 30 letras o números.'
        },

        passport: {
            pattern: '^[A-Z0-9][A-Z0-9-]{4,29}$',
            placeholder: 'Número de pasaporte',
            hint: 'Escribe entre 5 y 30 letras o números; se permiten guiones.'
        },

        residence_card: {
            pattern: '^[A-Z0-9][A-Z0-9-]{4,29}$',
            placeholder: 'Número de carné de residencia',
            hint: 'Escribe entre 5 y 30 letras o números; se permiten guiones.'
        }
    };

    function updateIdentityFields() {
        const isStudent = personType.value === 'student';

        documentTypeField.hidden = !isStudent;
        documentType.disabled = !isStudent;
        documentType.required = isStudent;

        if (isStudent) {
            identifierLabel.textContent = 'Número de documento';

            const selected = documentPatterns[documentType.value]
                || documentPatterns.panamanian_id;

            identifier.placeholder = selected.placeholder;
            identifier.pattern = selected.pattern;
            identifier.title = selected.hint;
            identifierHint.textContent = selected.hint;

        } else {
            identifierLabel.textContent = 'Código de empleado';
            identifier.placeholder = 'Ejemplo: DOC-001';
            identifier.pattern = '^[A-Za-z0-9-]{3,30}$';
            identifier.title = 'Ingresa el código de empleado asignado por la administración.';
            identifierHint.textContent =
                'Ingresa el código de empleado asignado por la administración.';
        }
    }

    personType.addEventListener('change', updateIdentityFields);
    documentType.addEventListener('change', updateIdentityFields);

    identifier.addEventListener('input', function () {
        identifier.value = identifier.value.toUpperCase().replace(/\s+/g, '');
    });

    updateIdentityFields();
});
</script>

</body>
</html>
