@extends('layouts.catalog')

@section('title', 'Administración de roles')

@section('content')
<div class="toolbar" style="justify-content:space-between; margin-bottom:22px;">
    <div>
        <h1 style="margin:0 0 6px;">Administración de roles</h1>
        <p style="margin:0;">Consulta y administra los roles del sistema.</p>
    </div>
    <a href="{{ route('roles.create') }}" class="btn">Crear rol</a>
</div>

@if (session('success'))
    <div style="padding:12px 16px; margin-bottom:18px; border-radius:10px; background:#efe4d6; color:#561C24;">
        {{ session('success') }}
    </div>
@endif

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Permisos asignados</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($roles as $role)
                <tr>
                    <td>{{ $role->id }}</td>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->description ?: '—' }}</td>
                    <td>
                        @forelse ($role->permissions as $permission)
                            {{ $permission->name }}@if (!$loop->last), @endif
                        @empty
                            Sin permisos
                        @endforelse
                    </td>
                    <td>
                        <div class="toolbar">
                            <a href="{{ route('roles.edit', $role) }}" class="edit">Editar</a>
                            <form action="{{ route('roles.destroy', $role) }}" method="POST" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete"
                                    data-confirm-title="¿Eliminar rol?"
                                    data-confirm-message="¿Estás seguro de que deseas eliminar el rol {{ $role->name }}?">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No hay roles registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:20px;">
    {{ $roles->links() }}
</div>
@endsection
