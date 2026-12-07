@extends('layouts.catalog')
@section('title', 'Solicitar un libro')

@section('content')
<div style="max-width:740px; margin:0 auto;">
    <div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
        <h1 style="margin:0;">Solicitar un libro</h1>
        <a class="btn btn-gray" href="{{ route('book-submissions.index') }}">Mis solicitudes</a>
    </div>

    @include('layouts.profile-messages')

    <form method="POST" action="{{ route('book-submissions.store') }}"
          style="display:grid; gap:16px; padding:22px; background:var(--surface); border:1px solid var(--border); border-radius:14px;">
        @csrf
        <label>Libro sin ejemplares
            <select name="book_id" style="display:block; width:100%; padding:9px; border:1px solid var(--border);">
                <option value="">El título no está en el catálogo</option>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}" @selected(in_array(old('book_id', $selectedBook), [$book->id, (string) $book->id], true))>
                        {{ $book->title }} — {{ $book->author }}
                    </option>
                @endforeach
            </select>
        </label>
        <p style="margin:0;">Si el título no está en el catálogo, escribe el título y el autor.</p>
        @foreach (['title' => 'Título', 'author' => 'Autor'] as $field => $label)
            @php($value = old($field))
            <label>{{ $label }}
                <input type="text" name="{{ $field }}" maxlength="191" value="{{ is_scalar($value) ? $value : '' }}"
                       style="display:block; width:100%; padding:9px; border:1px solid var(--border);">
            </label>
        @endforeach
        @php($reason = old('reason'))
        <label>Motivo
            <textarea name="reason" maxlength="1500" rows="4" required
                      style="display:block; width:100%; padding:9px; border:1px solid var(--border);">{{ is_scalar($reason) ? $reason : '' }}</textarea>
        </label>
        <div><button class="btn" type="submit">Enviar solicitud</button></div>
    </form>
</div>
@endsection
