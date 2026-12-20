@extends('layouts.admin')

@section('title', 'Peticiones')

@section('content')
  <a class="btn btn-yellow mb-3" href="{{ route('adminpeticiones.create') }}"><i class="bi bi-plus-lg me-1"></i>Nuevo</a>

  <div class="table-responsive bg-card rounded-4 p-2">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>Imagen</th><th>Id</th><th>Título</th><th>Descripción</th><th>Firmantes</th><th>Estado</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        @foreach ($petitions as $petition)
          <tr>
            <td>@if ($petition->imagen)<img class="admin-thumb rounded-circle" src="{{ $petition->imagen }}" alt="">@else<i class="bi bi-image fs-3"></i>@endif</td>
            <td>{{ $petition->id }}</td>
            <td>{{ $petition->titulo }}</td>
            <td>{{ Str::limit($petition->descripcion, 50) }}</td>
            <td>{{ $petition->firmantes }}</td>
            <td><span class="badge {{ $petition->estado == 'aceptada' ? 'text-bg-success' : 'text-bg-warning' }}">{{ $petition->estado }}</span></td>
            <td>@include('admin.partials.acciones', ['ruta' => 'adminpeticiones', 'id' => $petition->id, 'estado' => true])</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-center mt-3">{{ $petitions->links('pagination::bootstrap-5') }}</div>
@endsection
