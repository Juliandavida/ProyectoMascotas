<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#344e41">
    <title>@yield('title', 'ProyectoRefugio') · ProyectoRefugio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/refugio.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php($usuario = auth()->user())
<div class="app-shell">
    <aside class="app-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
        <div class="offcanvas-header d-lg-none border-bottom mb-3">
            <span class="fw-bold" id="appSidebarLabel">Menú principal</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
        </div>
        <a href="{{ route('dashboard') }}" class="app-brand">
            <span class="app-brand-mark"><i class="bi bi-heart-fill"></i></span>
            <span><strong>ProyectoRefugio</strong><small>Un hogar para cada historia</small></span>
        </a>
        <div class="sidebar-label">General</div>
        <nav aria-label="Navegación principal">
            <a href="{{ route('dashboard') }}" class="app-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Panel principal</a>
            @if(in_array($usuario->role, ['admin', 'staff']))
                <div class="sidebar-label">Gestión del refugio</div>
                <a href="{{ route('mascotas.index') }}" class="app-nav-link {{ request()->routeIs('mascotas.*') ? 'active' : '' }}"><i class="bi bi-heart"></i> Mascotas</a>
                <a href="{{ route('historial.index') }}" class="app-nav-link {{ request()->routeIs('historial.*') ? 'active' : '' }}"><i class="bi bi-clipboard2-pulse"></i> Historial clínico</a>
                <a href="{{ route('adopciones.index') }}" class="app-nav-link {{ request()->routeIs('adopciones.*') ? 'active' : '' }}"><i class="bi bi-clipboard-check"></i> Solicitudes</a>
                <a href="{{ route('certificados.index') }}" class="app-nav-link {{ request()->routeIs('certificados.*') ? 'active' : '' }}"><i class="bi bi-award"></i> Certificados</a>
                <a href="{{ route('listados.index') }}" class="app-nav-link {{ request()->routeIs('listados.*') ? 'active' : '' }}"><i class="bi bi-table"></i> Listados</a>
            @endif
            @if($usuario->role === 'admin')
                <div class="sidebar-label">Administración</div>
                <a href="{{ route('usuarios.index') }}" class="app-nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Usuarios</a>
            @endif
            @if($usuario->role === 'adopter')
                <div class="sidebar-label">Adopción</div>
                <a href="{{ route('catalog.index') }}" class="app-nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}"><i class="bi bi-search-heart"></i> Explorar mascotas</a>
                <a href="{{ route('mis-adopciones') }}" class="app-nav-link {{ request()->routeIs('mis-adopciones*') ? 'active' : '' }}"><i class="bi bi-clipboard-check"></i> Mis solicitudes</a>
            @endif
            <div class="sidebar-label">Cuenta</div>
            <a href="{{ route('perfil.edit') }}" class="app-nav-link {{ request()->routeIs('perfil.*') ? 'active' : '' }}"><i class="bi bi-person-circle"></i> Mi perfil</a>
        </nav>
        <div class="sidebar-bottom"><i class="bi bi-heart-fill me-1"></i> Cada adopción responsable cambia dos vidas: la de quien llega y la de quien recibe.</div>
    </aside>

    <main class="app-main">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary mobile-menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar"><i class="bi bi-list fs-5"></i></button>
                <div class="topbar-title"><div class="topbar-kicker">Espacio de trabajo</div><strong>{{ $usuario->role === 'admin' ? 'Administración' : ($usuario->role === 'staff' ? 'Equipo del refugio' : 'Mi espacio de adopción') }}</strong></div>
            </div>
            <div class="topbar-user">
                <div class="text-end d-none d-sm-block"><div class="fw-bold small">{{ $usuario->name }}</div><div class="text-muted" style="font-size:.72rem">{{ $usuario->role === 'admin' ? 'Administrador' : ($usuario->role === 'staff' ? 'Personal' : 'Adoptante') }}</div></div>
                <span class="user-avatar">{{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) }}</span>
                <a href="{{ route('perfil.edit') }}" class="btn btn-outline-secondary btn-sm d-none d-md-inline-flex"><i class="bi bi-gear me-1"></i> Perfil</a>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-outline-secondary btn-sm" title="Cerrar sesión"><i class="bi bi-box-arrow-right"></i><span class="d-none d-sm-inline ms-1">Salir</span></button></form>
            </div>
        </header>

        @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>@endif
        @if(session('error'))<div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>@endif
        @if($errors->any())<div class="alert alert-danger"><strong>Revisa los siguientes errores:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
