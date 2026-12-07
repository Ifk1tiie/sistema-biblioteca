@extends('layouts.catalog')
@section('title', $management ? 'Gestión de reservas y préstamos' : 'Mis reservas y préstamos')

@section('content')
@php
    $listingRoute = $management ? 'reservations.manage' : 'reservations.index';
    $formatDate = fn ($date) => $date?->timezone('America/Panama')->format('d/m/Y H:i') ?? '—';
@endphp

<div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
    <h1 style="margin:0;">{{ $management ? 'Gestión de reservas y préstamos' : 'Mis reservas y préstamos' }}</h1>
    @if ($canReserve)
        <a href="{{ route('reservations.create') }}" class="btn">Reservar libro</a>
    @endif
</div>

@include('layouts.profile-messages')

<form method="GET" action="{{ route($listingRoute) }}" class="toolbar" style="margin-bottom:16px;">
    <label for="status">Estado</label>
    <select id="status" name="status" style="padding:8px; border:1px solid var(--border);">
        <option value="">Todos</option>
        @foreach ($statuses as $option)
            <option value="{{ $option->value }}" @selected($status === $option->value)>{{ $option->label() }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-gray">Filtrar</button>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th scope="col">Libro</th>
                @if ($management)
                    <th scope="col">Usuario</th>
                @endif
                <th scope="col">Reserva y plazo</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservations as $reservation)
                @php
                    $pendingPickup = $reservation->status === \App\Models\ReservationStatus::Active && $reservation->pickup_expires_at->isFuture();
                    $loaned = $reservation->status === \App\Models\ReservationStatus::Loaned;
                @endphp
                <tr>
                    <td>{{ $reservation->book->title }}</td>
                    @if ($management)
                        <td>
                            {{ $reservation->user->name }}<br>
                            <small>{{ $reservation->user->email }} · {{ ucfirst($reservation->borrower_type) }}</small>
                        </td>
                    @endif
                    <td>
                        Reserva: {{ $formatDate($reservation->reserved_at) }}<br>
                        @if ($reservation->status === \App\Models\ReservationStatus::Active)
                            Retiro hasta: {{ $formatDate($reservation->pickup_expires_at) }}<br>
                        @endif
                        @if ($reservation->loaned_at)
                            Entrega: {{ $formatDate($reservation->loaned_at) }}<br>
                        @endif
                        Devolución prevista: {{ $formatDate($reservation->due_at) }} ({{ $reservation->duration_days }} días)
                    </td>
                    <td>
                        {{ $reservation->status->label() }}
                        @if ($loaned && $reservation->due_at->isPast())
                            <br><strong>Devolución atrasada</strong>
                        @elseif ($reservation->status === \App\Models\ReservationStatus::Active && ! $pendingPickup)
                            <br><small>Plazo de retiro superado</small>
                        @endif
                        @if ($closedAt = $reservation->returned_at ?? $reservation->cancelled_at ?? $reservation->expired_at)
                            <br><small>{{ $formatDate($closedAt) }}</small>
                        @endif
                    </td>
                    <td>
                        <div class="toolbar">
                            @if ($management && $reservation->loaned_at)
                                <a class="btn btn-gray" href="{{ route('reservations.signature', $reservation) }}">Verificar firma</a>
                            @endif
                            @if ($pendingPickup && $management)
                                <form method="POST" action="{{ route('reservations.lend', $reservation) }}">
                                    @csrf
                                    <button class="btn" type="submit">Registrar entrega</button>
                                </form>
                            @endif
                            @if ($pendingPickup)
                                <form method="POST" action="{{ route('reservations.cancel', $reservation) }}"
                                      onsubmit="return confirm('¿Cancelar esta reserva?');">
                                    @csrf
                                    <button class="delete" type="submit">Cancelar</button>
                                </form>
                            @elseif ($loaned && $management)
                                <form method="POST" action="{{ route('reservations.return', $reservation) }}">
                                    @csrf
                                    <button class="btn" type="submit">Registrar devolución</button>
                                </form>
                            @else
                                —
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $management ? 5 : 4 }}">No hay registros para mostrar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $reservations->links() }}</div>
@endsection
