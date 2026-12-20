@extends('layouts.public')

@section('title', 'Página no encontrada · Change.org')

@section('content')
  <main class="container text-center py-5">
    <h1 class="display-1 fw-bold">404</h1>
    <p class="fs-4">La página que buscas no existe</p>
    <a class="btn btn-yellow px-4" href="{{ route('home') }}">Volver al inicio</a>
  </main>
@endsection
