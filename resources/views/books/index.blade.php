@extends('layouts.catalog')
@section('title', 'Catálogo de libros')

@section('content')
<div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="margin:0 0 4px; font-size:1.65rem;">Catálogo de libros</h1>
        <p style="margin:0; color:#64748b;">
            Títulos registrados: <strong>{{ $totalTitles }}</strong> · Ejemplares disponibles: <strong>{{ $totalAvailable }}</strong>
        </p>
    </div>

    <div class="toolbar">
        <a href="{{ route('books.export', request()->query()) }}" class="btn btn-gray">
            Exportar a Excel
        </a>

        @if ($navPermissions->contains('gestionar_libros'))
            <a href="{{ route('books.create') }}" class="btn">Nuevo libro</a>
        @endif
    </div>
</div>

@if (session('success'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:12px 16px; border-radius:12px; margin-bottom:16px;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:16px;">
        {{ session('error') }}
    </div>
@endif

<form method="GET" action="{{ route('books.index') }}"
      style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:16px; margin-bottom:20px; display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:12px; align-items:end;">
    <div>
        <label for="q" style="display:block; font-size:.82rem; font-weight:600; margin-bottom:5px;">Buscar</label>
        <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Título, autor o tema..."
               style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:10px;">
    </div>

    <div>
        <label for="field" style="display:block; font-size:.82rem; font-weight:600; margin-bottom:5px;">Campo</label>
        <select id="field" name="field" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:10px;">
            <option value="todos" @selected(request('field', 'todos') === 'todos')>Todos</option>
            <option value="titulo" @selected(request('field') === 'titulo')>Título</option>
            <option value="autor" @selected(request('field') === 'autor')>Autor</option>
            <option value="tema" @selected(request('field') === 'tema')>Tema / Descripción</option>
        </select>
    </div>

    <div>
        <label for="category_id" style="display:block; font-size:.82rem; font-weight:600; margin-bottom:5px;">Categoría</label>
        <select id="category_id" name="category_id" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:10px;">
            <option value="">Todas</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="availability" style="display:block; font-size:.82rem; font-weight:600; margin-bottom:5px;">Disponibilidad</label>
        <select id="availability" name="availability" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:10px;">
            <option value="">Todas</option>
            <option value="disponible" @selected(request('availability') === 'disponible')>Disponible</option>
            <option value="no_disponible" @selected(request('availability') === 'no_disponible')>No disponible</option>
        </select>
    </div>

    <div style="display:flex; gap:8px;">
        <button type="submit" class="btn" style="flex:1;">Filtrar</button>
        <a href="{{ route('books.index') }}" class="btn btn-gray">Limpiar</a>
    </div>
</form>

<div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:12px;">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Portada</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Categoría</th>
                    <th>Costo</th>
                    <th>Disponibilidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    @php
                        $thumb = $book->thumbnail_path ?: $book->image_path;
                        $isAvailable = (int) $book->available_copies > 0;
                    @endphp
                    <tr>
                        <td>
                            @if ($thumb)
                                <img src="{{ asset('storage/' . $thumb) }}" alt="Miniatura de {{ $book->title }}"
                                     style="width:46px; height:62px; object-fit:cover; border-radius:8px; border:1px solid #e2e8f0;">
                            @else
                                <div style="width:46px; height:62px; border-radius:8px; background:#f1f5f9; color:#94a3b8; font-size:.7rem; display:grid; place-items:center;">
                                    Sin foto
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $book->title }}</strong></td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category->name ?? 'Sin categoría' }}</td>
                        <td>${{ number_format((float) ($book->cost ?? 0), 2) }}</td>
                        <td>
                            @if ($isAvailable)
                                <span style="background:#dcfce7; color:#166534; padding:4px 10px; border-radius:999px; font-size:.8rem; font-weight:600;">
                                    Disponible ({{ $book->available_copies }}/{{ $book->total_copies }})
                                </span>
                            @else
                                <span style="background:#fee2e2; color:#991b1b; padding:4px 10px; border-radius:999px; font-size:.8rem; font-weight:600;">
                                    No disponible (0/{{ $book->total_copies }})
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="toolbar">
                                <a href="{{ route('books.show', $book) }}" class="btn btn-gray" style="padding:6px 10px; font-size:.82rem;">Ver</a>

                                @if ($navPermissions->contains('gestionar_libros'))
                                    <a href="{{ route('books.edit', $book) }}" class="edit" style="padding:6px 10px; font-size:.82rem;">Editar</a>
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" style="margin:0;"
                                          onsubmit="return confirm('¿Dar de baja este libro?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete" style="padding:6px 10px; font-size:.82rem;">Baja</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:26px; color:#64748b;">
                            No se encontraron libros con los criterios seleccionados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">
        {{ $books->links() }}
    </div>
</div>
@endsection