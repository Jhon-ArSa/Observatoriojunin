@extends('layout')
@section('title', $post ? 'Editar noticia' : 'Crear noticia')
@section('content')
<section class="workspace"><p class="eyebrow"><a href="{{ route('admin.news') }}">Noticias</a> / {{ $post ? 'Editar' : 'Crear' }}</p>
<h1>{{ $post ? 'Editar noticia' : 'Crear noticia' }}</h1>
<form method="post" action="{{ $post ? route('admin.news.update', $post->id) : route('admin.news.store') }}" class="panel stack">
    @csrf
    <label>Título<input name="title" required maxlength="255" value="{{ old('title', $post->title ?? '') }}"></label>
    <label>Resumen<textarea name="summary" rows="3" maxlength="1000" required>{{ old('summary', $post->summary ?? '') }}</textarea></label>
    <label>Contenido<textarea name="body" rows="12" maxlength="50000" required>{{ old('body', $post->body ?? '') }}</textarea></label>
    <label>Estado<select name="published"><option value="0" @selected(old('published', (string) ($post->published ?? 0)) === '0')>Borrador</option><option value="1" @selected(old('published', (string) ($post->published ?? 0)) === '1')>Publicada</option></select></label>
    <button type="submit">Guardar noticia</button>
</form>
</section>@endsection
