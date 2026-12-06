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
            --panel: #FFFAF3;
            --text: #561C24;
            --muted: #80616a;
            --border: #ddcbbb;
            --danger-bg: #f8e4e4;
            --danger-border: #e8b9bd;
            --danger-text: #8f1725;
        }

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            color: var(--text);
            background: var(--cream);
        }

        .auth-shell {
            width: 100%;
            max-width: 920px;
            min-height: 0;
            display: grid;
            grid-template-columns: 1.02fr 1fr;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(86, 28, 36, .13);
        }

        /* PANEL IZQUIERDO */
        .brand-panel {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: 0;
            padding: 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: var(--cream);
            background-image:
                linear-gradient(
                    145deg,
                    rgba(109, 41, 50, .78),
                    rgba(86, 28, 36, .76) 58%,
                    rgba(50, 20, 25, .86)
                ),
                url("{{ asset('images/biblioteca.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .brand-content,
        .brand-perks {
            position: relative;
            z-index: 1;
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
        }

        .brand-panel h2 {
            max-width: 360px;
            margin: 20px 0 10px;
            font-size: clamp(1.7rem, 3vw, 2.15rem);
            line-height: 1.13;
            letter-spacing: -.04em;
            color: #fffaf5;
        }

        .brand-panel p {
            max-width: 350px;
            margin: 0;
            color: rgba(232,216,196,.9);
            font-size: .9rem;
            line-height: 1.55;
        }

        .brand-perks {
            list-style: none;
            padding: 0;
            margin: 25px 0 0;
            display: grid;
            gap: 9px;
            color: rgba(255,250,243,.95);
            font-size: .82rem;
            text-shadow: 0 2px 8px rgba(0,0,0,.55);
        }

        .brand-perks li::before {
            content: "✦";
            color: var(--taupe);
            margin-right: 9px;
        }

        /* PANEL DEL FORMULARIO */
        .form-panel {
            padding: 30px clamp(26px, 4vw, 44px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--panel);
        }

        .form-header {
            margin-bottom: 19px;
        }

        .form-header .eyebrow {
            display: block;
            margin-bottom: 9px;
            color: var(--wine-light);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .form-header h1 {
            margin: 0 0 8px;
            color: var(--wine);
            font-size: clamp(1.7rem, 3vw, 2rem);
            letter-spacing: -.04em;
        }

        .form-header p {
            margin: 0;
            color: var(--muted);
            font-size: .86rem;
            line-height: 1.5;
        }

        .alert-error {
            margin-bottom: 13px;
            padding: 10px 12px;
            border: 1px solid var(--danger-border);
            border-radius: 12px;
            color: var(--danger-text);
            background: var(--danger-bg);
            font-size: .82rem;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .alert-status {
            margin-bottom: 13px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--wine);
            background: #F5EBDD;
            font-size: .82rem;
            line-height: 1.5;
        }

        .field {
            margin-bottom: 13px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: var(--wine);
            font-size: .82rem;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input,
        .input-wrap select {
            width: 100%;
            min-height: 43px;
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            color: var(--wine);
            background: #fffdf9;
            font-size: .87rem;
            transition: border-color .18s, background .18s, box-shadow .18s;
        }

        .input-wrap select option {
            color: #1d1113;
            background: var(--cream);
        }

        .input-wrap input::placeholder {
            color: #a58b8c;
        }

        .input-wrap input:focus,
        .input-wrap select:focus {
            border-color: var(--wine-light);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(109,41,50,.10);
        }

        .hint {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: .74rem;
            line-height: 1.4;
        }

        .btn-submit {
            width: 100%;
            min-height: 43px;
            margin-top: 3px;
            padding: 10px 16px;
            border: 0;
            border-radius: 11px;
            color: #FFFAF3;
            background: var(--wine-light);
            font-size: .88rem;
            font-weight: 750;
            cursor: pointer;
            transition: background .18s, transform .1s;
        }

        .btn-submit:hover {
            background: var(--wine);
        }

        .btn-submit:active {
            transform: scale(.99);
        }

        .login-box {
            margin-top: 16px;
            padding-top: 13px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            text-align: center;
            font-size: .82rem;
        }

        .login-link {
            display: inline-block;
            margin-top: 6px;
            color: var(--wine);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link:hover {
            color: var(--wine-light);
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
                min-height: 260px;
                padding: 25px;
            }

            .brand-panel h2 {
                max-width: 300px;
                font-size: 1.7rem;
            }

            .brand-perks {
                margin-top: 20px;
            }

            .form-panel {
                padding: 28px 25px;
            }
        }

        @media (max-width: 390px) {
            .brand-panel {
                min-height: 280px;
            }

            .form-panel {
                padding: 25px 20px;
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
