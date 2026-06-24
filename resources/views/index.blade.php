<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>GIJAC WEB — IA, Automatización y Transformación Digital</title>
    <meta name="description"
        content="GIJAC WEB convierte los datos de tu empresa en productividad: IA, chatbots, WhatsApp Business, automatización con n8n, software a la medida y apps móviles.">
    <meta name="theme-color" content="#050816">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="GIJAC WEB — IA, Automatización y Transformación Digital">
    <meta property="og:description"
        content="Automatiza tu empresa con IA, chatbots, WhatsApp Business y n8n. Software, apps y procesos inteligentes.">
    <meta property="og:image" content="img/logo.jpg">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="GIJAC WEB — IA y Automatización Empresarial">
    <meta name="twitter:description" content="Convertimos los datos de tu empresa en productividad real.">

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

    @vite([
        'resources/js/app.js',
        'resources/css/style.css',
        'resources/js/neural.js',
        'resources/js/main.js'
    ])

    <!-- JSON-LD -->
    @verbatim
    <script type="application/ld+json">
        {
            "@context":"https://schema.org",
            "@type":"Organization",
            "name":"GIJAC WEB",
            "url":"https://gijac.com",
            "logo":"img/logo.jpg",
            "description":"Empresa de IA, automatización con n8n, WhatsApp Business, desarrollo de software y aplicaciones móviles.",
            "sameAs":["https://wa.me/573171789584"]
        }
    </script>
    @endverbatim
</head>

