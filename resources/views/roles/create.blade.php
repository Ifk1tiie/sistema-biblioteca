@extends('layouts.catalog')

@section('title', 'Crear rol')

@section('content')

<style>
    .role-create-page {
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
        color: #561C24;
    }

    .role-create-header {
        margin-bottom: 24px;
    }

    .role-create-header h1 {
        margin: 0 0 8px;
        color: #561C24;
        font-size: 2rem;
    }

    .role-create-header p {
        margin: 0;
        color: #80616a;
    }

    .role-create-card {
        background: #FFFAF3;
        border: 1px solid #ddcbbb;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 5px 18px rgba(86, 28, 36, .07);
    }

    .role-create-card label {
        display: block;
        margin-bottom: 8px;
        color: #561C24;
        font-weight: 700;
    }

    .role-create-card input[type="text"],
    .role-create-card textarea {
        display: block;
        width: 100%;
        padding: 12px 14px;
        margin-bottom: 22px;
        border: 1px solid #ddcbbb;
        border-radius: 9px;
        background: #fffdf9;
        color: #561C24;
        font-family: Arial, sans-serif;
        font-size: .95rem;
        outline: none;
    }

    .role-create-card input[type="text"]:focus,
    .role-create-card textarea:focus {
        border-color: #6D2932;
        box-shadow: 0 0 0 3px rgba(109, 41, 50, .10);
    }

    .role-create-card textarea {
        resize: vertical;
        min-height: 100px;
    }

    .role-permissions-title {
        margin: 5px 0 12px;
        color: #561C24;
        font-weight: 700;
    }

    .role-permissions-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 25px;
    }

    .role-permission {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border: 1px solid #ddcbbb;
        border-radius: 9px;
        background: #fffdf9;
    }

    .role-permission input {
        width: 17px;
        height: 17px;
        accent-color: #6D2932;
        cursor: pointer;
    }

    .role-permission label {
        margin: 0;
        font-weight: 500;
        cursor: pointer;
    }

    .role-create-errors {
        padding: 13px 17px;
        margin-bottom: 22px;
        border-radius: 10px;
        background: #f8e4e4;
        color: #8f1725;
        border: 1px solid #e8b9bd;
    }

    .role-create-errors p {
        margin: 4px 0;
    }

    .role-create-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .role-save,
    .role-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border: none;
        border-radius: 9px;
        font-size: .92rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .role-save {
        background: #6D2932;
        color: #FFFAF3;
    }

    .role-save:hover {
        background: #561C24;
    }

    .role-cancel {
        background: #C7B7A3;
        color: #561C24;
    }

    .role-cancel:hover {
        background: #b9a58e;
        color: #561C24;
    }

    @media (max-width: 650px) {
        .role-create-card {
            padding: 20px;
        }

        .role-permissions-list {
            grid-template-columns: 1fr;
        }

        .role-create-header h1 {
            font-size: 1.6rem;
        }
    }
</style>

<div class="role-create-page">

    <div class="role-create-header">
        <h1>Crear rol</h1>
        <p>Registra un nuevo rol y configura los permisos que tendrá dentro del sistema.</p>
    </div>

    <div class="role-create-card">

        @if ($errors->any())
            <div class="role-create-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('roles.store') }}" method="POST">
            @csrf

            <label for="name">Nombre del rol</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                maxlength="100"
                placeholder="Ejemplo: Bibliotecario"
                required
            >

            <label for="description">Descripción</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Describe las funciones de este rol..."
            >{{ old('description') }}</textarea>

            <p class="role-permissions-title">Permisos del rol</p>

            <div class="role-permissions-list">
                @foreach ($permissions as $permission)
                    <div class="role-permission">
                        <input
                            type="checkbox"
                            name="permissions[]"
                            value="{{ $permission->id }}"
                            id="permission_{{ $permission->id }}"
                            {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}
                        >

                        <label for="permission_{{ $permission->id }}">
                            {{ $permission->name }}
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="role-create-actions">
                <a href="{{ route('roles.index') }}" class="role-cancel">
                    Cancelar
                </a>

                <button type="submit" class="role-save">
                    Guardar rol
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
