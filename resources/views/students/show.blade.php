@extends('layouts.catalog')
@section('title', 'Ficha del estudiante')

@section('content')
<div style="max-width:760px; margin:0 auto;">
    <div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
        <h1 style="margin:0;">Ficha del estudiante</h1>
        <a href="{{ route('students.index') }}" class="btn btn-gray">Volver</a>
    </div>

    @include('layouts.profile-messages')

    <div style="background:#fff; border:1px solid #ddcbbb; border-radius:14px; padding:24px;">
        <dl style="display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap:16px; margin:0 0 20px;">
            @foreach ([
                'CIP' => $student->cip,
                'Primer nombre' => $student->first_name,
                'Segundo nombre' => $student->middle_name,
                'Primer apellido' => $student->first_surname,
                'Segundo apellido' => $student->second_surname,
                'Fecha de nacimiento' => $student->birth_date->format('d/m/Y'),
                'Carrera actual' => $student->career,
                'Cuenta de usuario' => $student->user->email,
            ] as $label => $value)
                <div>
                    <dt><strong>{{ $label }}</strong></dt>
                    <dd style="margin:4px 0 0;">{{ $value ?? '—' }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="toolbar">
            <a href="{{ route('students.edit', $student) }}" class="edit">Editar ficha</a>
            <form method="POST" action="{{ route('students.destroy', $student) }}"
                  onsubmit="return confirm('¿Eliminar esta ficha de estudiante? La cuenta de usuario se conservará.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete">Eliminar ficha</button>
            </form>
        </div>
    </div>
</div>
@endsection
