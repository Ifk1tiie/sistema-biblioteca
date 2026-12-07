@extends('layouts.catalog')
@section('title', 'Ficha de préstamo interbibliotecario')

@section('content')
<div style="max-width:780px; margin:0 auto;">
    <div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
        <h1 style="margin:0;">{{ $loan->book_title }}</h1>
        <a class="btn btn-gray" href="{{ route('interlibrary.index') }}">Volver al listado</a>
    </div>

    @include('layouts.profile-messages')

    <section style="padding:22px; border:1px solid var(--border); border-radius:14px; background:var(--surface);">
        <dl style="display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap:16px; margin:0 0 20px;">
            @foreach ([
                'Autor' => $loan->book_author,
                'Institución' => $loan->institution,
                'Solicitante' => $loan->requester_name,
                'Correo' => $loan->requester_email,
                'Sentido' => \App\Models\InterlibraryLoan::DIRECTIONS[$loan->direction],
                'Estado' => \App\Models\InterlibraryLoan::STATUSES[$loan->status],
                'Solicitud' => $loan->requested_on->format('d/m/Y'),
                'Devolución prevista' => $loan->due_on->format('d/m/Y'),
                'Préstamo registrado' => $loan->loaned_on?->format('d/m/Y'),
                'Devolución registrada' => $loan->returned_on?->format('d/m/Y'),
                'Cancelación registrada' => $loan->cancelled_on?->format('d/m/Y'),
            ] as $label => $value)
                <div><dt><strong>{{ $label }}</strong></dt><dd style="margin:4px 0 0;">{{ $value ?? '—' }}</dd></div>
            @endforeach
        </dl>

        <div class="toolbar">
            @if ($loan->status === 'pending')
                <a class="edit" href="{{ route('interlibrary.edit', $loan) }}">Editar solicitud</a>
            @endif
            @if (in_array($loan->status, ['pending', 'loaned'], true))
                <form method="POST" action="{{ route('interlibrary.status', $loan) }}" class="toolbar">
                    @csrf
                    @method('PATCH')
                    @if ($loan->status === 'pending')
                        <button class="btn" name="status" value="loaned">Registrar préstamo</button>
                        <button class="delete" name="status" value="cancelled" onclick="return confirm('¿Cancelar esta solicitud?');">Cancelar</button>
                    @else
                        <button class="btn" name="status" value="returned">Registrar devolución</button>
                    @endif
                </form>
            @endif
        </div>
    </section>
</div>
@endsection
