@extends('layout')
@section('title', 'Acceso del equipo')
@section('body-class', 'login-page')
@push('styles')<link rel="stylesheet" href="{{ asset('home.css') }}">@endpush
@section('content')
<section class="login-shell">
    <div class="login-visual">
        <div class="login-visual-copy">
            <p class="login-kicker">Observatorio territorial · Junín</p>
            <h1>Escuchar nos acerca.</h1>
            <p>Un espacio para comprender las inquietudes y trabajar por nuestro territorio.</p>
            <span>Escucha Vecinal · Junín, Perú</span>
        </div>
    </div>
    <div class="login-content">
        <div class="login-card">
            <p class="eyebrow">Equipo del observatorio</p>
            <h2>Bienvenido de nuevo.</h2>
            <p>Ingresa para gestionar las inquietudes y fuentes de la comunidad.</p>
            <form method="post" class="login-form">
                @csrf
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email', app()->environment('local') ? 'demo@observatorio.test' : '') }}" autocomplete="username" placeholder="nombre@correo.com" required>
                <label for="password">Contraseña</label>
                <div class="password-field">
                    <input id="password" type="password" name="password" autocomplete="current-password" placeholder="Tu contraseña" required>
                    <button type="button" id="toggle-password" aria-controls="password" aria-pressed="false">Mostrar</button>
                </div>
                <button type="submit" class="login-submit">Ingresar al panel</button>
            </form>
            <a class="login-back" href="{{ route('home') }}">Volver al inicio</a>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script>
    const togglePassword = document.getElementById('toggle-password');
    const password = document.getElementById('password');
    togglePassword.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        togglePassword.textContent = show ? 'Ocultar' : 'Mostrar';
        togglePassword.setAttribute('aria-pressed', String(show));
    });
</script>
@endpush
