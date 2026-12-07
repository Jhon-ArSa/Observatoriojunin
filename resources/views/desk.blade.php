@extends('layout')
@section('title', 'Inquietudes')
@section('content')
<section class="workspace">
    <div class="workspace-heading"><div><p class="eyebrow">Gestión territorial</p><h1>Inquietudes</h1><p>Consulta los casos recibidos y continúa su seguimiento.</p></div></div>
    <form class="workspace-filters" method="get">
        <div class="workspace-section-title"><div><h2>Buscar inquietudes</h2><p>Filtra por código, fecha, territorio o estado.</p></div><a href="{{ route('desk') }}">Limpiar filtros</a></div>
        <div class="workspace-filter-grid">
            <label>Código<input name="code" value="{{ request('code') }}" placeholder="Ej. EV-123"></label>
            <label>Fecha de recepción<input name="date" type="date" value="{{ request('date') }}"></label>
            @foreach(['province'=>['Provincia',$provinces],'status'=>['Estado',config('listening.statuses')],'urgency'=>['Urgencia percibida',['Puede esperar','Urgente','Muy urgente','No sé']]] as $key=>[$label,$opts])
            <label>{{ $label }}<select name="{{ $key }}"><option value="">Todas</option>@foreach($opts as $opt)<option @selected(request($key)===$opt)>{{ $opt }}</option>@endforeach</select></label>
            @endforeach
            <button>Buscar</button>
        </div>
    </form>
    <div class="workspace-list-heading"><h2>Casos recibidos</h2><span>{{ $cases->total() }} {{ $cases->total()===1?'resultado':'resultados' }}</span></div>
    <div class="case-list">
        @forelse($cases as $c)
        <article class="case-item">
            <div><a class="case-code" href="{{ route('case',$c->id) }}">{{ $c->code }}</a><p>{{ $c->district }}, {{ $c->province }}</p></div>
            <div><small>Urgencia percibida</small><p>{{ $c->urgency }}</p></div>
            <div><small>Estado</small><p><span class="badge">{{ $c->status }}</span></p></div>
            <div><small>Recibida</small><p>{{ $c->created_at }}</p></div>
            <a class="case-action" href="{{ route('case',$c->id) }}">Abrir caso</a>
        </article>
        @empty<div class="workspace-empty">No hay inquietudes para esta consulta.</div>@endforelse
    </div>
    <div class="workspace-pagination">@if($cases->previousPageUrl())<a href="{{ $cases->previousPageUrl() }}">Anteriores</a>@endif @if($cases->nextPageUrl())<a href="{{ $cases->nextPageUrl() }}">Siguientes</a>@endif</div>
</section>
@endsection
