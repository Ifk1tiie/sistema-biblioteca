@extends('layouts.catalog')
@section('title', 'Estadísticas de préstamos')

@section('content')
<h1>Libros más utilizados</h1>
<p>Hasta 20 títulos por grupo. El período se aplica a la fecha de entrega en hora de Panamá.</p>

@include('layouts.profile-messages')

<form method="GET" class="module-filters" action="{{ route('reports.statistics') }}">
    @include('reports._period')
    <button type="submit" class="btn">Aplicar período</button>
    <a href="{{ route('reports.statistics') }}" class="btn btn-gray">Todo el historial</a>
</form>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap:20px;">
    @foreach ($rankings as $label => $books)
        <section>
            <h2>{{ $label }}</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th scope="col">Libro</th><th scope="col">Préstamos</th></tr></thead>
                    <tbody>
                        @forelse ($books as $item)
                            <tr><td>{{ $item->book->title }}</td><td>{{ $item->loan_count }}</td></tr>
                        @empty
                            <tr><td colspan="2">No hay préstamos en el período.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
</div>
@endsection
