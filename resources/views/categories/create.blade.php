@extends('layouts.catalog')
@section('title', 'Nueva categoría')

@section('content')
<div style="max-width: 640px; margin: 0 auto;">
    <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:20px;">
        <div>
            <h1 style="margin:0 0 4px; font-size:1.6rem;">Nueva categoría</h1>
            <p style="margin:0; color:#64748b;">Crea una categoría para clasificar los libros del catálogo.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-gray">Volver</a>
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

    <form action="{{ route('categories.store') }}" method="POST"
          style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:24px; display:grid; gap:16px;">
        @csrf

        <div>
            <label for="name" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Nombre de la categoría</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Ej. Sistemas, Química, Lógica..."
                   maxlength="100" required autofocus
                   style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;">
        </div>

        <div>
            <label for="description" style="display:block; font-weight:600; font-size:.88rem; margin-bottom:6px;">Descripción (opcional)</label>
            <textarea id="description" name="description" rows="3" maxlength="255"
                      placeholder="Breve descripción de los temas que abarca..."
                      style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;">{{ old('description') }}</textarea>
        </div>

        <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:6px;">
            <a href="{{ route('categories.index') }}" class="btn btn-gray">Cancelar</a>
            <button type="submit" class="btn">Guardar categoría</button>
        </div>
    </form>
</div>
@endsection