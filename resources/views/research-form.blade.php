@extends('layout')
@section('title', 'Investigadores')
@section('content')
<section class="research-page">
    <div class="research-intro"><p class="eyebrow">Investigación en Junín</p><h1>Cuéntanos sobre tu investigación.</h1><p>El equipo revisará el borrador generado por IA antes de entregar tu reporte.</p><p class="research-note">Al enviar recibirás un enlace privado para consultar el estado y descargar el informe aprobado. Guárdalo para volver a entrar.</p></div>
    <form method="post" action="{{ route('research.store') }}" class="research-form">@csrf
        <h2>Datos del investigador</h2>
        <div class="research-grid"><label>Nombre completo <span>*</span><input name="name" value="{{ old('name') }}" maxlength="200" required></label><label>Institución <span>*</span><input name="institution" value="{{ old('institution') }}" maxlength="255" required></label></div>
        <h2>Sobre la investigación</h2>
        <label>Tema de investigación <span>*</span><input name="topic" value="{{ old('topic') }}" maxlength="255" required></label>
        <div class="research-grid"><label>Provincia <span>*</span><select name="province" required><option value="">Selecciona una provincia</option>@foreach($provinces as $province)<option value="{{ $province }}" @selected(old('province') === $province)>{{ $province }}</option>@endforeach</select></label><label>Distrito o lugar específico <small>(opcional)</small><input name="location" value="{{ old('location') }}" maxlength="255"></label></div>
        <label>Pregunta de investigación <span>*</span><textarea name="question" rows="4" maxlength="5000" required>{{ old('question') }}</textarea></label>
        <label>Objetivos de investigación <span>*</span><textarea name="objectives" rows="5" maxlength="5000" required>{{ old('objectives') }}</textarea></label>
        <label><input type="checkbox" name="consent" value="1" required> Acepto que el equipo del observatorio revise mi solicitud y que los datos de mi propuesta se procesen con un servicio de inteligencia artificial para preparar el informe.</label>
        <button>Enviar solicitud</button>
    </form>
</section>
@endsection
