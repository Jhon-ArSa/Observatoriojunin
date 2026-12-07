<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','Inicio') · Qaway</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Text:ital@0;1&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('escucha.css') }}?v={{ filemtime(public_path('escucha.css')) }}">@stack('styles')<link rel="stylesheet" href="{{ asset('header.css') }}?v={{ filemtime(public_path('header.css')) }}"><link rel="stylesheet" href="{{ asset('identidad.css') }}?v={{ filemtime(public_path('identidad.css')) }}"></head><body class="@yield('body-class')">
<header class="site-header"><div class="wrap bar"><a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('img/image-Photoroom.png') }}" alt="Qaway, Observatorio Territorial de Junín"></a><nav aria-label="Navegación principal"><a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Inicio</a><a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>Nosotros</a><a href="{{ route('news') }}" @if(request()->routeIs('news')) aria-current="page" @endif>Noticias</a><a href="{{ route('blog') }}" @if(request()->routeIs('blog')) aria-current="page" @endif>Blog</a><a href="{{ route('repository') }}" @if(request()->routeIs('repository')) aria-current="page" @endif>Repositorio</a><a href="{{ route('research.form') }}" @if(request()->routeIs('research.*')) aria-current="page" @endif>Investigadores</a>@auth @if(!request()->is('equipo*')) @can('equipo')<a href="{{ route('desk') }}">Panel del equipo</a>@endcan @endif<form method="post" action="/salir">@csrf<button class="quiet">Salir</button></form>@else<a class="header-access" href="/ingresar">Acceso del equipo</a>@endauth</nav></div></header>
<main class="wrap @if(request()->is('equipo*')) team-layout @endif">
@if(request()->is('equipo*'))
<aside class="team-sidebar">
    <div class="team-brand">
        <div class="team-logo"><img src="{{ asset('img/logo-obs02.jpg') }}" alt="Qaway, Observatorio Territorial de Junín"></div>
        <strong>Observatorio<br>Territorial de Junín</strong>
        <span>Panel administrativo</span>
    </div>
    <nav aria-label="Gestión del equipo">
        <p class="team-nav-label">Gestión territorial</p>
        <a href="{{ route('desk') }}" @if(request()->is('equipo') || request()->is('equipo/casos*')) aria-current="page" @endif><span class="team-icon" aria-hidden="true">◉</span>Inquietudes</a>
        <a href="/equipo/fuentes" @if(request()->is('equipo/fuentes*')) aria-current="page" @endif><span class="team-icon" aria-hidden="true">▤</span>Base de conocimiento</a>
        @can('admin')
        <a href="{{ route('admin.research') }}" @if(request()->is('equipo/investigaciones*')) aria-current="page" @endif><span class="team-icon" aria-hidden="true">▧</span>Solicitudes de investigación</a>
        <p class="team-nav-label">Contenido</p>
        <a href="{{ route('admin.news') }}" @if(request()->is('equipo/noticias*')) aria-current="page" @endif><span class="team-icon" aria-hidden="true">▣</span>Noticias</a>
        <p class="team-nav-label">Administración</p>
        <a href="/equipo/administracion" @if(request()->is('equipo/administracion*')) aria-current="page" @endif><span class="team-icon" aria-hidden="true">⚙</span>Usuarios y catálogos</a>
        @endcan
        <p class="team-nav-label">Sitio web</p>
        <a href="{{ route('home') }}"><span class="team-icon" aria-hidden="true">⌂</span>Ver página pública</a>
    </nav>
</aside>
@endif
<div class="team-content">@if(session('message'))<p class="notice" role="status">{{session('message')}}</p>@endif
@if($errors->any())<div class="notice error" role="alert"><strong>Revisa los datos del formulario</strong><ul>@foreach($errors->all() as $error)<li>{{$error}}</li>@endforeach</ul></div>@endif @yield('content')</div></main>
<section class="footer-partners" aria-labelledby="partners-title">
    <div class="footer-partners-inner wrap">
        <div class="footer-partners-heading"><p class="eyebrow">Construyendo juntos</p><h2 id="partners-title">Instituciones y colaboradores</h2><p>Un espacio para instituciones y futuros aliados del observatorio.</p></div>
        <div class="footer-partners-groups">
            <div class="footer-partner-group"><h3>Instituciones</h3><div class="footer-partner-logos"><a class="partner-logo" href="https://uncp.edu.pe/" target="_blank" rel="noopener noreferrer"><img src="{{ asset('img/uncp.png') }}" alt="Universidad Nacional del Centro del Perú"><span>UNCP</span></a><a class="partner-logo" href="https://investigacion.uncp.edu.pe/incuba-centro/" target="_blank" rel="noopener noreferrer"><img src="{{ asset('img/incuba-centro.png') }}" alt="Incuba Centro"><span>Incuba Centro</span></a><div class="partner-placeholder"><span aria-hidden="true">◇</span> Logo de muestra</div></div></div>
            <div class="footer-partner-group"><h3>Colaboradores</h3><div class="footer-partner-logos"><div class="partner-placeholder"><span aria-hidden="true">◈</span> Logo de muestra 04</div><div class="partner-placeholder"><span aria-hidden="true">◇</span> Logo de muestra 05</div></div></div>
        </div>
    </div>
</section>
<footer class="site-footer">
    <div class="footer-content wrap">
        <div class="footer-brand"><a href="{{ route('home') }}"><img src="{{ asset('img/image-Photoroom.png') }}" alt="Qaway, Observatorio Territorial de Junín"></a><p>Un espacio para escuchar, conocer y comprender lo que sucede en nuestro territorio.</p><span class="footer-location">Junín, Perú</span></div>
        <div><h2>Explora</h2><a href="{{ route('home') }}">Inicio</a><a href="{{ route('about') }}">Nosotros</a><a href="{{ route('news') }}">Noticias</a><a href="{{ route('blog') }}">Blog</a><a href="{{ route('repository') }}">Repositorio</a></div>
        <div><h2>Participa</h2><a href="{{ route('survey') }}">Compartir una inquietud</a><a href="{{ route('research.form') }}">Formulario de investigadores</a><a href="{{ route('home') }}#map-title">Explorar el mapa</a><a href="{{ route('login') }}">Acceso del equipo</a></div>
        <div><h2>Nuestro territorio</h2><p>Región Junín, Perú</p></div>
    </div>
    <div class="footer-bottom wrap"><span>© {{ now()->year }} Observatorio Territorial de Junín</span><span>Qaway</span></div>
</footer><script src="{{ asset('header.js') }}?v={{ filemtime(public_path('header.js')) }}" defer></script>@stack('scripts')</body></html>
