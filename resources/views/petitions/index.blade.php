@extends('layouts.public')

@section('title', ($heading ?? 'Descubrir peticiones') . ' · Change.org')
@section('bodyclass', 'bg-list')

@section('content')
  <header class="text-center py-5 px-3">
    <h1 class="display-4">{{ $heading ?? 'Descubrir peticiones' }}</h1>
    <p class="fs-5">Explora peticiones y encuentra las que te interesan</p>
  </header>

  <main class="container">

    <section class="mb-5">
      <h2 class="h4 mb-3">Explorar</h2>
      <div class="row g-3">
        <div class="col-md-4"><a class="explore card bg-card text-center py-4" href="{{ route('peticiones.index') }}"><i class="bi bi-flag"></i>Todas las peticiones</a></div>
        @auth
          <div class="col-md-4"><a class="explore card bg-card text-center py-4" href="{{ route('peticiones.mine') }}"><i class="bi bi-person"></i>Mis peticiones</a></div>
          <div class="col-md-4"><a class="explore card bg-card text-center py-4" href="{{ route('peticiones.peticionesfirmadas') }}"><i class="bi bi-pen"></i>Peticiones firmadas</a></div>
        @endauth
      </div>
    </section>

    <section>
      <h2 class="h4 mb-3">{{ $heading ?? 'Descubrir peticiones' }}</h2>

      @if ($petitions->isEmpty())
        <p class="text-secondary">No hay peticiones todavía.</p>
      @endif

      <div class="row g-3">
        @foreach ($petitions as $petition)
          <div class="col-md-4">
            <a class="card bg-card h-100" href="{{ route('peticiones.show', $petition->id) }}">
              <img class="card-img-top" src="{{ $petition->imagen ?? 'https://picsum.photos/seed/' . $petition->id . '/640/360' }}" alt="{{ $petition->titulo }}">
              <div class="card-body">
                <h3 class="h6">{{ $petition->titulo }}</h3>
                <small class="text-secondary"><i class="bi bi-people-fill"></i> {{ number_format($petition->firmantes ?? 0, 0, ',', '.') }} firmas</small>
              </div>
            </a>
          </div>
        @endforeach
      </div>

      <div class="d-flex justify-content-center mt-4">
        {{ $petitions->links('pagination::bootstrap-5') }}
      </div>
    </section>

  </main>
@endsection
