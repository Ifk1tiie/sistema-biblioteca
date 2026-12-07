@extends('layouts.catalog')
@section('title', 'Reporte de reservas')

@section('content')
<h1>Reporte de reservas</h1>
<p>El período se aplica a la fecha de reserva en hora de Panamá.</p>

@include('layouts.profile-messages')

<form method="GET" action="{{ route('reports.reservations') }}" class="module-filters">
    @include('reports._period')
    <label>Libro
        <select name="book_id">
            <option value="">Todos</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}" @selected((string) ($filters['book_id'] ?? '') === (string) $book->id)>{{ $book->title }}</option>
            @endforeach
        </select>
    </label>
    <label>Días exactos <input type="number" name="duration_days" min="1" max="65535" value="{{ $filters['duration_days'] ?? '' }}"></label>
    <label>Usuario
        <select name="user_id">
            <option value="">Todos</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) ($filters['user_id'] ?? '') === (string) $user->id)>{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
        </select>
    </label>
    <label>Tipo de usuario
        <select name="borrower_type">
            <option value="">Todos</option>
            @foreach ($borrowerTypes as $type => $label)
                <option value="{{ $type }}" @selected(($filters['borrower_type'] ?? '') === $type)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Estado
        <select name="status">
            <option value="">Todos</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
    </label>
    <div class="toolbar module-filter-actions">
        <button class="btn" type="submit">Filtrar</button>
        <button class="btn btn-gray" type="submit" formaction="{{ route('reports.reservations.export') }}">Exportar a Excel</button>
        <a href="{{ route('reports.reservations') }}" class="btn btn-gray">Limpiar</a>
    </div>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th scope="col">Libro</th><th scope="col">Usuario</th><th scope="col">Tipo</th>
                <th scope="col">Reserva</th><th scope="col">Días</th><th scope="col">Devolución prevista</th><th scope="col">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->book->title }}</td>
                    <td>{{ $reservation->user->name }}<br><small>{{ $reservation->user->email }}</small></td>
                    <td>{{ $borrowerTypes[$reservation->borrower_type] ?? $reservation->borrower_type }}</td>
                    <td>{{ $reservation->reserved_at->timezone('America/Panama')->format('d/m/Y H:i') }}</td>
                    <td>{{ $reservation->duration_days }}</td>
                    <td>{{ $reservation->due_at->timezone('America/Panama')->format('d/m/Y H:i') }}</td>
                    <td>{{ $reservation->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No hay reservas que coincidan con los filtros.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $reservations->links() }}</div>
@endsection
