/* GIJAC WEB — Discover section: reel carousel, video modal, mini network, particles */
$(function () {

    /* ---------- Reel carousel ---------- */
    const $reel = $('#discoverReel');
    if ($reel.length) {
        $('.reel-btn').on('click', function () {
            const dir = $(this).data('reel') === 'next' ? 1 : -1;
            const w = $reel.find('.reel-card').outerWidth(true) || 320;
            $reel.animate({ scrollLeft: $reel.scrollLeft() + dir * w * 1.2 }, 450);
        });
    }

    /* ---------- Video modal ---------- */
    const $modal = $('#videoModal');
    const $video = $('#vmVideo');
    function openVideo($card) {
        const src = $card.data('video');
        const title = $card.data('title');
        const cat = $card.data('cat');
        $video.attr('src', src)[0].play().catch(() => { });
        $modal.find('.vm-title').text(title);
        $modal.find('.vm-cat').text(cat);
        // recommendations
        const $recs = $modal.find('.vm-recs-list').empty();
        $('.reel-card').not($card).slice(0, 4).each(function () {
            const $c = $(this);
            const t = $c.data('title');
            const thumb = $c.find('.reel-thumb').css('background-image');
            $('<div class="vm-rec">')
                .css('background-image', thumb)
                .append('<span>' + t + '</span>')
                .on('click', () => openVideo($c))
                .appendTo($recs);
        });
        $modal.addClass('open').attr('aria-hidden', 'false');
        $('body').css('overflow', 'hidden');
    }
    function closeVideo() {
        $video[0].pause();
        $video.attr('src', '');
        $modal.removeClass('open').attr('aria-hidden', 'true');
        $('body').css('overflow', '');
    }
    $('.reel-card').on('click', function () { openVideo($(this)); });
    $modal.on('click', '.vm-close, .vm-backdrop', closeVideo);
    $(document).on('keydown', e => { if (e.key === 'Escape' && $modal.hasClass('open')) closeVideo(); });

    /* ---------- Particles backdrop (lightweight canvas) ---------- */
    const pc = document.getElementById('discover-particles');
    if (pc) {
        const ctx = pc.getContext('2d');
        let W, H, parts = [];
        function resize() {
            W = pc.width = pc.offsetWidth;
            H = pc.height = pc.offsetHeight;
            parts = Array.from({ length: Math.min(90, Math.floor(W * H / 16000)) }, () => ({
                x: Math.random() * W, y: Math.random() * H,
                vx: (Math.random() - .5) * .3, vy: (Math.random() - .5) * .3,
                r: Math.random() * 1.6 + .4,
                c: ['#3B82F6', '#8B5CF6', '#06B6D4'][Math.floor(Math.random() * 3)]
            }));
        }
        function tick() {
            ctx.clearRect(0, 0, W, H);
            parts.forEach(p => {
                p.x += p.vx; p.y += p.vy;
                if (p.x < 0 || p.x > W) p.vx *= -1;
                if (p.y < 0 || p.y > H) p.vy *= -1;
                ctx.beginPath();
                ctx.fillStyle = p.c;
                ctx.globalAlpha = .55;
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fill();
            });
            ctx.globalAlpha = .12;
            for (let i = 0; i < parts.length; i++) {
                for (let j = i + 1; j < parts.length; j++) {
                    const dx = parts[i].x - parts[j].x, dy = parts[i].y - parts[j].y;
                    const d = Math.hypot(dx, dy);
                    if (d < 90) {
                        ctx.strokeStyle = parts[i].c;
                        ctx.lineWidth = .5;
                        ctx.beginPath();
                        ctx.moveTo(parts[i].x, parts[i].y);
                        ctx.lineTo(parts[j].x, parts[j].y);
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(tick);
        }
        resize(); tick();
        window.addEventListener('resize', resize);
    }

    /* ---------- Mini neural network (right column) ---------- */
    const net = document.getElementById('discover-net');
    const $tip = $('#dTooltip');
    if (net) {
        const ctx = net.getContext('2d');
        let W, H;
        const NODES = [
            { k: 'WhatsApp', b: 'Atención y ventas 24/7', c: '#22c55e', ic: 'WA' },
            { k: 'IA', b: 'Agentes que piensan por tu equipo', c: '#8B5CF6', ic: 'AI' },
            { k: 'CRM', b: 'Clientes y oportunidades en orden', c: '#3B82F6', ic: 'CRM' },
            { k: 'ERP', b: 'Operación, inventario y finanzas', c: '#06B6D4', ic: 'ERP' },
            { k: 'API', b: 'Conecta cualquier sistema', c: '#f59e0b', ic: 'API' },
            { k: 'n8n', b: 'Workflows visuales sin código', c: '#ec4899', ic: 'n8n' },
            { k: 'App móvil', b: 'Tu negocio en el bolsillo', c: '#67e8f9', ic: 'APP' },
            { k: 'Sistema web', b: 'Plataforma central a la medida', c: '#a78bfa', ic: 'WEB' },
        ];
        function layout() {
            W = net.width = net.offsetWidth * devicePixelRatio;
            H = net.height = net.offsetHeight * devicePixelRatio;
            net.style.height = (net.offsetWidth * 0.95) + 'px';
            const cx = W / 2, cy = H / 2, R = Math.min(W, H) * 0.34;
            NODES.forEach((n, i) => {
                const a = (i / NODES.length) * Math.PI * 2 - Math.PI / 2;
                n.x = cx + Math.cos(a) * R;
                n.y = cy + Math.sin(a) * R;
                n.r = 22 * devicePixelRatio;
                n.pulse = Math.random() * Math.PI * 2;
            });
        }
        let mouse = { x: -999, y: -999, hover: null };
        net.addEventListener('mousemove', e => {
            const rect = net.getBoundingClientRect();
            mouse.x = (e.clientX - rect.left) * devicePixelRatio;
            mouse.y = (e.clientY - rect.top) * devicePixelRatio;
            let hover = null;
            NODES.forEach(n => {
                if (Math.hypot(n.x - mouse.x, n.y - mouse.y) < n.r * 1.6) hover = n;
            });
            mouse.hover = hover;
            if (hover) {
                $tip.css({ left: (e.clientX - rect.left) + 12, top: (e.clientY - rect.top) + 12 })
                    .find('strong').text(hover.k).end()
                    .find('span').text(hover.b).end()
                    .addClass('show');
            } else $tip.removeClass('show');
        });
        net.addEventListener('mouseleave', () => { mouse.hover = null; mouse.x = mouse.y = -999; $tip.removeClass('show'); });

        function draw(t) {
            ctx.clearRect(0, 0, W, H);
            // links
            for (let i = 0; i < NODES.length; i++) {
                for (let j = i + 1; j < NODES.length; j++) {
                    const a = NODES[i], b = NODES[j];
                    const active = mouse.hover === a || mouse.hover === b;
                    ctx.strokeStyle = active ? 'rgba(139,92,246,.85)' : 'rgba(139,92,246,.18)';
                    ctx.lineWidth = active ? 2 : 1;
                    ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
                    // travelling dot
                    if (active) {
                        const p = (t * 0.0006 + i * 0.1) % 1;
                        ctx.fillStyle = '#67e8f9';
                        ctx.beginPath();
                        ctx.arc(a.x + (b.x - a.x) * p, a.y + (b.y - a.y) * p, 3 * devicePixelRatio, 0, Math.PI * 2);
                        ctx.fill();
                    }
                }
            }
            // nodes
            NODES.forEach(n => {
                n.pulse += 0.04;
                const active = mouse.hover === n;
                const r = n.r * (1 + Math.sin(n.pulse) * 0.08) * (active ? 1.25 : 1);
                // glow
                const grad = ctx.createRadialGradient(n.x, n.y, 2, n.x, n.y, r * 2.4);
                grad.addColorStop(0, n.c + 'cc');
                grad.addColorStop(1, n.c + '00');
                ctx.fillStyle = grad;
                ctx.beginPath(); ctx.arc(n.x, n.y, r * 2.4, 0, Math.PI * 2); ctx.fill();
                // core
                ctx.fillStyle = active ? '#fff' : n.c;
                ctx.beginPath(); ctx.arc(n.x, n.y, r, 0, Math.PI * 2); ctx.fill();
                // ring
                ctx.strokeStyle = '#ffffff55'; ctx.lineWidth = 1.2;
                ctx.beginPath(); ctx.arc(n.x, n.y, r, 0, Math.PI * 2); ctx.stroke();
                // label
                ctx.fillStyle = '#fff';
                ctx.font = (11 * devicePixelRatio) + 'px Inter, sans-serif';
                ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.fillText(n.ic, n.x, n.y);
            });
            requestAnimationFrame(draw);
        }
        layout(); requestAnimationFrame(draw);
        window.addEventListener('resize', layout);
    }
});
