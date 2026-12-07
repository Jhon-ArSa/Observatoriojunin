@extends('layout')
@section('body-class','home-page')
@push('styles')<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"><link rel="stylesheet" href="{{ asset('home.css') }}">@endpush
@section('content')
<section class="hero">
    <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="{{ asset('junin-portada.webp') }}" aria-hidden="true" tabindex="-1">
        <source src="{{ asset('videos/video-fondo.mp4') }}?v={{ filemtime(public_path('videos/video-fondo.mp4')) }}" type="video/mp4">
    </video>
    <div class="hero-copy">
        <p class="hero-kicker"><span></span> Una voz para nuestro territorio</p>
        <h1>Lo que pasa en <em>Junín</em> nos importa.</h1>
        <p class="lead">Cada historia nos ayuda a entender mejor nuestra región. Cuéntanos qué está pasando en tu comunidad.</p>
        <div class="hero-actions"><a class="button hero-button" href="{{ route('survey') }}">Compartir mi inquietud</a><a href="#map-title" class="hero-link">Explorar el mapa</a></div>
        <p class="hero-footnote">Un espacio abierto para escuchar a nuestra gente.</p>
    </div>
</section>
<section class="home-actors" aria-labelledby="actors-title">
    <div class="actors-heading"><div><p class="eyebrow">Conectamos el territorio</p><h2 id="actors-title">Nuestros actores</h2><p>Conocimiento, iniciativas y voces que ayudan a comprender Junín.</p></div></div>
    <div class="actors-grid">
        <a class="actor-card actor-research" href="{{ route('research.form') }}"><span class="actor-icon" aria-hidden="true">⌕</span><span class="actor-content"><strong>Investigadores</strong><small>Investiga y solicita un informe sobre el territorio.</small><span>Conocer más <b aria-hidden="true">↗</b></span></span></a>
        <a class="actor-card actor-business" href="{{ route('repository') }}"><span class="actor-icon" aria-hidden="true">▦</span><span class="actor-content"><strong>Empresas</strong><small>Explora conocimiento y publicaciones de la región.</small><span>Explorar recursos <b aria-hidden="true">↗</b></span></span></a>
        <a class="actor-card actor-community" href="{{ route('survey') }}"><span class="actor-icon" aria-hidden="true">✳</span><span class="actor-content"><strong>Ciudadanía</strong><small>Comparte lo que sucede en tu comunidad.</small><span>Compartir una señal <b aria-hidden="true">↗</b></span></span></a>
    </div>
</section>
<section class="map-section" aria-labelledby="map-title">
<div class="map-heading"><div><p class="eyebrow">Observatorio territorial · Junín</p><h2 id="map-title">Escuchamos nuestro territorio</h2><p>Explora el mapa y conoce ejemplos de señales para la región.</p></div><div class="map-controls"><label>Provincia<select id="map-province"><option value="">Todas las provincias</option></select></label><label>Distrito<select id="map-district" disabled><option value="">Todos los distritos</option></select></label><button type="button" id="map-reset" class="outline">Ver toda la región</button></div></div>
<div class="map-layout">
    <div class="map-explorer">
        <div class="map-category-buttons" role="group" aria-label="Filtrar señales por categoría">
            <p class="eyebrow">Explora por tema</p>
            <button type="button" data-signal-filter="" aria-pressed="true"><span aria-hidden="true">●</span> Todas las señales</button>
            <button type="button" data-signal-filter="mineria" aria-pressed="false"><span aria-hidden="true">●</span> Minería</button>
            <button type="button" data-signal-filter="sociales" aria-pressed="false"><span aria-hidden="true">●</span> Sociales</button>
            <button type="button" data-signal-filter="agroindustria" aria-pressed="false"><span aria-hidden="true">●</span> Agroindustria</button>
            <p class="map-filter-help">Selecciona una categoría para ver sus señales en el mapa.</p>
        </div>
        <div id="junin-map" class="junin-map" aria-label="Mapa interactivo de los distritos de Junín"><p>Cargando mapa…</p></div>
    </div>
    <aside class="map-info" aria-label="Información y filtros del mapa">
        <div class="map-location">
            <p class="eyebrow">Ubicación seleccionada</p>
            <h3 id="map-name">Región Junín</h3>
            <p id="map-detail">9 provincias · 125 distritos</p>
        </div>
        <div class="map-signals">
            <div class="map-signals-intro">
                <p class="eyebrow">Explora el territorio</p>
                <h3 class="signal-heading">Descubre las señales</h3>
                <p>Selecciona una luz en el mapa para conocer su historia simulada.</p>
            </div>
            <div class="map-signal-controls">
                <select id="signal-category" class="signal-category" aria-label="Categoría seleccionada" hidden><option value="">Todas las categorías</option><option value="mineria">Minería</option><option value="sociales">Sociales</option><option value="agroindustria">Agroindustria</option></select>
                <div class="signal-legend" aria-label="Colores de las categorías"><span><i class="legend-mineria"></i>Minería</span><span><i class="legend-sociales"></i>Sociales</span><span><i class="legend-agroindustria"></i>Agroindustria</span></div>
                <p id="signals-count" class="signal-total" aria-live="polite"></p>
                <p id="signals-empty" class="signal-empty" hidden>No hay señales para esta selección.</p>
            </div>
        </div>
        <div class="terrain-legend" aria-label="Orientación geográfica aproximada"><strong>Paisajes de Junín</strong><span><i class="terrain-sierra"></i>Sierra · oeste</span><span><i class="terrain-selva"></i>Selva · este</span><small>Representación orientativa, sin límites geográficos exactos.</small></div>
        <div id="signal-description" class="signal-description" aria-live="polite" hidden><p class="eyebrow" id="signal-category-name">Señal simulada</p><h3 id="signal-title"></h3><p id="signal-place"></p><p id="signal-text"></p></div>
        <p class="map-note">Señales simuladas y ubicaciones referenciales a nivel distrital. El límite de Sangani es aproximado.</p>
    </aside>
