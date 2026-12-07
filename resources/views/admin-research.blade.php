@extends('layout')
@section('title', 'Solicitudes de investigación')
@section('content')
<section class="workspace"><div class="workspace-heading"><div><p class="eyebrow">Gestión de investigación</p><h1>Solicitudes de investigación</h1><p>Revisa los borradores antes de entregar los informes.</p></div></div>
@forelse($requests as $record)<article class="panel"><p class="eyebrow">{{ $record->status }}</p><h2>{{ $record->topic }}</h2><p>{{ $record->name }} · {{ $record->institution }} · {{ $record->province }}</p><p>Recibida: {{ $record->created_at }}</p><a href="{{ route('admin.research.show', $record->id) }}">Revisar solicitud</a></article>@empty<p class="workspace-empty">Aún no hay solicitudes de investigación.</p>@endforelse
<div class="workspace-pagination">@if($requests->previousPageUrl())<a href="{{ $requests->previousPageUrl() }}">Anteriores</a>@endif @if($requests->nextPageUrl())<a href="{{ $requests->nextPageUrl() }}">Siguientes</a>@endif</div></section>
@endsection
