@extends('layouts.catalog')
@section('title', $loan->exists ? 'Editar solicitud interbibliotecaria' : 'Registrar solicitud interbibliotecaria')

@section('content')
<div style="max-width:780px; margin:0 auto;">
    <div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
        <h1 style="margin:0;">{{ $loan->exists ? 'Editar solicitud' : 'Registrar solicitud' }}</h1>
        <a class="btn btn-gray" href="{{ $loan->exists ? route('interlibrary.show', $loan) : route('interlibrary.index') }}">Volver</a>
    </div>

    @include('layouts.profile-messages')

    <form method="POST" action="{{ $loan->exists ? route('interlibrary.update', $loan) : route('interlibrary.store') }}"
          style="padding:24px; border:1px solid var(--border); border-radius:14px; background:var(--surface);">
        @csrf
        @if ($loan->exists)
            @method('PUT')
        @endif
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap:16px;">
            @foreach ([
                'book_title' => ['Título del libro', 'text', true],
                'book_author' => ['Autor (opcional)', 'text', false],
                'institution' => ['Institución contraparte', 'text', true],
                'requester_name' => ['Nombre del solicitante', 'text', true],
                'requester_email' => ['Correo del solicitante (opcional)', 'email', false],
                'requested_on' => ['Fecha de solicitud', 'date', true],
                'due_on' => ['Devolución prevista', 'date', true],
            ] as $field => [$label, $type, $required])
                @php($value = old($field, $type === 'date' ? $loan->$field?->toDateString() : $loan->$field))
                <label>{{ $label }}
                    <input type="{{ $type }}" name="{{ $field }}" value="{{ is_scalar($value) ? $value : '' }}"
                           @if ($type !== 'date') maxlength="191" @endif @required($required)
                           style="display:block; width:100%; border:1px solid var(--border); padding:8px;">
                </label>
            @endforeach
            <label>Sentido del préstamo
                <select name="direction" required style="display:block; width:100%; border:1px solid var(--border); padding:8px;">
                    <option value="">Selecciona una opción</option>
                    @foreach (\App\Models\InterlibraryLoan::DIRECTIONS as $value => $label)
                        <option value="{{ $value }}" @selected(old('direction', $loan->direction) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <button type="submit" class="btn" style="margin-top:18px;">Guardar solicitud</button>
    </form>
</div>
@endsection
