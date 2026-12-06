@extends('layouts.catalog')

@section('title', 'Crear permiso')

@section('content')

<style>
    .permission-create-page {
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
        color: #561C24;
    }

    .permission-create-header {
        margin-bottom: 24px;
    }

    .permission-create-header h1 {
        margin: 0 0 8px;
        color: #561C24;
        font-size: 2rem;
    }

    .permission-create-header p {
        margin: 0;
        color: #80616a;
    }

    .permission-create-card {
        background: #FFFAF3;
        border: 1px solid #ddcbbb;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 5px 18px rgba(86, 28, 36, .07);
    }

    .permission-create-card label {
        display: block;
        margin-bottom: 8px;
        color: #561C24;
        font-weight: 700;
    }

    .permission-create-card input[type="text"],
    .permission-create-card textarea {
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
        box-sizing: border-box;
        outline: none;
    }

    .permission-create-card input:focus,
    .permission-create-card textarea:focus {
        border-color: #6D2932;
        box-shadow: 0 0 0 3px rgba(109, 41, 50, .10);
    }

    .permission-create-card textarea {
        resize: vertical;
        min-height: 100px;
    }

    .permission-create-errors {
        padding: 13px 17px;
        margin-bottom: 22px;
        border-radius: 10px;
        background: #f8e4e4;
        color: #8f1725;
        border: 1px solid #e8b9bd;
    }

    .permission-create-errors p {
        margin: 4px 0;
    }

    .permission-create-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .permission-save,
    .permission-cancel {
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

    .permission-save {
        background: #6D2932;
        color: #FFFAF3;
    }

    .permission-save:hover {
        background: #561C24;
    }

    .permission-cancel {
        background: #C7B7A3;
        color: #561C24;
    }

    .permission-cancel:hover {
        background: #b9a58e;
        color: #561C24;
    }

    @media (max-width: 650px) {
        .permission-create-card {
            padding: 20px;
        }

        .permission-create-header h1 {
            font-size: 1.6rem;
        }
    }
</style>

<div class="permission-create-page">

    <div class="permission-create-header">
        <h1>Crear permiso</h1>
        <p>Registra un nuevo permiso para controlar las funciones disponibles dentro del sistema.</p>
    </div>

    <div class="permission-create-card">

        @if ($errors->any())
            <div class="permission-create-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('permissions.store') }}" method="POST">
            @csrf

            <label for="name">Nombre del permiso</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                maxlength="100"
                placeholder="Ejemplo: gestionar_libros"
                required
            >

            <label for="description">Descripción</label>
            <textarea
                id="description"
                name="description"
                maxlength="255"
                rows="4"
                placeholder="Describe qué permite realizar este permiso..."
            >{{ old('description') }}</textarea>

            <div class="permission-create-actions">
                <a href="{{ route('permissions.index') }}" class="permission-cancel">
                    Cancelar
                </a>

                <button type="submit" class="permission-save">
                    Guardar permiso
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
