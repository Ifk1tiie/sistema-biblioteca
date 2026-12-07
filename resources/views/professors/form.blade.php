@extends('layouts.catalog')
@section('title', $professor->exists ? 'Editar profesor' : 'Registrar profesor')

@section('content')
    @include('layouts.academic-profile-form', [
        'module' => 'professors',
        'profile' => $professor,
        'heading' => $professor->exists ? 'Editar profesor' : 'Registrar profesor',
        'profileLabel' => 'profesor',
        'profileFields' => [
            'department' => ['Departamento o facultad', 150, true],
            'specialty' => ['Especialidad', 150, true],
        ],
    ])
@endsection