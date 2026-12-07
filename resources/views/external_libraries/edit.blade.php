@extends('layouts.catalog')

@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <h1>Editar biblioteca externa</h1>
            <p>Actualiza la información de la institución.</p>
        </div>

        <a href="{{ route('external-libraries.index') }}" class="btn-secondary">
            Volver
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('external-libraries.update', $externalLibrary) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nombre de la biblioteca *</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $externalLibrary->name) }}"
                           required maxlength="150">
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="institution">Institución</label>
                    <input type="text" id="institution" name="institution"
                           value="{{ old('institution', $externalLibrary->institution) }}"
                           maxlength="150">
                    @error('institution') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="contact_person">Persona de contacto</label>
                    <input type="text" id="contact_person" name="contact_person"
                           value="{{ old('contact_person', $externalLibrary->contact_person) }}"
                           maxlength="150">
                    @error('contact_person') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $externalLibrary->email) }}"
                           maxlength="255">
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Teléfono</label>
                    <input type="text" id="phone" name="phone"
                           value="{{ old('phone', $externalLibrary->phone) }}"
                           maxlength="30">
                    @error('phone') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="address">Dirección</label>
                    <input type="text" id="address" name="address"
                           value="{{ old('address', $externalLibrary->address) }}"
                           maxlength="255">
                    @error('address') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full-width">
                    <label for="notes">Observaciones</label>
                    <textarea id="notes" name="notes" rows="4">{{ old('notes', $externalLibrary->notes) }}</textarea>
                    @error('notes') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full-width">
                    <label class="checkbox-label">
                        <input type="checkbox" name="active" value="1"
                               {{ old('active', $externalLibrary->active) ? 'checked' : '' }}>
                        Biblioteca activa
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Guardar cambios</button>
                <a href="{{ route('external-libraries.index') }}" class="btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .page-container {
        padding: 25px;
        color: #3E2925;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h1 {
        color: #561C24;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #765C53;
        margin: 0;
    }

    .form-container {
        background: #FFFAF3;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(86, 28, 36, 0.08);
        max-width: 900px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        color: #561C24;
        font-weight: 600;
    }

    .form-group input:not([type="checkbox"]),
    .form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #D8C2AC;
        border-radius: 7px;
        background: #fffdf9;
        color: #3E2925;
        font: inherit;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #7B2635;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .checkbox-label input {
        accent-color: #7B2635;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .btn-primary, .btn-secondary {
        display: inline-block;
        padding: 11px 17px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-primary {
        background: #7B2635;
        color: #FFFAF3;
    }

    .btn-secondary {
        background: #E8D8C4;
        color: #561C24;
    }

    .error {
        color: #9B2525;
        font-size: 13px;
    }

    @media (max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .full-width {
            grid-column: auto;
        }
    }
</style>
@endsection
