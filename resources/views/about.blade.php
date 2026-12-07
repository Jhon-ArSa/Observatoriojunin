@extends('layout')
@section('title', 'Nosotros')
@section('body-class', 'about-public-page')
@push('styles')<link rel="stylesheet" href="{{ asset('about.css') }}?v={{ filemtime(public_path('about.css')) }}">@endpush
@section('content')
<div class="about-page">
    <section class="about-hero">
        <div class="about-hero-content"><p class="eyebrow">Qaway · Observatorio territorial de Junín</p><h1>Un territorio se comprende <em>escuchando.</em></h1><p>Conectamos las experiencias de nuestra gente con el conocimiento para mirar Junín desde más cerca.</p><div class="about-hero-actions"><a href="#proposito" class="button">Conoce nuestro propósito <span aria-hidden="true">↗</span></a><a href="#equipo" class="about-hero-link">Nuestro equipo <span aria-hidden="true">↓</span></a></div></div>
    </section>
    <section class="about-introduction"><div><p class="eyebrow">Somos Qaway</p><h2>Una mirada compartida de Junín.</h2></div><div><p>Creemos que cada historia aporta una pieza para comprender mejor nuestro territorio. Por eso reunimos voces, información y perspectivas que ayuden a abrir nuevas conversaciones.</p><p>Un espacio para la ciudadanía, investigadores y organizaciones que desean conocer y participar en la región.</p></div></section>
    <section class="about-purpose" id="proposito" aria-label="Misión y visión">
        <article class="purpose-row">
            <div class="purpose-image purpose-image-mission" role="img" aria-label="Paisaje ilustrativo de los valles de Junín"></div>
            <div class="purpose-copy"><span class="purpose-number">01 / NUESTRO PROPÓSITO</span><h2>Nuestra misión<span>.</span></h2><p>Escuchar las inquietudes de las comunidades de Junín, relacionarlas con información y fuentes pertinentes, y contribuir a una mejor comprensión de las situaciones del territorio.</p><span class="purpose-tag">Escuchar para comprender</span></div>
        </article>
        <article class="purpose-row purpose-reverse">
            <div class="purpose-image purpose-image-vision" role="img" aria-label="Paisaje ilustrativo de montañas y valle"></div>
            <div class="purpose-copy"><span class="purpose-number">02 / HACIA DÓNDE CAMINAMOS</span><h2>Nuestra visión<span>.</span></h2><p>Ser un espacio de referencia para la escucha ciudadana y el conocimiento territorial en Junín, acercando las experiencias de la comunidad a la reflexión y al trabajo conjunto.</p><span class="purpose-tag">Conocer para construir</span></div>
        </article>
    </section>
    <section class="about-values" aria-labelledby="values-title"><div class="values-heading"><p class="eyebrow">Lo que nos mueve</p><h2 id="values-title">Una forma de trabajar, juntos.</h2><p>Estos principios orientan nuestra manera de acercarnos a las personas y al territorio.</p></div><div class="values-grid"><article><span aria-hidden="true">01</span><h3>Escucha</h3><p>Reconocemos el valor de las experiencias y preocupaciones de cada comunidad.</p></article><article><span aria-hidden="true">02</span><h3>Conocimiento</h3><p>Acercamos información y fuentes para comprender mejor cada situación.</p></article><article><span aria-hidden="true">03</span><h3>Colaboración</h3><p>Promovemos el diálogo entre personas, investigadores y organizaciones.</p></article></div></section>
    <section class="about-team" id="equipo">
        <div class="team-intro"><div><p class="eyebrow">Detrás del observatorio</p><h2>Personas que escuchan.</h2></div><p>Un equipo comprometido con acercar las voces de Junín al conocimiento y al diálogo.</p></div>
        <div class="people-grid">
            @foreach(range(1, 5) as $person)
            <article class="person-card"><div class="person-portrait" aria-hidden="true"><span>{{ str_pad($person, 2, '0', STR_PAD_LEFT) }}</span><svg viewBox="0 0 64 64" fill="none"><circle cx="32" cy="23" r="10" stroke="currentColor" stroke-width="2"/><path d="M13 55c1-11 8-17 19-17s18 6 19 17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div><div class="person-copy"><h3>Integrante {{ $person }}</h3><p>Nombre y función por confirmar</p></div></article>
            @endforeach
        </div>
    </section>
    <section class="about-invite"><div><p class="eyebrow">Tu experiencia importa</p><h2>Tu voz también forma parte de Junín.</h2><p>Ayúdanos a conocer lo que sucede en tu comunidad.</p></div><a class="button" href="{{ route('survey') }}">Compartir mi inquietud <span aria-hidden="true">↗</span></a></section>
</div>
@endsection
