@extends('layouts.catalog')

@section('title', 'Administración de roles')

@section('content')

<style>
    .roles-page {
        width: 100%;
        color: #561C24;
    }

    .roles-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .roles-toolbar h1 {
        margin: 0 0 6px;
        color: #561C24;
        font-size: 2rem;
    }

    .roles-toolbar p {
        margin: 0;
        color: #80616a;
    }

    .roles-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 10px;
        background: #6D2932;
        color: #FFFAF3;
        font-weight: 700;
        text-decoration: none;
    }

    .roles-create:hover {
        background: #561C24;
        color: #FFFAF3;
    }

    .roles-success {
        padding: 13px 17px;
        margin-bottom: 20px;
        border-radius: 10px;
        background: #efe4d6;
        color: #561C24;
        border: 1px solid #ddcbbb;
    }

    .roles-error {
        padding: 13px 17px;
        margin-bottom: 20px;
        border-radius: 10px;
        background: #f8e4e4;
        color: #8f1725;
        border: 1px solid #e8b9bd;
    }

    .roles-table-wrap {
        width: 100%;
        overflow-x: auto;
        border-radius: 12px;
        background: #FFFAF3;
        border: 1px solid #ddcbbb;
        box-shadow: 0 5px 18px rgba(86, 28, 36, .07);
    }

    .roles-table {
        width: 100%;
        border-collapse: collapse;
        background: #FFFAF3;
        color: #561C24;
        font-size: .9rem;
    }

    .roles-table th {
        padding: 14px 16px;
        background: #6D2932 !important;
        color: #FFFAF3 !important;
        text-align: left;
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .03em;
        white-space: nowrap;
        border-bottom: 1px solid #ddcbbb;
    }

    .roles-table td {
        padding: 14px 16px;
        background: #FFFAF3 !important;
        color: #561C24 !important;
        text-align: left;
        border-bottom: 1px solid #ddcbbb;
        vertical-align: middle;
    }

    .roles-table tbody tr:hover td {
        background: #f4eadc !important;
    }

    .roles-table tbody tr:last-child td {
        border-bottom: none;
    }

    .roles-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .roles-actions form {
        margin: 0;
    }

    .role-edit,
    .role-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 14px;
        border: none;
        border-radius: 9px;
        font-size: .88rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .role-edit {
        background: #C7B7A3;
        color: #561C24;
    }

    .role-edit:hover {
        background: #b9a58e;
        color: #561C24;
    }

    .role-delete {
        background: #963746;
        color: #fff;
    }

    .role-delete:hover {
        background: #741f2d;
    }

    .roles-empty {
        text-align: center !important;
        padding: 30px !important;
        color: #80616a !important;
    }

    .roles-pagination {
        margin-top: 22px;
    }

    .roles-pagination nav {
        display: flex;
        justify-content: center;
    }

    .roles-pagination nav svg {
        width: 18px !important;
        height: 18px !important;
    }

    @media (max-width: 760px) {
        .roles-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .roles-table {
            min-width: 800px;
        }
    }
</style>

<div class="roles-page">

    <div class="roles-toolbar">
        <div>
            <h1>Administración de roles</h1>
            <p>Consulta y administra los roles del sistema.</p>
        </div>

        <a href="{{ route('roles.create') }}" class="roles-create">
            Crear rol
        </a>
    </div>

    @if (session('success'))
        <div class="roles-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="roles-error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="roles-table-wrap">
        <table class="roles-table">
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
                            <div class="roles-actions">
                                <a href="{{ route('roles.edit', $role) }}"
                                   class="role-edit">
                                    Editar
                                </a>

                                <form action="{{ route('roles.destroy', $role) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="role-delete"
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
                        <td colspan="5" class="roles-empty">
                            No hay roles registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="roles-pagination">
        {{ $roles->links() }}
    </div>

</div>

@endsection
