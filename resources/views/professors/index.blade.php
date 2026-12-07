@extends('layouts.catalog')
@section('title', 'Profesores')

@section('content')
<div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
    <h1 style="margin:0;">Profesores</h1>
    <a href="{{ route('professors.create') }}" class="btn">Registrar profesor</a>
</div>

@include('layouts.profile-messages')

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th scope="col">CIP</th>
                <th scope="col">Profesor</th>
                <th scope="col">Departamento o facultad</th>
                <th scope="col">Especialidad</th>
                <th scope="col">Cuenta</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($professors as $professor)
                <tr>
                    <td>{{ $professor->cip }}</td>
                    <td>{{ $professor->first_name }} {{ $professor->middle_name }} {{ $professor->first_surname }} {{ $professor->second_surname }}</td>
                    <td>{{ $professor->department }}</td>
                    <td>{{ $professor->specialty }}</td>
                    <td>{{ $professor->user->email }}</td>
                    <td>
                        <div class="toolbar">
                            <a href="{{ route('professors.show', $professor) }}" class="btn btn-gray">Ver ficha</a>
                            <a href="{{ route('professors.edit', $professor) }}" class="edit">Editar</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Aún no hay profesores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $professors->links() }}</div>
@endsection
