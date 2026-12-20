<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Change.org')</title>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>

<body class="@yield('bodyclass', 'bg-detail')">

  <nav class="navbar navbar-expand-lg bg-nav sticky-top">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">change.org</a>

      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menú">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav me-auto">
          @auth
            <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.mine') }}">Mis peticiones</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.peticionesfirmadas') }}">Peticiones firmadas</a></li>
          @endauth
          <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.index') }}"><i class="bi bi-search me-1"></i>Buscar</a></li>
        </ul>
        <div class="d-flex align-items-center gap-3 py-2">
          <a class="btn btn-outline-light" href="{{ route('peticiones.create') }}">Inicia una petición</a>
          @auth
            <span class="nav-link">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
            </form>
          @else
            <a class="nav-link" href="{{ route('login') }}">Entrar</a>
            <a class="nav-link" href="{{ route('register') }}">Registrarse</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  @if (session('success') || session('error'))
    <div class="container pt-3">
      @if (session('success'))
        <div class="alert alert-success mb-0">{{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="alert alert-danger mb-0">{{ session('error') }}</div>
      @endif
    </div>
  @endif

  @yield('content')

  <footer class="bg-nav mt-5 py-5 small">
    <div class="container">
      <div class="row g-4">

        <div class="col-6 col-md">
          <h2 class="h6">Participa</h2>
          <ul class="list-unstyled">
            <li><a href="{{ route('peticiones.create') }}">Inicia una petición</a></li>
            <li><a href="{{ route('peticiones.index') }}">Busca por tema</a></li>
            <li><a href="{{ route('peticiones.index') }}">Busca peticiones</a></li>
          </ul>
        </div>

        <div class="col-6 col-md">
          <h2 class="h6">Aprende</h2>
          <ul class="list-unstyled">
            <li><a href="#">Guías para peticiones</a></li>
            <li><a href="#">Crea tu petición</a></li>
            <li><a href="#">Reúne firmas</a></li>
            <li><a href="#">Contacta a los medios</a></li>
          </ul>
        </div>

        <div class="col-6 col-md">
          <h2 class="h6">Sobre nosotros</h2>
          <ul class="list-unstyled">
            <li><a href="#">Sobre Change.org</a></li>
            <li><a href="#">Visión</a></li>
            <li><a href="#">Equipo</a></li>
            <li><a href="#">Empleo</a></li>
            <li><a href="#">Prensa</a></li>
          </ul>
        </div>

        <div class="col-6 col-md">
          <h2 class="h6">Ayuda y aspectos legales</h2>
          <ul class="list-unstyled">
            <li><a href="#">Centro de ayuda</a></li>
            <li><a href="#">Normas de la comunidad</a></li>
            <li><a href="#">Política de privacidad</a></li>
            <li><a href="#">Términos de uso</a></li>
            <li><a href="#">Política de cookies</a></li>
          </ul>
        </div>

        <div class="col-6 col-md">
          <h2 class="h6">Síguenos</h2>
          <div class="fs-4 d-flex gap-3">
            <i class="bi bi-instagram"></i><i class="bi bi-twitter-x"></i><i class="bi bi-facebook"></i><i class="bi bi-tiktok"></i>
          </div>
        </div>

      </div>
      <hr>
      <p class="mb-0">© 2026, Change.org, PBC</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
