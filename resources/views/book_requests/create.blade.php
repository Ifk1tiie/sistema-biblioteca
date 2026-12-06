@extends('layouts.catalog') @section('title','Solicitar libro') @section('content')<h1>Solicitar un libro que no está en el catálogo</h1>
@foreach($errors->all() as $error)<p style="color:#b91c1c">{{ $error }}</p>@endforeach
<form method="POST" action="{{ route('book-requests.store') }}" style="display:grid;gap:12px;max-width:600px;background:white;padding:20px;border-radius:12px">@csrf
<label>Título solicitado<input required name="title" value="{{ old('title') }}" style="display:block;width:100%;padding:10px"></label>
<label>Autor (opcional)<input name="author" value="{{ old('author') }}" style="display:block;width:100%;padding:10px"></label>
<label>Área o tema<input name="subject" value="{{ old('subject') }}" style="display:block;width:100%;padding:10px"></label>
<label>Motivo<textarea name="reason" style="display:block;width:100%;padding:10px">{{ old('reason') }}</textarea></label><button class="btn">Enviar solicitud</button></form>@endsection