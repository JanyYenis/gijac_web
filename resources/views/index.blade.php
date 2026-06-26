@extends('layouts.index')

@section('imports')
    @vite(['resources/js/neural.js', 'resources/js/main.js', 'resources/js/discover.js'])
@endsection

@section('content')
    <!-- HERO -->
    <header id="top" class="gw-hero">
        <canvas id="neural-canvas"></canvas>
        <div class="container">
            <div class="hero-center">
                <span class="hero-badge">
                    <span class="dot"></span>
                    IA · Automatización · WhatsApp · n8n · Software
                </span>
                <h1 class="hero-title">
                    Tu empresa ya genera datos.<br>
                    <span class="gradient-text">
                        Nosotros los convertimos en productividad.
                    </span>
                </h1>
                <p class="hero-sub">
                    Diseñamos cerebros digitales para tu negocio: inteligencia artificial, chatbots, automatización con n8n,
                    WhatsApp Business y software a la medida que trabajan por ti 24/7.
                </p>
                <div class="hero-cta">
                    <a href="{{ url('/') }}#cta" class="btn-gw">Solicitar cotización
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ url('/') }}#cta" class="btn-gw-outline">
                        <i class="bi bi-calendar-check"></i>
                        Agendar reunión
                    </a>
                    <a href="https://wa.me/573171789584" class="btn-gw-wa">
                        <i class="bi bi-whatsapp"></i>
                        Hablar por WhatsApp
                    </a>
                </div>

                <div class="hero-floating-cards">
                    <span class="hero-chip">
                        <i class="bi bi-cpu"></i> Agentes IA
                    </span>
                    <span class="hero-chip">
                        <i class="bi bi-diagram-3"></i> n8n
                    </span>
                    <span class="hero-chip">
                        <i class="bi bi-whatsapp"></i> WhatsApp Business
                    </span>
                    <span class="hero-chip">
                        <i class="bi bi-code-slash"></i> Software a la medida
                    </span>
                    <span class="hero-chip">
                        <i class="bi bi-phone"></i> Apps móviles
                    </span>
                    <span class="hero-chip">
                        <i class="bi bi-robot"></i> Chatbots
                    </span>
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

    <!-- DISCOVER: Premium tech showcase -->
    <section id="descubre" class="gw-discover">
        <div class="discover-bg">
            <div class="d-orb d-orb-1"></div>
            <div class="d-orb d-orb-2"></div>
            <div class="d-orb d-orb-3"></div>
            <canvas id="discover-particles"></canvas>
        </div>
        <div class="container position-relative">
            <div class="section-head" data-aos="fade-up">
                <span class="section-eyebrow"><i class="bi bi-stars"></i> Descubre la tecnología</span>
                <h2>Descubre cómo la tecnología puede <span class="gradient-text">transformar tu empresa</span></h2>
                <p>No necesitas ser experto en tecnología. Nosotros convertimos procesos complejos en soluciones
                    simples.</p>
            </div>

            <div class="row g-5 align-items-start">
                <div class="col-lg-8" data-aos="fade-up">
                    <div class="reel-head">
                        <h3><i class="bi bi-collection-play"></i> Mini-clases visuales</h3>
                        <div class="reel-controls">
                            <button class="reel-btn" data-reel="prev" aria-label="Anterior"><i
                                    class="bi bi-chevron-left"></i></button>
                            <button class="reel-btn" data-reel="next" aria-label="Siguiente"><i
                                    class="bi bi-chevron-right"></i></button>
                        </div>
                    </div>

                    <div class="reel" id="discoverReel">
                        <article class="reel-card"
                            data-video="https://cdn.coverr.co/videos/coverr-typing-on-a-laptop-1572/1080p.mp4"
                            data-title="¿Qué es la automatización empresarial?" data-cat="Automatización">
                            <div class="reel-thumb"
                                style="background-image:linear-gradient(135deg,rgba(59,130,246,.55),rgba(139,92,246,.55)),url('https://images.unsplash.com/photo-1518770660439-4636190af475?w=900&amp;q=70')">
                                <button class="reel-play" aria-label="Reproducir"><i
                                        class="bi bi-play-fill"></i></button>
                                <span class="reel-time">2:14</span>
                            </div>
                            <div class="reel-meta">
                                <span class="reel-cat">Automatización</span>
                                <h4>¿Qué es la automatización empresarial?</h4>
                                <p>De tareas repetitivas a procesos que se ejecutan solos.</p>
                            </div>
                        </article>

                        <article class="reel-card"
                            data-video="https://cdn.coverr.co/videos/coverr-chatting-on-a-smartphone-2330/1080p.mp4"
                            data-title="Chatbots con inteligencia artificial" data-cat="IA">
                            <div class="reel-thumb"
                                style="background-image:linear-gradient(135deg,rgba(6,182,212,.55),rgba(59,130,246,.55)),url('https://images.unsplash.com/photo-1531746790731-6c087fecd65a?w=900&amp;q=70')">
                                <button class="reel-play" aria-label="Reproducir"><i
                                        class="bi bi-play-fill"></i></button>
                                <span class="reel-time">1:48</span>
                            </div>
                            <div class="reel-meta">
                                <span class="reel-cat">Inteligencia Artificial</span>
                                <h4>¿Cómo funciona un chatbot con IA?</h4>
                                <p>Conversaciones naturales que responden y venden por ti.</p>
                            </div>
                        </article>

                        <article class="reel-card"
                            data-video="https://cdn.coverr.co/videos/coverr-young-woman-using-a-smartphone-2453/1080p.mp4"
                            data-title="Vender por WhatsApp automáticamente" data-cat="WhatsApp">
                            <div class="reel-thumb"
                                style="background-image:linear-gradient(135deg,rgba(34,197,94,.55),rgba(6,182,212,.55)),url('https://images.unsplash.com/photo-1611746872915-64382b5c76da?w=900&amp;q=70')">
                                <button class="reel-play" aria-label="Reproducir"><i
                                        class="bi bi-play-fill"></i></button>
                                <span class="reel-time">2:32</span>
                            </div>
                            <div class="reel-meta">
                                <span class="reel-cat">WhatsApp Business</span>
                                <h4>¿Cómo vender por WhatsApp automáticamente?</h4>
                                <p>Mensajes, campañas y seguimientos sin equipo extra.</p>
                            </div>
                        </article>

                        <article class="reel-card"
                            data-video="https://cdn.coverr.co/videos/coverr-coding-on-a-laptop-1577/1080p.mp4"
                            data-title="¿Qué puede hacer n8n por tu empresa?" data-cat="n8n">
                            <div class="reel-thumb"
                                style="background-image:linear-gradient(135deg,rgba(139,92,246,.55),rgba(236,72,153,.55)),url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=900&amp;q=70')">
                                <button class="reel-play" aria-label="Reproducir"><i
                                        class="bi bi-play-fill"></i></button>
                                <span class="reel-time">3:05</span>
                            </div>
                            <div class="reel-meta">
                                <span class="reel-cat">n8n · Workflows</span>
                                <h4>¿Qué puede hacer n8n por tu empresa?</h4>
                                <p>Nodos que conectan correos, APIs, formularios y bases de datos.</p>
                            </div>
                        </article>

                        <article class="reel-card"
                            data-video="https://cdn.coverr.co/videos/coverr-business-meeting-5377/1080p.mp4"
                            data-title="Sistema web personalizado" data-cat="Software">
                            <div class="reel-thumb"
                                style="background-image:linear-gradient(135deg,rgba(59,130,246,.55),rgba(34,197,94,.55)),url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=900&amp;q=70')">
                                <button class="reel-play" aria-label="Reproducir"><i
                                        class="bi bi-play-fill"></i></button>
                                <span class="reel-time">2:50</span>
                            </div>
                            <div class="reel-meta">
                                <span class="reel-cat">Sistemas Web</span>
                                <h4>¿Cómo funciona un sistema web personalizado?</h4>
                                <p>Clientes, ventas y reportes desde un solo lugar.</p>
                            </div>
                        </article>

                        <article class="reel-card"
                            data-video="https://cdn.coverr.co/videos/coverr-data-on-a-screen-2576/1080p.mp4"
                            data-title="IA aplicada a empresas" data-cat="IA">
                            <div class="reel-thumb"
                                style="background-image:linear-gradient(135deg,rgba(236,72,153,.55),rgba(139,92,246,.55)),url('https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=900&amp;q=70')">
                                <button class="reel-play" aria-label="Reproducir"><i
                                        class="bi bi-play-fill"></i></button>
                                <span class="reel-time">2:21</span>
                            </div>
                            <div class="reel-meta">
                                <span class="reel-cat">IA Empresarial</span>
                                <h4>Inteligencia artificial aplicada a empresas</h4>
                                <p>Análisis de documentos, reportes y decisiones automáticas.</p>
                            </div>
                        </article>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-left">
                    <div class="d-network glass">
                        <div class="d-network-head">
                            <span class="dot"></span> Red neuronal en vivo
                        </div>
                        <div class="d-network-stage">
                            <canvas id="discover-net"></canvas>
                            <div class="d-tooltip" id="dTooltip"><strong></strong><span></span></div>
                        </div>
                        <p class="d-network-foot">Pasa el mouse sobre cada nodo y descubre cómo se conecta a tu
                            operación.</p>
                    </div>
                </div>
            </div>

            <div class="discover-cta" data-aos="zoom-in">
                <h3>Quiero <span class="gradient-text">automatizar mi empresa</span></h3>
                <p>Hablemos hoy y te mostramos en vivo cómo lo haríamos en tu negocio.</p>
                <div class="d-cta-btns">
                    <a href="https://wa.me/573000000000" class="btn-gw-wa btn-lg-x"><i class="bi bi-whatsapp"></i>
                        Hablar con un experto por WhatsApp</a>
                    <a href="{{ url('/') }}#cta" class="btn-gw btn-lg-x">Solicitar demostración <i
                            class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Modal -->
    <div class="video-modal" id="videoModal" aria-hidden="true">
        <div class="vm-backdrop"></div>
        <div class="vm-shell">
            <button class="vm-close" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            <div class="vm-player">
                <video id="vmVideo" controls playsinline></video>
                <div class="vm-info">
                    <span class="vm-cat"></span>
                    <h4 class="vm-title"></h4>
                </div>
            </div>
            <div class="vm-recs">
                <h5>También te puede interesar</h5>
                <div class="vm-recs-list"></div>
            </div>
        </div>
    </div>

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
                        <span>Correos</span><span>Formularios</span><span>WhatsApp</span><span>Excel</span>
                    </div>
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
@endsection
