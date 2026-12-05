@extends('layouts.catalog')
@section('title', 'Editar libro')

@section('content')
<div style="max-width: 740px; margin: 0 auto;">
    <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:20px;">
        <div>
            <h1 style="margin:0 0 4px; font-size:1.6rem;">Editar libro</h1>
            <p style="margin:0; color:#64748b;">
                Actualiza información, copias o portada de <strong>{{ $book->title }}</strong>.
            </p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-gray">Volver al catálogo</a>
    </div>

    @if ($errors->any())
        <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:18px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:18px;">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data"
          style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:24px; display:grid; gap:16px;">
        @csrf
        @method('PUT')

        <div>
            <label for="title" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Título</label>
            <input id="title" type="text" name="title" value="{{ old('title', $book->title) }}" maxlength="191" required
                   style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;">
        </div>

        <div>
            <label for="author" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Autor</label>
            <input id="author" type="text" name="author" value="{{ old('author', $book->author) }}" maxlength="191" required
                   style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;">
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:14px;">
            <div>
                <label for="category_id" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Categoría</label>
                <select id="category_id" name="category_id" required
                        style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="cost" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Costo</label>
                <input id="cost" type="number" step="0.01" min="0" name="cost" value="{{ old('cost', $book->cost) }}"
                       style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;">
            </div>

            <div>
                <label for="total_copies" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Copias totales</label>
                <input id="total_copies" type="number" min="0" name="total_copies" value="{{ old('total_copies', $book->total_copies) }}" required
                       style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;">
            </div>
        </div>

        <div>
            <label for="description" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Descripción</label>
            <textarea id="description" name="description" rows="3"
                      style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;">{{ old('description', $book->description) }}</textarea>
        </div>

        <div>
            <label for="image" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Portada del libro (opcional)</label>

            @if ($book->thumbnail_path || $book->image_path)
                <div style="margin-bottom:10px; display:flex; align-items:center; gap:12px;">
                    <img src="{{ asset('storage/' . ($book->thumbnail_path ?: $book->image_path)) }}"
                         alt="{{ $book->title }}"
                         style="height:110px; border-radius:10px; border:1px solid #e2e8f0; object-fit:cover;">
                    <span style="font-size:.84rem; color:#64748b;">Portada actual</span>
                </div>
            @endif

            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </div>

        <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:6px;">
            <a href="{{ route('books.index') }}" class="btn btn-gray">Cancelar</a>
            <button type="submit" class="btn">Guardar cambios</button>
        </div>
    </form>
</div>
@endsection