{{-- <!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html> --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Centro de Control · GIJAC WEB</title>
    <meta name="description"
        content="Acceso seguro al panel administrativo de GIJAC WEB. Administra tus aplicaciones, automatizaciones, clientes y servicios desde un solo lugar." />
    <meta name="robots" content="noindex,nofollow" />
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- AOS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @vite(['resources/js/app.js', 'resources/css/login.css'])

    @section('imports')
    @show
</head>

<body class="gw-login-body">

    <!-- Fondo: red neuronal 3D -->
    <canvas id="loginNeural" class="gw-bg-canvas" aria-hidden="true"></canvas>
    <!-- Partículas adicionales -->
    <canvas id="loginParticles" class="gw-bg-particles" aria-hidden="true"></canvas>
    <!-- Luces ambientales -->
    <div class="gw-ambient gw-ambient-1" aria-hidden="true"></div>
    <div class="gw-ambient gw-ambient-2" aria-hidden="true"></div>
    <div class="gw-grid-overlay" aria-hidden="true"></div>

    <main class="gw-login-shell">
        <div class="container-fluid h-100">
            <div class="row g-0 h-100 align-items-center justify-content-center">

                <!-- LADO IZQUIERDO -->
                <aside class="col-lg-6 d-none d-lg-flex gw-side">
                    <div class="gw-side-inner" data-aos="fade-right">
                        <a href="{{ url('/') }}" class="gw-brand">
                            <span class="gw-brand-mark">
                                <img src="{{ asset('build/img/logo_mini.png') }}" width="100%" alt="GIJAC WEB">
                            </span>
                            <span class="gw-brand-text">
                                <strong>GIJAC</strong>
                                <span>WEB</span>
                            </span>
                        </a>

                        <h1 class="gw-side-title">
                            Bienvenido al<br>
                            <span class="gw-grad">Centro de Control</span>
                        </h1>
                        <p class="gw-side-sub">
                            Administra tus aplicaciones, automatizaciones, clientes y servicios desde un solo lugar.
                        </p>

                        <!-- Visual: anillos holográficos -->
                        <div class="gw-holo" aria-hidden="true">
                            <div class="gw-holo-ring r1"></div>
                            <div class="gw-holo-ring r2"></div>
                            <div class="gw-holo-ring r3"></div>
                            <div class="gw-holo-core">
                                <i class="bi bi-cpu"></i>
                            </div>
                            <span class="gw-holo-node n1" data-label="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </span>
                            <span class="gw-holo-node n2" data-label="IA">
                                <i class="bi bi-stars"></i>
                            </span>
                            <span class="gw-holo-node n3" data-label="n8n">
                                <i class="bi bi-diagram-3"></i>
                            </span>
                            <span class="gw-holo-node n4" data-label="API">
                                <i class="bi bi-hdd-network"></i>
                            </span>
                            <span class="gw-holo-node n5" data-label="CRM">
                                <i class="bi bi-people"></i>
                            </span>
                            <span class="gw-holo-node n6" data-label="ERP">
                                <i class="bi bi-bar-chart"></i>
                            </span>
                        </div>

                        <!-- Estadísticas -->
                        <div class="gw-stats">
                            <div class="gw-stat">
                                <span class="gw-stat-num" data-count="1284">0</span>
                                <span class="gw-stat-lbl">Automatizaciones activas</span>
                            </div>
                            <div class="gw-stat">
                                <span class="gw-stat-num" data-count="3742">0</span>
                                <span class="gw-stat-lbl">Usuarios conectados</span>
                            </div>
                            <div class="gw-stat">
                                <span class="gw-stat-num" data-count="98217">0</span>
                                <span class="gw-stat-lbl">Mensajes procesados</span>
                            </div>
                            <div class="gw-stat">
                                <span class="gw-stat-num" data-count="412">0</span>
                                <span class="gw-stat-lbl">APIs sincronizadas</span>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- LADO DERECHO -->
                <section class="col-lg-5 col-xl-4 col-md-8 col-sm-10 col-11 gw-right" style="position: relative; top: -6rem;">
                    @yield('content')

                    <p class="gw-copy">
                        © <span id="year"></span> GIJAC WEB · Centro de Operaciones Digital
                    </p>
                </section>
            </div>
        </div>
    </main>

    <!-- Toast -->
    <div id="gwToast" class="gw-toast" role="alert" aria-live="polite"></div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <!-- Google Identity Services -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</body>

</html>
