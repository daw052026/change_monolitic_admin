<main class="container py-3 py-md-4">
  <form id="crear" class="bg-nav rounded-4 overflow-hidden" method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($petition)
      @method('PUT')
    @endif

    <section class="bg-black px-4 pt-5 pb-4">
      <div class="narrow">
        <span class="red-bar"></span>
        <label class="form-label small" for="titulo">Título</label>
        <textarea id="titulo" name="titulo" class="form-control title-input @error('titulo') is-invalid @enderror" placeholder="Tu título único" required>{{ old('titulo', $petition?->titulo) }}</textarea>
        @error('titulo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
      </div>
    </section>

    <div class="px-4 pb-4">
      <div class="narrow">

        <section class="py-3">
          @if ($petition && $petition->imagen)
            <img class="img-thumbnail mb-3" style="max-width: 220px" src="{{ $petition->imagen }}" alt="{{ $petition->titulo }}">
          @endif
          <label class="form-label" for="file">Imagen</label>
          <input id="file" type="file" name="file" accept="image/*" class="form-control @error('file') is-invalid @enderror" @if (!$petition) required @endif>
          @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </section>

        <section class="mb-4">
          <label class="form-label" for="destinatario">¿A quién va dirigida?</label>
          <input id="destinatario" name="destinatario" class="form-control @error('destinatario') is-invalid @enderror" value="{{ old('destinatario', $petition?->destinatario) }}" required>
          @error('destinatario') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </section>

        <section class="mb-4">
          <label class="form-label" for="categoria_id">Categoría</label>
          <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror" required>
            <option value="">Elige una</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}" @selected(old('categoria_id', $petition?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
          </select>
          @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </section>

        <section>
          <h2 class="h3 mb-3">La causa</h2>
          <textarea name="descripcion" class="form-control editor @error('descripcion') is-invalid @enderror" rows="15" aria-label="La causa" required>{{ old('descripcion', $petition?->descripcion) }}</textarea>
          @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </section>

      </div>
    </div>
  </form>
</main>

<div class="fixed-bottom bg-nav border-top py-3">
  <div class="container d-flex justify-content-end gap-2">
    <a href="{{ $back }}" class="btn btn-outline-light px-4">Volver</a>
    <button form="crear" class="btn btn-yellow px-4">{{ $submit }}</button>
  </div>
</div>
