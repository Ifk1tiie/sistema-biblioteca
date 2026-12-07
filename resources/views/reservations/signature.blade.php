@extends('layouts.catalog')
@section('title', 'Firma del préstamo')

@section('content')
<div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
    <h1 style="margin:0;">Firma del préstamo #{{ $reservation->id }}</h1>
    <a class="btn btn-gray" href="{{ route('reservations.manage') }}">Volver a préstamos</a>
</div>

<section style="padding:20px; border:1px solid var(--border); border-radius:14px; background:var(--surface);">
    <h2>{{ $result }}</h2>
    <p>{{ $reservation->book->title }} · {{ $reservation->user->name }}</p>
    @if ($signature)
        <dl>
            <dt>Algoritmo</dt><dd>{{ $signature->algorithm }}</dd>
            <dt>Huella SHA-256 de la clave pública</dt>
            <dd style="overflow-wrap:anywhere;">{{ $signature->key_fingerprint }}</dd>
            <dt>Firma registrada</dt><dd>{{ $signature->created_at->timezone('America/Panama')->format('d/m/Y H:i') }}</dd>
        </dl>
    @endif
</section>
@endsection
