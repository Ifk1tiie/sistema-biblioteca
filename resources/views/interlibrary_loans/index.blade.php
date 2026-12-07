@extends('layouts.catalog')

@section('content')
<div class="loans-page">

    <div class="page-header">
        <div>
            <h1>Préstamos interbibliotecarios</h1>
            <p>Consulta y administra las solicitudes de libros a otras bibliotecas.</p>
        </div>

        @if(!$isAdmin)
            <a href="{{ route('interlibrary-loans.create') }}" class="btn-primary">
                + Nueva solicitud
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="table-container">
        <table class="loans-table">
            <thead>
                <tr>
                    <th>Libro solicitado</th>
                    <th>Autor</th>
                    <th>Biblioteca externa</th>

                    @if($isAdmin)
                        <th>Solicitante</th>
                    @endif

                    <th>Fecha de solicitud</th>
                    <th>Estado</th>

                    @if($isAdmin)
                        <th>Administración</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($loans as $loan)
                    <tr>
                        <td>
                            <strong>{{ $loan->book_title }}</strong>

                            @if($loan->isbn)
                                <small>ISBN: {{ $loan->isbn }}</small>
                            @endif

                            @if($loan->reason)
                                <small class="reason">
                                    Motivo: {{ $loan->reason }}
                                </small>
                            @endif
                        </td>

                        <td>{{ $loan->author ?? 'No especificado' }}</td>

                        <td>{{ $loan->externalLibrary->name }}</td>

                        @if($isAdmin)
                            <td>{{ $loan->user->name }}</td>
                        @endif

                        <td>{{ $loan->request_date->format('d/m/Y') }}</td>

                        <td>
                            <span class="status status-{{ $loan->status }}">
                                {{ ucfirst($loan->status) }}
                            </span>

                            @if($loan->loan_date)
                                <small>
                                    Préstamo: {{ $loan->loan_date->format('d/m/Y') }}
                                </small>
                            @endif

                            @if($loan->return_date)
                                <small>
                                    Devolución: {{ $loan->return_date->format('d/m/Y') }}
                                </small>
                            @endif
                        </td>

                        @if($isAdmin)
                            <td class="admin-cell">
                                <form action="{{ route('interlibrary-loans.update', $loan) }}"
                                      method="POST"
                                      class="admin-form">
                                    @csrf
                                    @method('PATCH')

                                    <label>Estado</label>
                                    <select name="status" required>
                                        @foreach([
                                            'pendiente' => 'Pendiente',
                                            'aprobada' => 'Aprobada',
                                            'rechazada' => 'Rechazada',
                                            'recibida' => 'Recibida',
                                            'devuelta' => 'Devuelta'
                                        ] as $value => $label)
                                            <option value="{{ $value }}"
                                                {{ $loan->status === $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <label>Fecha de préstamo</label>
                                    <input type="date" name="loan_date"
                                           value="{{ $loan->loan_date?->format('Y-m-d') }}">

                                    <label>Fecha de devolución</label>
                                    <input type="date" name="return_date"
                                           value="{{ $loan->return_date?->format('Y-m-d') }}">

                                    <label>Observaciones administrativas</label>
                                    <textarea name="admin_notes" rows="2">{{ $loan->admin_notes }}</textarea>

                                    <button type="submit" class="btn-update">
                                        Actualizar
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 7 : 5 }}" class="empty-message">
                            No hay solicitudes de préstamos interbibliotecarios registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        {{ $loans->links() }}
    </div>

</div>

<style>
    .loans-page {
        width: 100%;
        max-width: 1250px;
        min-width: 0;
        box-sizing: border-box;
        margin: 0 auto;
        color: #3E2925;
    }

    .loans-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .loans-page .page-header h1 {
        color: #561C24;
        margin: 0 0 7px;
        font-size: 2rem;
    }

    .loans-page .page-header p {
        color: #765C53;
        margin: 0;
    }

    .loans-page .btn-primary {
        display: inline-block;
        padding: 10px 16px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
        background: #7B2635;
        color: #FFFAF3;
        font-weight: 600;
        white-space: nowrap;
    }

    .loans-page .table-container {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        background: #FFFAF3;
        border-radius: 10px;
        padding: 12px;
        box-shadow: 0 2px 8px rgba(86, 28, 36, 0.08);
        overflow-x: auto;
    }

    .loans-page .loans-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .loans-page .loans-table th {
        background: #561C24;
        color: #FFFAF3;
        padding: 12px 9px;
        text-align: left;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .loans-page .loans-table td {
        padding: 12px 9px;
        border-bottom: 1px solid #E8D8C4;
        font-size: 13px;
        vertical-align: top;
        overflow-wrap: anywhere;
    }

    .loans-page .loans-table td small {
        display: block;
        margin-top: 6px;
        color: #765C53;
        font-size: 11px;
    }

    .loans-page .reason {
        line-height: 1.4;
    }

    .loans-page .status {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .loans-page .status-pendiente {
        background: #FFF0CC;
        color: #805B12;
    }

    .loans-page .status-aprobada,
    .loans-page .status-recibida {
        background: #DCEEDC;
        color: #286438;
    }

    .loans-page .status-rechazada {
        background: #FCE8E8;
        color: #9B2525;
    }

    .loans-page .status-devuelta {
        background: #E8D8F0;
        color: #653B7A;
    }

    .loans-page .admin-form {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .loans-page .admin-form label {
        color: #561C24;
        font-size: 11px;
        font-weight: 600;
    }

    .loans-page .admin-form input,
    .loans-page .admin-form select,
    .loans-page .admin-form textarea {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 7px;
        border: 1px solid #D8C2AC;
        border-radius: 6px;
        background: #fffdf9;
        color: #3E2925;
        font: inherit;
        font-size: 12px;
    }

    .loans-page .btn-update {
        padding: 8px 10px;
        border: none;
        border-radius: 6px;
        background: #7B2635;
        color: #FFFAF3;
        font-weight: 600;
        cursor: pointer;
    }

    .loans-page .empty-message {
        text-align: center;
        padding: 30px 15px !important;
        color: #765C53;
        font-size: 14px;
    }

    .loans-page .alert-success,
    .loans-page .alert-error {
        padding: 12px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
    }

    .loans-page .alert-success {
        background: #DCEEDC;
        color: #286438;
    }

    .loans-page .alert-error {
        background: #FCE8E8;
        color: #9B2525;
    }

    .loans-page .pagination-container {
        margin-top: 20px;
    }

    @media (max-width: 760px) {
        .loans-page .table-container {
            padding: 8px;
        }

        .loans-page .loans-table {
            min-width: 650px;
        }

        .loans-page .page-header h1 {
            font-size: 1.5rem;
        }
    }
</style>
@endsection
