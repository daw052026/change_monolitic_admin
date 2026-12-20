@extends('layouts.admin')

@section('title', 'Categorías')

@section('content')
  <a class="btn btn-yellow mb-3" href="{{ route('admincategorias.create') }}"><i class="bi bi-plus-lg me-1"></i>Nuevo</a>

  <div class="table-responsive bg-card rounded-4 p-2">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>Id</th><th>Nombre</th><th>Peticiones</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        @foreach ($categories as $category)
          <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->petitions_count }}</td>
            <td>@include('admin.partials.acciones', ['ruta' => 'admincategorias', 'id' => $category->id])</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-center mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection
