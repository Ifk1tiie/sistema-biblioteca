@extends('layouts.catalog')
@section('title', 'Categorías')

@section('content')
<div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="margin:0 0 4px; font-size:1.65rem;">Categorías de libros</h1>
        <p style="margin:0; color:#64748b;">
            Administra las categorías del catálogo (por ejemplo: Química, Sistemas, Lógica, Matemática y Estadística).
        </p>
    </div>

    <div class="toolbar">
        <a href="{{ route('books.index') }}" class="btn btn-gray">Ver catálogo</a>
        @if ($navPermissions->contains('gestionar_categorias'))
            <a href="{{ route('categories.create') }}" class="btn">Nueva categoría</a>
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

<div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:12px;">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Libros asociados</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->description ?: 'Sin descripción' }}</td>
                        <td>{{ $category->books_count }}</td>
                        <td>
                            <div class="toolbar">
                                @if ($navPermissions->contains('gestionar_categorias'))
                                    <a href="{{ route('categories.edit', $category) }}" class="edit" style="padding:6px 10px; font-size:.82rem;">
                                        Editar
                                    </a>

                                    @if ($category->books_count === 0)
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" style="margin:0;"
                                              onsubmit="return confirm('¿Eliminar esta categoría?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete" style="padding:6px 10px; font-size:.82rem;">
                                                Eliminar
                                            </button>
                                        </form>
                                    @else
                                        <span style="font-size:.8rem; color:#64748b;">En uso</span>
                                    @endif
                                @else
                                    <span style="font-size:.82rem; color:#64748b;">Solo lectura</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; padding:26px; color:#64748b;">
                            No hay categorías registradas todavía.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">
        {{ $categories->links() }}
    </div>
</div>
@endsection