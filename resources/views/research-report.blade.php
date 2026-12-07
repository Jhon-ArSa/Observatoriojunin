@extends('layout')
@section('title', 'Solicitud de investigación')
@section('content')
<section class="research-page">
    <div class="research-intro"><p class="eyebrow">Solicitud de investigación</p><h1>Tu solicitud fue recibida.</h1><p>Estado: <strong>{{ $record->status === 'Aprobada' ? 'Reporte disponible' : 'En preparación y revisión' }}</strong></p><p>Guarda este enlace privado para consultar tu solicitud. Quien tenga el enlace podrá acceder al informe aprobado.</p><label>Enlace de consulta<input type="text" value="{{ $accessUrl }}" readonly onclick="this.select()"></label><p class="research-note">El equipo revisará el borrador antes de entregar el informe.</p></div>
    <div class="research-form report-content">
        @if($record->status === 'Aprobada')
        <h2>Informe revisado</h2><p>Aprobado el {{ $record->approved_at }}</p><div class="prose">{{ $record->approved_report }}</div><a class="button" href="{{ route('research.pdf') }}">Descargar PDF</a>
        @else
        <h2>Estamos preparando tu informe</h2><p>Vuelve a consultar esta página con tu enlace privado para conocer cuándo esté disponible.</p>
        @endif
    </div>
</section>
@endsection
