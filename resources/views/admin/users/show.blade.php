@extends('layouts.admin')

@section('title', $user->name)

@section('content')
  <div class="bg-card rounded-4 p-4 mb-3">
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Rol:</strong> {{ $user->role_id == 2 ? 'Admin' : 'Usuario' }}</p>
    <p><strong>Peticiones creadas:</strong> {{ $user->peticiones->pluck('titulo')->join(', ') ?: 'Ninguna' }}</p>
    <p class="mb-0"><strong>Peticiones firmadas:</strong> {{ $user->firmas->pluck('titulo')->join(', ') ?: 'Ninguna' }}</p>
  </div>
  <a class="btn btn-outline-light" href="{{ route('adminusers.index') }}">Volver</a>
@endsection
