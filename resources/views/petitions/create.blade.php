@extends('layouts.public')

@section('title', 'Inicia una petición · Change.org')
@section('bodyclass', 'bg-create')

@section('content')
  @include('petitions._form', [
    'action' => route('peticiones.store'),
    'petition' => null,
    'categories' => $categories,
    'back' => route('home'),
    'submit' => 'Publicar',
  ])
@endsection
