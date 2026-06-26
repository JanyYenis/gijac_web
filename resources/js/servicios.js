/* GIJAC WEB — Servicios: Three.js brain, n8n canvas, phone slider, city CTA */
$(function () {

    /* ============ HERO BRAIN (Three.js) ============ */
    (function () {
        const canvas = document.getElementById('sv-brain');
        if (!canvas || typeof THREE === 'undefined') return;
        const scene = new THREE.Scene();
        scene.fog = new THREE.FogExp2(0x050816, 0.022);
        const camera = new THREE.PerspectiveCamera(60, canvas.clientWidth / canvas.clientHeight, 0.1, 200);
        camera.position.set(0, 0, 32);
        const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);
        renderer.setClearColor(0x000000, 0);

        const group = new THREE.Group(); scene.add(group);
        const colors = [0x3B82F6, 0x8B5CF6, 0x06B6D4, 0x67e8f9];
        const NODES = []; const N = 180;
        const geo = new THREE.SphereGeometry(0.16, 10, 10);
        // brain-ish shape: spheroid
        for (let i = 0; i < N; i++) {
            const m = new THREE.MeshBasicMaterial({ color: colors[i % colors.length], transparent: true, opacity: .85 });
            const s = new THREE.Mesh(geo, m);
            const u = Math.random(), v = Math.random();
            const theta = 2 * Math.PI * u, phi = Math.acos(2 * v - 1);
            const r = 10 + Math.random() * 1.6;
            s.position.set(
                r * Math.sin(phi) * Math.cos(theta) * 1.3,
                r * Math.sin(phi) * Math.sin(theta) * 0.95,
                r * Math.cos(phi) * 1.0
            );
            s.userData = { base: s.position.clone(), p: Math.random() * Math.PI * 2, sp: .3 + Math.random() * .6 };
            group.add(s); NODES.push(s);
        }
        // satellite icons positions (outer)
        const ICONS = []; const labels = ['WA', 'IA', 'APP', 'WEB', 'API', 'n8n', 'DB', 'FRM'];
        for (let i = 0; i < labels.length; i++) {
            const a = (i / labels.length) * Math.PI * 2;
            const R = 18;
            const m = new THREE.MeshBasicMaterial({ color: 0x67e8f9 });
            const s = new THREE.Mesh(new THREE.SphereGeometry(.35, 16, 16), m);
            s.position.set(Math.cos(a) * R, Math.sin(a) * R * 0.55, (Math.random() - .5) * 4);
            group.add(s); ICONS.push(s);
        }
        // lines: each node to nearest few + icons radiating
        const linePos = []; const pairs = [];
        for (let i = 0; i < NODES.length; i++) {
            for (let j = i + 1; j < NODES.length; j++) {
                if (NODES[i].position.distanceTo(NODES[j].position) < 3.2) {
                    linePos.push(NODES[i].position.x, NODES[i].position.y, NODES[i].position.z,
                        NODES[j].position.x, NODES[j].position.y, NODES[j].position.z);
                    pairs.push([i, j]);
                }
            }
        }
        ICONS.forEach((ic) => {
            const nearest = NODES[Math.floor(Math.random() * NODES.length)];
            linePos.push(ic.position.x, ic.position.y, ic.position.z,
                nearest.position.x, nearest.position.y, nearest.position.z);
            pairs.push([-1, -1]); // skip update
        });
        const lg = new THREE.BufferGeometry();
        lg.setAttribute('position', new THREE.Float32BufferAttribute(linePos, 3));
        const lm = new THREE.LineBasicMaterial({ color: 0x8B5CF6, transparent: true, opacity: .22 });
        const lines = new THREE.LineSegments(lg, lm); group.add(lines);

        // particles
        const pCount = 500; const pPos = new Float32Array(pCount * 3);
        for (let i = 0; i < pCount; i++) { pPos[i * 3] = (Math.random() - .5) * 70; pPos[i * 3 + 1] = (Math.random() - .5) * 40; pPos[i * 3 + 2] = (Math.random() - .5) * 40 - 10; }
        const pg = new THREE.BufferGeometry(); pg.setAttribute('position', new THREE.Float32BufferAttribute(pPos, 3));
        const particles = new THREE.Points(pg, new THREE.PointsMaterial({ color: 0x06B6D4, size: .07, transparent: true, opacity: .6 }));
        scene.add(particles);

        const mouse = { x: 0, y: 0, tx: 0, ty: 0 };
        window.addEventListener('mousemove', e => { mouse.tx = (e.clientX / innerWidth - .5) * 2; mouse.ty = (e.clientY / innerHeight - .5) * 2; });
        let scrollZ = 32;
        window.addEventListener('scroll', () => {
            const y = Math.min(1, window.scrollY / 600);
            scrollZ = 32 - y * 10;
        });
        function resize() {
            const w = canvas.clientWidth, h = canvas.clientHeight;
            renderer.setSize(w, h, false); camera.aspect = w / h; camera.updateProjectionMatrix();
        }
        window.addEventListener('resize', resize); resize();
        const clock = new THREE.Clock();
        (function loop() {
            const t = clock.getElapsedTime();
            mouse.x += (mouse.tx - mouse.x) * .04; mouse.y += (mouse.ty - mouse.y) * .04;
            group.rotation.y = t * 0.06 + mouse.x * 0.35;
            group.rotation.x = mouse.y * 0.18;
            camera.position.z += (scrollZ - camera.position.z) * .05;
            NODES.forEach(n => {
                n.userData.p += 0.04 * n.userData.sp;
                const s = 1 + Math.sin(n.userData.p) * .25; n.scale.setScalar(s);
                n.position.y = n.userData.base.y + Math.sin(t * n.userData.sp + n.userData.p) * .25;
                n.material.opacity = .55 + Math.sin(n.userData.p) * .3;
            });
            const pos = lines.geometry.attributes.position.array;
            for (let k = 0; k < pairs.length; k++) {
                const [a, b] = pairs[k]; if (a < 0) continue;
                pos[k * 6] = NODES[a].position.x; pos[k * 6 + 1] = NODES[a].position.y; pos[k * 6 + 2] = NODES[a].position.z;
                pos[k * 6 + 3] = NODES[b].position.x; pos[k * 6 + 4] = NODES[b].position.y; pos[k * 6 + 5] = NODES[b].position.z;
            }
            lines.geometry.attributes.position.needsUpdate = true;
            particles.rotation.y = t * 0.02;
            renderer.render(scene, camera);
            requestAnimationFrame(loop);
        })();
    })();

    /* ============ n8n CANVAS FLOWS ============ */
    (function () {
        const cv = document.getElementById('n8nCanvas');
        if (!cv) return;
        const ctx = cv.getContext('2d');
        let W, H, dpr = devicePixelRatio || 1;
        const FLOWS = {
            ventas: ['Form', 'IA', 'WhatsApp', 'CRM', 'Email', 'Reporte'],
            rh: ['Postulación', 'IA', 'Validación', 'Firma', 'Contrato', 'Onboarding'],
            uni: ['Inscripción', 'Pago', 'Firma digital', 'PDF', 'Archivo', 'Notificación'],
            clinica: ['Reserva', 'IA', 'Recordatorio WA', 'Historia', 'Factura', 'Reporte'],
            viajes: ['Cotización', 'Reserva', 'Pago', 'Factura', 'Confirmación WA', 'Voucher']
        };
        let nodes = []; let current = 'ventas';
        function build(key) {
            const labels = FLOWS[key]; nodes = [];
            W = cv.width = cv.offsetWidth * dpr; H = cv.height = cv.offsetHeight * dpr;
            const padX = 70 * dpr, padY = H / 2;
            const gap = (W - padX * 2) / (labels.length - 1);
            labels.forEach((l, i) => {
                const y = padY + (i % 2 === 0 ? -50 * dpr : 50 * dpr);
                nodes.push({ x: padX + gap * i, y, label: l, c: ['#3B82F6', '#8B5CF6', '#06B6D4', '#22c55e', '#f59e0b', '#ec4899'][i % 6] });
            });
        }
        function draw(t) {
            ctx.clearRect(0, 0, W, H);
            // grid
            ctx.strokeStyle = 'rgba(139,92,246,.06)'; ctx.lineWidth = 1;
            for (let x = 0; x < W; x += 30 * dpr) { ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, H); ctx.stroke(); }
            for (let y = 0; y < H; y += 30 * dpr) { ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.stroke(); }
            // links
            for (let i = 0; i < nodes.length - 1; i++) {
                const a = nodes[i], b = nodes[i + 1];
                const mx = (a.x + b.x) / 2;
                ctx.strokeStyle = 'rgba(139,92,246,.5)'; ctx.lineWidth = 2 * dpr;
                ctx.beginPath(); ctx.moveTo(a.x, a.y);
                ctx.bezierCurveTo(mx, a.y, mx, b.y, b.x, b.y); ctx.stroke();
                // travelling pulse
                const p = ((t * 0.0009 + i * 0.18) % 1);
                // approx bezier point
                const u = 1 - p;
                const x = u * u * u * a.x + 3 * u * u * p * mx + 3 * u * p * p * mx + p * p * p * b.x;
                const y = u * u * u * a.y + 3 * u * u * p * a.y + 3 * u * p * p * b.y + p * p * p * b.y;
                ctx.fillStyle = '#67e8f9';
                ctx.beginPath(); ctx.arc(x, y, 4 * dpr, 0, Math.PI * 2); ctx.fill();
            }
            // nodes
            nodes.forEach(n => {
                const r = 26 * dpr;
                const grad = ctx.createRadialGradient(n.x, n.y, 2, n.x, n.y, r * 2.4);
                grad.addColorStop(0, n.c + 'cc'); grad.addColorStop(1, n.c + '00');
                ctx.fillStyle = grad; ctx.beginPath(); ctx.arc(n.x, n.y, r * 2.4, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#0b1120'; ctx.strokeStyle = n.c; ctx.lineWidth = 2 * dpr;
                ctx.beginPath(); ctx.roundRect ? ctx.roundRect(n.x - r, n.y - r * .55, r * 2, r * 1.1, 10 * dpr) : ctx.rect(n.x - r, n.y - r * .55, r * 2, r * 1.1);
                ctx.fill(); ctx.stroke();
                ctx.fillStyle = '#fff'; ctx.font = (11 * dpr) + 'px Inter,sans-serif';
                ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.fillText(n.label, n.x, n.y);
            });
            requestAnimationFrame(draw);
        }
        build(current);
        requestAnimationFrame(draw);
        window.addEventListener('resize', () => build(current));
        $('.n8n-tabs button').on('click', function () {
            $('.n8n-tabs button').removeClass('active'); $(this).addClass('active');
            current = $(this).data('flow'); build(current);
        });
    })();

    /* ============ CHATBOT MOCK ============ */
    (function () {
        const $box = $('#chatbotBox'); if (!$box.length) return;
        const flow = [
            { t: 'in', body: 'Hola, ¿qué planes tienen para mi empresa?' },
            { t: 'bot', body: '¡Hola! Soy GIA, tu asistente IA. ¿Qué área quieres optimizar primero?' },
            { t: 'in', body: 'Ventas por WhatsApp' },
            { t: 'bot', body: 'Perfecto. Te muestro 3 automatizaciones que conectan WhatsApp con tu CRM en menos de 7 días.' },
        ];
        function play() {
            $box.empty();
            flow.forEach((m, i) => {
                setTimeout(() => {
                    $('<div>').addClass('sv-bubble ' + (m.t === 'bot' ? 'bot' : '')).text(m.body).appendTo($box);
                    $box.scrollTop($box[0].scrollHeight);
                }, i * 1200 + 300);
            });
        }
        const obs = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { play(); setInterval(play, 8000); obs.disconnect(); } }), { threshold: .3 });
        obs.observe($box[0]);
    })();

    /* ============ PHONE SLIDER ============ */
    (function () {
        const $slides = $('.sv-phone .slide'); if (!$slides.length) return;
        let i = 0;
        setInterval(() => {
            $slides.removeClass('active').eq(i % $slides.length).addClass('active');
            i++;
        }, 2200);
    })();

    /* ============ CITY CTA (canvas skyline) ============ */
    (function () {
        const cv = document.getElementById('cityCanvas'); if (!cv) return;
        const ctx = cv.getContext('2d'); let W, H, dpr = devicePixelRatio || 1;
        let buildings = []; let particles = [];
        function init() {
            W = cv.width = cv.offsetWidth * dpr; H = cv.height = cv.offsetHeight * dpr;
            buildings = []; let x = 0;
            while (x < W) {
                const w = (20 + Math.random() * 50) * dpr;
                const h = (80 + Math.random() * 240) * dpr;
                buildings.push({ x, w, h, c: Math.random() < .5 ? '#3B82F6' : '#8B5CF6' });
                x += w + 2 * dpr;
            }
            particles = Array.from({ length: 120 }, () => ({
                x: Math.random() * W, y: Math.random() * H * .6, vy: -.2 - Math.random() * .6,
                r: Math.random() * 1.6 + .3, c: ['#67e8f9', '#8B5CF6', '#3B82F6'][Math.floor(Math.random() * 3)]
            }));
        }
        function draw(t) {
            ctx.clearRect(0, 0, W, H);
            // sky gradient handled by CSS
            // particles rising
            particles.forEach(p => {
                p.y += p.vy; if (p.y < 0) { p.y = H * .7; p.x = Math.random() * W; }
                ctx.fillStyle = p.c; ctx.globalAlpha = .7;
                ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2); ctx.fill();
            });
            ctx.globalAlpha = 1;
            // buildings
            buildings.forEach(b => {
                const y = H - b.h;
                const grad = ctx.createLinearGradient(0, y, 0, H);
                grad.addColorStop(0, b.c); grad.addColorStop(1, '#050816');
                ctx.fillStyle = grad; ctx.fillRect(b.x, y, b.w, b.h);
                // windows
                ctx.fillStyle = '#67e8f9';
                for (let wy = y + 8 * dpr; wy < H - 6 * dpr; wy += 10 * dpr) {
                    for (let wx = b.x + 4 * dpr; wx < b.x + b.w - 4 * dpr; wx += 8 * dpr) {
                        ctx.globalAlpha = (Math.sin(t * 0.002 + wx * 0.1 + wy * 0.07) > 0.5) ? .8 : .15;
                        ctx.fillRect(wx, wy, 3 * dpr, 3 * dpr);
                    }
                }
                ctx.globalAlpha = 1;
            });
            // converging beams toward center top
            const cx = W / 2, cy = H * .25;
            ctx.strokeStyle = 'rgba(103,232,249,.25)'; ctx.lineWidth = 1 * dpr;
            for (let i = 0; i < 20; i++) {
                const bx = (i / 20) * W; const by = H * .7 + Math.sin(t * 0.001 + i) * 20;
                ctx.beginPath(); ctx.moveTo(bx, by); ctx.lineTo(cx, cy); ctx.stroke();
            }
            // glow at center
            const g = ctx.createRadialGradient(cx, cy, 2, cx, cy, 80 * dpr);
            g.addColorStop(0, 'rgba(139,92,246,.8)'); g.addColorStop(1, 'rgba(139,92,246,0)');
            ctx.fillStyle = g; ctx.beginPath(); ctx.arc(cx, cy, 80 * dpr, 0, Math.PI * 2); ctx.fill();
            requestAnimationFrame(draw);
        }
        init(); requestAnimationFrame(draw);
        window.addEventListener('resize', init);
    })();

    $('#year').text(new Date().getFullYear());
});
