@extends('layouts.catalog')

@section('title', 'Administración de permisos')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px">
    <div>
        <h1 style="margin:0 0 6px">Administración de permisos</h1>
        <p style="margin:0;color:#76565a">Consulta y administra los permisos del sistema.</p>
    </div>
    <a href="{{ route('permissions.create') }}" class="btn">Crear permiso</a>
</div>

@if (session('success'))
    <p style="color:#386641">{{ session('success') }}</p>
@endif

@if (session('error'))
    <p style="color:#8f3540">{{ session('error') }}</p>
@endif

<div class="table-wrap" style="background:#fffaf3;border:1px solid #ddcbbb;padding:12px;border-radius:12px">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($permissions as $permission)
                <tr>
                    <td>{{ $permission->id }}</td>
                    <td>{{ $permission->name }}</td>
                    <td>{{ $permission->description }}</td>
                    <td style="white-space:nowrap">
                        <a href="{{ route('permissions.edit', $permission) }}" class="edit">Editar</a>
                        <form action="{{ route('permissions.destroy', $permission) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete" onclick="return confirm('¿Eliminar este permiso?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No hay permisos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($permissions->hasPages())
    <nav aria-label="Paginación de permisos" style="display:flex;align-items:center;justify-content:center;gap:12px;flex-wrap:wrap;margin-top:20px">
        @if ($permissions->onFirstPage())
            <span style="padding:8px 13px;border-radius:8px;background:#e4d7ca;color:#8b7770">Anterior</span>
        @else
            <a href="{{ $permissions->previousPageUrl() }}" class="btn btn-gray">Anterior</a>
        @endif

        <span style="color:#561C24;font-size:.9rem">
            Página {{ $permissions->currentPage() }} de {{ $permissions->lastPage() }}
        </span>

        @if ($permissions->hasMorePages())
            <a href="{{ $permissions->nextPageUrl() }}" class="btn">Siguiente</a>
        @else
            <span style="padding:8px 13px;border-radius:8px;background:#e4d7ca;color:#8b7770">Siguiente</span>
        @endif
    </nav>
@endif
@endsection
