@extends('layouts.admin')

@section('title', $category->name)

@section('content')
  <div class="bg-card rounded-4 p-4 mb-3">
    <h2 class="h5">Peticiones</h2>
    @forelse ($category->petitions as $petition)
      <div>{{ $petition->titulo }}</div>
    @empty
      <p class="text-secondary mb-0">Sin peticiones</p>
    @endforelse
  </div>
  <a class="btn btn-outline-light" href="{{ route('admincategorias.index') }}">Volver</a>
@endsection
