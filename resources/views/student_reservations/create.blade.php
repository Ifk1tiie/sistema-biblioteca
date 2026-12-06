@extends('layouts.catalog')
@section('title', 'Solicitar reserva')
@section('content')
<h1>Solicitar un libro</h1>
<p style="color:#64748b">Estudiante: <strong>{{ $student->full_name }}</strong> · CIP: {{ $student->cip }}</p>
<p style="color:#64748b">Selecciona un libro disponible. El administrador revisará tu solicitud.</p>

@if($errors->any())
    <div style="background:#fef2f2;color:#991b1b;padding:12px;border-radius:10px;margin:12px 0">
        @foreach($errors->all() as $error)<p style="margin:4px 0">{{ $error }}</p>@endforeach
    </div>
@endif

<div style="background:white;border-radius:12px;padding:18px;margin:16px 0">
    <h2 style="margin-top:0">Disponibilidad del catálogo</h2>
    @if($books->isEmpty())
        <p>No hay libros disponibles en este momento.</p>
    @else
        <div class="table-wrap">
        <table>
            <thead><tr><th>Libro</th><th>Autor</th><th>Categoría</th><th>Ejemplares disponibles</th></tr></thead>
            <tbody>
            @foreach($books as $book)
                <tr><td>{{ $book->title }}</td><td>{{ $book->author }}</td><td>{{ $book->category?->name ?? '—' }}</td><td>{{ $book->available_copies }}</td></tr>
            @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>

@if($books->isNotEmpty())
<form method="POST" action="{{ route('student.reservations.store') }}" style="display:grid;gap:14px;max-width:650px;background:white;padding:20px;border-radius:12px">
    @csrf
    <label>Libro
        <select required name="book_id" style="display:block;width:100%;padding:10px;margin-top:5px">
            <option value="">Selecciona un libro</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}" @selected((string)old('book_id')===(string)$book->id)>{{ $book->title }} — {{ $book->available_copies }} disponibles</option>
            @endforeach
        </select>
    </label>
    <label>Días de reserva
        <input required type="number" min="1" max="30" name="days_reserved" value="{{ old('days_reserved', 7) }}" style="display:block;padding:10px;margin-top:5px">
    </label>
    <label>Observaciones
        <textarea name="notes" maxlength="1000" style="display:block;width:100%;padding:10px;margin-top:5px">{{ old('notes') }}</textarea>
    </label>
    <div><button class="btn" type="submit">Enviar solicitud de reserva</button> <a class="btn btn-gray" href="{{ route('student.reservations.index') }}">Cancelar</a></div>
</form>
@endif
@endsection
