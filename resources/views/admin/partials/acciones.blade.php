<div class="d-flex gap-2">
  <a class="btn btn-sm btn-outline-light" href="{{ route($ruta . '.show', $id) }}" title="Ver"><i class="bi bi-eye"></i></a>
  <a class="btn btn-sm btn-yellow" href="{{ route($ruta . '.edit', $id) }}" title="Editar"><i class="bi bi-pencil-square"></i></a>
  <form method="POST" action="{{ route($ruta . '.delete', $id) }}" onsubmit="return confirm('¿Seguro que quieres borrar?')">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-outline-danger" title="Borrar"><i class="bi bi-trash"></i></button>
  </form>
  @isset($estado)
    <form method="POST" action="{{ route('adminpeticiones.estado', $id) }}">
      @csrf
      @method('PUT')
      <button class="btn btn-sm btn-outline-success" title="Cambiar estado"><i class="bi bi-check-lg"></i></button>
    </form>
  @endisset
</div>
