@extends('layouts.public')
@section('title', 'Crear una petición | change.org')
@section('body-class', 'crear-page')
@section('content')

    @if (session('error'))
        <div class="alert alert-danger m-3">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger m-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="form-crear" method="post" action="{{ route('peticiones.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Título -->
        <section class="crear-hero">
            <div class="crear-hero-inner">
                <span class="accent-bar" aria-hidden="true"></span>
                <label for="titulo" class="hero-label">Título</label>
                <input type="text" name="titulo" id="titulo"
                       class="form-control title-input @error('titulo') is-invalid @enderror"
                       value="{{ old('titulo') }}" placeholder="Tu título único">
                @error('titulo')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </section>

        <div class="crear-body">

            <!-- La causa -->
            <section class="form-section-cg">
                <h2 class="crear-h2">La causa</h2>
                <label for="descripcion" class="visually-hidden">Descripción</label>
                <div class="editor-box">
                    <textarea name="descripcion" id="descripcion"
                              class="form-control editor-area @error('descripcion') is-invalid @enderror"
                              placeholder="Qué está pasando, por qué importa y qué solución propones">{{ old('descripcion') }}</textarea>
                </div>
                @error('descripcion')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </section>

            <!-- Destinatario, categoría y estado -->
            <section class="form-section-cg">
                <h2 class="crear-h2">Destinatario y categoría</h2>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="destinatario" class="form-label fw-semibold">Destinatario *</label>
                        <input type="text" name="destinatario" id="destinatario"
                               class="form-control @error('destinatario') is-invalid @enderror"
                               value="{{ old('destinatario') }}" placeholder="Por ejemplo: Ayuntamiento de Logroño" required>
                        @error('destinatario')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="categoria_id" class="form-label fw-semibold">Categoría *</label>
                        <select name="categoria_id" id="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                        @error('categoria_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="estado" class="form-label fw-semibold">Estado</label>
                        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror">
                            <option value="pendiente" @selected(old('estado', 'pendiente') == 'pendiente')>Pendiente</option>
                            <option value="aceptada" @selected(old('estado') == 'aceptada')>Aceptada</option>
                        </select>
                        @error('estado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </section>
        </div>
    </form>

    <!-- Barra inferior -->
    <div class="crear-bar">
        <div class="crear-bar-inner">
            <a href="{{ route('peticiones.mine') }}" class="btn btn-outline-dark btn-bar">Volver</a>
            <button type="submit" form="form-crear" class="btn btn-yellow btn-bar">Continuar</button>
        </div>
    </div>
@endsection
