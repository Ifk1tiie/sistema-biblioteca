@extends('layouts.catalog')
@section('title', 'Reservar libro')

@section('content')
<div style="max-width:680px; margin:0 auto;">
    <div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
        <h1 style="margin:0;">Reservar libro</h1>
        <a class="btn btn-gray" href="{{ route('reservations.index') }}">Mis reservas</a>
    </div>

    @include('layouts.profile-messages')

    @if ($books->isEmpty())
        <p>No hay libros disponibles para reservar en este momento.</p>
    @else
        <form method="POST" action="{{ route('reservations.store') }}"
              style="display:grid; gap:16px; padding:24px; border:1px solid var(--border); border-radius:14px; background:var(--surface);">
            @csrf
            <div>
                <label for="book_id"><strong>Libro</strong></label>
                <select id="book_id" name="book_id" required style="display:block; width:100%; padding:10px; border:1px solid var(--border);">
                    <option value="">Selecciona un libro</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected(in_array(old('book_id', $selectedBook), [$book->id, (string) $book->id], true))>
                            {{ $book->title }} — {{ $book->author }} ({{ $book->available_copies }} disponibles)
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="duration_days"><strong>Días de préstamo</strong></label>
                @php($days = old('duration_days', 7))
                <input id="duration_days" name="duration_days" type="number" min="1" max="{{ $maxDays }}" required
                       value="{{ is_scalar($days) ? $days : '' }}" style="display:block; padding:10px; border:1px solid var(--border);">
            </div>
            <p style="margin:0;">Tienes {{ $pickupHours }} horas para retirar el libro. El plazo de devolución definitivo empieza al registrar la entrega.</p>
            <div><button type="submit" class="btn">Confirmar reserva</button></div>
        </form>
    @endif
</div>
@endsection
