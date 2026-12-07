@extends('layout')
@section('title','Administración')
@section('content')
<div class="admin-dashboard">
    <div class="admin-heading">
        <div><p class="eyebrow">Panel del equipo</p><h1>Administración</h1><p>Gestiona los accesos y la información del observatorio.</p></div>
        <a class="admin-heading-link" href="{{ route('desk') }}">Ver inquietudes</a>
    </div>

    <div class="admin-overview">
        <article class="admin-overview-card"><span class="admin-card-icon" aria-hidden="true">▤</span><div><p>Biblioteca</p><h2>Base de conocimiento</h2><small>Documentos, libros y revistas</small></div><a href="/equipo/fuentes">Administrar fuentes</a></article>
        <article class="admin-overview-card"><span class="admin-card-icon" aria-hidden="true">◉</span><div><p>Equipo</p><h2>{{ $users->count() }} {{ $users->count() === 1 ? 'usuario' : 'usuarios' }}</h2><small>Accesos y permisos</small></div><a href="#usuarios">Gestionar usuarios</a></article>
        <article class="admin-overview-card"><span class="admin-card-icon" aria-hidden="true">⌖</span><div><p>Territorio</p><h2>{{ $territories->where('active', true)->count() }} distritos activos</h2><small>Catálogo territorial</small></div><a href="#catalogos">Ver catálogos</a></article>
    </div>

    <section class="admin-section" id="usuarios" aria-labelledby="users-title">
        <div class="admin-section-heading"><div><p class="eyebrow">Acceso al panel</p><h2 id="users-title">Usuarios y permisos</h2><p>Administra los datos y roles del equipo.</p></div></div>
        <details class="admin-disclosure"><summary><span><strong>Crear usuario</strong><small>Añadir una cuenta al equipo</small></span></summary>
            <form method="post" class="admin-form">@csrf<input type="hidden" name="section" value="user">
                <div class="admin-form-grid"><label>Nombre<input name="name" required maxlength="255"></label><label>Correo<input type="email" name="email" required></label><label>Contraseña<input type="password" name="password" minlength="12" autocomplete="new-password" required></label></div>
                <fieldset class="admin-roles"><legend>Roles</legend>@foreach(['admin'=>'Administrador','analista'=>'Analista','revisor'=>'Revisor'] as $key=>$role)<label><input type="checkbox" name="roles[]" value="{{ $key }}">{{ $role }}</label>@endforeach</fieldset>
                <button>Crear usuario</button>
            </form>
        </details>
        @foreach($users as $u)
        <details class="admin-disclosure"><summary><span><strong>{{ $u->name }}</strong><small>{{ $u->email }} · {{ $roles->get($u->id, collect())->pluck('role')->implode(', ') ?: 'Sin rol asignado' }}</small></span></summary>
            <form method="post" class="admin-form">@csrf<input type="hidden" name="section" value="user"><input type="hidden" name="id" value="{{ $u->id }}">
                <div class="admin-form-grid"><label>Nombre<input name="name" required maxlength="255" value="{{ $u->name }}"></label><label>Correo<input type="email" name="email" required value="{{ $u->email }}"></label><label>Nueva contraseña (opcional)<input type="password" name="password" minlength="12" autocomplete="new-password"></label></div>
                <fieldset class="admin-roles"><legend>Roles</legend>@foreach(['admin'=>'Administrador','analista'=>'Analista','revisor'=>'Revisor'] as $key=>$role)<label><input type="checkbox" name="roles[]" value="{{ $key }}" @checked($roles->get($u->id,collect())->contains('role',$key))>{{ $role }}</label>@endforeach</fieldset>
                @if(auth()->id() === $u->id)<p class="admin-help">Tu cuenta debe ser modificada por otro administrador.</p>@else<button>Guardar usuario</button>@endif
            </form>
        </details>
        @endforeach
    </section>

    <section class="admin-section" id="catalogos" aria-labelledby="catalog-title">
        <div class="admin-section-heading"><div><p class="eyebrow">Organización de datos</p><h2 id="catalog-title">Catálogos</h2><p>Actualiza los territorios y las categorías disponibles.</p></div></div>
        <details class="admin-disclosure"><summary><span><strong>Territorios</strong><small>{{ $territories->count() }} distritos registrados</small></span></summary>
            <div class="admin-form"><p class="admin-help">Escribe una provincia y un distrito para agregarlos o cambiar su disponibilidad.</p>
            <form method="post" class="admin-form-grid">@csrf<input type="hidden" name="section" value="territory"><label>Provincia<input name="province" required></label><label>Distrito<input name="district" required></label><label class="admin-checkbox"><input type="checkbox" name="active" value="1" checked> Disponible</label><button>Guardar territorio</button></form>
            <div class="admin-territories">@foreach($territories->groupBy('province') as $province=>$rows)<details><summary>{{ $province }} · {{ $rows->count() }} distritos</summary><p>{{ $rows->map(fn($row)=>$row->district.($row->active?'':' (inactivo)'))->implode(', ') }}</p></details>@endforeach</div></div>
        </details>
        <details class="admin-disclosure"><summary><span><strong>Temas, sectores, actores y entidades</strong><small>{{ $items->count() }} elementos registrados</small></span></summary>
            <div class="admin-form"><form method="post" class="admin-form-grid">@csrf<input type="hidden" name="section" value="item"><label>Tipo<select name="kind">@foreach(['Tema','Actor','Sector','Entidad'] as $kind)<option>{{ $kind }}</option>@endforeach</select></label><label>Nombre<input name="name" required></label><label class="admin-checkbox"><input type="checkbox" name="active" value="1" checked> Disponible</label><button>Guardar elemento</button></form>
            @foreach($items as $item)<p>{{ $item->kind }} · {{ $item->name }} · {{ $item->active?'Activo':'Inactivo' }}</p>@endforeach</div>
        </details>
    </section>
</div>
@endsection
