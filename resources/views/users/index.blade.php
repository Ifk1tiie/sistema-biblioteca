@extends('layouts.catalog')

@section('title', 'Administración de usuarios')

@section('content')

<style>
    .users-page {
        width: 100%;
        color: #561C24;
    }

    .users-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .users-toolbar h1 {
        margin: 0 0 6px;
        color: #561C24;
        font-size: 2rem;
    }

    .users-toolbar p {
        margin: 0;
        color: #80616a;
    }

    .users-create {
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

    .users-create:hover {
        background: #561C24;
        color: #FFFAF3;
    }

    .users-success,
    .users-error {
        padding: 13px 17px;
        margin-bottom: 20px;
        border-radius: 10px;
    }

    .users-success {
        background: #efe4d6;
        color: #561C24;
        border: 1px solid #ddcbbb;
    }

    .users-error {
        background: #f8e4e4;
        color: #8f1725;
        border: 1px solid #e8b9bd;
    }

    .users-table-wrap {
        width: 100%;
        overflow-x: auto;
        border-radius: 12px;
        background: #FFFAF3;
        border: 1px solid #ddcbbb;
        box-shadow: 0 5px 18px rgba(86, 28, 36, .07);
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .9rem;
        color: #561C24;
        background: #FFFAF3;
    }

    .users-table th,
    .users-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #ddcbbb;
    }

    .users-table th {
        background: #6D2932 !important;
        color: #FFFAF3 !important;
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .03em;
        white-space: nowrap;
    }

    .users-table tbody td {
        background: #FFFAF3 !important;
        color: #561C24 !important;
    }

    .users-table tbody tr:hover td {
        background: #f4eadc !important;
    }

    .users-table tbody tr:last-child td {
        border-bottom: none;
    }

    .user-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .user-actions form {
        margin: 0;
    }

    .user-edit,
    .user-delete {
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

    .user-edit {
        background: #C7B7A3;
        color: #561C24;
    }

    .user-edit:hover {
        background: #b9a58e;
        color: #561C24;
    }

    .user-delete {
        background: #963746;
        color: #fff;
    }

    .user-delete:hover {
        background: #741f2d;
    }

    .users-empty {
        text-align: center !important;
        padding: 30px !important;
        color: #80616a !important;
    }

    .users-pagination {
        margin-top: 22px;
    }

    .users-pagination nav {
        display: flex;
        justify-content: center;
    }

    .users-pagination nav svg {
        width: 18px !important;
        height: 18px !important;
        max-width: 18px !important;
        max-height: 18px !important;
    }

    @media (max-width: 760px) {
        .users-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .users-toolbar h1 {
            font-size: 1.6rem;
        }

        .users-table {
            min-width: 750px;
        }
    }
</style>

<div class="users-page">

    <div class="users-toolbar">
        <div>
            <h1>Administración de usuarios</h1>
            <p>Consulta y administra las cuentas y sus roles asignados.</p>
        </div>

        <a href="{{ route('users.create') }}" class="users-create">
            Registrar usuario
        </a>
    </div>

    @if (session('success'))
        <div class="users-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="users-error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="users-table-wrap">
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo electrónico</th>
                    <th>Roles</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            @forelse ($user->roles as $role)
                                {{ $role->name }}@if (!$loop->last), @endif
                            @empty
                                Sin rol asignado
                            @endforelse
                        </td>

                        <td>
                            <div class="user-actions">
                                <a href="{{ route('users.edit', $user) }}"
                                   class="user-edit">
                                    Editar
                                </a>

                                <form action="{{ route('users.destroy', $user) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="user-delete"
                                        data-confirm-title="¿Eliminar usuario?"
                                        data-confirm-message="¿Estás seguro de que deseas eliminar al usuario {{ $user->name }}?">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="users-empty">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="users-pagination">
        {{ $users->links() }}
    </div>

</div>

@endsection
