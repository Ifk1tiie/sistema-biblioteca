<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F5EBDD;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #FFFAF3;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #561C24;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #561C24;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #D8C2AC;
            border-radius: 7px;
            background: #fffdf9;
            color: #3E2925;
        }

        .role {
            margin-top: 10px;
        }

        .role input {
            width: auto;
            accent-color: #7B2635;
        }

        .role label {
            display: inline;
            margin-left: 5px;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #7B2635;
            color: #FFFAF3;
        }

        a {
            background: #E8D8C4;
            color: #561C24;
        }

        .error {
            color: #9B2525;
            background: #FCE8E8;
            border: 1px solid #E9BABA;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Editar usuario</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user->name) }}"
            required
        >

        <label for="email">Correo electrónico</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            required
        >

        <label for="password">Nueva contraseña</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Dejar vacío para conservar la actual"
            minlength="8"
        >
        <small>Si cambias la contraseña: mínimo 8 caracteres con mayúsculas, minúsculas, números y símbolos.</small>

        <label>Roles del usuario</label>

        @foreach ($roles as $role)
            <div class="role">
                <input
                    type="checkbox"
                    name="roles[]"
                    value="{{ $role->id }}"
                    id="role_{{ $role->id }}"
                    {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'checked' : '' }}
                >

                <label for="role_{{ $role->id }}">
                    {{ $role->name }}
                </label>
            </div>
        @endforeach

        <button type="submit">Actualizar usuario</button>

        <a href="{{ route('users.index') }}">Volver</a>

    </form>

</div>

</body>
</html>
