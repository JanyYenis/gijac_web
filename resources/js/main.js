/* GIJAC WEB — Interacciones */
$(function () {
    // Navbar scrolled
    const $nav = $('.gw-nav');
    function onScroll() { $nav.toggleClass('scrolled', window.scrollY > 30); }
    $(window).on('scroll', onScroll); onScroll();

    // Smooth scroll
    $('a[href^="#"]').on('click', function (e) {
        const id = $(this).attr('href');
        if (id.length > 1 && $(id).length) {
            e.preventDefault();
            $('html,body').animate({ scrollTop: $(id).offset().top - 80 }, 700);
        }
    });

    // AOS
    if (window.AOS) AOS.init({ duration: 800, easing: 'ease-out-cubic', once: true, offset: 80 });

    // GSAP hero entrance
    if (window.gsap) {
        gsap.from('.hero-badge', { y: 20, opacity: 0, duration: .7, ease: 'power3.out' });
        gsap.from('.hero-title', { y: 30, opacity: 0, duration: .9, delay: .15, ease: 'power3.out' });
        gsap.from('.hero-sub', { y: 20, opacity: 0, duration: .8, delay: .35, ease: 'power3.out' });
        gsap.from('.hero-cta > *', { y: 20, opacity: 0, duration: .6, delay: .55, stagger: .12, ease: 'power3.out' });
        gsap.from('.hero-chip', { y: 14, opacity: 0, duration: .5, delay: .9, stagger: .08, ease: 'power2.out' });
    }

    // Counters
    function animateCount($el) {
        const target = +$el.data('count');
        const dur = 1800;
        const start = performance.now();
        function tick(t) {
            const p = Math.min(1, (t - start) / dur);
            const eased = 1 - Math.pow(1 - p, 3);
            $el.text(Math.floor(eased * target).toLocaleString('es-CO'));
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                const $n = $(e.target);
                if (!$n.data('done')) { $n.data('done', 1); animateCount($n); }
            }
        });
    }, { threshold: .4 });
    $('.num[data-count]').each(function () { obs.observe(this); });

    // Industry tabs
    $('.ind-tab').on('click', function () {
        const k = $(this).data('ind');
        $('.ind-tab').removeClass('active');
        $(this).addClass('active');
        $('.ind-panel').removeClass('active');
        $('#ind-' + k).addClass('active');
    });

    // WhatsApp mock auto-replay
    function playWaMock() {
        const msgs = [
            { t: 'in', body: 'Hola, quiero info del programa de ingeniería 👋', d: 200 },
            { t: 'out bot', body: '¡Hola! Soy el asistente IA de GIJAC. ¿Te ayudo con la inscripción?', d: 1300 },
            { t: 'in', body: 'Sí, por favor', d: 2400 },
            { t: 'out bot', body: 'Genial. ¿Me compartes tu nombre y correo?', d: 3300 },
            { t: 'in', body: 'Andrés López — andres@correo.com', d: 4500 },
            { t: 'out bot', body: '✅ Registro creado en el CRM. Te envío el formulario y un asesor te contacta hoy.', d: 5600 },
        ];
        const $box = $('.wa-msgs').empty();
        msgs.forEach(m => {
            setTimeout(() => {
                $('<div>').addClass('wa-msg ' + m.t).text(m.body).appendTo($box);
                $box.scrollTop($box[0].scrollHeight);
            }, m.d);
        });
    }
    let waPlayed = false;
    const waObs = new IntersectionObserver(es => {
        es.forEach(e => {
            if (e.isIntersecting && !waPlayed) { waPlayed = true; playWaMock(); setInterval(playWaMock, 9000); }
        });
    }, { threshold: .3 });
    if (document.querySelector('.wa-mock')) waObs.observe(document.querySelector('.wa-mock'));

    // Year
    $('#year').text(new Date().getFullYear());

    // Form
    $('#leadForm').on('submit', function (e) {
        e.preventDefault();
        const $btn = $(this).find('button[type=submit]');
        $btn.prop('disabled', true).html('<i class="bi bi-check2-circle"></i> ¡Gracias! Te contactaremos');
        setTimeout(() => { this.reset(); $btn.prop('disabled', false).html('Solicitar asesoría <i class="bi bi-arrow-right"></i>'); }, 3500);
    });
});
