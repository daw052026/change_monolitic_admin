<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin') · Change.org</title>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>
<body class="bg-detail">
  <div class="d-md-flex min-vh-100">
    <aside class="admin-side bg-nav p-3">
      <a class="navbar-brand text-decoration-none" href="{{ route('home') }}">change.org</a>
      <p class="fw-bold my-3"><i class="bi bi-person-circle me-2"></i>{{ Auth::user()->name }}</p>
      <nav class="nav nav-pills flex-md-column gap-1">
        @foreach (['adminpeticiones' => ['Peticiones', 'flag'], 'admincategorias' => ['Categorías', 'tags'], 'adminusers' => ['Usuarios', 'people']] as $ruta => [$texto, $icono])
          <a class="nav-link {{ request()->routeIs($ruta . '.*') || ($ruta == 'adminpeticiones' && request()->routeIs('admin.home')) ? 'active' : '' }}" href="{{ route($ruta . '.index') }}"><i class="bi bi-{{ $icono }} me-2"></i>{{ $texto }}</a>
        @endforeach
      </nav>
      <form class="mt-4" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">Cerrar sesión</button>
      </form>
    </aside>

    <main class="flex-grow-1 p-4 min-w-0">
      <span class="red-bar"></span>
      <h1 class="h2 mb-4">@yield('title')</h1>
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif
      @yield('content')
    </main>
  </div>
</body>
</html>
