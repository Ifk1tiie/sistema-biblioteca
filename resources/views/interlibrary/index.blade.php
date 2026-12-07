@extends('layouts.catalog')
@section('title', 'Préstamos interbibliotecarios')

@section('content')
<div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
    <h1 style="margin:0;">Préstamos interbibliotecarios</h1>
    <a class="btn" href="{{ route('interlibrary.create') }}">Registrar solicitud</a>
</div>

@include('layouts.profile-messages')

<form method="GET" action="{{ route('interlibrary.index') }}" class="module-filters">
    <label>Estado
        <select name="status">
            <option value="">Todos</option>
            @foreach (\App\Models\InterlibraryLoan::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-gray" type="submit">Filtrar</button>
</form>

<div class="table-wrap">
    <table>
        <thead><tr>
            <th scope="col">Libro</th><th scope="col">Institución</th><th scope="col">Solicitante</th>
            <th scope="col">Solicitud</th><th scope="col">Devolución prevista</th><th scope="col">Estado</th><th scope="col">Acción</th>
        </tr></thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->book_title }}</td>
                    <td>{{ $loan->institution }}<br><small>{{ \App\Models\InterlibraryLoan::DIRECTIONS[$loan->direction] }}</small></td>
                    <td>{{ $loan->requester_name }}</td>
                    <td>{{ $loan->requested_on->format('d/m/Y') }}</td>
                    <td>{{ $loan->due_on->format('d/m/Y') }}</td>
                    <td>{{ \App\Models\InterlibraryLoan::STATUSES[$loan->status] }}</td>
                    <td><a class="btn btn-gray" href="{{ route('interlibrary.show', $loan) }}">Ver ficha</a></td>
                </tr>
            @empty
                <tr><td colspan="7">No hay solicitudes para mostrar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $loans->links() }}</div>
@endsection
