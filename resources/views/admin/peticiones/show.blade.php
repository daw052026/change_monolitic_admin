@extends('layouts.admin')

@section('title', $petition->titulo)

@section('content')
  <div class="bg-card rounded-4 p-4 mb-3">
    @if ($petition->imagen)
      <img class="img-fluid rounded mb-3 admin-img" src="{{ $petition->imagen }}" alt="{{ $petition->titulo }}">
    @endif
    <p>{!! nl2br(e($petition->descripcion)) !!}</p>
    <p><strong>Destinatario:</strong> {{ $petition->destinatario }}</p>
    <p><strong>Categoría:</strong> {{ $petition->category->name }}</p>
    <p><strong>Creador:</strong> {{ $petition->user->name }}</p>
    <p><strong>Firmantes:</strong> {{ $petition->firmantes }}</p>
    <p class="mb-0"><strong>Estado:</strong> {{ $petition->estado }}</p>
  </div>
  <a class="btn btn-outline-light" href="{{ route('adminpeticiones.index') }}">Volver</a>
@endsection
