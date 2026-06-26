<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>
        {{isset($title) ? $title : 'Desarrollo de Software, IA y Automatización Empresarial | GIJAC WEB'}}
    </title>

    <meta name="description"
        content="{{ isset($descripcion) ? $descripcion :
        'Desarrollamos software a medida, páginas web, aplicaciones móviles, automatización con n8n, chatbots e inteligencia artificial para empresas. Solicita una asesoría.' }}">
    <meta name="theme-color" content="#050816">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="GIJAC WEB">
    <meta property="og:locale" content="es_CO">
    <meta property="og:title"
        content="Desarrollo de Software, IA y Automatización Empresarial | GIJAC WEB">

    <meta property="og:description"
        content="Software a medida, páginas web, automatización con n8n, WhatsApp Business e inteligencia artificial para empresas.">

    <meta property="og:image"
        content="{{ asset('build/img/logo_mini.png') }}">

    <meta property="og:url"
        content="{{ url()->current() }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title"
        content="Desarrollo de Software, IA y Automatización Empresarial">
    <meta name="twitter:description"
        content="Automatiza procesos, integra WhatsApp Business e implementa IA en tu empresa.">
    <meta name="twitter:image"
        content="{{ asset('build/img/logo_mini.png') }}">

    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <meta name="keywords"
        content="
            desarrollo de software,
            creacion de paginas web,
            automatizacion empresarial,
            n8n,
            whatsapp business,
            chatbot whatsapp,
            inteligencia artificial,
            aplicaciones moviles,
            software a medida,
            desarrollo web colombia,
            transformacion digital
        ">

    <link rel="shortcut icon" href="{{ asset('build/img/logo_mini.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    @vite(['resources/js/app.js', 'resources/css/style.css'])

    @section('imports')
    @show

    <!-- JSON-LD -->
    @verbatim
        <script type="application/ld+json">
            {
                "@context":"https://schema.org",
                "@type":"Organization",
                "@id":"https://gijac.com/#organization",
                "name":"GIJAC WEB",
                "url":"https://gijac.com",
                "logo":"https://gijac.com/build/img/logo_mini.png",
                "description":"Empresa especializada en desarrollo de software a medida, automatización empresarial, inteligencia artificial, chatbots, WhatsApp Business y n8n.",
                "foundingLocation":{
                    "@type":"Place",
                    "name":"Cali, Colombia"
                },
                "sameAs":[
                    "https://wa.me/573171789584"
                ]
            }
        </script>
    @endverbatim
</head>

<body>

    <!-- NAVBAR -->
    <nav class="gw-nav navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}#top">
                <img src="{{ asset('build/img/logo_mini.png') }}" alt="GIJAC WEB"> GIJAC WEB
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#gwNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="gwNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#story">Automatización</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#n8n">n8n</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}}#ai">IA Empresarial</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#wa">WhatsApp</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#sectores">Sectores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('servicios') }}">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('nosotros') }}">Nosotros</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="{{ url('/') }}#cta" class="btn-gw">Agendar demo
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- FOOTER -->
    <footer class="gw-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="brand">
                        <img src="{{ asset('build/img/logo_mini.png') }}" alt="GIJAC WEB"> GIJAC WEB
                    </div>
                    <p>Convertimos los datos de tu empresa en productividad real con IA, automatización y software a la
                        medida.</p>
                    <div class="socials">
                        <a href="#">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Servicios</h5>
                    <a href="{{ route('servicios') }}">Software</a>
                    <a href="{{ route('servicios') }}">Apps móviles</a>
                    <a href="{{ url('/') }}#ai">Inteligencia artificial</a>
                    <a href="{{ url('/') }}#n8n">Automatización n8n</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Soluciones</h5>
                    <a href="{{ url('/') }}#wa">WhatsApp Business</a>
                    <a href="{{ url('/') }}#sectores">Por sector</a>
                    <a href="{{ url('/') }}#problemas">Antes / Después</a>
                    <a href="{{ url('/') }}#story">Cómo funciona</a>
                </div>
                <div class="col-lg-4">
                    <h5>Habla con nosotros</h5>
                    <p>Cuéntanos qué quieres automatizar y te enviamos una propuesta a la medida.</p>
                </div>
            </div>
            <hr>
            <div class="legal">
                <div>
                    © <span id="year"></span> GIJAC WEB — Todos los derechos reservados.
                </div>
                <div>
                    <a href="#" class="d-inline">Privacidad</a> ·
                    <a href="#" class="d-inline">Términos</a>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/573171789584" class="wa-float" aria-label="WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
    @section('scripts')
    @show
</body>

</html>
