@extends('layouts.admin')

@section('title', $user ? 'Editar usuario' : 'Nuevo: usuario')

@section('content')
  <form class="bg-nav rounded-4 p-4 narrow" method="POST" action="{{ $user ? route('adminusers.update', $user->id) : route('adminusers.store') }}">
    @csrf
    @if ($user)
      @method('PUT')
    @endif
    <div class="mb-3">
      <label class="form-label" for="name">Nombre</label>
      <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $user?->name) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label" for="email">Email</label>
      <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $user?->email) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password">Contraseña</label>
      <input id="password" type="password" name="password" class="form-control" @required(!$user)>
    </div>
    <div class="mb-3">
      <label class="form-label" for="role_id">Rol</label>
      <select id="role_id" name="role_id" class="form-select">
        <option value="1" @selected(old('role_id', $user?->role_id) == 1)>Usuario</option>
        <option value="2" @selected(old('role_id', $user?->role_id) == 2)>Admin</option>
      </select>
    </div>
    <button class="btn btn-yellow px-4">Guardar</button>
    <a class="btn btn-outline-light px-4" href="{{ route('adminusers.index') }}">Volver</a>
  </form>
@endsection
