@extends('layouts.catalog')

@section('title', 'Detalle del estudiante')

@section('content')

<h1>{{ $student->full_name }}</h1>

<div style="background:white;padding:20px;border-radius:12px">

    <p><b>Primer nombre:</b> {{ $student->first_name }}</p>
    <p><b>Segundo nombre:</b> {{ $student->middle_name ?? 'No indicado' }}</p>
    <p><b>Primer apellido:</b> {{ $student->last_name }}</p>
    <p><b>Segundo apellido:</b> {{ $student->second_last_name ?? 'No indicado' }}</p>

    <p><b>Tipo de documento:</b> {{ $student->document_type_label }}</p>
    <p><b>Número de documento:</b> {{ $student->document_number ?? $student->cip }}</p>
    <p><b>Verificación del documento:</b> {{ $student->document_verified_at ? 'Verificado por administración' : 'Pendiente de revisión' }}</p>
    <p><b>Facultad:</b> {{ $student->faculty?->name ?? 'No asignada' }}</p>
    <p><b>Carrera:</b> {{ $student->careerRecord?->name ?? $student->career }}</p>
    <p><b>Fecha de nacimiento:</b> {{ $student->birth_date?->format('d/m/Y') ?? 'No indicada' }}</p>
    <p><b>Correo institucional:</b> {{ $student->email }}</p>
    <p><b>Cuenta:</b> {{ $student->user?->email ?? 'Sin vincular' }}</p>

    <h3>Historial de reservas</h3>

    @forelse($student->reservations as $reservation)
        <p>
            {{ $reservation->book->title }}
            — {{ $reservation->status }}
            — {{ $reservation->reservation_date->format('d/m/Y') }}
        </p>
    @empty
        <p>Sin reservas.</p>
    @endforelse

</div>

<a href="{{ route('students.index') }}">Volver</a>

@endsection
