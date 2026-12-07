@extends('layouts.catalog')
@section('title', $management ? 'Gestionar solicitudes de libros' : 'Mis solicitudes de libros')

@section('content')
<div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
    <h1 style="margin:0;">{{ $management ? 'Gestionar solicitudes de libros' : 'Mis solicitudes de libros' }}</h1>
    @unless ($management)
        <a class="btn" href="{{ route('book-submissions.create') }}">Solicitar un libro</a>
    @endunless
</div>

@include('layouts.profile-messages')

<form class="module-filters" method="GET" action="{{ route($management ? 'book-submissions.manage' : 'book-submissions.index') }}">
    <label>Estado
        <select name="status">
            <option value="">Todos</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-gray" type="submit">Filtrar</button>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th scope="col">Libro</th>
                @if ($management)
                    <th scope="col">Solicitante</th>
                @endif
                <th scope="col">Motivo</th><th scope="col">Fecha</th><th scope="col">Estado</th>
                @if ($management)
                    <th scope="col">Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($submissions as $submission)
                <tr>
                    <td style="overflow-wrap:anywhere;"><strong>{{ $submission->title }}</strong><br>{{ $submission->author }}</td>
                    @if ($management)
                        <td>{{ $submission->user->name }}<br><small>{{ $submission->user->email }}</small></td>
                    @endif
                    <td style="white-space:pre-wrap; overflow-wrap:anywhere;">{{ $submission->reason }}</td>
                    <td>{{ $submission->created_at->timezone('America/Panama')->format('d/m/Y H:i') }}</td>
                    <td>{{ $statuses[$submission->status] }}</td>
                    @if ($management)
                        <td>
                            @if ($submission->status === 'pending')
                                <form method="POST" class="toolbar" action="{{ route('book-submissions.review', $submission) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn" name="status" value="approved">Aprobar</button>
                                    <button class="delete" name="status" value="rejected">Rechazar</button>
                                </form>
                            @else
                                {{ $submission->reviewed_at?->timezone('America/Panama')->format('d/m/Y H:i') ?? '—' }}
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $management ? 6 : 4 }}">No hay solicitudes para mostrar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $submissions->links() }}</div>
@endsection
