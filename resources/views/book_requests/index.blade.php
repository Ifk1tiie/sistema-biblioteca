@extends('layouts.catalog')

@section('title', 'Solicitudes de libros')

@section('content')

@php
    $isAdmin = auth()->user()->roles()
        ->whereRaw('LOWER(name) IN (?, ?)', ['admin', 'administrador'])
        ->exists();
@endphp

<div class="book-requests-page">

    <div class="page-header">
        <div>
            <h1>Solicitudes de libros</h1>
            <p>Consulta y administra las solicitudes de libros de la biblioteca.</p>
        </div>

        @if(!$isAdmin)
            <a class="btn" href="{{ route('book-requests.create') }}">
                + Solicitar libro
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
        <table class="requests-table">
            <thead>
                <tr>
                    <th>Solicitante</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Área</th>
                    <th>Motivo</th>
                    <th>Estado</th>

                    @if($isAdmin)
                        <th>Gestión</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($requests as $item)
                    <tr>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->author ?? '—' }}</td>
                        <td>{{ $item->subject ?? '—' }}</td>
                        <td>{{ $item->reason ?? '—' }}</td>

                        <td>
                            <span class="status status-{{ $item->status }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        @if($isAdmin)
                            <td>
                                <form method="POST"
                                      action="{{ route('book-requests.update', $item) }}"
                                      class="admin-form">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" required>
                                        @foreach([
                                            'pendiente',
                                            'aprobada',
                                            'rechazada',
                                            'comprado'
                                        ] as $s)
                                            <option value="{{ $s }}"
                                                @selected($item->status === $s)>
                                                {{ ucfirst($s) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit" class="btn-update">
                                        Actualizar
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="empty-message">
                            No hay solicitudes de libros registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        {{ $requests->links() }}
    </div>

</div>

<style>
    .book-requests-page {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
        color: #3E2925;
        box-sizing: border-box;
    }

    .book-requests-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .book-requests-page h1 {
        color: #561C24;
        margin: 0 0 7px;
        font-size: 2rem;
    }

    .book-requests-page .page-header p {
        color: #765C53;
        margin: 0;
    }

    .book-requests-page .btn,
    .book-requests-page .btn-update {
        display: inline-block;
        padding: 10px 16px;
        border: none;
        border-radius: 7px;
        background: #7B2635;
        color: #FFFAF3;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .book-requests-page .table-container {
        width: 100%;
        overflow-x: auto;
        box-sizing: border-box;
        background: #FFFAF3;
        border-radius: 10px;
        padding: 12px;
        box-shadow: 0 2px 8px rgba(86, 28, 36, 0.08);
    }

    .book-requests-page .requests-table {
        width: 100%;
        border-collapse: collapse;
    }

    .book-requests-page .requests-table th {
        background: #561C24;
        color: #FFFAF3;
        padding: 12px;
        text-align: left;
        font-size: 13px;
    }

    .book-requests-page .requests-table td {
        padding: 12px;
        border-bottom: 1px solid #E8D8C4;
        font-size: 13px;
        vertical-align: middle;
    }

    .book-requests-page .status {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .book-requests-page .status-pendiente {
        background: #FFF0CC;
        color: #805B12;
    }

    .book-requests-page .status-aprobada,
    .book-requests-page .status-comprado {
        background: #DCEEDC;
        color: #286438;
    }

    .book-requests-page .status-rechazada {
        background: #FCE8E8;
        color: #9B2525;
    }

    .book-requests-page .admin-form {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 110px;
    }

    .book-requests-page .admin-form select {
        padding: 8px;
        border: 1px solid #D8C2AC;
        border-radius: 6px;
        background: #fffdf9;
        color: #3E2925;
    }

    .book-requests-page .btn-update {
        padding: 8px 10px;
    }

    .book-requests-page .empty-message {
        text-align: center;
        padding: 25px !important;
        color: #765C53;
    }

    .book-requests-page .alert-success,
    .book-requests-page .alert-error {
        padding: 12px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
    }

    .book-requests-page .alert-success {
        background: #DCEEDC;
        color: #286438;
    }

    .book-requests-page .alert-error {
        background: #FCE8E8;
        color: #9B2525;
    }

    .book-requests-page .pagination-container {
        margin-top: 20px;
    }

    @media (max-width: 760px) {
        .book-requests-page h1 {
            font-size: 1.5rem;
        }

        .book-requests-page .requests-table {
            min-width: 750px;
        }
    }
</style>

@endsection
