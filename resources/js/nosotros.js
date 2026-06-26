/* GIJAC WEB - Nosotros */
$(function () {
    $('#year').text(new Date().getFullYear());

    /* HERO - Three.js brain + particles */
    (function brain() {
        const canvas = document.getElementById('ab-brain'); if (!canvas || typeof THREE === 'undefined') return;
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(60, canvas.clientWidth / canvas.clientHeight, .1, 1000);
        camera.position.z = 8;
        const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
        function resize() { renderer.setSize(canvas.clientWidth, canvas.clientHeight, false); camera.aspect = canvas.clientWidth / canvas.clientHeight; camera.updateProjectionMatrix() }
        resize(); window.addEventListener('resize', resize);

        // brain wireframe
        const geo = new THREE.IcosahedronGeometry(2.2, 3);
        const mat = new THREE.MeshBasicMaterial({ color: 0x3B82F6, wireframe: true, transparent: true, opacity: .35 });
        const brain = new THREE.Mesh(geo, mat); scene.add(brain);
        const geo2 = new THREE.IcosahedronGeometry(2.5, 2);
        const mat2 = new THREE.MeshBasicMaterial({ color: 0x8B5CF6, wireframe: true, transparent: true, opacity: .2 });
        const shell = new THREE.Mesh(geo2, mat2); scene.add(shell);

        // particles
        const pGeo = new THREE.BufferGeometry();
        const N = 600, pos = new Float32Array(N * 3);
        for (let i = 0; i < N; i++) { pos[i * 3] = (Math.random() - .5) * 16; pos[i * 3 + 1] = (Math.random() - .5) * 10; pos[i * 3 + 2] = (Math.random() - .5) * 16 }
        pGeo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
        const pMat = new THREE.PointsMaterial({ color: 0x06B6D4, size: .03, transparent: true, opacity: .7 });
        scene.add(new THREE.Points(pGeo, pMat));

        let mx = 0, my = 0;
        canvas.addEventListener('mousemove', e => { const r = canvas.getBoundingClientRect(); mx = ((e.clientX - r.left) / r.width - .5) * 2; my = ((e.clientY - r.top) / r.height - .5) * 2 });
        function loop() { requestAnimationFrame(loop); brain.rotation.y += .003 + mx * .005; brain.rotation.x += .002 + my * .003; shell.rotation.y -= .002; shell.rotation.x += .001; renderer.render(scene, camera) }
        loop();
    })();

    /* TEAM NETWORK BG canvas */
    (function teamNet() {
        const c = document.getElementById('teamNet'); if (!c) return;
        const ctx = c.getContext('2d');
        function size() { c.width = c.clientWidth; c.height = c.clientHeight }
        size(); window.addEventListener('resize', size);
        const N = 60, nodes = Array.from({ length: N }, () => ({ x: Math.random() * c.width, y: Math.random() * c.height, vx: (Math.random() - .5) * .3, vy: (Math.random() - .5) * .3 }));
        function draw() {
            ctx.clearRect(0, 0, c.width, c.height);
            nodes.forEach(n => { n.x += n.vx; n.y += n.vy; if (n.x < 0 || n.x > c.width) n.vx *= -1; if (n.y < 0 || n.y > c.height) n.vy *= -1 });
            for (let i = 0; i < N; i++)for (let j = i + 1; j < N; j++) {
                const dx = nodes[i].x - nodes[j].x, dy = nodes[i].y - nodes[j].y, d = Math.hypot(dx, dy);
                if (d < 140) { ctx.strokeStyle = 'rgba(59,130,246,' + (1 - d / 140) * .25 + ')'; ctx.lineWidth = 1; ctx.beginPath(); ctx.moveTo(nodes[i].x, nodes[i].y); ctx.lineTo(nodes[j].x, nodes[j].y); ctx.stroke() }
            }
            nodes.forEach(n => { ctx.fillStyle = 'rgba(139,92,246,.6)'; ctx.beginPath(); ctx.arc(n.x, n.y, 1.6, 0, Math.PI * 2); ctx.fill() });
            requestAnimationFrame(draw);
        } draw();
    })();

    /* CTA city canvas */
    (function city() {
        const c = document.getElementById('cityCta'); if (!c) return;
        const ctx = c.getContext('2d');
        function size() { c.width = c.clientWidth; c.height = c.clientHeight }
        size(); window.addEventListener('resize', size);
        function draw() {
            ctx.clearRect(0, 0, c.width, c.height);
            const cx = c.width / 2, cy = c.height / 2;
            // logo center
            const g = ctx.createRadialGradient(cx, cy, 0, cx, cy, 80);
            g.addColorStop(0, 'rgba(59,130,246,.6)'); g.addColorStop(1, 'rgba(59,130,246,0)');
            ctx.fillStyle = g; ctx.beginPath(); ctx.arc(cx, cy, 80, 0, Math.PI * 2); ctx.fill();
            // skyline lines converging
            const t = Date.now() * .0005;
            for (let i = 0; i < 40; i++) {
                const a = (i / 40) * Math.PI * 2 + t;
                const r = Math.min(c.width, c.height) / 2;
                const x = cx + Math.cos(a) * r, y = cy + Math.sin(a) * r;
                ctx.strokeStyle = 'rgba(6,182,212,' + (.1 + Math.abs(Math.sin(a * 3 + t * 4)) * .3) + ')';
                ctx.lineWidth = 1; ctx.beginPath(); ctx.moveTo(cx, cy); ctx.lineTo(x, y); ctx.stroke();
            }
            requestAnimationFrame(draw);
        } draw();
    })();

    /* COUNTERS */
    function countUp($el, end) { let s = 0; const dur = 2000, start = performance.now(); function step(t) { const p = Math.min((t - start) / dur, 1); $el.text(Math.floor(s + (end - s) * p).toLocaleString('es')); if (p < 1) requestAnimationFrame(step) } requestAnimationFrame(step) }
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { countUp($(e.target), +e.target.dataset.count); io.unobserve(e.target) } }), { threshold: .4 });
    document.querySelectorAll('[data-count]').forEach(el => io.observe(el));

    /* TEAM MODAL */
    const TEAM = {
        cmunoz: { name: 'Carlos Muñoz', role: 'Director General / CEO', avatar: 'CM', bio: 'Líder visionario con más de 15 años transformando empresas a través de la tecnología. Apasionado por la inteligencia artificial aplicada y la automatización empresarial.', exp: [{ t: 'CEO · GIJAC WEB', d: '2018 — presente' }, { t: 'Director TI · Multinacional Retail', d: '2012 — 2018' }], edu: [{ t: 'MBA · Innovación Digital', d: 'INALDE' }, { t: 'Ing. de Sistemas', d: 'Universidad Nacional' }], skills: [['Estrategia digital', 95], ['Liderazgo', 98], ['IA aplicada', 88], ['Producto', 92]], tech: ['Estrategia', 'Producto', 'IA', 'Cloud', 'SaaS'], certs: ['PMP', 'AWS Cloud Practitioner', 'OpenAI Specialist'], langs: ['Español · nativo', 'Inglés · C1'] },
        aramos: { name: 'Andrea Ramos', role: 'Arquitecta de Software', avatar: 'AR', bio: 'Diseña sistemas escalables y resilientes. Especialista en microservicios, cloud y arquitecturas event-driven.', exp: [{ t: 'Arquitecta Sr · GIJAC WEB', d: '2020 — presente' }, { t: 'Tech Lead · Fintech', d: '2016 — 2020' }], edu: [{ t: 'M.Sc. Ingeniería de Software', d: 'Uniandes' }], skills: [['Arquitectura cloud', 96], ['Microservicios', 94], ['DevOps', 88], ['PostgreSQL', 92]], tech: ['AWS', 'Docker', 'Kubernetes', 'PostgreSQL', 'Redis', 'RabbitMQ'], certs: ['AWS Solutions Architect', 'CKA'], langs: ['Español', 'Inglés C1'] },
        jvega: { name: 'Juan Vega', role: 'Full Stack Developer', avatar: 'JV', bio: 'Construye experiencias web rápidas y mantenibles, end-to-end. Enfoque en performance y DX.', exp: [{ t: 'Full Stack · GIJAC WEB', d: '2021 — presente' }, { t: 'Frontend Dev · Agencia', d: '2018 — 2021' }], edu: [{ t: 'Ing. de Software', d: 'EAFIT' }], skills: [['Laravel / PHP', 94], ['React / Next', 90], ['Flutter', 82], ['MySQL', 88]], tech: ['Laravel', 'PHP', 'React', 'Flutter', 'MySQL', 'TailwindCSS'], certs: ['Laravel Certified', 'Flutter Bootcamp'], langs: ['Español', 'Inglés B2'] },
        sgomez: { name: 'Sara Gómez', role: 'Especialista en IA', avatar: 'SG', bio: 'Implementa modelos LLM, RAG y agentes IA para resolver problemas reales en empresas.', exp: [{ t: 'AI Engineer · GIJAC WEB', d: '2022 — presente' }], edu: [{ t: 'M.Sc. Inteligencia Artificial', d: 'UPM (España)' }], skills: [['LLMs / OpenAI', 96], ['RAG / Vector DB', 92], ['Python', 95], ['n8n + IA', 88]], tech: ['OpenAI', 'LangChain', 'Python', 'Pinecone', 'n8n', 'Hugging Face'], certs: ['DeepLearning.AI · LLM', 'OpenAI API Specialist'], langs: ['Español', 'Inglés C1'] },
        drojas: { name: 'Daniel Rojas', role: 'UI/UX Designer', avatar: 'DR', bio: 'Diseña interfaces premium centradas en la persona, con foco en conversión y usabilidad.', exp: [{ t: 'Lead Designer · GIJAC WEB', d: '2021 — presente' }], edu: [{ t: 'Diseño Gráfico', d: 'Javeriana' }], skills: [['Figma', 98], ['UX research', 88], ['Motion', 82], ['Design systems', 92]], tech: ['Figma', 'Framer', 'Lottie', 'Webflow', 'Adobe Suite'], certs: ['Nielsen Norman UX', 'Interaction Design Foundation'], langs: ['Español', 'Inglés B2'] },
        lparra: { name: 'Laura Parra', role: 'Especialista en Automatización', avatar: 'LP', bio: 'Conecta APIs, sistemas y datos con flujos n8n que ahorran cientos de horas al mes.', exp: [{ t: 'Automation Lead · GIJAC WEB', d: '2022 — presente' }], edu: [{ t: 'Ing. Industrial', d: 'Universidad Distrital' }], skills: [['n8n', 96], ['Integraciones API', 94], ['WhatsApp API', 92], ['Python', 82]], tech: ['n8n', 'Zapier', 'WhatsApp Cloud API', 'REST', 'Webhooks'], certs: ['n8n Community Expert', 'Meta Business'], langs: ['Español', 'Inglés B2'] },
        rcastro: { name: 'Ricardo Castro', role: 'Analista de Procesos', avatar: 'RC', bio: 'Mapea operaciones complejas y las traduce en soluciones digitales medibles.', exp: [{ t: 'Process Analyst · GIJAC WEB', d: '2020 — presente' }], edu: [{ t: 'Ing. de Procesos', d: 'EIA' }], skills: [['BPMN', 95], ['Análisis de datos', 88], ['Lean Six Sigma', 90], ['SQL', 82]], tech: ['BPMN', 'Lucidchart', 'Power BI', 'SQL'], certs: ['Lean Six Sigma Green Belt', 'BPM Specialist'], langs: ['Español', 'Inglés B2'] }
    };

    function openModal(id) {
        const p = TEAM[id]; if (!p) return;
        const $m = $('#abModal');
        $m.find('.ab-modal-photo').text(p.avatar);
        $m.find('.m-name').text(p.name);
        $m.find('.m-role').text(p.role);
        $m.find('.m-bio').text(p.bio);
        // tabs
        const exp = p.exp.map(x => `<div class="ab-cv-item"><strong>${x.t}</strong><small>${x.d}</small></div>`).join('');
        const edu = p.edu.map(x => `<div class="ab-cv-item"><strong>${x.t}</strong><small>${x.d}</small></div>`).join('');
        const skills = p.skills.map(x => `<div class="ab-skill"><div class="ab-skill-head"><span>${x[0]}</span><span>${x[1]}%</span></div><div class="ab-skill-bar"><i style="width:0"></i></div></div>`).join('');
        const tech = p.tech.map(t => `<span>${t}</span>`).join('');
        const certs = p.certs.map(t => `<span>${t}</span>`).join('');
        const langs = p.langs.map(t => `<span>${t}</span>`).join('');
        $('#tabPerfil').html(`<div class="ab-cv-row"><h5>Resumen profesional</h5><p style="color:#cbd5e1">${p.bio}</p></div><div class="ab-cv-row"><h5>Habilidades</h5>${skills}</div>`);
        $('#tabExp').html(`<div class="ab-cv-row"><h5>Experiencia laboral</h5>${exp}</div><div class="ab-cv-row"><h5>Educación</h5>${edu}</div>`);
        $('#tabTech').html(`<div class="ab-cv-row"><h5>Tecnologías dominadas</h5><div class="ab-badges">${tech}</div></div><div class="ab-cv-row"><h5>Certificaciones</h5><div class="ab-badges">${certs}</div></div><div class="ab-cv-row"><h5>Idiomas</h5><div class="ab-badges">${langs}</div></div>`);
        $m.addClass('open');
        $('body').css('overflow', 'hidden');
        // animar barras
        setTimeout(() => $m.find('.ab-skill-bar i').each(function (i) { const w = p.skills[i][1]; $(this).css('width', w + '%') }), 200);
        // primera tab activa
        $('.ab-tabs button').removeClass('active').first().addClass('active');
        $('.ab-tab-pane').removeClass('active'); $('#tabPerfil').addClass('active');
    }
    function closeModal() { $('#abModal').removeClass('open'); $('body').css('overflow', '') }
    $(document).on('click', '.ab-member', function () { openModal($(this).data('id')) });
    $(document).on('click', '.ab-modal-close, .ab-modal', function (e) { if (e.target === this) closeModal() });
    $(document).on('keydown', e => { if (e.key === 'Escape') closeModal() });
    $(document).on('click', '.ab-tabs button', function () {
        const t = $(this).data('tab');
        $('.ab-tabs button').removeClass('active'); $(this).addClass('active');
        $('.ab-tab-pane').removeClass('active'); $('#' + t).addClass('active');
    });
});
