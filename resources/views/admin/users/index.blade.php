@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
  <a class="btn btn-yellow mb-3" href="{{ route('adminusers.create') }}"><i class="bi bi-plus-lg me-1"></i>Nuevo</a>

  <div class="table-responsive bg-card rounded-4 p-2">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>Id</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Creadas</th><th>Firmadas</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
          <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role_id == 2 ? 'Admin' : 'Usuario' }}</td>
            <td>{{ $user->peticiones_count }}</td>
            <td>{{ $user->firmas_count }}</td>
            <td>@include('admin.partials.acciones', ['ruta' => 'adminusers', 'id' => $user->id])</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-center mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