<body>

    <!-- NAVBAR -->
    <nav class="gw-nav navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#top">
                <img src="{{ asset('build/img/logo_mini.png') }}" alt="GIJAC WEB"> GIJAC WEB
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#gwNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="gwNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#story">Automatización</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#n8n">n8n</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#ai">IA Empresarial</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#wa">WhatsApp</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#sectores">Sectores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#servicios">Servicios</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="#cta" class="btn-gw">Agendar demo
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <header id="top" class="gw-hero">
        <canvas id="neural-canvas"></canvas>
        <div class="container">
            <div class="hero-center">
                <span class="hero-badge"><span class="dot"></span> IA · Automatización · WhatsApp · n8n ·
                    Software</span>
                <h1 class="hero-title">Tu empresa ya genera datos.<br><span class="gradient-text">Nosotros los
                        convertimos en productividad.</span></h1>
                <p class="hero-sub">Diseñamos cerebros digitales para tu negocio: inteligencia artificial, chatbots,
                    automatización con n8n, WhatsApp Business y software a la medida que trabajan por ti 24/7.</p>
                <div class="hero-cta">
                    <a href="#cta" class="btn-gw">Solicitar cotización <i class="bi bi-arrow-right"></i></a>
                    <a href="#cta" class="btn-gw-outline"><i class="bi bi-calendar-check"></i> Agendar reunión</a>
                    <a href="https://wa.me/573171789584" class="btn-gw-wa"><i class="bi bi-whatsapp"></i> Hablar por
                        WhatsApp</a>
                </div>

                <div class="hero-floating-cards">
                    <span class="hero-chip"><i class="bi bi-cpu"></i> Agentes IA</span>
                    <span class="hero-chip"><i class="bi bi-diagram-3"></i> n8n</span>
                    <span class="hero-chip"><i class="bi bi-whatsapp"></i> WhatsApp Business</span>
                    <span class="hero-chip"><i class="bi bi-code-slash"></i> Software a la medida</span>
                    <span class="hero-chip"><i class="bi bi-phone"></i> Apps móviles</span>
                    <span class="hero-chip"><i class="bi bi-robot"></i> Chatbots</span>
                </div>

                <div class="hero-stats">
                    <div class="stat">
                        <div class="num" data-count="120">0</div>
                        <div class="lbl">Proyectos entregados</div>
                    </div>
                    <div class="stat">
                        <div class="num" data-count="85">0</div>
                        <div class="lbl">% menos trabajo manual</div>
                    </div>
                    <div class="stat">
                        <div class="num" data-count="40">0</div>
                        <div class="lbl">Empresas activas</div>
                    </div>
                    <div class="stat">
                        <div class="num" data-count="24">0</div>
                        <div class="lbl">Atención IA / 7</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- STORYTELLING AUTOMATION -->
    <section id="story">
        <div class="container">
            <div class="section-head" data-aos="fade-up">
                <span class="section-eyebrow">Así funciona la automatización</span>
                <h2>De caos operativo a un <span class="gradient-text">cerebro digital</span> que trabaja por ti</h2>
                <p>Convertimos correos, formularios, mensajes y Excel en flujos automáticos conectados con tus sistemas
                    — sin que tu equipo levante un dedo.</p>
            </div>

            <div class="story-steps">
                <div class="story-step" data-aos="fade-up">
                    <div class="num">PASO 01</div>
                    <div class="ic"><i class="bi bi-inboxes"></i></div>
                    <h3>Caos de información</h3>
                    <p>Tu empleado recibe datos por todas partes y los organiza a mano.</p>
                    <div class="chips">
                        <span>Correos</span><span>Formularios</span><span>WhatsApp</span><span>Excel</span></div>
                </div>
                <div class="story-step" data-aos="fade-up" data-aos-delay="100">
                    <div class="num">PASO 02</div>
                    <div class="ic"><i class="bi bi-cpu"></i></div>
                    <h3>Cerebro IA procesa</h3>
                    <p>Un agente de IA entiende, clasifica y extrae datos clave en segundos.</p>
                    <div class="chips"><span>NLP</span><span>OCR</span><span>Clasificación</span></div>
                </div>
                <div class="story-step" data-aos="fade-up" data-aos-delay="200">
                    <div class="num">PASO 03</div>
                    <div class="ic"><i class="bi bi-diagram-3"></i></div>
                    <h3>Flujos automáticos</h3>
                    <p>n8n y APIs llevan la información al lugar correcto sin intervención humana.</p>
                    <div class="chips"><span>n8n</span><span>APIs</span><span>CRM</span><span>ERP</span></div>
                </div>
                <div class="story-step" data-aos="fade-up" data-aos-delay="300">
                    <div class="num">PASO 04</div>
                    <div class="ic"><i class="bi bi-rocket-takeoff"></i></div>
                    <h3>Resultados reales</h3>
                    <p>Menos errores, más ventas y procesos hasta 10× más rápidos.</p>
                    <div class="chips"><span>+ ventas</span><span>– errores</span><span>+ velocidad</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- N8N CANVAS -->
    <section id="n8n">
        <div class="container">
            <div class="section-head" data-aos="fade-up">
                <span class="section-eyebrow">Automatización con n8n</span>
                <h2>Conectamos <span class="gradient-text">todo lo que ya usas</span> en un solo flujo inteligente</h2>
                <p>Diseñamos workflows visuales que conectan WhatsApp, CRM, ERP, correos, pagos y bases de datos. Sin
                    código duplicado, sin tareas manuales.</p>
            </div>

            <div class="n8n-stage" data-aos="fade-up">

                <div class="n8n-flow-wrap">
                    <span class="n8n-flow-title"><i class="bi bi-cart-check"></i> Ventas</span>
                    <div class="n8n-flow">
                        <div class="n8n-node"><i class="bi bi-whatsapp"></i>WhatsApp<small>nuevo lead</small></div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-person-badge"></i>CRM<small>crear contacto</small></div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-envelope-paper"></i>Correo<small>bienvenida</small>
                        </div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i
                                class="bi bi-calendar-event"></i>Seguimiento<small>recordatorios</small></div>
                    </div>
                </div>

                <div class="n8n-flow-wrap">
                    <span class="n8n-flow-title"><i class="bi bi-people"></i> Recursos Humanos</span>
                    <div class="n8n-flow">
                        <div class="n8n-node"><i class="bi bi-ui-checks"></i>Formulario<small>candidato</small></div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-cpu"></i>IA<small>filtra hoja de vida</small></div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-shield-check"></i>Validación<small>verificación</small>
                        </div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-file-earmark-text"></i>Contrato<small>generado</small>
                        </div>
                    </div>
                </div>

                <div class="n8n-flow-wrap">
                    <span class="n8n-flow-title"><i class="bi bi-mortarboard"></i> Universidad</span>
                    <div class="n8n-flow">
                        <div class="n8n-node"><i class="bi bi-pencil-square"></i>Solicitud<small>en línea</small>
                        </div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-vector-pen"></i>Firma digital<small>OTP</small></div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-file-pdf"></i>PDF<small>certificado</small></div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-archive"></i>Archivo<small>nube + ERP</small></div>
                    </div>
                </div>

                <div class="n8n-flow-wrap">
                    <span class="n8n-flow-title"><i class="bi bi-airplane"></i> Agencia de viajes</span>
                    <div class="n8n-flow">
                        <div class="n8n-node"><i class="bi bi-bookmark-star"></i>Reserva<small>web/WhatsApp</small>
                        </div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-credit-card"></i>Pago<small>pasarela</small></div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-receipt"></i>Factura<small>DIAN</small></div>
                        <div class="n8n-link"></div>
                        <div class="n8n-node"><i class="bi bi-check2-all"></i>Confirmación<small>cliente</small></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- AI BRAIN -->
    <section id="ai">
        <div class="container">
            <div class="section-head" data-aos="fade-up">
                <span class="section-eyebrow">IA Empresarial</span>
                <h2>Un <span class="gradient-text">cerebro de inteligencia artificial</span> trabajando para tu empresa
                </h2>
                <p>Implementamos agentes IA, chatbots y modelos especializados que entienden tu negocio, responden a tus
                    clientes y generan documentos en segundos.</p>
            </div>

            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="ai-brain-wrap">
                        <div class="ai-orbit-item o1"><i class="bi bi-robot"></i> Chatbot 24/7</div>
                        <div class="ai-orbit-item o2"><i class="bi bi-file-earmark-text"></i> Documentos IA</div>
                        <div class="ai-orbit-item o3"><i class="bi bi-graph-up"></i> Analítica</div>
                        <div class="ai-orbit-item o4"><i class="bi bi-translate"></i> Multilenguaje</div>
                        <div class="ai-orbit-item o5"><i class="bi bi-shield-lock"></i> Privado</div>
                        <div class="ai-brain"><i class="bi bi-cpu"></i></div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="ai-feature-list">
                        <div class="ai-feature">
                            <div class="ic"><i class="bi bi-chat-dots"></i></div>
                            <div>
                                <h4>Chatbots inteligentes</h4>
                                <p>Conversaciones naturales en WhatsApp, web y Messenger conectadas a tu CRM.</p>
                            </div>
                        </div>
                        <div class="ai-feature">
                            <div class="ic"><i class="bi bi-robot"></i></div>
                            <div>
                                <h4>Agentes IA autónomos</h4>
                                <p>Toman decisiones, ejecutan tareas y aprenden de tu operación día a día.</p>
                            </div>
                        </div>
                        <div class="ai-feature">
                            <div class="ic"><i class="bi bi-file-earmark-richtext"></i></div>
                            <div>
                                <h4>Generación de documentos</h4>
                                <p>Contratos, cotizaciones, reportes y certificados creados al instante.</p>
                            </div>
                        </div>
                        <div class="ai-feature">
                            <div class="ic"><i class="bi bi-bar-chart-line"></i></div>
                            <div>
                                <h4>Análisis de información</h4>
                                <p>Resúmenes ejecutivos, insights y predicciones con IA sobre tus datos reales.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHATSAPP -->
    <section id="wa">
        <div class="container">
            <div class="section-head" data-aos="fade-up">
                <span class="section-eyebrow">WhatsApp Business · API</span>
                <h2>Conversaciones que <span class="gradient-text">venden por sí solas</span></h2>
                <p>Atención automática, campañas masivas y métricas en tiempo real conectadas a tu CRM, ERP y catálogo.
                </p>
            </div>

            <div class="row g-5 align-items-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="wa-mock">
                        <div class="wa-header">
                            <div class="wa-avatar">G</div>
                            <div>
                                <h5>GIJAC IA · WhatsApp</h5>
                                <span>● en línea</span>
                            </div>
                        </div>
                        <div class="wa-msgs"></div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <h3 class="text-white mb-3">Tu canal #1 de ventas y atención, automatizado de punta a punta.</h3>
                    <p>Integramos la API oficial de WhatsApp Business con flujos IA que califican leads, responden 24/7,
                        hacen seguimiento y disparan campañas segmentadas.</p>
                    <div class="wa-stats">
                        <div class="wa-stat">
                            <div class="v">98%</div>
                            <div class="l">Apertura promedio</div>
                        </div>
                        <div class="wa-stat">
                            <div class="v">3.2×</div>
                            <div class="l">Más conversiones</div>
                        </div>
                        <div class="wa-stat">
                            <div class="v">24/7</div>
                            <div class="l">Atención automática</div>
                        </div>
                        <div class="wa-stat">
                            <div class="v">−70%</div>
                            <div class="l">Carga del equipo</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BEFORE / AFTER -->
    <section id="problemas">
        <div class="container">
            <div class="section-head" data-aos="fade-up">
                <span class="section-eyebrow">Problemas que resolvemos</span>
                <h2>De procesos manuales a una <span class="gradient-text">empresa inteligente</span></h2>
            </div>

            <div class="ba-grid">
                <div class="ba-col before" data-aos="fade-right">
                    <h4>Antes <span class="tag">HOY</span></h4>
                    <div class="ba-item"><i class="bi bi-x-lg"></i> Excel descontrolado y archivos duplicados</div>
                    <div class="ba-item"><i class="bi bi-x-lg"></i> Papel, firmas físicas y archivadores</div>
                    <div class="ba-item"><i class="bi bi-x-lg"></i> Correos perdidos sin seguimiento</div>
                    <div class="ba-item"><i class="bi bi-x-lg"></i> Procesos 100% manuales</div>
                    <div class="ba-item"><i class="bi bi-x-lg"></i> Llamadas repetidas y atención lenta</div>
                </div>
                <div class="ba-arrow" data-aos="zoom-in"><i class="bi bi-arrow-right-circle-fill"></i></div>
                <div class="ba-col after" data-aos="fade-left">
                    <h4>Después <span class="tag">CON GIJAC</span></h4>
                    <div class="ba-item"><i class="bi bi-check2"></i> Sistema web central con datos en vivo</div>
                    <div class="ba-item"><i class="bi bi-check2"></i> Inteligencia artificial trabajando 24/7</div>
                    <div class="ba-item"><i class="bi bi-check2"></i> WhatsApp Business automatizado</div>
                    <div class="ba-item"><i class="bi bi-check2"></i> Automatización con n8n + APIs</div>
                    <div class="ba-item"><i class="bi bi-check2"></i> Dashboard con KPIs en tiempo real</div>
                </div>
            </div>
        </div>
    </section>

    <!-- INDUSTRY SELECTOR -->
    <section id="sectores">
        <div class="container">
            <div class="section-head" data-aos="fade-up">
                <span class="section-eyebrow">Casos por sector</span>
                <h2>¿Qué pasaría si <span class="gradient-text">automatizaras tu empresa</span>?</h2>
                <p>Elige tu industria y descubre cómo se transforma tu operación con GIJAC WEB.</p>
            </div>

            <div class="ind-tabs" data-aos="fade-up">
                <button class="ind-tab active" data-ind="uni"><i class="bi bi-mortarboard"></i> Universidad</button>
                <button class="ind-tab" data-ind="viajes"><i class="bi bi-airplane"></i> Agencia de viajes</button>
                <button class="ind-tab" data-ind="clinica"><i class="bi bi-heart-pulse"></i> Clínica</button>
                <button class="ind-tab" data-ind="comercial"><i class="bi bi-shop"></i> Empresa comercial</button>
                <button class="ind-tab" data-ind="construct"><i class="bi bi-building"></i> Constructora</button>
            </div>

            <div id="ind-uni" class="ind-panel active" data-aos="fade-up">
                <h3>Universidad inteligente</h3>
                <p class="sub">Inscripciones, certificados y atención al estudiante automatizados.</p>
                <div class="ind-grid">
                    <div class="ind-bullet"><i class="bi bi-pencil-square"></i>
                        <div>
                            <h5>Inscripción online</h5>
                            <p>Formularios + firma digital + pago integrado.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-robot"></i>
                        <div>
                            <h5>Chatbot académico</h5>
                            <p>Responde dudas 24/7 sobre programas y notas.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-file-earmark-pdf"></i>
                        <div>
                            <h5>Certificados IA</h5>
                            <p>Generación automática y envío por correo/WhatsApp.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-bar-chart"></i>
                        <div>
                            <h5>Dashboard rector</h5>
                            <p>KPIs de matrícula, deserción y desempeño.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="ind-viajes" class="ind-panel">
                <h3>Agencia de viajes automatizada</h3>
                <p class="sub">Reservas, pagos y postventa sin intervención manual.</p>
                <div class="ind-grid">
                    <div class="ind-bullet"><i class="bi bi-bookmark-star"></i>
                        <div>
                            <h5>Cotizador IA</h5>
                            <p>Genera itinerarios y precios en segundos.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-credit-card"></i>
                        <div>
                            <h5>Pagos integrados</h5>
                            <p>Pasarela + factura + confirmación automática.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-whatsapp"></i>
                        <div>
                            <h5>WhatsApp viajero</h5>
                            <p>Recordatorios, vuelos y soporte 24/7.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-graph-up-arrow"></i>
                        <div>
                            <h5>Campañas IA</h5>
                            <p>Promociones personalizadas según perfil.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="ind-clinica" class="ind-panel">
                <h3>Clínica conectada</h3>
                <p class="sub">Agenda, historia clínica y atención digital al paciente.</p>
                <div class="ind-grid">
                    <div class="ind-bullet"><i class="bi bi-calendar-check"></i>
                        <div>
                            <h5>Agenda IA</h5>
                            <p>Citas por WhatsApp con confirmación automática.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-heart-pulse"></i>
                        <div>
                            <h5>Historia clínica</h5>
                            <p>Digital, segura y disponible para el equipo médico.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-bell"></i>
                        <div>
                            <h5>Recordatorios</h5>
                            <p>Citas, controles y medicación sin call center.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-shield-check"></i>
                        <div>
                            <h5>Cumplimiento</h5>
                            <p>Protección de datos y auditoría integrada.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="ind-comercial" class="ind-panel">
                <h3>Empresa comercial autopiloto</h3>
                <p class="sub">Ventas, inventario y cobranza conectados con IA.</p>
                <div class="ind-grid">
                    <div class="ind-bullet"><i class="bi bi-shop"></i>
                        <div>
                            <h5>Catálogo WhatsApp</h5>
                            <p>Productos, pedidos y pagos en un solo chat.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-box-seam"></i>
                        <div>
                            <h5>Inventario vivo</h5>
                            <p>Sincronizado con ERP y punto de venta.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-cash-coin"></i>
                        <div>
                            <h5>Cobranza IA</h5>
                            <p>Recordatorios automáticos y conciliación.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-megaphone"></i>
                        <div>
                            <h5>Campañas masivas</h5>
                            <p>Segmentadas por comportamiento real.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="ind-construct" class="ind-panel">
                <h3>Constructora digital</h3>
                <p class="sub">Obras, proveedores y contratos en una sola plataforma.</p>
                <div class="ind-grid">
                    <div class="ind-bullet"><i class="bi bi-buildings"></i>
                        <div>
                            <h5>Control de obra</h5>
                            <p>Avances, fotos y reportes diarios desde el celular.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-truck"></i>
                        <div>
                            <h5>Proveedores</h5>
                            <p>Órdenes de compra y pagos automatizados.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-file-earmark-text"></i>
                        <div>
                            <h5>Contratos IA</h5>
                            <p>Generación, firma digital y archivo legal.</p>
                        </div>
                    </div>
                    <div class="ind-bullet"><i class="bi bi-graph-up"></i>
                        <div>
                            <h5>Indicadores</h5>
                            <p>Costos, cronograma y rentabilidad en vivo.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="servicios">
        <div class="container">
            <div class="section-head" data-aos="fade-up">
                <span class="section-eyebrow">Servicios</span>
                <h2>Todo lo que necesitas para <span class="gradient-text">digitalizar tu empresa</span></h2>
            </div>
            <div class="svc-grid">
                <div class="svc-card" data-aos="fade-up">
                    <div class="svc-ic"><i class="bi bi-code-slash"></i></div>
                    <h3>Desarrollo de software</h3>
                    <p>Sistemas web a la medida para tu operación.</p>
                </div>
                <div class="svc-card" data-aos="fade-up">
                    <div class="svc-ic"><i class="bi bi-phone"></i></div>
                    <h3>Apps móviles</h3>
                    <p>Android e iOS con backend integrado.</p>
                </div>
                <div class="svc-card" data-aos="fade-up">
                    <div class="svc-ic"><i class="bi bi-cpu"></i></div>
                    <h3>Inteligencia artificial</h3>
                    <p>Agentes, modelos privados y automatización.</p>
                </div>
                <div class="svc-card" data-aos="fade-up">
                    <div class="svc-ic"><i class="bi bi-robot"></i></div>
                    <h3>Chatbots IA</h3>
                    <p>WhatsApp, web y Messenger 24/7.</p>
                </div>
                <div class="svc-card" data-aos="fade-up">
                    <div class="svc-ic"><i class="bi bi-diagram-3"></i></div>
                    <h3>Automatización n8n</h3>
                    <p>Flujos visuales que conectan todo.</p>
                </div>
                <div class="svc-card" data-aos="fade-up">
                    <div class="svc-ic"><i class="bi bi-whatsapp"></i></div>
                    <h3>WhatsApp Business API</h3>
                    <p>Atención, ventas y campañas automatizadas.</p>
                </div>
                <div class="svc-card" data-aos="fade-up">
                    <div class="svc-ic"><i class="bi bi-cloud-arrow-up"></i></div>
                    <h3>Cloud & DevOps</h3>
                    <p>Infraestructura escalable y segura.</p>
                </div>
                <div class="svc-card" data-aos="fade-up">
                    <div class="svc-ic"><i class="bi bi-shield-lock"></i></div>
                    <h3>Ciberseguridad</h3>
                    <p>Protección de datos y cumplimiento.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA FINAL -->
    <section id="cta">
        <div class="container">
            <div class="cta-final" data-aos="zoom-in">
                <div class="cta-brain"><i class="bi bi-cpu"></i></div>
                <h2>Tu empresa ya genera datos.<br><span class="gradient-text">Nosotros los convertimos en
                        productividad.</span></h2>
                <p>Conectamos WhatsApp, n8n, APIs, sistemas web y apps móviles a un único cerebro IA hecho para tu
                    negocio.</p>
                <div class="cta-buttons">
                    <a href="https://wa.me/573171789584" class="btn-gw-wa"><i class="bi bi-whatsapp"></i> Hablar por
                        WhatsApp</a>
                    <a href="#" class="btn-gw"><i class="bi bi-display"></i> Solicitar demostración</a>
                    <a href="#" class="btn-gw-outline"><i class="bi bi-rocket-takeoff"></i> Asesoría
                        gratuita</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="gw-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="brand">
                        <img src="{{ asset('build/img/logo_mini.png') }}" alt="GIJAC WEB"> GIJAC WEB</div>
                    <p>Convertimos los datos de tu empresa en productividad real con IA, automatización y software a la
                        medida.</p>
                    <div class="socials">
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Servicios</h5><a href="#servicios">Software</a><a href="#servicios">Apps móviles</a><a
                        href="#ai">Inteligencia artificial</a><a href="#n8n">Automatización n8n</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Soluciones</h5><a href="#wa">WhatsApp Business</a><a href="#sectores">Por sector</a><a
                        href="#problemas">Antes / Después</a><a href="#story">Cómo funciona</a>
                </div>
                <div class="col-lg-4">
                    <h5>Habla con nosotros</h5>
                    <p>Cuéntanos qué quieres automatizar y te enviamos una propuesta a la medida.</p>
                </div>
            </div>
            <hr>
            <div class="legal">
                <div>© <span id="year"></span> GIJAC WEB — Todos los derechos reservados.</div>
                <div><a href="#" class="d-inline">Privacidad</a> · <a href="#"
                        class="d-inline">Términos</a></div>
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
</body>

</html>
