@extends('layouts.catalog')
@section('title', $student->exists ? 'Editar estudiante' : 'Registrar estudiante')

@section('content')
    @include('layouts.academic-profile-form', [
        'module' => 'students',
        'profile' => $student,
        'heading' => $student->exists ? 'Editar estudiante' : 'Registrar estudiante',
        'profileLabel' => 'estudiante',
        'profileFields' => ['career' => ['Carrera actual', 150, true]],
    ])
@endsection