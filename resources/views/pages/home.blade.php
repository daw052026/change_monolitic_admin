@extends('layouts.public')

@section('title', 'El cambio comienza aquí · Change.org')
@section('bodyclass', 'bg-home')

@section('content')
<header class="text-center py-5 px-3">
    <h1 class="hero-title mt-4">El cambio<br>comienza aquí<span>.</span></h1>
    <p class="mt-3 mb-5">Te ayudaremos a lograr el cambio que quieres ver.</p>

    <h2 class="h6 fw-bold mb-3">Iniciar una petición para...</h2>

    <form class="form-home text-start" action="{{ route('peticiones.create') }}" method="GET">
      <div class="position-relative">
        <textarea class="form-control bg-nav p-3" rows="4" placeholder="Es muy difícil moverse en silla de ruedas por Toledo" aria-label="Tu causa"></textarea>
        <button class="btn btn-yellow btn-go rounded-circle" aria-label="Continuar"><i class="bi bi-arrow-right"></i></button>
      </div>
      <div class="text-center mt-3">
        <a class="link-light" href="{{ route('peticiones.create') }}">Ya tengo el borrador de mi petición <i class="bi bi-arrow-right"></i></a>
      </div>
    </form>
  </header>

  <!-- Personas reales -->
  <section class="container py-5 text-center">
    <h2 class="h4 mb-5">Conoce a personas reales que están transformando sus comunidades.</h2>
    <div class="row g-4">
        <div class="col-6 col-md">
          <a class="text-decoration-none" href="{{ route('peticiones.index') }}">
            <div class="circle position-relative">
              <img class="img-fluid rounded-circle" src="https://picsum.photos/seed/p1/400" alt="">
              <span class="state">Trending!</span>
            </div>
            <p class="small fw-bold mt-2 mb-0">María pide pulseras fiables</p>
            <small class="text-secondary">33.203 firmas</small>
          </a>
        </div>

        <div class="col-6 col-md">
          <a class="text-decoration-none" href="{{ route('peticiones.index') }}">
            <div class="circle position-relative">
              <img class="img-fluid rounded-circle" src="https://picsum.photos/seed/p2/400" alt="">
              <span class="state">Victory!</span>
            </div>
            <p class="small fw-bold mt-2 mb-0">Lucía salva su biblioteca</p>
            <small class="text-secondary">12.450 firmas</small>
          </a>
        </div>

        <div class="col-6 col-md">
          <a class="text-decoration-none" href="{{ route('peticiones.index') }}">
            <div class="circle position-relative">
              <img class="img-fluid rounded-circle" src="https://picsum.photos/seed/p3/400" alt="">
              <span class="state">Victory!</span>
            </div>
            <p class="small fw-bold mt-2 mb-0">Pedro cuida a su madre</p>
            <small class="text-secondary">8.316 firmas</small>
          </a>
        </div>

        <div class="col-6 col-md">
          <a class="text-decoration-none" href="{{ route('peticiones.index') }}">
            <div class="circle position-relative">
              <img class="img-fluid rounded-circle" src="https://picsum.photos/seed/p4/400" alt="">
              <span class="state">Trending!</span>
            </div>
            <p class="small fw-bold mt-2 mb-0">Javier pide un puente</p>
            <small class="text-secondary">5.101 firmas</small>
          </a>
        </div>

        <div class="col-6 col-md">
          <a class="text-decoration-none" href="{{ route('peticiones.index') }}">
            <div class="circle position-relative">
              <img class="img-fluid rounded-circle" src="https://picsum.photos/seed/p5/400" alt="">
              <span class="state">Trending!</span>
            </div>
            <p class="small fw-bold mt-2 mb-0">Ana defiende su barrio</p>
            <small class="text-secondary">3.935 firmas</small>
          </a>
        </div>

    </div>
  </section>

  <!-- Cómo funciona -->
  <section class="container py-5">
    <h2 class="h2 text-center mb-5">Usar la plataforma de peticiones n.º 1 es fácil</h2>
    <div class="steps row g-4 text-center">
      <div class="col-md-4">
        <div class="step-number rounded-circle mx-auto mb-3">1</div>
        <h3 class="h5">Crea una petición en dos minutos</h3>
        <p class="small text-secondary">Más de 2.000 nuevas cada día</p>
      </div>
      <div class="col-md-4">
        <div class="step-number rounded-circle mx-auto mb-3">2</div>
        <h3 class="h5">Consigue apoyo gracias a nuestra gran comunidad</h3>
        <p class="small text-secondary">Más de 500.000 firmas diarias</p>
      </div>
      <div class="col-md-4">
        <div class="step-number rounded-circle mx-auto mb-3">3</div>
        <h3 class="h5">Llega hasta los responsables gracias a nuestra red</h3>
        <p class="small text-secondary">Más de 1.000 notificados a diario</p>
      </div>
    </div>
  </section>

  <!-- Guías -->
  <section class="container py-4">
    <h2 class="h4 mb-3">Lee nuestros consejos y guías sobre cómo iniciar una petición</h2>
    <div class="d-flex flex-wrap gap-2">
      <a class="btn btn-outline-light" href="#">Crea tu petición</a>
      <a class="btn btn-outline-light" href="#">Reúne firmas</a>
      <a class="btn btn-outline-light" href="#">Contacta a los medios</a>
      <a class="btn btn-outline-light" href="#">Involucra al destinatario</a>
    </div>
  </section>

  <!-- Causas -->
  <section class="container py-5">
    <div class="d-flex justify-content-between mb-3">
      <div>
        <h2 class="h3 mb-1">Apoya causas que te importan</h2>
        <p class="text-secondary mb-0">Encuentra peticiones que afectan a tu comunidad.</p>
      </div>
      <a class="link-light d-none d-md-block" href="{{ route('peticiones.index') }}">Ver todos los temas</a>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
      <a class="btn btn-outline-light btn-sm" href="{{ route('peticiones.index') }}">Prevención del delito</a>
      <a class="btn btn-outline-light btn-sm" href="{{ route('peticiones.index') }}">Libertad de expresión</a>
      <a class="btn btn-outline-light btn-sm" href="{{ route('peticiones.index') }}">Igualdad de género</a>
      <a class="btn btn-outline-light btn-sm" href="{{ route('peticiones.index') }}">Seguridad pública</a>
      <a class="btn btn-outline-light btn-sm" href="{{ route('peticiones.index') }}">Inmigración</a>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
          <a class="card bg-card h-100" href="{{ route('peticiones.index') }}">
            <img class="card-img-top" src="https://assets.change.org/photos/6/zy/tu/XvzyTUYFsYcnqzV-800x450-noPad.jpg?1758742974" alt="">
            <div class="card-body">
              <h3 class="h6">Soy víctima de violencia machista. Pido mejorar urgentemente las pulseras de protección</h3>
              <small class="text-secondary"><i class="bi bi-people-fill"></i> 33.203 firmas</small>
            </div>
          </a>
        </div>

        <div class="col-md-3">
          <a class="card bg-card h-100" href="{{ route('peticiones.index') }}">
            <img class="card-img-top" src="https://picsum.photos/seed/c2/640/360" alt="">
            <div class="card-body">
              <h3 class="h6">Salvemos la sanidad pública de nuestro barrio</h3>
              <small class="text-secondary"><i class="bi bi-people-fill"></i> 45.210 firmas</small>
            </div>
          </a>
        </div>

        <div class="col-md-3">
          <a class="card bg-card h-100" href="{{ route('peticiones.index') }}">
            <img class="card-img-top" src="https://picsum.photos/seed/c3/640/360" alt="">
            <div class="card-body">
              <h3 class="h6">Más transporte público en zonas rurales</h3>
              <small class="text-secondary"><i class="bi bi-people-fill"></i> 21.870 firmas</small>
            </div>
          </a>
        </div>

        <div class="col-md-3">
          <a class="card bg-card h-100" href="{{ route('peticiones.index') }}">
            <img class="card-img-top" src="https://picsum.photos/seed/c4/640/360" alt="">
            <div class="card-body">
              <h3 class="h6">Protección para los gatos callejeros</h3>
              <small class="text-secondary"><i class="bi bi-people-fill"></i> 7.100 firmas</small>
            </div>
          </a>
        </div>

    </div>
  </section>
@endsection
