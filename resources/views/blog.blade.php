@extends('layout')
@section('title', 'Blog')
@section('content')
<section class="content-page">
    <p class="eyebrow">Ideas para participar</p>
    <h1>Blog vecinal</h1>
    <p class="content-lead">Conoce cómo compartir lo que sucede en tu comunidad y explorar el territorio.</p>
    <div class="article-grid">
        <article class="article-card"><p class="eyebrow">Participación</p><h2>Tu experiencia ayuda a comprender el territorio</h2><p>Cuéntanos una situación que hayas vivido, visto o escuchado. Un ejemplo concreto y su ubicación ayudan al equipo a entender mejor tu inquietud.</p><a href="{{ route('survey') }}">Compartir una inquietud</a></article>
        <article class="article-card"><p class="eyebrow">Territorio</p><h2>Explora las provincias y distritos de Junín</h2><p>El mapa permite recorrer la región y conocer señales de ejemplo. Las señales simuladas están identificadas como demostraciones.</p><a href="{{ route('home') }}#map-title">Explorar el mapa</a></article>
        <article class="article-card"><p class="eyebrow">Investigación</p><h2>De la inquietud a un informe</h2><p>El equipo revisa la información, busca fuentes relevantes y prepara un informe que pasa por revisión antes de su entrega.</p><a href="{{ route('survey') }}">Participar</a></article>
    </div>
</section>
@endsection
