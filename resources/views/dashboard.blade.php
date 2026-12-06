@extends('layouts.catalog')
@section('title', 'Panel Principal')

@section('content')
<div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:24px;">
    <div>
        <h1 style="margin:0 0 4px; font-size:1.7rem;">
            {{ $isAdmin ? 'Panel de Administración' : 'Biblioteca Digital' }}
        </h1>
        <p style="margin:0; color:#64748b;">
            Hola, <strong>{{ auth()->user()->name }}</strong> —
            {{ $isAdmin ? 'Control de inventario, base de datos y permisos.' : 'Explora el catálogo y consulta la disponibilidad de libros.' }}
        </p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('books.index') }}" class="btn">Ver catálogo de libros</a>
        @if ($permissions->contains('gestionar_libros'))
            <a href="{{ route('books.create') }}" class="btn" style="background:#059669;">+ Registrar libro</a>
        @endif
    </div>
</div>

{{-- Métricas de Stock y Base de Datos --}}
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:16px; margin-bottom:26px;">
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px;">
        <div style="font-size:.8rem; color:#64748b; font-weight:600;">TÍTULOS EN BD (books)</div>
        <div style="font-size:1.8rem; font-weight:700; margin-top:6px;">{{ $stats['books_count'] }}</div>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px;">
        <div style="font-size:.8rem; color:#64748b; font-weight:600;">STOCK TOTAL (total_copies)</div>
        <div style="font-size:1.8rem; font-weight:700; margin-top:6px; color:#1d4ed8;">{{ $stats['total_copies'] }}</div>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px;">
        <div style="font-size:.8rem; color:#64748b; font-weight:600;">DISPONIBLES (available_copies)</div>
        <div style="font-size:1.8rem; font-weight:700; margin-top:6px; color:#059669;">{{ $stats['available_copies'] }}</div>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px;">
        <div style="font-size:.8rem; color:#64748b; font-weight:600;">CATEGORÍAS (categories)</div>
        <div style="font-size:1.8rem; font-weight:700; margin-top:6px;">{{ $stats['categories_count'] }}</div>
    </div>

    @if ($isAdmin)
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px;">
            <div style="font-size:.8rem; color:#64748b; font-weight:600;">USUARIOS / ROLES / PERMISOS</div>
            <div style="font-size:1.35rem; font-weight:700; margin-top:8px;">
                {{ $stats['users_count'] }} / {{ $stats['roles_count'] }} / {{ $stats['permissions_count'] }}
            </div>
        </div>
    @endif
</div>

@if ($isAdmin)
    {{-- Módulos de administración --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(230px, 1fr)); gap:16px; margin-bottom:28px;">
        @if ($permissions->contains('gestionar_usuarios'))
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:20px;">
                <h3 style="margin:0 0 6px;">Usuarios</h3>
                <p style="margin:0 0 14px; color:#64748b; font-size:.9rem;">Administra cuentas registradas y sus accesos.</p>
                <a href="{{ route('users.index') }}" class="btn">Administrar usuarios</a>
            </div>
        @endif

        @if ($permissions->contains('gestionar_roles'))
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:20px;">
                <h3 style="margin:0 0 6px;">Roles</h3>
                <p style="margin:0 0 14px; color:#64748b; font-size:.9rem;">Define roles y asigna permisos del sistema.</p>
                <a href="{{ route('roles.index') }}" class="btn">Administrar roles</a>
            </div>
        @endif

        @if ($permissions->contains('gestionar_permisos'))
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:20px;">
                <h3 style="margin:0 0 6px;">Permisos</h3>
                <p style="margin:0 0 14px; color:#64748b; font-size:.9rem;">Controla las capacidades por módulo.</p>
                <a href="{{ route('permissions.index') }}" class="btn">Administrar permisos</a>
            </div>
        @endif

        @if ($permissions->contains('gestionar_estudiantes'))
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:20px;">
                <h3>Estudiantes ({{ $stats['students_count'] }})</h3><p>Registrar y consultar estudiantes.</p>
                <a href="{{ route('students.index') }}" class="btn">Administrar estudiantes</a>
            </div>
        @endif
        @if ($permissions->contains('gestionar_docentes'))
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:20px;">
                <h3>Docentes ({{ $stats['teachers_count'] }})</h3><p>Registrar y consultar docentes.</p>
                <a href="{{ route('teachers.index') }}" class="btn">Administrar docentes</a>
            </div>
        @endif
        @if ($permissions->contains('gestionar_reservas'))
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:20px;">
                <h3>Reservas ({{ $stats['reservations_count'] }})</h3><p>Gestionar reservas y devoluciones.</p>
                <a href="{{ route('reservations.index') }}" class="btn">Administrar reservas</a>
            </div>
        @endif
        @if ($permissions->contains('ver_reportes'))
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:20px;">
                <h3>Reportes y estadísticas</h3><p>Consultar actividad por fechas.</p>
                <a href="{{ route('reports.index') }}" class="btn">Ver reportes</a>
            </div>
        @endif
        @if ($permissions->contains('gestionar_categorias'))
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:20px;">
                <h3 style="margin:0 0 6px;">Categorías</h3>
                <p style="margin:0 0 14px; color:#64748b; font-size:.9rem;">Organiza los géneros y áreas temáticas.</p>
                <a href="{{ route('categories.index') }}" class="btn">Administrar categorías</a>
            </div>
        @endif
    </div>

    {{-- Estado de stock de libros en BD --}}
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:20px;">
        <h2 style="margin:0 0 14px; font-size:1.15rem;">Control rápido de stock en base de datos</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Disponibles</th>
                        <th>Total</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lowStockBooks as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            <td><strong>{{ $book->title }}</strong></td>
                            <td>{{ $book->category->name ?? '—' }}</td>
                            <td>{{ $book->available_copies }}</td>
                            <td>{{ $book->total_copies }}</td>
                            <td>
                                @if ($permissions->contains('gestionar_libros'))
                                    <a href="{{ route('books.edit', $book) }}" class="edit">Ajustar stock</a>
                                @else
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-gray">Ver</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Aún no hay libros en la base de datos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection