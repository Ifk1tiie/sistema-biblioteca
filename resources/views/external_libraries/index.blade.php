@extends('layouts.catalog')

@section('content')
<div class="external-libraries-page">
    <div class="page-header">
        <div>
            <h1>Bibliotecas externas</h1>
            <p>Administra las instituciones disponibles para préstamos interbibliotecarios.</p>
        </div>

        <a href="{{ route('external-libraries.create') }}" class="btn-primary">
            + Registrar biblioteca
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Biblioteca</th>
                    <th>Institución</th>
                    <th>Persona de contacto</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($libraries as $library)
                    <tr>
                        <td>{{ $library->name }}</td>
                        <td>{{ $library->institution ?? '—' }}</td>
                        <td>{{ $library->contact_person ?? '—' }}</td>
                        <td>{{ $library->email ?? '—' }}</td>
                        <td>{{ $library->phone ?? '—' }}</td>
                        <td>
                            @if($library->active)
                                <span class="status-active">Activa</span>
                            @else
                                <span class="status-inactive">Inactiva</span>
                            @endif
                        </td>
                        <td class="actions">
                            <a href="{{ route('external-libraries.edit', $library) }}" class="btn-secondary">
                                Editar
                            </a>

                            <form action="{{ route('external-libraries.destroy', $library) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Deseas eliminar esta biblioteca?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-message">
                            Todavía no hay bibliotecas externas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        {{ $libraries->links() }}
    </div>
</div>

<style>
    .external-libraries-page {
        width: 100%;
        max-width: 1250px;
        box-sizing: border-box;
        margin: 0 auto;
        color: #3E2925;
    }

    .external-libraries-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .external-libraries-page .page-header h1 {
        color: #561C24;
        margin: 0 0 7px;
    }

    .external-libraries-page .page-header p {
        margin: 0;
        color: #765C53;
    }

    .external-libraries-page .btn-primary,
    .external-libraries-page .btn-secondary,
    .external-libraries-page .btn-danger {
        display: inline-block;
        box-sizing: border-box;
        padding: 10px 16px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
        white-space: nowrap;
    }

    .external-libraries-page .btn-primary {
        background: #7B2635;
        color: #FFFAF3;
    }

    .external-libraries-page .btn-secondary {
        background: #E8D8C4;
        color: #561C24;
    }

    .external-libraries-page .btn-danger {
        background: #9B2525;
        color: white;
    }

    .external-libraries-page .table-container {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        background: #FFFAF3;
        border-radius: 10px;
        padding: 15px;
        overflow-x: auto;
        box-shadow: 0 2px 8px rgba(86, 28, 36, 0.08);
    }

    .external-libraries-page .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .external-libraries-page .data-table th {
        background: #561C24;
        color: #FFFAF3;
        padding: 13px;
        text-align: left;
        white-space: nowrap;
    }

    .external-libraries-page .data-table td {
        padding: 13px;
        border-bottom: 1px solid #E8D8C4;
        overflow-wrap: anywhere;
    }

    .external-libraries-page .actions {
        display: flex;
        gap: 7px;
        align-items: center;
        flex-wrap: wrap;
    }

    .external-libraries-page .actions form {
        margin: 0;
    }

    .external-libraries-page .status-active,
    .external-libraries-page .status-inactive {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 12px;
        white-space: nowrap;
    }

    .external-libraries-page .status-active {
        background: #DCEEDC;
        color: #286438;
    }

    .external-libraries-page .status-inactive {
        background: #FCE8E8;
        color: #9B2525;
    }

    .external-libraries-page .empty-message {
        text-align: center;
        padding: 30px !important;
        color: #765C53;
    }

    .external-libraries-page .alert-success,
    .external-libraries-page .alert-error {
        padding: 12px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
    }

    .external-libraries-page .alert-success {
        background: #DCEEDC;
        color: #286438;
    }

    .external-libraries-page .alert-error {
        background: #FCE8E8;
        color: #9B2525;
    }

    .external-libraries-page .pagination-container {
        margin-top: 20px;
    }

    @media (max-width: 760px) {
        .external-libraries-page .table-container {
            padding: 10px;
        }

        .external-libraries-page .page-header {
            align-items: flex-start;
        }
    }
</style>
@endsection
