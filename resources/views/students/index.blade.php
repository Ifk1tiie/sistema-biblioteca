@extends('layouts.catalog')
@section('title','Estudiantes')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <h1>Estudiantes</h1>
    <a class="btn" href="{{ route('students.create') }}">Registrar estudiante</a>
</div>

<form method="GET" class="toolbar" style="margin:16px 0">
    <input name="q" value="{{ request('q') }}" placeholder="Buscar por documento, nombre, facultad o carrera" style="padding:10px;min-width:260px;border:1px solid #cbd5e1;border-radius:8px">
    <button class="btn">Buscar</button>
</form>

@if(session('success'))<p>{{ session('success') }}</p>@endif
@if(session('error'))<p>{{ session('error') }}</p>@endif

<div style="background:white;padding:12px;border-radius:12px;overflow:auto">
    <table>
        <thead>
            <tr>
                <th>Documento</th>
                <th>Verificación</th>
                <th>Nombre</th>
                <th>Facultad</th>
                <th>Carrera</th>
                <th>Cuenta</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->document_type_label }}: {{ $student->document_number ?? $student->cip }}</td>
                <td>{{ $student->document_verified_at ? 'Verificado' : 'Pendiente de revisión' }}</td>
                <td>{{ $student->full_name }}</td>
                <td>{{ $student->faculty?->name ?? 'No asignada' }}</td>
                <td>{{ $student->careerRecord?->name ?? $student->career }}</td>
                <td>{{ $student->user?->email ?? 'Sin vincular' }}</td>
                <td>
                    <a href="{{ route('students.show',$student) }}">Ver</a> ·
                    <a href="{{ route('students.edit',$student) }}">Editar</a> ·
                    <form method="POST" action="{{ route('students.destroy',$student) }}" style="display:inline" onsubmit="return confirm('¿Eliminar estudiante?')">
                        @csrf
                        @method('DELETE')
                        <button class="delete">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No hay estudiantes registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px">{{ $students->links() }}</div>
@endsection
