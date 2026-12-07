@extends('layouts.catalog')
@section('title', 'Estudiantes')

@section('content')
<div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
    <h1 style="margin:0;">Estudiantes</h1>
    <a href="{{ route('students.create') }}" class="btn">Registrar estudiante</a>
</div>

@include('layouts.profile-messages')

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th scope="col">CIP</th>
                <th scope="col">Estudiante</th>
                <th scope="col">Carrera</th>
                <th scope="col">Cuenta</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->cip }}</td>
                    <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->first_surname }} {{ $student->second_surname }}</td>
                    <td>{{ $student->career }}</td>
                    <td>{{ $student->user->email }}</td>
                    <td>
                        <div class="toolbar">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-gray">Ver ficha</a>
                            <a href="{{ route('students.edit', $student) }}" class="edit">Editar</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Aún no hay estudiantes registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $students->links() }}</div>
@endsection
