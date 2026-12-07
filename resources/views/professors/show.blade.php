@extends('layouts.catalog')
@section('title', 'Ficha del profesor')

@section('content')
<div style="max-width:760px; margin:0 auto;">
    <div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
        <h1 style="margin:0;">Ficha del profesor</h1>
        <a href="{{ route('professors.index') }}" class="btn btn-gray">Volver</a>
    </div>

    @include('layouts.profile-messages')

    <div style="background:#fff; border:1px solid #ddcbbb; border-radius:14px; padding:24px;">
        <dl style="display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap:16px; margin:0 0 20px;">
            @foreach ([
                'CIP' => $professor->cip,
                'Primer nombre' => $professor->first_name,
                'Segundo nombre' => $professor->middle_name,
                'Primer apellido' => $professor->first_surname,
                'Segundo apellido' => $professor->second_surname,
                'Fecha de nacimiento' => $professor->birth_date->format('d/m/Y'),
                'Departamento o facultad' => $professor->department,
                'Especialidad' => $professor->specialty,
                'Cuenta de usuario' => $professor->user->email,
            ] as $label => $value)
                <div>
                    <dt><strong>{{ $label }}</strong></dt>
                    <dd style="margin:4px 0 0;">{{ $value ?? '—' }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="toolbar">
            <a href="{{ route('professors.edit', $professor) }}" class="edit">Editar ficha</a>
            <form method="POST" action="{{ route('professors.destroy', $professor) }}"
                  onsubmit="return confirm('¿Eliminar esta ficha de profesor? La cuenta de usuario se conservará.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete">Eliminar ficha</button>
            </form>
        </div>
    </div>
</div>
@endsection
