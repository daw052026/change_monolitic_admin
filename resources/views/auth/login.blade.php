@extends('layouts.public')

@section('title', 'Iniciar sesión · Change.org')

@section('content')
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-5">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h2 class="fw-bold mb-4 text-center">Iniciar sesión</h2>

            @if (session('status'))
              <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
              @csrf

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="form-check mb-4">
                <input type="checkbox" id="remember_me" name="remember" class="form-check-input">
                <label for="remember_me" class="form-check-label">Recuérdame</label>
              </div>

              <button type="submit" class="btn btn-danger w-100">Entrar</button>
            </form>

            <p class="text-center mt-3 mb-0">
              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">¿Has olvidado tu contraseña?</a><br>
              @endif
              ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
