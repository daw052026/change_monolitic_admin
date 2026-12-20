@extends('layouts.admin')

@section('title', $category ? 'Editar categoría' : 'Nuevo: categoría')

@section('content')
  <form class="bg-nav rounded-4 p-4 narrow" method="POST" action="{{ $category ? route('admincategorias.update', $category->id) : route('admincategorias.store') }}">
    @csrf
    @if ($category)
      @method('PUT')
    @endif
    <div class="mb-3">
      <label class="form-label" for="name">Nombre</label>
      <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $category?->name) }}" required>
    </div>
    <button class="btn btn-yellow px-4">Guardar</button>
    <a class="btn btn-outline-light px-4" href="{{ route('admincategorias.index') }}">Volver</a>
  </form>
@endsection
