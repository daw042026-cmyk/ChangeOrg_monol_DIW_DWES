@extends('layouts.public')
@section('title', 'Mis peticiones | change.org')
@section('body-class', 'landing peticiones-page')
@section('content')
    <div class="container-xl px-3 px-lg-5 py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="explore-wrap mx-auto">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <h1 class="pet-h2 mb-0">Mis peticiones</h1>
                <a href="{{ route('peticiones.create') }}" class="btn btn-yellow">Nueva petición</a>
            </div>

            @forelse ($peticiones as $peticion)
                <article class="card petition-card mb-4">
                    <div class="card-body p-4">
                        <h2 class="card-title h5 mb-2">
                            <a href="{{ route('peticiones.show', $peticion->id) }}" class="text-decoration-none">{{ $peticion->titulo }}</a>
                        </h2>
                        <p class="card-text">{{ $peticion->descripcion }}</p>
                        <p class="small text-muted-cg mb-1">Para: {{ $peticion->destinatario }}</p>
                        <p class="small text-muted-cg mb-3">Firmas: {{ $peticion->firmantes }}</p>

                        <div class="d-flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('peticiones.firmar', $peticion->id) }}" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-cg">Firmar</button>
                            </form>

                            <button type="button" class="btn btn-outline-dark btn-pill px-3" data-bs-toggle="modal"
                                    data-bs-target="#editar-{{ $peticion->id }}">
                                Editar
                            </button>

                            <form method="POST" action="{{ route('peticiones.delete', $peticion->id) }}" class="m-0"
                                  onsubmit="return confirm('¿Seguro que quieres borrar esta petición?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-pill px-3">Borrar</button>
                            </form>
                        </div>
                    </div>
                </article>

                <!-- Modal de edición -->
                <div class="modal fade" id="editar-{{ $peticion->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form method="POST" action="{{ route('peticiones.update', $peticion->id) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="categoria_id" value="{{ $peticion->categoria_id }}">

                                <div class="modal-header border-0 pb-0">
                                    <h2 class="modal-title h5 fw-bold">Editar petición</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="titulo-{{ $peticion->id }}" class="form-label fw-semibold">Título</label>
                                        <input type="text" name="titulo" id="titulo-{{ $peticion->id }}" class="form-control"
                                               value="{{ $peticion->titulo }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="descripcion-{{ $peticion->id }}" class="form-label fw-semibold">Descripción</label>
                                        <textarea name="descripcion" id="descripcion-{{ $peticion->id }}" class="form-control"
                                                  rows="5" required>{{ $peticion->descripcion }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="destinatario-{{ $peticion->id }}" class="form-label fw-semibold">Destinatario</label>
                                        <input type="text" name="destinatario" id="destinatario-{{ $peticion->id }}" class="form-control"
                                               value="{{ $peticion->destinatario }}" required>
                                    </div>
                                </div>

                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-outline-dark btn-pill px-3" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-cg">Guardar cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 bg-white rounded-3 border">
                    <p class="mb-3">Todavía no has creado ninguna petición.</p>
                    <a href="{{ route('peticiones.create') }}" class="btn btn-cg">Crea la primera</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