</div>
<p class="map-data-source">Población total de Junín: aproximadamente 1.423.000 habitantes según los Censos Nacionales 2025. <a href="https://www.gob.pe/institucion/inei/noticias/1443906-inei-censos-nacionales-2025-evidencian-el-envejecimiento-de-la-poblacion-del-departamento-de-junin" target="_blank" rel="noopener noreferrer">Fuente: INEI</a>. Las cifras distritales se encuentran en los <a href="https://censos2025.inei.gob.pe/resultados/descarga-de-datos/cuadros-estadisticos/cuadros-interactivos" target="_blank" rel="noopener noreferrer">cuadros del censo</a>.</p>
<small>Límites referenciales: <a href="https://github.com/Rodasluis/Peru-maps" target="_blank" rel="noopener noreferrer">Peru-maps, datos INEI y geometrías derivadas</a>.</small>
</section>
<section class="home-explore" aria-label="Conoce el observatorio">
    <div class="explore-intro"><div><p class="eyebrow">Conectados con Junín</p><h2>Un territorio,<br><em>muchas voces.</em></h2></div><p>La información y las historias de nuestra gente nos ayudan a comprender mejor la región. Encuentra aquí una forma de participar.</p></div>
    <div class="explore-links">
        <a href="{{ route('news') }}"><span class="explore-card-top"><span class="explore-icon" aria-hidden="true">▤</span><span class="explore-number">01</span></span><span class="explore-category">Actualidad</span><strong>Noticias de Junín</strong><small>Descubre información y publicaciones sobre lo que sucede en nuestra región.</small><span class="explore-action">Explorar noticias <b aria-hidden="true">↗</b></span></a>
        <a href="{{ route('research.form') }}"><span class="explore-card-top"><span class="explore-icon" aria-hidden="true">⌕</span><span class="explore-number">02</span></span><span class="explore-category">Investigación</span><strong>Investiga el territorio</strong><small>Envíanos tu propuesta para recibir un informe revisado por nuestro equipo.</small><span class="explore-action">Enviar propuesta <b aria-hidden="true">↗</b></span></a>
        <a href="{{ route('survey') }}"><span class="explore-card-top"><span class="explore-icon" aria-hidden="true">✳</span><span class="explore-number">03</span></span><span class="explore-category">Tu experiencia</span><strong>Comparte tu inquietud</strong><small>Tu voz importa. Cuéntanos qué ocurre en tu comunidad y dónde sucede.</small><span class="explore-action">Compartir mi señal <b aria-hidden="true">↗</b></span></a>
    </div>
</section>
<section class="closing-invite"><div><p class="eyebrow">Construyamos una mejor región</p><h2>Tu historia puede abrir<br>una nueva conversación.</h2></div><a class="button" href="{{ route('survey') }}">Compartir mi inquietud <span aria-hidden="true">↗</span></a></section>
@endsection
@push('scripts')<script src="{{ asset('senales-demo.js') }}?v={{ filemtime(public_path('senales-demo.js')) }}" defer></script><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script><script src="{{ asset('junin-leaflet.js') }}?v={{ filemtime(public_path('junin-leaflet.js')) }}" defer></script>@endpush

