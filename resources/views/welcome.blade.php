<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#344e41"><meta name="description" content="Conoce a los animales que buscan una familia. Encuentra a tu nuevo compañero en ProyectoRefugio.">
    <title>ProyectoRefugio · Un hogar para cada historia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/refugio.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg public-nav sticky-top"><div class="container">
    <a class="public-brand" href="{{ route('home') }}"><span class="brand-mark"><i class="bi bi-heart-fill"></i></span> ProyectoRefugio</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicMenu" aria-controls="publicMenu" aria-expanded="false" aria-label="Abrir menú"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="publicMenu"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-3 py-3 py-lg-0">
        <a class="nav-link fw-semibold" href="#como-funciona">Cómo funciona</a><a class="nav-link fw-semibold" href="{{ route('catalog.index') }}">Mascotas</a>
        @auth<a class="btn btn-primary ms-lg-2" href="{{ route('dashboard') }}">Mi panel <i class="bi bi-arrow-right ms-1"></i></a>
        @else<a class="nav-link fw-semibold" href="{{ route('login') }}">Iniciar sesión</a><a class="btn btn-primary ms-lg-2" href="{{ route('register') }}">Crear cuenta <i class="bi bi-arrow-right ms-1"></i></a>@endauth
    </div></div>
</div></nav>
<section class="landing-hero"><div class="container"><div class="row align-items-center g-4">
    <div class="col-lg-6"><div class="landing-copy"><span class="eyebrow"><i class="bi bi-leaf-fill"></i> Adopta con el corazón</span>
        <h1>Un nuevo comienzo puede tener cuatro patas.</h1>
        <p>Hay compañeros esperando una familia, un lugar seguro y alguien con quien compartir sus días. Tal vez ese alguien seas tú.</p>
        <div class="d-flex flex-wrap gap-3 mt-4"><a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg">Conocer mascotas <i class="bi bi-arrow-up-right ms-1"></i></a><a href="#como-funciona" class="btn btn-outline-secondary btn-lg">Cómo adoptar</a></div>
        <div class="d-flex align-items-center gap-2 mt-4 text-muted small"><i class="bi bi-heart-fill text-success"></i> Una adopción responsable cambia dos vidas.</div>
    </div></div>
    <div class="col-lg-6"><div class="hero-photo-wrap"><img class="hero-photo" src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=85" alt="Dos perros disfrutando juntos al aire libre"><div class="hero-note"><i class="bi bi-house-heart-fill me-2"></i> Su próxima historia empieza contigo</div></div></div>
</div></div></section>
<section class="landing-section" id="como-funciona"><div class="container"><div class="section-heading"><span class="eyebrow">Un proceso sencillo y responsable</span><h2>Encontrar familia debería sentirse así de bonito.</h2><p>Te acompañamos en cada paso para que la llegada de un nuevo compañero sea una buena experiencia para todos.</p></div>
    <div class="row g-4"><div class="col-md-4"><article class="feature-tile"><div class="feature-icon"><i class="bi bi-search-heart"></i></div><h5 class="fw-bold">1. Conoce</h5><p class="text-muted mb-0">Explora las mascotas disponibles y descubre cuál conecta contigo y con tu estilo de vida.</p></article></div><div class="col-md-4"><article class="feature-tile"><div class="feature-icon"><i class="bi bi-chat-heart"></i></div><h5 class="fw-bold">2. Solicita</h5><p class="text-muted mb-0">Completa tu solicitud de adopción para que el equipo del refugio pueda conocerte mejor.</p></article></div><div class="col-md-4"><article class="feature-tile"><div class="feature-icon"><i class="bi bi-house-heart"></i></div><h5 class="fw-bold">3. Construyan un hogar</h5><p class="text-muted mb-0">Si todo está listo, comienza una nueva etapa llena de cuidados, compañía y cariño.</p></article></div></div>
</div></section>
<section class="pb-5"><div class="container"><div class="landing-cta d-lg-flex align-items-center justify-content-between gap-4"><div><span class="eyebrow text-white-50">Tu próximo mejor amigo</span><h2 class="mt-2 mb-2">Una familia puede cambiarlo todo.</h2><p class="mb-lg-0">Conoce a quienes están esperando una oportunidad.</p></div><a href="{{ route('catalog.index') }}" class="btn btn-light btn-lg mt-3 mt-lg-0" style="color:var(--forest)">Ver mascotas disponibles <i class="bi bi-arrow-right ms-1"></i></a></div></div></section>
<footer class="site-footer"><div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2"><div class="fw-bold"><i class="bi bi-heart-fill me-2"></i>ProyectoRefugio</div><div class="small">Cada adopción abre la puerta a una nueva historia.</div><a href="{{ route('catalog.index') }}" class="small">Explorar mascotas <i class="bi bi-arrow-up-right"></i></a></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
