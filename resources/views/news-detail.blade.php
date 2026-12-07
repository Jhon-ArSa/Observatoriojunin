@extends('layout')
@section('title', $post->title)
@section('content')
<article class="content-page">
    <p class="eyebrow"><a href="{{ route('news') }}">Noticias</a> · {{ \Illuminate\Support\Carbon::parse($post->published_at)->format('d/m/Y') }}</p>
    <h1>{{ $post->title }}</h1>
    <p class="content-lead">{{ $post->summary }}</p>
    <div class="panel prose">{{ $post->body }}</div>
    <a href="{{ route('news') }}">Volver a noticias</a>
</article>
@endsection
