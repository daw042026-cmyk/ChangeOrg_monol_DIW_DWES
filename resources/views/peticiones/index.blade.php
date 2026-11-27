@extends('layouts.public')
@section('title', 'Peticiones | change.org')
@section('body-class', 'landing peticiones-page')
@section('content')
    <div class="container-xl px-3 px-lg-5 py-4 py-lg-5">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <section class="text-center mb-5">
            <h1 class="explore-title">Descubre tu próxima causa</h1>
            <p class="explore-sub">Explora las peticiones de la comunidad y encuentra las que te interesan</p>
        </section>

        <div class="explore-wrap mx-auto">
            <h2 class="explore-h2">Peticiones</h2>

            @forelse ($peticiones as $petition)
                <article class="card petition-card mb-4">
                    <div class="card-body p-4">
                        <h3 class="card-title h5 mb-2">{{ $petition->titulo }}</h3>
                        <p class="card-text">{{ $petition->descripcion }}</p>
                        <p class="small mb-2">
                            <strong>{{ $petition->firmantes }} personas han firmado</strong>
                            <span class="text-muted-cg">de un objetivo de 300.000 firmas</span>
                        </p>
                        <div class="progress progress-cg mb-3">
                            <div class="progress-bar" style="width: {{ min(100, $petition->firmantes * 100 / 300000) }}%"></div>
                        </div>
                        <a href="{{ route('peticiones.show', $petition->id) }}" class="btn btn-cg">Entrar</a>
                    </div>
                </article>
            @empty
                <p class="text-muted-cg">Todavía no hay peticiones.</p>
            @endforelse
        </div>
    </div>
@endsection
