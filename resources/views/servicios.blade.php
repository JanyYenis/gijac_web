@extends('layouts.index')

@section('imports')
    @vite(['resources/js/servicios.js', 'resources/css/servicios.css'])
@endsection

@section('content')
    <!-- HERO -->
    <header class="sv-hero" id="top">
        <div class="hero-orbs">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <canvas id="sv-brain"></canvas>
        <div class="container text-center">
            <span class="num-badge" data-aos="fade-up">
                <i class="bi bi-cpu"></i>
                Servicios GIJAC WEB
            </span>
            <h1 data-aos="fade-up" data-aos-delay="100">
                Soluciones diseñadas para
                <span class="gradient-text">
                    empresas que quieren crecer
                </span>
            </h1>
            <p class="lead" data-aos="fade-up" data-aos-delay="200">Automatización, inteligencia artificial y software a
                la medida para optimizar cada proceso de tu organización.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="fade-up" data-aos-delay="300">
                <a href="#srv-1" class="btn-gw btn-xl">Ver servicios <i class="bi bi-arrow-down"></i></a>
                <a href="https://wa.me/573000000000" class="btn-gw-wa btn-xl"><i class="bi bi-whatsapp"></i> Hablar con un
                    experto</a>
            </div>
        </div>
        <div class="sv-scroll-hint">Desplázate · Scroll</div>
    </header>

    <!-- SERVICIO 1: n8n -->
    <section id="srv-1" class="sv-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <span class="num-badge">01 / Automatización</span>
                    <h2>Automatización con <span class="gradient-text">n8n</span></h2>
                    <p class="sub">Construimos flujos visuales que conectan tus formularios, IA, WhatsApp, CRM, ERP y
                        bases de datos. Cero código repetitivo, máximo control.</p>
                    <ul class="list-unstyled text-light" style="opacity:.85">
                        <li><i class="bi bi-check-circle-fill text-info"></i> Ventas: WhatsApp → CRM → Email → Reporte</li>
                        <li><i class="bi bi-check-circle-fill text-info"></i> RH: Postulación → IA → Validación → Contrato
                        </li>
                        <li><i class="bi bi-check-circle-fill text-info"></i> Universidad: Inscripción → Firma → PDF →
                            Archivo</li>
                        <li><i class="bi bi-check-circle-fill text-info"></i> Clínica / Viajes / Comercio</li>
                    </ul>
                    <a href="https://wa.me/573000000000" class="btn-gw mt-3">Quiero un flujo así <i
                            class="bi bi-arrow-right"></i></a>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="sv-card-glass">
                        <div class="n8n-stage"><canvas id="n8nCanvas"></canvas></div>
                        <div class="n8n-tabs">
                            <button class="active" data-flow="ventas">Ventas</button>
                            <button data-flow="rh">Recursos Humanos</button>
                            <button data-flow="uni">Universidad</button>
                            <button data-flow="clinica">Clínica</button>
                            <button data-flow="viajes">Agencia de viajes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICIO 2: CHATBOTS / IA -->
    <section class="sv-section">
        <div class="container">
            <div class="row g-5 align-items-center flex-lg-row-reverse">
                <div class="col-lg-5" data-aos="fade-left">
                    <span class="num-badge">02 / Inteligencia Artificial</span>
                    <h2>Chatbots y <span class="gradient-text">Agentes IA</span></h2>
                    <p class="sub">Asistentes que entienden tu negocio, responden, califican leads, generan documentos y
                        trabajan 24/7 en tus canales.</p>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="sv-card-glass p-3"><i class="bi bi-headset text-info"></i> Atención al cliente</div>
                        </div>
                        <div class="col-6">
                            <div class="sv-card-glass p-3"><i class="bi bi-life-preserver text-info"></i> Soporte técnico
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="sv-card-glass p-3"><i class="bi bi-cart-check text-info"></i> Ventas asistidas</div>
                        </div>
                        <div class="col-6">
                            <div class="sv-card-glass p-3"><i class="bi bi-people text-info"></i> Asistentes internos</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="sv-avatar">
                                <div class="face"></div>
                                <div class="eye l"></div>
                                <div class="eye r"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div id="chatbotBox" class="sv-card-glass"
                                style="min-height:280px; max-height:320px; overflow-y:auto;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICIO 3: WHATSAPP -->
    <section class="sv-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <span class="num-badge">03 / Canales</span>
                    <h2>WhatsApp <span class="gradient-text">Business API</span></h2>
                    <p class="sub">Vende, atiende y fideliza desde el canal donde tus clientes ya están. Campañas
                        masivas, respuestas inteligentes y trazabilidad total.</p>
                    <div class="sv-stats">
                        <div class="sv-stat">
                            <h3>98%</h3><span>Apertura de mensajes</span>
                        </div>
                        <div class="sv-stat">
                            <h3>5x</h3><span>Conversión vs email</span>
                        </div>
                        <div class="sv-stat">
                            <h3>24/7</h3><span>Atención automática</span>
                        </div>
                        <div class="sv-stat">
                            <h3>−70%</h3><span>Tiempo de respuesta</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="sv-card-glass d-flex justify-content-center">
                        <div class="sv-phone">
                            <div class="notch"></div>
                            <div class="screen">
                                <div class="slide active">
                                    <strong><i class="bi bi-whatsapp text-success"></i> Nueva venta</strong>
                                    <div class="sv-bubble">Hola, quiero info del plan Pro</div>
                                    <div class="sv-bubble bot">¡Hola! Te paso el catálogo y agendo demo 📅</div>
                                </div>
                                <div class="slide">
                                    <strong><i class="bi bi-megaphone-fill text-warning"></i> Campaña masiva</strong>
                                    <div class="sv-bubble bot">📣 5.420 mensajes enviados</div>
                                    <div class="sv-bubble bot">✅ 3.812 leídos · 642 respuestas</div>
                                </div>
                                <div class="slide">
                                    <strong><i class="bi bi-graph-up-arrow text-info"></i> Resultados</strong>
                                    <div class="sv-bubble bot">+312 leads calificados</div>
                                    <div class="sv-bubble bot">+48 ventas cerradas hoy</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICIO 4: SISTEMAS WEB -->
    <section class="sv-section">
        <div class="container">
            <div class="row g-5 align-items-center flex-lg-row-reverse">
                <div class="col-lg-5" data-aos="fade-left">
                    <span class="num-badge">04 / Software</span>
                    <h2>Sistemas web <span class="gradient-text">a la medida</span></h2>
                    <p class="sub">Una sola plataforma para administrar inventario, clientes, ventas, facturación y
                        reportes con KPIs en tiempo real.</p>
                </div>
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="sv-dash sv-card-glass">
                        <div class="grid">
                            <div class="widget big">
                                <h4>Ventas (últimos 30 días)</h4>
                                <div class="bars"><i style="animation-delay:.1s"></i><i
                                        style="animation-delay:.3s"></i><i style="animation-delay:.5s"></i><i
                                        style="animation-delay:.7s"></i><i style="animation-delay:.9s"></i><i
                                        style="animation-delay:1.1s"></i><i style="animation-delay:1.3s"></i><i
                                        style="animation-delay:1.5s"></i></div>
                            </div>
                            <div class="widget">
                                <h4>Facturación</h4>
                                <div class="v">$ 248M</div>
                            </div>
                            <div class="widget">
                                <h4>Clientes</h4>
                                <div class="v">3.412</div>
                            </div>
                            <div class="widget">
                                <h4>Inventario</h4>
                                <div class="v">98%</div>
                            </div>
                            <div class="widget">
                                <h4>Conversión</h4>
                                <div class="v">22%</div>
                            </div>
                            <div class="widget big">
                                <h4>Pipeline activo</h4>
                                <div class="v">142 oportunidades · $ 1.2B</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICIO 5: APPS MOVILES -->
    <section class="sv-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <span class="num-badge">05 / Mobile</span>
                    <h2>Aplicaciones móviles <span class="gradient-text">iOS & Android</span></h2>
                    <p class="sub">Diseñamos y desarrollamos apps nativas y multiplataforma para tus clientes, equipo
                        comercial o fuerza de trabajo en campo.</p>
                    <ul class="list-unstyled text-light" style="opacity:.85">
                        <li><i class="bi bi-apple text-info"></i> iOS · Swift / Flutter</li>
                        <li><i class="bi bi-google-play text-info"></i> Android · Kotlin / Flutter</li>
                        <li><i class="bi bi-cloud-arrow-up text-info"></i> Publicación en stores</li>
                        <li><i class="bi bi-bell text-info"></i> Push notifications + analítica</li>
                    </ul>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="sv-card-glass d-flex justify-content-center" style="perspective:1200px;">
                        <div class="sv-phone">
                            <div class="notch"></div>
                            <div class="screen">
                                <div class="slide active"><strong>📱 App de ventas</strong>
                                    <div class="sv-bubble bot">Cliente nuevo registrado</div>
                                    <div class="sv-bubble bot">Pedido #4821 confirmado</div>
                                </div>
                                <div class="slide"><strong>🚚 Logística</strong>
                                    <div class="sv-bubble bot">Ruta optimizada para hoy</div>
                                    <div class="sv-bubble bot">8 entregas · 2h 14min</div>
                                </div>
                                <div class="slide"><strong>👤 Cliente</strong>
                                    <div class="sv-bubble bot">Tu pedido está en camino 📦</div>
                                    <div class="sv-bubble bot">Calificá tu experiencia ⭐⭐⭐⭐⭐</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICIO 6: FIRMA DIGITAL -->
    <section class="sv-section">
        <div class="container">
            <div class="row g-5 align-items-center flex-lg-row-reverse">
                <div class="col-lg-5" data-aos="fade-left">
                    <span class="num-badge">06 / Documentos</span>
                    <h2>Firma digital y <span class="gradient-text">gestión documental</span></h2>
                    <p class="sub">Documentos firmados con validez legal, OTP por correo o WhatsApp, sellos digitales y
                        trazabilidad completa de cada flujo.</p>
                    <ul class="list-unstyled text-light" style="opacity:.85">
                        <li><i class="bi bi-shield-check text-info"></i> Firma con validez legal</li>
                        <li><i class="bi bi-key text-info"></i> Validación OTP / SMS / WhatsApp</li>
                        <li><i class="bi bi-file-earmark-lock text-info"></i> Cifrado y auditoría</li>
                    </ul>
                </div>
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="sv-doc sv-card-glass">
                        <div class="stamp">FIRMADO</div>
                        <div># Contrato de servicios</div>
                        <div>Cliente: <strong style="color:#fff">ACME S.A.S</strong></div>
                        <div>Fecha: 2026-06-25 · ID: GW-00821</div>
                        <div>OTP: <span style="color:#67e8f9">443 217</span> · validado ✔</div>
                        <div>Hash: 7b3c…a9f1</div>
                        <div class="sig">Andrés López</div>
                        <div style="color:#94a3b8; margin-top:6px;">Trazabilidad: creado · firmado · sellado · archivado en
                            S3.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CASOS DE EXITO -->
    <section id="casos" class="sv-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="num-badge">Casos de éxito</span>
                <h2>Antes y después de <span class="gradient-text">automatizar</span></h2>
                <p class="sub mx-auto">Timeline real de implementaciones que cambiaron la operación de nuestros clientes.
                </p>
            </div>
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="sv-timeline">
                        <div class="item" data-aos="fade-up">
                            <div class="meta">UNIVERSIDAD · 6 SEMANAS</div>
                            <h4>Inscripciones 100% digitales</h4>
                            <div class="ba">
                                <div class="b">Antes: 14 días · papel y filas</div>
                                <div class="a">Después: 18 minutos · firma digital</div>
                            </div>
                        </div>
                        <div class="item" data-aos="fade-up">
                            <div class="meta">CLÍNICA · 4 SEMANAS</div>
                            <h4>Agendamiento por WhatsApp + IA</h4>
                            <div class="ba">
                                <div class="b">Antes: 38% citas perdidas</div>
                                <div class="a">Después: 92% asistencia confirmada</div>
                            </div>
                        </div>
                        <div class="item" data-aos="fade-up">
                            <div class="meta">RETAIL · 8 SEMANAS</div>
                            <h4>Ventas omnicanal automatizadas</h4>
                            <div class="ba">
                                <div class="b">Antes: 7 herramientas desconectadas</div>
                                <div class="a">Después: 1 plataforma + 3x conversión</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- LABORATORIO -->
    <section id="lab" class="sv-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="num-badge">Laboratorio de innovación</span>
                <h2>Experimentos que <span class="gradient-text">ya funcionan</span></h2>
                <p class="sub mx-auto">Aplicamos IA generativa, agentes autónomos y OCR para resolver problemas reales de
                    empresas reales.</p>
            </div>
            <div class="lab-grid">
                <div class="lab-card" data-aos="fade-up"><span class="tag">LAB-01</span>
                    <div class="ico"><i class="bi bi-stars"></i></div>
                    <h4>IA Generativa</h4>
                    <p>Generación automática de propuestas, contratos y respuestas personalizadas a clientes.</p>
                </div>
                <div class="lab-card" data-aos="fade-up" data-aos-delay="80"><span class="tag">LAB-02</span>
                    <div class="ico"><i class="bi bi-robot"></i></div>
                    <h4>Agentes IA</h4>
                    <p>Asistentes autónomos que ejecutan tareas multi-paso en tus sistemas internos.</p>
                </div>
                <div class="lab-card" data-aos="fade-up" data-aos-delay="160"><span class="tag">LAB-03</span>
                    <div class="ico"><i class="bi bi-lightning-charge"></i></div>
                    <h4>Automatizaciones IA</h4>
                    <p>Flujos n8n + LLM que deciden, validan y enrutan información en tiempo real.</p>
                </div>
                <div class="lab-card" data-aos="fade-up" data-aos-delay="240"><span class="tag">LAB-04</span>
                    <div class="ico"><i class="bi bi-textarea-t"></i></div>
                    <h4>OCR inteligente</h4>
                    <p>Lectura de facturas, cédulas, contratos y formularios con extracción semántica.</p>
                </div>
                <div class="lab-card" data-aos="fade-up" data-aos-delay="320"><span class="tag">LAB-05</span>
                    <div class="ico"><i class="bi bi-file-earmark-text"></i></div>
                    <h4>Análisis documental</h4>
                    <p>Resumen, clasificación y consulta de miles de documentos con lenguaje natural.</p>
                </div>
                <div class="lab-card" data-aos="fade-up" data-aos-delay="400"><span class="tag">LAB-06</span>
                    <div class="ico"><i class="bi bi-plug"></i></div>
                    <h4>Integraciones API</h4>
                    <p>Conectamos cualquier sistema: ERP, CRM, pasarelas de pago, mensajería y bancos.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA FINAL: CITY -->
    <section id="cta-final" class="sv-cta-city">
        <canvas id="cityCanvas"></canvas>
        <div class="container">
            <span class="num-badge" data-aos="fade-up">Listo para crecer</span>
            <h2 data-aos="fade-up">Tu empresa ya genera datos. <br><span class="gradient-text">Ahora conviértelos en
                    productividad.</span></h2>
            <p data-aos="fade-up">Conversemos hoy. Te mostramos en vivo cómo se vería tu operación automatizada.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="zoom-in">
                <a href="https://wa.me/573000000000" class="btn-gw-wa btn-xl"><i class="bi bi-whatsapp"></i> Hablar por
                    WhatsApp</a>
                <a href="{{ url('/') }}#cta" class="btn-gw btn-xl">Solicitar demostración <i
                        class="bi bi-arrow-right"></i></a>
                <a href="{{ url('/') }}#cta" class="btn-gw btn-xl"
                    style="background:linear-gradient(90deg,#06B6D4,#3B82F6);">Agendar asesoría gratuita</a>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>AOS.init({duration:800, easing:'ease-out-cubic', once:true, offset:80});</script>
@endsection
