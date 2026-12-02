/* GIJAC WEB — Login premium */
$(function () {
    if (window.AOS) AOS.init({ duration: 800, once: true, offset: 30 });
    $('#year').text(new Date().getFullYear());

    /* ===== Three.js neural background ===== */
    (function () {
        const canvas = document.getElementById('loginNeural');
        if (!canvas || typeof THREE === 'undefined') return;
        if (window.innerWidth < 768) return; // skip on mobile for perf

        const scene = new THREE.Scene();
        scene.fog = new THREE.FogExp2(0x03060f, 0.022);
        const camera = new THREE.PerspectiveCamera(60, innerWidth / innerHeight, 0.1, 1000);
        camera.position.set(0, 0, 30);
        const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
        renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
        renderer.setSize(innerWidth, innerHeight, false);
        renderer.setClearColor(0x000000, 0);

        const group = new THREE.Group(); scene.add(group);
        const colors = [0x3B82F6, 0x22d3ee, 0x1e90ff, 0x8B5CF6];
        const NODES = [];
        const geo = new THREE.SphereGeometry(0.14, 10, 10);
        const N = 130;
        for (let i = 0; i < N; i++) {
            const m = new THREE.MeshBasicMaterial({ color: colors[i % colors.length], transparent: true, opacity: .85 });
            const s = new THREE.Mesh(geo, m);
            const r = 14 + Math.random() * 10;
            const th = Math.random() * Math.PI * 2;
            const ph = Math.acos(2 * Math.random() - 1);
            s.position.set(
                r * Math.sin(ph) * Math.cos(th),
                r * Math.sin(ph) * Math.sin(th) * 0.6,
                r * Math.cos(ph) * 0.7
            );
            s.userData = { base: s.position.clone(), sp: .3 + Math.random() * .6, p: Math.random() * Math.PI * 2 };
            group.add(s); NODES.push(s);
        }
        const linePos = [], pairs = [];
        for (let i = 0; i < NODES.length; i++) {
            for (let j = i + 1; j < NODES.length; j++) {
                if (NODES[i].position.distanceTo(NODES[j].position) < 5.5) {
                    linePos.push(NODES[i].position.x, NODES[i].position.y, NODES[i].position.z);
                    linePos.push(NODES[j].position.x, NODES[j].position.y, NODES[j].position.z);
                    pairs.push([i, j]);
                }
            }
        }
        const lg = new THREE.BufferGeometry();
        lg.setAttribute('position', new THREE.Float32BufferAttribute(linePos, 3));
        const lines = new THREE.LineSegments(lg, new THREE.LineBasicMaterial({ color: 0x3B82F6, transparent: true, opacity: .2 }));
        group.add(lines);

        const mouse = { x: 0, y: 0, tx: 0, ty: 0 };
        window.addEventListener('mousemove', e => {
            mouse.tx = (e.clientX / innerWidth - .5) * 2;
            mouse.ty = (e.clientY / innerHeight - .5) * 2;
        });
        function resize() {
            renderer.setSize(innerWidth, innerHeight, false);
            camera.aspect = innerWidth / innerHeight;
            camera.updateProjectionMatrix();
        }
        window.addEventListener('resize', resize);

        const clock = new THREE.Clock();
        (function loop() {
            const t = clock.getElapsedTime();
            mouse.x += (mouse.tx - mouse.x) * .04;
            mouse.y += (mouse.ty - mouse.y) * .04;
            group.rotation.y = t * 0.05 + mouse.x * 0.3;
            group.rotation.x = mouse.y * 0.18;
            NODES.forEach(n => {
                n.userData.p += .04 * n.userData.sp;
                const s = 1 + Math.sin(n.userData.p) * .25;
                n.scale.setScalar(s);
                n.position.y = n.userData.base.y + Math.sin(t * n.userData.sp + n.userData.p) * .3;
                n.material.opacity = .55 + Math.sin(n.userData.p) * .3;
            });
            const arr = lines.geometry.attributes.position.array;
            for (let k = 0; k < pairs.length; k++) {
                const [a, b] = pairs[k];
                arr[k * 6] = NODES[a].position.x; arr[k * 6 + 1] = NODES[a].position.y; arr[k * 6 + 2] = NODES[a].position.z;
                arr[k * 6 + 3] = NODES[b].position.x; arr[k * 6 + 4] = NODES[b].position.y; arr[k * 6 + 5] = NODES[b].position.z;
            }
            lines.geometry.attributes.position.needsUpdate = true;
            renderer.render(scene, camera);
            requestAnimationFrame(loop);
        })();
    })();

    /* ===== Lightweight particles overlay ===== */
    (function () {
        const cv = document.getElementById('loginParticles');
        if (!cv) return;
        const ctx = cv.getContext('2d');
        let W, H, parts = [];
        function resize() {
            W = cv.width = innerWidth;
            H = cv.height = innerHeight;
            const count = Math.min(80, Math.floor(W * H / 24000));
            parts = Array.from({ length: count }, () => ({
                x: Math.random() * W, y: Math.random() * H,
                vx: (Math.random() - .5) * .25, vy: (Math.random() - .5) * .25,
                r: Math.random() * 1.4 + .3,
                c: ['#22d3ee', '#3B82F6', '#8B5CF6'][Math.floor(Math.random() * 3)]
            }));
        }
        function tick() {
            ctx.clearRect(0, 0, W, H);
            parts.forEach(p => {
                p.x += p.vx; p.y += p.vy;
                if (p.x < 0 || p.x > W) p.vx *= -1;
                if (p.y < 0 || p.y > H) p.vy *= -1;
                ctx.globalAlpha = .7;
                ctx.fillStyle = p.c;
                ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2); ctx.fill();
            });
            ctx.globalAlpha = 1;
            requestAnimationFrame(tick);
        }
        resize(); tick();
        window.addEventListener('resize', resize);
    })();

    /* ===== Counters (GSAP) ===== */
    (function () {
        const els = document.querySelectorAll('.gw-stat-num[data-count]');
        if (!els.length) return;
        if (!window.gsap) {
            els.forEach(el => { el.textContent = (+el.dataset.count).toLocaleString(); });
            return;
        }
        els.forEach(el => {
            const target = +el.dataset.count || 0;
            const obj = { v: 0 };
            gsap.to(obj, {
                v: target, duration: 2.2, ease: 'power2.out', delay: .3,
                onUpdate() { el.textContent = Math.floor(obj.v).toLocaleString(); }
            });
        });
    })();

    /* ===== Password toggle ===== */
    $('#togglePass').on('click', function () {
        const $i = $('#password');
        const isPass = $i.attr('type') === 'password';
        $i.attr('type', isPass ? 'text' : 'password');
        $(this).find('i').attr('class', isPass ? 'bi bi-eye-slash' : 'bi bi-eye');
        $(this).attr('aria-label', isPass ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });

    /* ===== Toast ===== */
    function toast(msg, type) {
        const $t = $('#gwToast');
        const icon = type === 'error' ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill';
        $t.removeClass('error success').addClass(type || 'success')
            .html('<i class="bi ' + icon + '"></i>' + msg).addClass('show');
        clearTimeout(window._gwt);
        window._gwt = setTimeout(() => $t.removeClass('show'), 3600);
    }

    /* ===== Validación + submit ===== */
    function setError(name, msg) {
        $('[data-for="' + name + '"]').text(msg || '');
        const $inp = $('#' + name).closest('.gw-input');
        if (msg) $inp.css({ borderColor: 'rgba(252,165,165,.6)', boxShadow: '0 0 0 4px rgba(252,165,165,.1)' });
        else $inp.css({ borderColor: '', boxShadow: '' });
    }
    $('#email, #password').on('input', function () { setError(this.id, ''); });

    $('#loginForm').on('submit', function (e) {
        e.preventDefault();
        const email = $('#email').val().trim();
        const pass = $('#password').val();
        let ok = true;
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { setError('email', 'Ingresa un correo válido'); ok = false; }
        if (pass.length < 6) { setError('password', 'Mínimo 6 caracteres'); ok = false; }
        if (!ok) { toast('Revisa los campos resaltados', 'error'); return; }

        const $btn = $('#btnLogin').addClass('is-loading').prop('disabled', true);
        setTimeout(() => {
            $btn.removeClass('is-loading').prop('disabled', false);
            toast('Acceso simulado. Conecta tu backend para autenticar.', 'success');
        }, 1400);
    });

    /* ===== Hover labels for holo nodes ===== */
    $('.gw-holo-node').on('mouseenter', function () {
        const lbl = $(this).data('label');
        if (!lbl) return;
        $(this).attr('title', lbl);
    });
});

/* ===== Google Sign-In callback (global) ===== */
function handleGoogleCredential(response) {
    console.log('Google credential recibido:', response);
    const $t = document.getElementById('gwToast');
    if ($t) {
        $t.className = 'gw-toast success show';
        $t.innerHTML = '<i class="bi bi-google"></i> Autenticación con Google recibida. Envíala a tu backend para validar el ID token.';
        setTimeout(() => $t.classList.remove('show'), 4500);
    }
}
