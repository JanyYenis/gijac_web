@extends('layouts.index')

@section('imports')
    @vite(['resources/css/nosotros.css', 'resources/js/nosotros.js'])
@endsection

@section('content')
    <!-- HERO -->
    <header class="ab-hero">
        <div class="hero-orbs"><span></span><span></span><span></span></div>
        <canvas id="ab-brain"></canvas>
        <div class="container">
            <span class="section-eyebrow" data-aos="fade-up"><i class="bi bi-people-fill"></i> Sobre nosotros</span>
            <h1 data-aos="fade-up" data-aos-delay="100">Personas que transforman ideas en <span
                    class="gradient-text">soluciones tecnológicas</span></h1>
            <p class="lead" data-aos="fade-up" data-aos-delay="200">Conoce al equipo detrás de las soluciones que ayudan a
                empresas a crecer mediante automatización, inteligencia artificial y software personalizado.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="fade-up" data-aos-delay="300">
                <a href="#equipo" class="btn-gw btn-xl">Conoce nuestro equipo <i class="bi bi-arrow-down"></i></a>
                <a href="#historia" class="btn-gw-wa btn-xl" style="background:linear-gradient(90deg,#06B6D4,#3B82F6)"><i
                        class="bi bi-clock-history"></i> Ver nuestra historia</a>
            </div>
        </div>
    </header>

    <!-- HISTORIA -->
    <section id="historia" class="ab-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-eyebrow">Nuestra historia</span>
                <h2>De una idea a una <span class="gradient-text">empresa de tecnología</span></h2>
                <p class="sub mx-auto">Cada hito marca un paso hacia soluciones más inteligentes para nuestros clientes.</p>
            </div>
            <div class="ab-timeline">
                <div class="ab-tl-item" data-aos="fade-right"><span class="dot"></span>
                    <div class="ab-tl-card"><span class="year">2018</span>
                        <h4>Nace GIJAC WEB</h4>
                        <p>Comenzamos como un pequeño taller de desarrollo web orientado a Pymes.</p>
                        <div class="stats"><span>1 fundador</span><span>3 proyectos</span></div>
                    </div>
                </div>
                <div class="ab-tl-item" data-aos="fade-left"><span class="dot"></span>
                    <div class="ab-tl-card"><span class="year">2019</span>
                        <h4>Primer cliente corporativo</h4>
                        <p>Desarrollamos el sistema interno de una universidad nacional.</p>
                        <div class="stats"><span>+5.000 usuarios</span></div>
                    </div>
                </div>
                <div class="ab-tl-item" data-aos="fade-right"><span class="dot"></span>
                    <div class="ab-tl-card"><span class="year">2020</span>
                        <h4>Expansión de servicios</h4>
                        <p>Sumamos desarrollo móvil y firma digital al portafolio.</p>
                        <div class="stats"><span>iOS + Android</span><span>+12 clientes</span></div>
                    </div>
                </div>
                <div class="ab-tl-item" data-aos="fade-left"><span class="dot"></span>
                    <div class="ab-tl-card"><span class="year">2022</span>
                        <h4>Llega la IA</h4>
                        <p>Integramos modelos GPT y agentes IA en flujos de cliente.</p>
                        <div class="stats"><span>OpenAI</span><span>Agentes IA</span></div>
                    </div>
                </div>
                <div class="ab-tl-item" data-aos="fade-right"><span class="dot"></span>
                    <div class="ab-tl-card"><span class="year">2023</span>
                        <h4>Automatización con n8n</h4>
                        <p>Conectamos sistemas, APIs y WhatsApp en flujos visuales.</p>
                        <div class="stats"><span>+500 flujos</span></div>
                    </div>
                </div>
                <div class="ab-tl-item" data-aos="fade-left"><span class="dot"></span>
                    <div class="ab-tl-card"><span class="year">2024</span>
                        <h4>Nuevos productos</h4>
                        <p>Lanzamos productos SaaS propios para clínicas, viajes y universidades.</p>
                        <div class="stats"><span>3 productos</span><span>+90 clientes</span></div>
                    </div>
                </div>
                <div class="ab-tl-item" data-aos="fade-right"><span class="dot"></span>
                    <div class="ab-tl-card"><span class="year">2026</span>
                        <h4>Transformación digital total</h4>
                        <p>Acompañamos empresas completas en su salto al ecosistema digital con IA.</p>
                        <div class="stats"><span>+500 procesos automatizados</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MISION VISION -->
    <section class="ab-section" style="padding-top:60px">
        <div class="container">
            <div class="ab-mv">
                <div class="ab-mv-card mision" data-aos="fade-right">
                    <div class="sphere"></div>
                    <span class="ico"><i class="bi bi-bullseye"></i></span>
                    <h3>Nuestra misión</h3>
                    <p>Convertir procesos complejos en soluciones simples, usando inteligencia artificial, automatización y
                        software a la medida para que las empresas crezcan más rápido, ahorren tiempo y tomen mejores
                        decisiones.</p>
                </div>
                <div class="ab-mv-card vision" data-aos="fade-left">
                    <div class="sphere"></div>
                    <span class="ico"><i class="bi bi-eye"></i></span>
                    <h3>Nuestra visión</h3>
                    <p>Ser el aliado tecnológico de referencia en Latinoamérica para empresas que quieren transformarse
                        digitalmente con IA y automatización, construyendo un ecosistema donde tecnología y personas
                        trabajen en sintonía.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- VALORES -->
    <section class="ab-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-eyebrow">Nuestros valores</span>
                <h2>Lo que <span class="gradient-text">nos mueve</span></h2>
            </div>
            <div class="ab-values">
                <div class="ab-val-card" data-aos="fade-up">
                    <div class="ico"><i class="bi bi-stars"></i></div>
                    <h4>Innovación</h4>
                    <p>Probamos, aprendemos y aplicamos lo último en IA y automatización.</p>
                </div>
                <div class="ab-val-card" data-aos="fade-up" data-aos-delay="80">
                    <div class="ico"><i class="bi bi-hand-thumbs-up"></i></div>
                    <h4>Compromiso</h4>
                    <p>Acompañamos a nuestros clientes en cada paso, no solo entregamos código.</p>
                </div>
                <div class="ab-val-card" data-aos="fade-up" data-aos-delay="160">
                    <div class="ico"><i class="bi bi-patch-check"></i></div>
                    <h4>Calidad</h4>
                    <p>Buen diseño, código limpio y resultados medibles. Sin atajos.</p>
                </div>
                <div class="ab-val-card" data-aos="fade-up" data-aos-delay="240">
                    <div class="ico"><i class="bi bi-eye"></i></div>
                    <h4>Transparencia</h4>
                    <p>Reportes claros, tiempos reales y comunicación constante.</p>
                </div>
                <div class="ab-val-card" data-aos="fade-up" data-aos-delay="320">
                    <div class="ico"><i class="bi bi-arrow-up-right-circle"></i></div>
                    <h4>Evolución constante</h4>
                    <p>Nos formamos cada semana para llevar lo mejor a nuestros clientes.</p>
                </div>
                <div class="ab-val-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="ico"><i class="bi bi-people"></i></div>
                    <h4>Orientación al cliente</h4>
                    <p>Tu objetivo es nuestro objetivo. Punto.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- EQUIPO -->
    <section id="equipo" class="ab-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-eyebrow">Centro de operaciones digital</span>
                <h2>Conoce al <span class="gradient-text">equipo</span></h2>
                <p class="sub mx-auto">Cada integrante es un nodo de una red diseñada para resolver problemas reales con
                    tecnología.</p>
            </div>
            <div class="ab-team-stage" data-aos="zoom-in">
                <canvas id="teamNet"></canvas>
                <div class="ab-team-grid">
                    <div class="ab-member" data-id="cmunoz">
                        <div class="ab-avatar">CM</div>
                        <h5>Carlos Muñoz</h5><span class="role">CEO</span>
                        <div class="yrs">15+ años</div>
                        <div class="specs"><span>Estrategia</span><span>Producto</span></div>
                    </div>
                    <div class="ab-member" data-id="aramos">
                        <div class="ab-avatar">AR</div>
                        <h5>Andrea Ramos</h5><span class="role">Arquitecta Software</span>
                        <div class="yrs">10+ años</div>
                        <div class="specs"><span>Cloud</span><span>Microservicios</span></div>
                    </div>
                    <div class="ab-member" data-id="jvega">
                        <div class="ab-avatar">JV</div>
                        <h5>Juan Vega</h5><span class="role">Full Stack Dev</span>
                        <div class="yrs">7+ años</div>
                        <div class="specs"><span>Laravel</span><span>React</span></div>
                    </div>
                    <div class="ab-member" data-id="sgomez">
                        <div class="ab-avatar">SG</div>
                        <h5>Sara Gómez</h5><span class="role">Especialista IA</span>
                        <div class="yrs">6+ años</div>
                        <div class="specs"><span>LLMs</span><span>RAG</span></div>
                    </div>
                    <div class="ab-member" data-id="drojas">
                        <div class="ab-avatar">DR</div>
                        <h5>Daniel Rojas</h5><span class="role">UI/UX Designer</span>
                        <div class="yrs">8+ años</div>
                        <div class="specs"><span>Figma</span><span>Motion</span></div>
                    </div>
                    <div class="ab-member" data-id="lparra">
                        <div class="ab-avatar">LP</div>
                        <h5>Laura Parra</h5><span class="role">Automatización</span>
                        <div class="yrs">5+ años</div>
                        <div class="specs"><span>n8n</span><span>APIs</span></div>
                    </div>
                    <div class="ab-member" data-id="rcastro">
                        <div class="ab-avatar">RC</div>
                        <h5>Ricardo Castro</h5><span class="role">Analista Procesos</span>
                        <div class="yrs">9+ años</div>
                        <div class="specs"><span>BPMN</span><span>Six Sigma</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STACK TECH -->
    <section class="ab-section">
        <div class="container">
            <div class="text-center mb-4" data-aos="fade-up">
                <span class="section-eyebrow">Stack tecnológico</span>
                <h2>Tecnologías que <span class="gradient-text">dominamos</span></h2>
            </div>
            <div class="ab-stack" data-aos="fade-up">
                <div class="ab-tech"><i class="bi bi-code-slash"></i>Laravel</div>
                <div class="ab-tech"><i class="bi bi-filetype-php"></i>PHP</div>
                <div class="ab-tech"><i class="bi bi-filetype-py"></i>Python</div>
                <div class="ab-tech"><i class="bi bi-phone"></i>Flutter</div>
                <div class="ab-tech"><i class="bi bi-stars"></i>OpenAI</div>
                <div class="ab-tech"><i class="bi bi-box"></i>Docker</div>
                <div class="ab-tech"><i class="bi bi-diagram-3"></i>n8n</div>
                <div class="ab-tech"><i class="bi bi-whatsapp"></i>WhatsApp Business</div>
                <div class="ab-tech"><i class="bi bi-database"></i>MySQL</div>
                <div class="ab-tech"><i class="bi bi-database-fill"></i>PostgreSQL</div>
                <div class="ab-tech"><i class="bi bi-filetype-js"></i>JavaScript</div>
                <div class="ab-tech"><i class="bi bi-plug"></i>APIs REST</div>
                <div class="ab-tech"><i class="bi bi-textarea-t"></i>OCR</div>
                <div class="ab-tech"><i class="bi bi-cpu"></i>IA Generativa</div>
            </div>
        </div>
    </section>

    <!-- COMO TRABAJAMOS -->
    <section class="ab-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-eyebrow">Cómo trabajamos</span>
                <h2>De la idea a la <span class="gradient-text">implementación</span></h2>
            </div>
            <div class="ab-process">
                <div class="ab-step" data-aos="fade-up">
                    <div class="n">01</div>
                    <h5>Análisis</h5>
                    <p>Entendemos tu negocio y procesos.</p>
                </div>
                <div class="ab-step" data-aos="fade-up" data-aos-delay="80">
                    <div class="n">02</div>
                    <h5>Diseño</h5>
                    <p>Prototipos y arquitectura.</p>
                </div>
                <div class="ab-step" data-aos="fade-up" data-aos-delay="160">
                    <div class="n">03</div>
                    <h5>Desarrollo</h5>
                    <p>Código limpio y escalable.</p>
                </div>
                <div class="ab-step" data-aos="fade-up" data-aos-delay="240">
                    <div class="n">04</div>
                    <h5>Automatización</h5>
                    <p>n8n + IA + integraciones.</p>
                </div>
                <div class="ab-step" data-aos="fade-up" data-aos-delay="320">
                    <div class="n">05</div>
                    <h5>Implementación</h5>
                    <p>Despliegue y capacitación.</p>
                </div>
                <div class="ab-step" data-aos="fade-up" data-aos-delay="400">
                    <div class="n">06</div>
                    <h5>Soporte</h5>
                    <p>Monitoreo, mejoras y evolución.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CULTURA -->
    <section class="ab-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-eyebrow">Cultura GIJAC</span>
                <h2>Detrás de <span class="gradient-text">cada solución</span></h2>
            </div>
            <div class="ab-culture">
                <div class="pic" data-aos="zoom-in"
                    style="background-image:linear-gradient(180deg,transparent,rgba(5,8,22,.8)),url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&q=70')">
                    <span>Equipo en acción</span></div>
                <div class="pic" data-aos="zoom-in" data-aos-delay="80"
                    style="background-image:linear-gradient(180deg,transparent,rgba(5,8,22,.8)),url('https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&q=70')">
                    <span>Sesiones de discovery</span></div>
                <div class="pic" data-aos="zoom-in" data-aos-delay="160"
                    style="background-image:linear-gradient(180deg,transparent,rgba(5,8,22,.8)),url('https://images.unsplash.com/photo-1531482615713-2afd69097998?w=600&q=70')">
                    <span>Pair programming</span></div>
                <div class="pic" data-aos="zoom-in" data-aos-delay="240"
                    style="background-image:linear-gradient(180deg,transparent,rgba(5,8,22,.8)),url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=600&q=70')">
                    <span>Capacitación continua</span></div>
                <div class="pic" data-aos="zoom-in" data-aos-delay="320"
                    style="background-image:linear-gradient(180deg,transparent,rgba(5,8,22,.8)),url('https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&q=70')">
                    <span>Innovación con IA</span></div>
                <div class="pic" data-aos="zoom-in" data-aos-delay="400"
                    style="background-image:linear-gradient(180deg,transparent,rgba(5,8,22,.8)),url('https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&q=70')">
                    <span>Trabajo colaborativo</span></div>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="ab-section">
        <div class="container">
            <div class="ab-stats">
                <div class="ab-stat" data-aos="fade-up">
                    <h3 data-count="180">0</h3><span>Proyectos desarrollados</span>
                </div>
                <div class="ab-stat" data-aos="fade-up" data-aos-delay="80">
                    <h3 data-count="95">0</h3><span>Clientes atendidos</span>
                </div>
                <div class="ab-stat" data-aos="fade-up" data-aos-delay="160">
                    <h3 data-count="520">0</h3><span>Automatizaciones implementadas</span>
                </div>
                <div class="ab-stat" data-aos="fade-up" data-aos-delay="240">
                    <h3 data-count="42000">0</h3><span>Horas ahorradas</span>
                </div>
                <div class="ab-stat" data-aos="fade-up" data-aos-delay="320">
                    <h3 data-count="310">0</h3><span>Procesos digitalizados</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA FINAL -->
    <section id="cta-final" class="ab-cta">
        <canvas id="cityCta"></canvas>
        <div class="container">
            <span class="section-eyebrow" data-aos="fade-up">Conversemos</span>
            <h2 data-aos="fade-up">No desarrollamos software. <br><span class="gradient-text">Construimos soluciones que
                    ayudan a las empresas a crecer.</span></h2>
            <p data-aos="fade-up">Cuéntanos qué quieres lograr. Te mostramos en vivo cómo lo haríamos.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="zoom-in">
                <a href="https://wa.me/573000000000" class="btn-gw-wa btn-xl"><i class="bi bi-whatsapp"></i> Hablar por
                    WhatsApp</a>
                <a href="{{ url('/') }}#cta" class="btn-gw btn-xl">Solicitar asesoría <i class="bi bi-arrow-right"></i></a>
                <a href="servicios.html" class="btn-gw btn-xl"
                    style="background:linear-gradient(90deg,#06B6D4,#3B82F6)">Conocer nuestros servicios</a>
            </div>
        </div>
    </section>

    <!-- MODAL EQUIPO -->
    <div class="ab-modal" id="abModal" role="dialog" aria-modal="true">
        <div class="ab-modal-panel">
            <button class="ab-modal-close" data-bs-dismiss="modal" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="ab-modal-head">
                <div class="ab-modal-photo">--</div>
                <div class="ab-modal-info">
                    <h3 class="m-name">Nombre</h3>
                    <span class="mrole m-role">Cargo</span>
                    <p class="m-bio">Bio</p>
                    <div class="ab-social">
                        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" aria-label="GitHub"><i class="bi bi-github"></i></a>
                        <a href="#" aria-label="Portafolio"><i class="bi bi-globe"></i></a>
                    </div>
                </div>
            </div>
            <div class="ab-tabs">
                <button class="active" data-tab="tabPerfil">Perfil Profesional</button>
                <button data-tab="tabExp">Experiencia</button>
                <button data-tab="tabTech">Tecnologías &amp; Certificaciones</button>
            </div>
            <div class="ab-tab-content">
                <div class="ab-tab-pane active" id="tabPerfil"></div>
                <div class="ab-tab-pane" id="tabExp"></div>
                <div class="ab-tab-pane" id="tabTech"></div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>AOS.init({duration:800,easing:'ease-out-cubic',once:true,offset:80});</script>
@endsection
