@extends('layout')
@section('title', 'Administrar noticias')
@section('content')
<section class="workspace">
<div class="workspace-heading"><div><p class="eyebrow">Contenido del sitio</p>
<h1>Noticias</h1>
<p>Prepara borradores y publica noticias del observatorio.</p></div></div>
<a class="button" href="{{ route('admin.news.create') }}">Crear noticia</a>
@forelse($posts as $post)
<article class="panel">
    <p class="eyebrow">{{ $post->published ? 'Publicada' : 'Borrador' }}</p>
    <h2>{{ $post->title }}</h2>
    <p>{{ $post->summary }}</p>
    <p class="actions"><a href="{{ route('admin.news.edit', $post->id) }}">Editar</a>
    @if($post->published)<a href="{{ route('news.show', $post->id) }}">Ver noticia</a>@endif</p>
</article>
@empty<p>Aún no hay noticias propias.</p>@endforelse
<div class="actions">@if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">Anteriores</a>@endif @if($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">Siguientes</a>@endif</div>
</section>@endsection
