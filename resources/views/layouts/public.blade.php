<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'change.org | El cambio comienza aquí')</title>

    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="@yield('body-class', 'landing')">

  <!-- ===== MENÚ ===== -->
  <header class="site-header">
    <nav class="navbar navbar-expand-lg bg-white py-2 border-bottom sticky-top">
      <div class="container-fluid px-3 px-lg-5">
        <a class="navbar-brand brand-cg" href="{{ route('home') }}">change<span>.org</span></a>
        <a class="btn btn-outline-dark btn-pill px-3 ms-auto me-2 d-lg-none" href="{{ route('peticiones.create') }}">Inicia una petición</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
          <ul class="navbar-nav me-auto ms-lg-4 gap-lg-3 align-items-lg-center">
            <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('peticiones.index') }}">Peticiones</a></li>
            @auth
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('peticiones.mine') }}">Mis peticiones</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('peticiones.peticionesfirmadas') }}">Peticiones firmadas</a></li>
            @endauth
          </ul>

          <!-- Parte derecha: usuario o login/registro -->
          <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 gap-lg-3 py-2 py-lg-0">
            <a class="btn btn-outline-dark btn-pill px-3 d-none d-lg-inline-block" href="{{ route('peticiones.create') }}">Inicia una petición</a>
            @auth
                <span class="fw-semibold px-2">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ url('/logout') }}" class="px-2 mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-pill px-3">Logout</button>
                </form>
            @else
                <a class="nav-link fw-semibold px-2" href="{{ url('/register') }}">Register</a>
                <a class="nav-link fw-semibold px-2" href="{{ url('/login') }}">Login</a>
            @endauth
          </div>
        </div>
      </div>
    </nav>
  </header>

  <!-- ===== CONTENIDO DE CADA PÁGINA ===== -->
  <main>
    @yield('content')
  </main>

  <!-- ===== PIE DE PÁGINA ===== -->
  <footer class="footer-cg pt-5 pb-4">
    <div class="container">
      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
        <div class="col">
          <h2 class="footer-head">Participa</h2>
          <ul class="list-unstyled footer-list mb-0">
            <li><a href="{{ route('peticiones.create') }}">Inicia una petición</a></li>
            <li><a href="{{ route('peticiones.index') }}">Busca por tema</a></li>
            <li><a href="{{ route('peticiones.index') }}">Busca peticiones</a></li>
          </ul>
        </div>
        <div class="col">
          <h2 class="footer-head">Aprende</h2>
          <ul class="list-unstyled footer-list mb-0">
            <li><a href="#">Guías para peticiones</a></li>
            <li><a href="#">Crea tu petición</a></li>
            <li><a href="#">Reúne firmas</a></li>
            <li><a href="#">Contacta a los medios</a></li>
            <li><a href="#">Involucra al destinatario de la petición</a></li>
          </ul>
        </div>
        <div class="col">
          <h2 class="footer-head">Sobre nosotros</h2>
          <ul class="list-unstyled footer-list mb-0">
            <li><a href="#">Sobre Change.org</a></li>
            <li><a href="#">Visión</a></li>
            <li><a href="#">Equipo</a></li>
            <li><a href="#">Empleo</a></li>
            <li><a href="#">Prensa</a></li>
          </ul>
        </div>
        <div class="col">
          <h2 class="footer-head">Ayuda y aspectos legales</h2>
          <ul class="list-unstyled footer-list mb-0">
            <li><a href="#">Centro de ayuda</a></li>
            <li><a href="#">Normas de la comunidad</a></li>
            <li><a href="#">Política de privacidad</a></li>
            <li><a href="#">Términos de uso</a></li>
            <li><a href="#">Política de cookies</a></li>
          </ul>
        </div>
        <div class="col">
          <h2 class="footer-head">Síguenos</h2>
          <ul class="list-unstyled footer-list mb-0">
            <li><a href="#">Instagram</a></li>
            <li><a href="#">X</a></li>
            <li><a href="#">Facebook</a></li>
            <li><a href="#">TikTok</a></li>
          </ul>
        </div>
      </div>

      <hr class="my-4">

      <div class="small">
        <p class="fw-bold mb-1">© {{ date('Y') }} Change.org, PBC</p>
      </div>
    </div>
  </footer>

  <script src="{{ asset('assets/vendor/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
