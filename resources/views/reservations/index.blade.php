@extends('layouts.catalog')

@section('title', 'Reservas')

@section('content')

@php
    $isAdmin = auth()->user()->roles()
        ->whereRaw('LOWER(name) IN (?, ?)', ['admin', 'administrador'])
        ->exists();
@endphp

<div class="reservations-page">

    <div class="page-header">
        <div>
            <h1>Reservas</h1>
            <p>Consulta y administra las reservas de libros de la biblioteca.</p>
        </div>

        @if(!$isAdmin)
            <a class="btn" href="{{ route('reservations.create') }}">
                + Nueva reserva
            </a>
        @endif
    </div>

    <form method="GET" class="toolbar filters-form">
        <input
            name="q"
            value="{{ request('q') }}"
            placeholder="CIP, estudiante o libro"
        >

        <select name="status">
            <option value="">Todos los estados</option>

            @foreach([
                'solicitada',
                'aprobada',
                'rechazada',
                'activa',
                'devuelta',
                'cancelada'
            ] as $status)
                <option value="{{ $status }}"
                    @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">Filtrar</button>
    </form>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="table-container">
        <table class="reservations-table">
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Libro</th>
                    <th>Fecha</th>
                    <th>Devolución</th>
                    <th>Estado</th>
                    <th>Actualizar</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reservations as $reservation)
                    <tr>
                        <td>
                            {{ $reservation->student->full_name }}
                            ({{ $reservation->student->cip }})
                        </td>

                        <td>{{ $reservation->book->title }}</td>

                        <td>
                            {{ $reservation->reservation_date->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $reservation->return_date->format('d/m/Y') }}
                        </td>

                        <td>
                            <span class="status status-{{ $reservation->status }}">
                                {{ ucfirst($reservation->status) }}
                            </span>
                        </td>

                        <td>
                            <form
                                method="POST"
                                action="{{ route('reservations.status', $reservation) }}"
                                class="admin-form"
                            >
                                @csrf
                                @method('PATCH')

                                <select name="status">
                                    @foreach([
                                        'aprobada',
                                        'rechazada',
                                        'activa',
                                        'devuelta',
                                        'cancelada'
                                    ] as $status)
                                        <option value="{{ $status }}"
                                            @selected($reservation->status === $status)>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit" class="btn-update">
                                    Guardar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-message">
                            No hay reservas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        {{ $reservations->links() }}
    </div>

</div>

<style>
    .reservations-page {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
        box-sizing: border-box;
        color: #3E2925;
    }

    .reservations-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .reservations-page h1 {
        color: #561C24;
        margin: 0 0 7px;
        font-size: 2rem;
    }

    .reservations-page .page-header p {
        color: #765C53;
        margin: 0;
    }

    .reservations-page .btn,
    .reservations-page .btn-update {
        padding: 10px 16px;
        border: none;
        border-radius: 7px;
        background: #7B2635;
        color: #FFFAF3;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }

    .reservations-page .filters-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 20px 0;
    }

    .reservations-page .filters-form input,
    .reservations-page .filters-form select,
    .reservations-page .admin-form select {
        padding: 10px;
        border: 1px solid #D8C2AC;
        border-radius: 6px;
        background: #fffdf9;
        color: #3E2925;
        font: inherit;
    }

    .reservations-page .table-container {
        width: 100%;
        overflow-x: auto;
        box-sizing: border-box;
        background: #FFFAF3;
        border-radius: 10px;
        padding: 12px;
        box-shadow: 0 2px 8px rgba(86, 28, 36, 0.08);
    }

    .reservations-page .reservations-table {
        width: 100%;
        border-collapse: collapse;
    }

    .reservations-page .reservations-table th {
        background: #561C24;
        color: #FFFAF3;
        padding: 12px;
        text-align: left;
        font-size: 13px;
    }

    .reservations-page .reservations-table td {
        padding: 12px;
        border-bottom: 1px solid #E8D8C4;
        font-size: 13px;
        vertical-align: middle;
    }

    .reservations-page .status {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .reservations-page .status-solicitada {
        background: #FFF0CC;
        color: #805B12;
    }

    .reservations-page .status-aprobada,
    .reservations-page .status-activa {
        background: #DCEEDC;
        color: #286438;
    }

    .reservations-page .status-rechazada,
    .reservations-page .status-cancelada {
        background: #FCE8E8;
        color: #9B2525;
    }

    .reservations-page .status-devuelta {
        background: #E8D8F0;
        color: #653B7A;
    }

    .reservations-page .admin-form {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 110px;
    }

    .reservations-page .btn-update {
        padding: 8px 10px;
    }

    .reservations-page .empty-message {
        text-align: center;
        padding: 25px !important;
        color: #765C53;
    }

    .reservations-page .alert-success,
    .reservations-page .alert-error {
        padding: 12px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
    }

    .reservations-page .alert-success {
        background: #DCEEDC;
        color: #286438;
    }

    .reservations-page .alert-error {
        background: #FCE8E8;
        color: #9B2525;
    }

    .reservations-page .pagination-container {
        margin-top: 20px;
    }

    @media (max-width: 760px) {
        .reservations-page h1 {
            font-size: 1.5rem;
        }

        .reservations-page .reservations-table {
            min-width: 700px;
        }

        .reservations-page .filters-form {
            flex-direction: column;
        }
    }
</style>

@endsection
