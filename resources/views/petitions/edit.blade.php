@extends('layouts.public')

@section('title', 'Editar petición · Change.org')
@section('bodyclass', 'bg-create')

@section('content')
  @include('petitions._form', [
    'action' => route('peticiones.update', $petition->id),
    'petition' => $petition,
    'categories' => $categories,
    'back' => route('peticiones.show', $petition->id),
    'submit' => 'Guardar cambios',
  ])
@endsection
