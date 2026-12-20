@extends('layouts.public')

@section('title', 'Recuperar contraseña · Change.org')

@section('content')
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-5">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h2 class="fw-bold mb-3 text-center">Recuperar contraseña</h2>
            <p class="text-secondary">Escribe tu email y te enviaremos un enlace para elegir una contraseña nueva.</p>

            @if (session('status'))
              <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
              @csrf

              <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <button type="submit" class="btn btn-danger w-100">Enviar enlace</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
