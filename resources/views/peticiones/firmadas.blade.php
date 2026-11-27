@extends('layouts.public')
@section('title', 'Peticiones firmadas | change.org')
@section('body-class', 'landing peticiones-page')
@section('content')
    <div class="container-xl px-3 px-lg-5 py-4 py-lg-5">
        <div class="explore-wrap mx-auto">
            <h1 class="pet-h2 mb-4">Peticiones que he firmado</h1>

            @forelse ($peticiones as $peticion)
                <article class="card petition-card mb-4">
                    <div class="card-body p-4">
                        <h2 class="card-title h5 mb-2">
                            <a href="{{ route('peticiones.show', $peticion->id) }}" class="text-decoration-none">{{ $peticion->titulo }}</a>
                        </h2>
                        <p class="card-text">{{ $peticion->descripcion }}</p>
                        <p class="small text-muted-cg mb-1">Para: {{ $peticion->destinatario }}</p>
                        <p class="small text-muted-cg mb-0">Firmas: {{ $peticion->firmantes }}</p>
                    </div>
                </article>
            @empty
                <div class="text-center py-5 bg-white rounded-3 border">
                    <p class="mb-0">Todavía no has firmado ninguna petición.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
