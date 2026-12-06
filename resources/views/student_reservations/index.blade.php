@extends('layouts.catalog')
@section('title', 'Mis reservas')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <div>
        <h1 style="margin:0 0 5px">Mis reservas</h1>
        <p style="margin:0;color:#64748b">Hola, {{ $student->full_name }}. Aquí puedes consultar el estado de tus solicitudes.</p>
    </div>
    <a class="btn" href="{{ route('student.reservations.create') }}">Solicitar un libro</a>
</div>

@if(session('success'))<p style="background:#ecfdf5;color:#065f46;padding:12px;border-radius:10px">{{ session('success') }}</p>@endif
<div style="background:white;padding:12px;border-radius:12px;overflow:auto;margin-top:18px">
<table>
    <thead><tr><th>Libro</th><th>Fecha de solicitud</th><th>Días</th><th>Devolución prevista</th><th>Estado</th><th>Observaciones</th></tr></thead>
    <tbody>
    @forelse($reservations as $reservation)
        <tr>
            <td>{{ $reservation->book->title }}</td>
            <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
            <td>{{ $reservation->days_reserved }}</td>
            <td>{{ $reservation->return_date->format('d/m/Y') }}</td>
            <td>{{ ucfirst($reservation->status) }}</td>
            <td>{{ $reservation->notes ?: '—' }}</td>
        </tr>
    @empty
        <tr><td colspan="6" style="text-align:center;color:#64748b;padding:24px">Todavía no has realizado reservas.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:16px">{{ $reservations->links() }}</div>
@endsection
