@extends('layout')
@section('title', 'Repositorio')
@section('body-class', 'repository-public-page')
@push('styles')<link rel="stylesheet" href="{{ asset('repository.css') }}?v={{ filemtime(public_path('repository.css')) }}">@endpush
@section('content')
<section class="repository-page">
    <div class="repository-intro">
        <p class="eyebrow">Conocimiento para Junín</p>
        <h1>Repositorio territorial</h1>
        <p>Explora investigaciones, documentos y publicaciones para conocer mejor nuestro territorio.</p>
        <form class="repository-search" method="get" action="{{ route('repository') }}">
            <label class="repository-search-field"><span>Buscar en el repositorio</span><input type="search" name="buscar" value="{{ request('buscar') }}" maxlength="200" placeholder="Buscar por título, tema o autor"></label>
            <label class="repository-type-field"><span>Tipo de documento</span><select name="tipo"><option value="">Todos los tipos</option>@foreach(array_merge(config('listening.types'), config('listening.publication_types')) as $type)<option @selected(request('tipo') === $type)>{{ $type }}</option>@endforeach</select></label>
            <button type="submit">Buscar</button><a href="{{ route('repository') }}">Limpiar</a>
        </form>
    </div>
    <div class="repository-content">
    <div class="repository-heading"><div><p class="eyebrow">Explora el conocimiento</p><h2>{{ request('tipo') ?: 'Todas las categorías' }}</h2></div><span>{{ number_format($sources->total(), 0, ',', '.') }} {{ $sources->total() === 1 ? 'resultado' : 'resultados' }}</span></div>
    <div class="repository-grid">
        @forelse($sources as $source)
        <article class="repository-card">
            <div class="repository-cover"><span class="repository-cover-brand">Qaway <small>Repositorio territorial</small></span><div><p class="repository-cover-type">{{ $source->type }}</p><h3>{{ $source->title }}</h3><p class="repository-cover-territory">{{ $source->territory }}</p></div><span class="repository-cover-footer">Observatorio Territorial de Junín</span></div>
            <p class="repository-author">{{ $source->author ?: 'Autor no indicado' }} @if($source->source_date) · {{ $source->source_date }} @endif</p>
            <a href="{{ $source->url }}" target="_blank" rel="noopener noreferrer">Consultar publicación <span aria-hidden="true">↗</span></a>
        </article>
        @empty<p class="repository-empty">No se encontraron documentos para esta búsqueda.</p>@endforelse
    </div>
    <nav class="repository-pagination" aria-label="Páginas del repositorio">
        @if($sources->previousPageUrl())<a href="{{ $sources->previousPageUrl() }}">Anterior</a>@endif
        <span>Página {{ $sources->currentPage() }} de {{ $sources->lastPage() }}</span>
        @if($sources->nextPageUrl())<a href="{{ $sources->nextPageUrl() }}">Siguiente</a>@endif
    </nav>
    </div>
</section>
@endsection
