@extends('layouts.public')
@section('title', $peticion->titulo . ' | change.org')
@section('body-class', 'landing peticion-page')
@section('content')
    <div class="container-xl px-3 px-lg-5 pt-3 pt-lg-4 pb-5">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4 g-lg-5">

            <!-- Columna principal -->
            <div class="col-12 col-lg-8 order-2 order-lg-1 pet-left">

                <section class="pet-hero pet-hero-plain">
                    <span class="pet-accent"></span>
                    <h1 class="pet-title">{{ $peticion->titulo }}</h1>
                </section>

                <section class="pet-stats mt-3">
                    <div class="pet-progress-box">
                        <span class="badge-cat pet-tag">Progreso de la petición</span>
                        <p class="pet-progress-text mb-2"><i class="bi bi-graph-up me-2"></i>{{ $peticion->firmantes }} firmas de 300.000</p>
                        <div class="progress progress-cg">
                            <div class="progress-bar" style="width: {{ min(100, $peticion->firmantes * 100 / 300000) }}%"></div>
                        </div>
                    </div>
                </section>

                <section class="pet-body mt-5">
                    <h2 class="pet-h2">El problema</h2>
                    <p style="white-space: pre-line;">{{ $peticion->descripcion }}</p>
                </section>

                <section class="pet-meta mt-5 pt-4 small">
                    <p class="mb-2">Dirigida a <strong>{{ $peticion->destinatario }}</strong></p>
                    <p class="mb-0">La categoria a la que pertenece es: <strong>{{ $peticion->categoria->nombre }}</strong></p>
                </section>
            </div>

            <!-- Tarjeta de firma -->
            <aside class="col-12 col-lg-4 order-1 order-lg-2 sign-card-col">
                <div class="sign-card sticky-lg-top-cg">
                    <div class="text-center pt-4 pb-3 border-bottom mx-4">
                        <div class="sign-count">
                            <span>{{ $peticion->firmantes }}</span><i class="bi bi-patch-check-fill sign-verified"></i>
                        </div>
                        <div class="small text-muted-cg">firmas</div>
                    </div>

                    <div class="px-4 pb-4 pt-3">
                        <h2 class="sign-title">Apoya esta petición</h2>
                        <form id="firma-id" action="{{ route('peticiones.firmar', $peticion->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-cg w-100 py-2">Firma esta petición</button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
