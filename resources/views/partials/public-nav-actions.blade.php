<div class="d-flex align-items-center gap-2 flex-wrap">
    @auth
        <span class="d-none d-md-inline text-muted small me-1">Hola, {{ auth()->user()->name }}</span>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-grid me-1"></i> Mi panel</a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf<button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-box-arrow-right"></i><span class="d-none d-sm-inline ms-1">Salir</span></button></form>
    @else
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Iniciar sesión</a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Crear cuenta</a>
    @endauth
</div>
