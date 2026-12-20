@extends('layouts.public')

@section('title', $petition->titulo . ' · Change.org')
@section('bodyclass', 'bg-detail')

@section('content')
  <main class="container py-3">
    <div class="row g-4">

      <div class="col-lg-8">
        <header class="pet-hero" style="background-image: url('{{ $petition->imagen ?? 'https://picsum.photos/seed/' . $petition->id . '/800/450' }}')">
          <div class="overlay px-4 pb-4">
            <span class="red-bar"></span>
            <h1>{{ $petition->titulo }}</h1>
          </div>
        </header>

        <section class="row g-0 border rounded-4 overflow-hidden mt-4">
          <div class="col-md-7 p-3 bg-card">
            <span class="badge text-bg-secondary">Progreso de la petición</span>
            <p class="fw-bold fs-5 mt-2 mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Estado: {{ ucfirst($petition->estado) }}</p>
          </div>
          <div class="col-md-5 p-3 d-flex gap-5">
            <div><small>Firmas</small><div class="fs-3 fw-bold">{{ number_format($petition->firmantes ?? 0, 0, ',', '.') }}</div></div>
          </div>
        </section>

        <nav class="mt-4" aria-label="breadcrumb">
          <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a class="link-light" href="{{ route('home') }}">Change.org</a></li>
            <li class="breadcrumb-item"><a class="link-light" href="{{ route('peticiones.index') }}">Peticiones</a></li>
            @if ($petition->category)
              <li class="breadcrumb-item active">{{ $petition->category->name }}</li>
            @endif
          </ol>
        </nav>

        <article>
          <h2 class="h3">La causa</h2>
          <p class="text-secondary">Para: {{ $petition->destinatario }}</p>
          <p>{!! nl2br(e($petition->descripcion)) !!}</p>
        </article>

        <section class="d-flex align-items-center gap-3 border-top border-bottom py-3 my-4">
          <div class="creator rounded-circle text-center"><i class="bi bi-person-fill"></i></div>
          <div>
            <span class="fw-bold">{{ $petition->user->name }}</span>
            <div class="small text-secondary">Creador de la petición</div>
          </div>
        </section>

        <section class="mb-4">
          <h2 class="h4">Compartir esta petición</h2>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-light" href="#"><i class="bi bi-facebook me-1"></i>Facebook</a>
            <a class="btn btn-outline-light" href="#"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a>
            <a class="btn btn-outline-light" href="#"><i class="bi bi-twitter-x me-1"></i>X</a>
            <a class="btn btn-outline-light" href="#"><i class="bi bi-link-45deg me-1"></i>Copiar enlace</a>
          </div>
        </section>

        <p class="small text-secondary">Petición creada el {{ $petition->created_at->translatedFormat('j \d\e F \d\e Y') }}</p>
      </div>

      <aside class="col-lg-4">
        <div class="sticky-lg-top bg-nav rounded-4 p-4">

          <div class="text-center pb-3 mb-3 border-bottom">
            <div class="count">{{ number_format($petition->firmantes ?? 0, 0, ',', '.') }} <i class="bi bi-patch-check-fill fs-6 align-top"></i></div>
            <div>Firmas verificadas</div>
          </div>

          <h2 class="h4">Firma esta petición</h2>

          @auth
            <form id="firmar" method="POST" action="{{ route('peticiones.firmar', $petition->id) }}">
              @csrf
              <button class="btn btn-yellow w-100 py-3 mb-3"><i class="bi bi-pen me-2"></i>Firma la petición</button>
            </form>

            @can('update', $petition)
              <div class="d-flex gap-2">
                <a class="btn btn-outline-light flex-fill" href="{{ route('peticiones.edit', $petition->id) }}">Editar</a>
                <form class="flex-fill" method="POST" action="{{ route('peticiones.delete', $petition->id) }}">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-outline-danger w-100" onclick="return confirm('¿Seguro que quieres borrarla?')">Borrar</button>
                </form>
              </div>
            @endcan
          @else
            <a id="firmar" class="btn btn-yellow w-100 py-3 mb-3" href="{{ route('login') }}"><i class="bi bi-pen me-2"></i>Inicia sesión para firmar</a>
          @endauth

          <p class="small text-secondary mt-3 mb-0">Procesamos tus datos de acuerdo con nuestra política de privacidad.</p>
        </div>
      </aside>

    </div>
  </main>

  <div class="fixed-bottom d-lg-none bg-nav border-top p-2">
    <a href="#firmar" class="btn btn-yellow w-100">Apoyar ahora</a>
  </div>
@endsection
