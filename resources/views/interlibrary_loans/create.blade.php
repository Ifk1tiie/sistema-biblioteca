@extends('layouts.catalog')

@section('content')
<div class="loan-create-page">
    <div class="page-header">
        <div>
            <h1>Nueva solicitud de préstamo</h1>
            <p>Completa los datos del libro que necesitas solicitar.</p>
        </div>

        <a href="{{ route('interlibrary-loans.index') }}" class="btn-secondary">
            Volver
        </a>
    </div>

    <div class="form-container">
        @if($libraries->isEmpty())
            <div class="alert-warning">
                No hay bibliotecas externas activas disponibles. Contacta al administrador.
            </div>
        @else
            <form action="{{ route('interlibrary-loans.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="external_library_id">Biblioteca externa *</label>

                        <select id="external_library_id" name="external_library_id" required>
                            <option value="">Selecciona una biblioteca</option>

                            @foreach($libraries as $library)
                                <option value="{{ $library->id }}"
                                    {{ old('external_library_id') == $library->id ? 'selected' : '' }}>
                                    {{ $library->name }}
                                    @if($library->institution)
                                        — {{ $library->institution }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('external_library_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="book_title">Título del libro *</label>

                        <input type="text" id="book_title" name="book_title"
                               value="{{ old('book_title') }}"
                               required maxlength="200"
                               placeholder="Nombre del libro">

                        @error('book_title')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="author">Autor</label>

                        <input type="text" id="author" name="author"
                               value="{{ old('author') }}"
                               maxlength="150"
                               placeholder="Nombre del autor">

                        @error('author')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="isbn">ISBN</label>

                        <input type="text" id="isbn" name="isbn"
                               value="{{ old('isbn') }}"
                               maxlength="30"
                               placeholder="Código ISBN">

                        @error('isbn')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="reason">Motivo de la solicitud</label>

                        <textarea id="reason" name="reason" rows="4"
                                  maxlength="2000"
                                  placeholder="Explica brevemente por qué necesitas este libro">{{ old('reason') }}</textarea>

                        @error('reason')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        Enviar solicitud
                    </button>

                    <a href="{{ route('interlibrary-loans.index') }}" class="btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        @endif
    </div>
</div>

<style>
    .loan-create-page {
        width: 100%;
        max-width: 1050px;
        box-sizing: border-box;
        margin-left: auto;
        margin-right: auto;
        color: #3E2925;
    }

    .loan-create-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .loan-create-page .page-header h1 {
        color: #561C24;
        margin: 0 0 7px;
    }

    .loan-create-page .page-header p {
        color: #765C53;
        margin: 0;
    }

    .loan-create-page .form-container {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        margin-left: auto;
        margin-right: auto;
        background: #FFFAF3;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(86, 28, 36, 0.08);
    }

    .loan-create-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .loan-create-page .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .loan-create-page .full-width {
        grid-column: 1 / -1;
    }

    .loan-create-page .form-group label {
        color: #561C24;
        font-weight: 600;
    }

    .loan-create-page .form-group input,
    .loan-create-page .form-group select,
    .loan-create-page .form-group textarea {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #D8C2AC;
        border-radius: 7px;
        background: #fffdf9;
        color: #3E2925;
        font: inherit;
    }

    .loan-create-page .form-group input:focus,
    .loan-create-page .form-group select:focus,
    .loan-create-page .form-group textarea:focus {
        outline: none;
        border-color: #7B2635;
    }

    .loan-create-page .form-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .loan-create-page .btn-primary,
    .loan-create-page .btn-secondary {
        display: inline-block;
        padding: 11px 17px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }

    .loan-create-page .btn-primary {
        background: #7B2635;
        color: #FFFAF3;
    }

    .loan-create-page .btn-secondary {
        background: #E8D8C4;
        color: #561C24;
    }

    .loan-create-page .error {
        color: #9B2525;
        font-size: 13px;
    }

    .loan-create-page .alert-warning {
        background: #FFF0CC;
        color: #805B12;
        padding: 15px;
        border-radius: 7px;
    }

    @media (max-width: 650px) {
        .loan-create-page .form-grid {
            grid-template-columns: 1fr;
        }

        .loan-create-page .full-width {
            grid-column: auto;
        }

        .loan-create-page .form-container {
            padding: 18px;
        }
    }
</style>
@endsection
