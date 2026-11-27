@extends('layouts.public')
@section('title', 'change.org | El cambio comienza aquí')
@section('content')

    <!-- ===== HERO ===== -->
    <section class="hero text-center">
        <div class="container">
            <h1 class="hero-title">El cambio<br class="d-none d-md-inline"> comienza aquí<span class="dot-red">.</span></h1>
            <p class="hero-sub">Te ayudaremos a lograr el cambio que quieres ver</p>

            <a href="{{ route('peticiones.create') }}" class="btn btn-yellow btn-lg px-4">Inicia una petición</a>
            <div class="mt-3">
                <a href="{{ route('peticiones.index') }}" class="draft-link">Descubre peticiones de la comunidad <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ===== PASOS ===== -->
    <section class="steps py-5">
        <div class="container text-center">
            <h2 class="section-title mb-5">Usar la plataforma de peticiones n.º 1 es fácil</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4 g-md-5 position-relative steps-row">
                <div class="col">
                    <div class="step-num mx-auto">1</div>
                    <h3 class="h6 fw-bold mt-3 mb-1">Crea una petición en dos minutos</h3>
                    <p class="small text-muted-cg mb-0">Más de 2.000 nuevas cada día</p>
                </div>
                <div class="col">
                    <div class="step-num mx-auto">2</div>
                    <h3 class="h6 fw-bold mt-3 mb-1">Consigue apoyo gracias a nuestra gran comunidad</h3>
                    <p class="small text-muted-cg mb-0">Más de 500.000 firmas diarias</p>
                </div>
                <div class="col">
                    <div class="step-num mx-auto">3</div>
                    <h3 class="h6 fw-bold mt-3 mb-1">Llega hasta los responsables gracias a nuestra red</h3>
                    <p class="small text-muted-cg mb-0">Más de 1.000 notificados a diario</p>
                </div>
            </div>

            <div class="mt-5">
                <button class="btn btn-tips w-100 text-start d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#consejos" aria-expanded="false" aria-controls="consejos">
                    <span>Lee nuestros consejos y guías sobre cómo crear una petición</span>
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="collapse" id="consejos">
                    <ul class="list-unstyled small text-start mt-3 mb-0">
                        <li class="mb-2"><a href="#">Crear tu petición</a></li>
                        <li class="mb-2"><a href="#">Reunir firmas</a></li>
                        <li class="mb-2"><a href="#">Contactar a los medios</a></li>
                        <li><a href="#">Involucrar al destinatario de la petición</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CAUSAS ===== -->
    <section class="causes py-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
                <div>
                    <h2 class="section-title mb-1">Apoya causas que te importan</h2>
                    <p class="text-muted-cg mb-0">Encuentra peticiones que afecten a tu comunidad.</p>
                </div>
                <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark btn-pill px-4 align-self-start d-none d-md-inline-block">Ver todas las peticiones</a>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('peticiones.index') }}" class="chip">Sanidad <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="chip">Animales <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="chip">Medio Ambiente <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="chip">Educación <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="chip">Justicia Económica <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="d-md-none mt-4">
                <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark btn-pill w-100 py-2">Ver todas las peticiones</a>
            </div>
        </div>
    </section>
@endsection
