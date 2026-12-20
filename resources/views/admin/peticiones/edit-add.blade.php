@extends('layouts.admin')

@section('title', $petition ? 'Editar petición' : 'Nuevo: petición')

@section('content')
  <form class="bg-nav rounded-4 p-4 narrow" method="POST" action="{{ $petition ? route('adminpeticiones.update', $petition->id) : route('adminpeticiones.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($petition)
      @method('PUT')
    @endif
    <div class="mb-3">
      <label class="form-label" for="titulo">Título</label>
      <input id="titulo" type="text" name="titulo" class="form-control" value="{{ old('titulo', $petition?->titulo) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label" for="descripcion">Descripción</label>
      <textarea id="descripcion" name="descripcion" class="form-control" rows="6" required>{{ old('descripcion', $petition?->descripcion) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label" for="destinatario">Destinatario</label>
      <input id="destinatario" type="text" name="destinatario" class="form-control" value="{{ old('destinatario', $petition?->destinatario) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label" for="category_id">Categoría</label>
      <select id="category_id" name="category_id" class="form-select" required>
        <option value="">Elige una</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}" @selected(old('category_id', $petition?->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label" for="estado">Estado</label>
      <select id="estado" name="estado" class="form-select">
        @foreach (['pendiente', 'aceptada'] as $estado)
          <option value="{{ $estado }}" @selected(old('estado', $petition?->estado) == $estado)>{{ ucfirst($estado) }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label" for="file">Imagen</label>
      @if ($petition?->imagen)
        <img class="img-thumbnail d-block mb-2 admin-img" src="{{ $petition->imagen }}" alt="{{ $petition->titulo }}">
      @endif
      <input id="file" type="file" name="file" accept="image/*" class="form-control" @required(!$petition)>
    </div>
    <button class="btn btn-yellow px-4">Guardar</button>
    <a class="btn btn-outline-light px-4" href="{{ route('adminpeticiones.index') }}">Volver</a>
  </form>
@endsection
