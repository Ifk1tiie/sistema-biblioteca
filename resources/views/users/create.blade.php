@extends('layouts.catalog')

@section('title', 'Registrar usuario')

@section('content')

<style>
    .user-create-page {
        width: 100%;
        color: #561C24;
    }

    .user-create-card {
        max-width: 650px;
        margin: 0 auto;
        padding: 30px;
        background: #FFFAF3;
        border: 1px solid #E8D8C4;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(86, 28, 36, 0.07);
    }

    .user-create-card h1 {
        color: #561C24;
        margin: 0 0 8px;
        font-size: 26px;
    }

    .user-create-description {
        color: #80665B;
        margin-bottom: 25px;
    }

    .user-create-page label {
        display: block;
        margin: 17px 0 7px;
        color: #561C24;
        font-weight: 600;
    }

    .user-create-page input[type="text"],
    .user-create-page input[type="email"],
    .user-create-page input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #D8C2AC;
        border-radius: 7px;
        background: #FFFFFF;
        color: #3E2925;
        font-size: 14px;
        outline: none;
    }

    .user-create-page input:focus {
        border-color: #8B3A46;
        box-shadow: 0 0 0 3px rgba(139, 58, 70, 0.10);
    }

    .user-create-help {
        display: block;
        margin-top: 7px;
        color: #80665B;
        font-size: 12px;
    }

    .user-create-roles {
        margin-top: 10px;
        padding: 15px;
        background: #F5EBDD;
        border: 1px solid #E8D8C4;
        border-radius: 8px;
    }

    .user-create-role {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 9px 0;
    }

    .user-create-role input {
        accent-color: #7B2635;
        width: 16px;
        height: 16px;
    }

    .user-create-role label {
        display: inline;
        margin: 0;
        font-weight: normal;
        cursor: pointer;
    }

    .user-create-error {
        padding: 12px 15px;
        margin-bottom: 20px;
        background: #FCE8E8;
        color: #9B2525;
        border: 1px solid #E9BABA;
        border-radius: 8px;
    }

    .user-create-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .user-create-button {
        display: inline-block;
        padding: 11px 20px;
        border: none;
        border-radius: 7px;
        background: #7B2635;
        color: #FFFFFF;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .user-create-button:hover {
        background: #561C24;
        color: #FFFFFF;
    }

    .user-create-back {
        display: inline-block;
        padding: 11px 20px;
        border-radius: 7px;
        background: #E8D8C4;
        color: #561C24;
        font-weight: 600;
        text-decoration: none;
    }

    .user-create-back:hover {
        background: #DCC6AD;
        color: #561C24;
    }

    @media (max-width: 600px) {
        .user-create-card {
            padding: 20px;
        }
    }
</style>

<div class="user-create-page">

    <div class="user-create-card">

        <h1>Registrar usuario</h1>

        <p class="user-create-description">
            Completa los datos para crear una nueva cuenta de usuario.
        </p>

        @if ($errors->any())
            <div class="user-create-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <label for="name">Nombre</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
            >

            <label for="email">Correo electrónico</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            <label for="password">Contraseña</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                required
            >

            <small class="user-create-help">
                Usa mínimo 8 caracteres con mayúsculas, minúsculas, números y símbolos.
            </small>

            <label>Roles del usuario</label>

            <div class="user-create-roles">
                @foreach ($roles as $role)
                    <div class="user-create-role">
                        <input
                            type="checkbox"
                            name="roles[]"
                            value="{{ $role->id }}"
                            id="role_{{ $role->id }}"
                            {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}
                        >

                        <label for="role_{{ $role->id }}">
                            {{ $role->name }}
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="user-create-actions">
                <button type="submit" class="user-create-button">
                    Registrar usuario
                </button>

                <a href="{{ route('users.index') }}" class="user-create-back">
                    Volver
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
