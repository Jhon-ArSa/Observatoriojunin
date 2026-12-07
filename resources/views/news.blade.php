@extends('layout')
@section('title', 'Noticias')
@section('content')
<section class="content-page">
    <p class="eyebrow">Información para nuestro territorio</p>
    <h1>Noticias de Junín</h1>
    <p class="content-lead">Noticias y publicaciones de instituciones recopiladas en la base de conocimiento.</p>
    <div class="article-grid">
        @foreach($posts as $post)
            <article class="article-card">
                <p class="eyebrow">Observatorio · {{ \Illuminate\Support\Carbon::parse($post->published_at)->format('d/m/Y') }}</p>
                <h2>{{ $post->title }}</h2>
                <p>{{ $post->summary }}</p>
                <a href="{{ route('news.show', $post->id) }}">Leer noticia</a>
            </article>
        @endforeach
        @forelse($news as $item)
            <article class="article-card">
                <p class="eyebrow">{{ $item->author }} @if($item->source_date) · {{ $item->source_date }} @endif</p>
                <h2>{{ $item->title }}</h2>
                <p>{{ $item->summary }}</p>
                <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer">Leer publicación original</a>
            </article>
        @empty
            @if($posts->isEmpty())<p>Aún no hay noticias disponibles.</p>@endif
        @endforelse
    </div>
    <div class="actions">
        @if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">Noticias propias anteriores</a>@endif
        @if($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">Más noticias propias</a>@endif
        @if($news->previousPageUrl())<a href="{{ $news->previousPageUrl() }}">Anteriores</a>@endif
        @if($news->nextPageUrl())<a href="{{ $news->nextPageUrl() }}">Siguientes</a>@endif
    </div>
</section>
@endsection
