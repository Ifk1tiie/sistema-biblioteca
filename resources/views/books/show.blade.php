@extends('layouts.catalog')
@section('title', $book->title)

@section('content')
<div style="max-width: 860px; margin: 0 auto;">
    <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:20px;">
        <h1 style="margin:0; font-size:1.65rem;">{{ $book->title }}</h1>
        <div class="toolbar">
            <a href="{{ route('books.index') }}" class="btn btn-gray">Volver al catálogo</a>
            @if ($book->isAvailable() && $navPermissions->contains('reservar_libros'))
                <a href="{{ route('reservations.create', ['book_id' => $book->id]) }}" class="btn">Reservar libro</a>
            @endif
            @if (! $book->isAvailable() && $navPermissions->contains('solicitar_libros'))
                <a href="{{ route('book-submissions.create', ['book_id' => $book->id]) }}" class="btn">Solicitar libro</a>
            @endif
            @if ($navPermissions->contains('gestionar_libros'))
                <a href="{{ route('books.edit', $book) }}" class="edit">Editar</a>
            @endif
        </div>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:24px; display:grid; grid-template-columns:240px 1fr; gap:24px;">
        <div>
            @if ($book->image_path || $book->thumbnail_path)
                <img src="{{ asset('storage/' . ($book->image_path ?: $book->thumbnail_path)) }}"
                     alt="Portada de {{ $book->title }}"
                     style="width:100%; border-radius:12px; border:1px solid #e2e8f0; object-fit:cover;">
            @else
                <div style="width:100%; height:310px; border-radius:12px; background:#f1f5f9; color:#64748b; display:grid; place-items:center;">
                    Sin portada disponible
                </div>
            @endif
        </div>

        <div style="display:grid; gap:12px; align-content:start;">
            <div><strong>Autor:</strong> {{ $book->author }}</div>
            <div><strong>Categoría:</strong> {{ $book->category->name ?? 'Sin categoría' }}</div>
            <div><strong>Costo:</strong> ${{ number_format((float) ($book->cost ?? 0), 2) }}</div>
            <div>
                <strong>Disponibilidad:</strong>
                @if ((int) $book->available_copies > 0)
                    Disponible ({{ $book->available_copies }} de {{ $book->total_copies }} ejemplares)
                @else
                    No disponible (0 de {{ $book->total_copies }} ejemplares)
                @endif
            </div>
            <div>
                <strong>Descripción / Tema:</strong>
                <p style="margin:6px 0 0; color:#334155; line-height:1.55;">
                    {{ $book->description ?: 'Sin descripción registrada.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
