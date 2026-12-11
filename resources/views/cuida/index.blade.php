<!DOCTYPE html>
<html lang="es-CO">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO -->
    <title>Cuida - Organiza tus medicamentos y cuida tu bienestar</title>
    <meta name="description"
        content="Descubre Cuida, la aplicación que te ayuda a organizar medicamentos, programar recordatorios y facilitar el acompañamiento de familiares y cuidadores.">
    <meta name="author" content="Cuida — Desarrollado por GIJAC">
    <meta name="keywords"
        content="aplicación para recordar medicamentos, recordatorios de medicamentos, control de tratamientos, aplicación para adultos mayores, aplicación para cuidadores, organización de medicamentos">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#173B57">
    <!-- Al publicar, define aquí la URL definitiva de la landing:
  <link rel="canonical" href="https://gijac.com/cuida"> -->

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Cuida">
    <meta property="og:title" content="Cuida - Organiza tus medicamentos y cuida tu bienestar">
    <meta property="og:description"
        content="Descubre Cuida, la aplicación que te ayuda a organizar medicamentos, programar recordatorios y facilitar el acompañamiento de familiares y cuidadores.">
    <meta property="og:locale" content="es_CO">
    <meta property="og:image" content="{{ asset('build/img/logo_cuida.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Cuida - Organiza tus medicamentos y cuida tu bienestar">
    <meta name="twitter:description"
        content="Recordatorios de medicamentos, control de tratamientos y acompañamiento familiar en una sola aplicación.">

    <link rel="shortcut icon" href="{{ asset('build/img/logo_cuida.png') }}" />

    <!-- Tipografías: Inter (cuerpo) y Nunito Sans (títulos) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito+Sans:opsz,wght@6..12,700;6..12,800;6..12,900&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* =============================================================
        Cuida — Landing page oficial
        Hoja de estilos (estructura, componentes y responsive)
        ============================================================= */

        /* ---------- Variables de marca ---------- */
        :root {
            --azul-oscuro: #173B57;
            --azul: #245B7A;
            --turquesa: #36B6B0;
            --turquesa-claro: #E3F5F4;
            --gris-claro: #F4F7FA;
            --gris-texto: #64748B;
            --blanco: #FFFFFF;
            --degradado: linear-gradient(135deg, #245B7A 0%, #36B6B0 100%);
            --sombra-tarjeta: 0 10px 30px rgba(23, 59, 87, 0.08);
            --sombra-tarjeta-hover: 0 16px 40px rgba(23, 59, 87, 0.14);
            --radio-tarjeta: 20px;
        }

        /* ---------- Base ---------- */
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 84px;
        }

        body {
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 1.0625rem;
            /* 17 px: cómodo para adultos mayores */
            line-height: 1.7;
            color: var(--gris-texto);
            background-color: var(--blanco);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        .marca__nombre,
        .encabezado-seccion__titulo,
        .tarjeta-valor__titulo,
        .tarjeta-funcionalidad__titulo,
        .paso-cuida__titulo,
        .tarjeta-seguridad__titulo,
        .descarga__titulo {
            font-family: "Nunito Sans", "Inter", system-ui, sans-serif;
            color: var(--azul-oscuro);
            font-weight: 800;
        }

        a {
            color: var(--turquesa);
            text-decoration-thickness: 1px;
            text-underline-offset: 3px;
        }

        a:hover {
            color: var(--azul);
        }

        :focus-visible {
            outline: 3px solid var(--turquesa);
            outline-offset: 3px;
            border-radius: 6px;
        }

        ::selection {
            background: rgba(54, 182, 176, 0.28);
        }

        /* Enlace de salto para teclado */
        .enlace-salto {
            position: absolute;
            top: -60px;
            left: 12px;
            z-index: 2000;
            background: var(--blanco);
            color: var(--azul-oscuro);
            font-weight: 600;
            padding: 0.7rem 1.2rem;
            border-radius: 0 0 12px 12px;
            box-shadow: var(--sombra-tarjeta);
            transition: top 0.2s ease;
        }

        .enlace-salto:focus {
            top: 0;
        }

        .container-estrecho {
            max-width: 860px;
        }

        .texto-degradado {
            background: var(--degradado);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* ---------- Botones ---------- */
        .boton {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-weight: 700;
            border-radius: 999px;
            padding: 0.7rem 1.5rem;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
            will-change: transform;
        }

        .boton--grande {
            padding: 0.95rem 1.9rem;
            font-size: 1.08rem;
        }

        .boton--degradado {
            background: var(--degradado);
            color: var(--blanco);
            box-shadow: 0 8px 22px rgba(54, 182, 176, 0.35);
        }

        .boton--degradado:hover {
            color: var(--blanco);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(54, 182, 176, 0.45);
        }

        .boton--contorno {
            border: 2px solid rgba(255, 255, 255, 0.65);
            color: var(--blanco);
        }

        .boton--contorno:hover {
            background: rgba(255, 255, 255, 0.12);
            color: var(--blanco);
            border-color: var(--blanco);
            transform: translateY(-2px);
        }

        /* ---------- Barra de navegación ---------- */
        .navbar {
            padding: 0.7rem 0;
            background: transparent;
            transition: background-color 0.25s ease, box-shadow 0.25s ease, padding 0.25s ease;
        }

        .navbar .nav-link {
            color: rgba(255, 255, 255, 0.92);
            font-weight: 600;
            padding: 0.5rem 0.9rem;
            border-radius: 10px;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus-visible {
            color: var(--blanco);
            background: rgba(255, 255, 255, 0.14);
        }

        .navbar .nav-link.active {
            color: var(--blanco);
            position: relative;
        }

        .navbar .nav-link.active::after {
            content: "";
            position: absolute;
            left: 0.9rem;
            right: 0.9rem;
            bottom: 0.2rem;
            height: 3px;
            border-radius: 3px;
            background: var(--turquesa);
        }

        /* Estado compacto: fondo blanco al desplazarse */
        .navbar.barra-compacta {
            background: rgba(255, 255, 255, 0.96);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 24px rgba(23, 59, 87, 0.1);
            padding: 0.35rem 0;
        }

        .navbar.barra-compacta .nav-link {
            color: var(--azul-oscuro);
        }

        .navbar.barra-compacta .nav-link:hover,
        .navbar.barra-compacta .nav-link:focus-visible {
            color: var(--turquesa);
            background: var(--turquesa-claro);
        }

        .navbar.barra-compacta .nav-link.active {
            color: var(--azul);
        }

        .navbar.barra-compacta .marca__nombre {
            color: var(--azul-oscuro);
        }

        .navbar.barra-compacta .marca__lema {
            color: var(--gris-texto);
        }

        .navbar .navbar-toggler {
            border: 2px solid rgba(255, 255, 255, 0.6);
            padding: 0.5rem 0.7rem;
        }

        .navbar .navbar-toggler-icon {
            filter: invert(1) brightness(2);
        }

        .navbar.barra-compacta .navbar-toggler {
            border-color: rgba(23, 59, 87, 0.35);
        }

        .navbar.barra-compacta .navbar-toggler-icon {
            filter: none;
        }

        .boton--nav {
            padding: 0.55rem 1.3rem;
            font-size: 0.98rem;
        }

        /* Marca */
        .marca {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
        }

        .marca__logo {
            border-radius: 12px;
        }

        .marca__nombre {
            display: block;
            font-size: 1.45rem;
            font-weight: 900;
            color: var(--blanco);
            line-height: 1.1;
        }

        .marca__lema {
            display: block;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.3;
        }

        .marca--pie .marca__nombre {
            color: var(--blanco);
            font-size: 1.3rem;
        }

        .marca--pie .marca__lema {
            color: rgba(255, 255, 255, 0.75);
        }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 9.5rem 0 8rem;
            background:
                radial-gradient(900px 500px at 85% -10%, rgba(54, 182, 176, 0.28), transparent 60%),
                radial-gradient(700px 420px at -10% 110%, rgba(54, 182, 176, 0.18), transparent 60%),
                linear-gradient(160deg, #173B57 0%, #245B7A 60%, #2E6E8E 100%);
            color: var(--blanco);
        }

        .hero__decoracion .hero__circulo {
            position: absolute;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.14);
        }

        .hero__circulo--1 {
            width: 340px;
            height: 340px;
            top: -110px;
            left: -90px;
        }

        .hero__circulo--2 {
            width: 220px;
            height: 220px;
            bottom: 12%;
            left: 42%;
            opacity: 0.6;
        }

        .hero__circulo--3 {
            width: 480px;
            height: 480px;
            top: 18%;
            right: -160px;
            border-color: rgba(54, 182, 176, 0.25);
        }

        .hero__icono {
            position: absolute;
            color: rgba(255, 255, 255, 0.16);
        }

        .hero__icono--escudo {
            font-size: 5.2rem;
            top: 22%;
            left: 46%;
            transform: rotate(-12deg);
        }

        .hero__icono--corazon {
            font-size: 1.5rem;
            top: 60%;
            left: 6%;
            color: rgba(54, 182, 176, 0.5);
        }

        .hero__icono--personas {
            font-size: 3rem;
            bottom: 16%;
            right: 8%;
        }

        .hero__etiqueta {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: var(--blanco);
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.45rem 1.1rem;
            border-radius: 999px;
            margin-bottom: 1.3rem;
        }

        .hero__titulo {
            color: var(--blanco);
            font-size: clamp(2.3rem, 5.2vw, 3.6rem);
            line-height: 1.12;
            margin-bottom: 1.2rem;
        }

        .hero__subtitulo {
            font-size: clamp(1.08rem, 1.9vw, 1.3rem);
            color: rgba(255, 255, 255, 0.88);
            max-width: 33rem;
            margin-bottom: 2rem;
        }

        .hero__acciones {
            display: flex;
            flex-wrap: wrap;
            gap: 0.9rem;
            margin-bottom: 2.1rem;
        }

        .hero__confianza {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem 1.7rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .hero__confianza li {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.98rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
        }

        .hero__confianza i {
            color: var(--turquesa);
        }

        .hero__onda {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            color: var(--blanco);
            line-height: 0;
        }

        .hero__onda svg {
            width: 100%;
            height: clamp(40px, 6vw, 90px);
            display: block;
        }

        /* ---------- Teléfono con interfaz ---------- */
        .hero__visual {
            position: relative;
            display: flex;
            justify-content: center;
            padding: 1.2rem 0 2.6rem;
        }

        .telefono {
            position: relative;
            width: min(320px, 80vw);
            border-radius: 42px;
            background: #0F2A3F;
            padding: 12px;
            box-shadow: 0 30px 70px rgba(6, 26, 41, 0.45), inset 0 0 0 2px rgba(255, 255, 255, 0.08);
        }

        .telefono--compacto {
            width: min(300px, 74vw);
            margin-inline: auto;
            transform: rotate(2.5deg);
            box-shadow: 0 26px 60px rgba(6, 26, 41, 0.5);
        }

        .telefono__altavoz {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 92px;
            height: 9px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            z-index: 2;
        }

        .telefono__pantalla {
            border-radius: 32px;
            overflow: hidden;
            background: var(--gris-claro);
        }

        /* Interfaz simulada de la app */
        .app {
            padding: 3.4rem 1rem 1rem;
            font-family: "Inter", sans-serif;
        }

        .app__cabecera {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 0.9rem;
        }

        .app__cabecera img {
            border-radius: 9px;
        }

        .app__saludo {
            margin: 0;
            font-weight: 700;
            font-size: 0.98rem;
            color: var(--azul-oscuro);
            line-height: 1.2;
        }

        .app__frase {
            margin: 0;
            font-size: 0.76rem;
            color: var(--gris-texto);
            line-height: 1.2;
        }

        .app__avatar {
            margin-left: auto;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--degradado);
            color: var(--blanco);
            font-weight: 800;
            font-size: 0.9rem;
        }

        .app__progreso {
            background: var(--blanco);
            border-radius: 14px;
            padding: 0.65rem 0.85rem;
            margin-bottom: 0.8rem;
            box-shadow: 0 4px 14px rgba(23, 59, 87, 0.07);
        }

        .app__progreso p {
            margin: 0 0 0.45rem;
            font-size: 0.8rem;
            color: var(--gris-texto);
        }

        .app__progreso i {
            color: var(--turquesa);
        }

        .app__progreso strong {
            color: var(--azul-oscuro);
        }

        .app__barra {
            height: 8px;
            border-radius: 999px;
            background: #E2EAF0;
            overflow: hidden;
        }

        .app__barra span {
            display: block;
            height: 100%;
            border-radius: 999px;
            background: var(--degradado);
        }

        .app__tarjeta {
            background: var(--blanco);
            border-radius: 16px;
            padding: 0.95rem 1rem;
            box-shadow: 0 6px 18px rgba(23, 59, 87, 0.09);
        }

        .app__tarjeta--destacada {
            background: linear-gradient(150deg, #245B7A, #36B6B0);
            color: var(--blanco);
            margin-bottom: 0.8rem;
        }

        .app__etiqueta {
            margin: 0;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            opacity: 0.85;
        }

        .app__medicina {
            margin: 0.15rem 0 0.1rem;
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--blanco);
        }

        .app__tarjeta--destacada .app__etiqueta,
        .app__tarjeta--destacada .app__medicina,
        .app__tarjeta--destacada .app__detalle {
            color: var(--blanco);
        }

        .app__detalle {
            margin: 0 0 0.7rem;
            font-size: 0.82rem;
            opacity: 0.95;
        }

        .app__detalle i {
            margin-inline: 0.15rem;
        }

        .app__boton {
            display: inline-block;
            background: var(--blanco);
            color: var(--azul);
            font-weight: 800;
            font-size: 0.85rem;
            padding: 0.4rem 1rem;
            border-radius: 999px;
        }

        .app__lista {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.55rem;
        }

        .app__lista li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: var(--blanco);
            border-radius: 14px;
            padding: 0.55rem 0.7rem;
            box-shadow: 0 4px 12px rgba(23, 59, 87, 0.06);
        }

        .app__icono {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .app__icono--pendiente {
            background: var(--turquesa-claro);
            color: var(--turquesa);
        }

        .app__icono--listo {
            background: #E4F5EE;
            color: #2E9E68;
        }

        .app__nombre {
            margin: 0;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--azul-oscuro);
            line-height: 1.25;
        }

        .app__mini {
            margin: 0;
            font-size: 0.74rem;
            color: var(--gris-texto);
            line-height: 1.25;
        }

        .app__estado {
            margin-left: auto;
            font-size: 0.66rem;
            font-weight: 800;
            padding: 0.22rem 0.55rem;
            border-radius: 999px;
            white-space: nowrap;
        }

        .app__estado--pendiente {
            background: #FFF2D9;
            color: #8A6116;
        }

        .app__estado--listo {
            background: #E4F5EE;
            color: #26754E;
        }

        .app__pie {
            display: flex;
            justify-content: space-around;
            margin-top: 0.9rem;
            padding: 0.55rem 0.4rem 0.2rem;
            border-top: 1px solid #E2EAF0;
            font-size: 0.64rem;
            color: var(--gris-texto);
        }

        .app__pie span {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 0.12rem;
            font-weight: 600;
        }

        .app__pie i {
            font-size: 0.95rem;
        }

        .app__pie .activo {
            color: var(--turquesa);
        }

        /* Tarjetas flotantes del hero */
        .tarjeta-flotante {
            position: absolute;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            background: var(--blanco);
            border-radius: 16px;
            padding: 0.75rem 0.95rem;
            box-shadow: 0 14px 34px rgba(6, 26, 41, 0.22);
            max-width: 300px;
        }

        .tarjeta-flotante--notificacion {
            top: 0;
            left: 0;
            animation: flotar 5s ease-in-out infinite;
        }

        .tarjeta-flotante--recordatorio {
            bottom: 0;
            right: 0;
            animation: flotar 5s ease-in-out 1.6s infinite;
        }

        .tarjeta-flotante__icono {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: var(--degradado);
            color: var(--blanco);
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .tarjeta-flotante__icono--turquesa {
            background: var(--turquesa-claro);
            color: var(--turquesa);
        }

        .tarjeta-flotante__titulo {
            margin: 0;
            font-weight: 800;
            font-size: 0.88rem;
            color: var(--azul-oscuro);
            line-height: 1.25;
        }

        .tarjeta-flotante__texto {
            margin: 0;
            font-size: 0.8rem;
            color: var(--gris-texto);
            line-height: 1.25;
        }

        .tarjeta-flotante__tiempo {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--turquesa);
            white-space: nowrap;
        }

        @keyframes flotar {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-9px);
            }
        }

        /* ---------- Secciones ---------- */
        .seccion {
            padding: 5.5rem 0;
            scroll-margin-top: 70px;
        }

        .seccion--gris {
            background: var(--gris-claro);
        }

        .encabezado-seccion {
            max-width: 760px;
            margin: 0 auto 3rem;
            text-align: center;
        }

        .encabezado-seccion__etiqueta {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: var(--turquesa);
            font-weight: 800;
            font-size: 0.92rem;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            margin-bottom: 0.8rem;
        }

        .encabezado-seccion__titulo {
            font-size: clamp(1.75rem, 3.6vw, 2.5rem);
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .encabezado-seccion__texto {
            font-size: 1.08rem;
            margin: 0;
        }

        /* Tarjetas de propuesta de valor */
        .tarjeta-valor {
            background: var(--blanco);
            border: 1px solid #E6EEF3;
            border-radius: var(--radio-tarjeta);
            padding: 2.2rem 1.8rem;
            box-shadow: var(--sombra-tarjeta);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .tarjeta-valor:hover {
            transform: translateY(-6px);
            box-shadow: var(--sombra-tarjeta-hover);
        }

        .tarjeta-valor__icono {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: var(--degradado);
            color: var(--blanco);
            font-size: 1.7rem;
            margin-bottom: 1.3rem;
        }

        .tarjeta-valor__icono--verde {
            background: linear-gradient(135deg, #2E9E68, #45B879);
            box-shadow: 0 8px 20px rgba(69, 184, 121, 0.3);
        }

        .tarjeta-valor__icono--azul {
            background: linear-gradient(135deg, #173B57, #245B7A);
            box-shadow: 0 8px 20px rgba(23, 59, 87, 0.28);
        }

        .tarjeta-valor__titulo {
            font-size: 1.28rem;
            margin-bottom: 0.6rem;
        }

        .tarjeta-valor__texto {
            margin: 0;
        }

        /* Tarjetas de funcionalidades */
        .tarjeta-funcionalidad {
            background: var(--blanco);
            border: 1px solid #E6EEF3;
            border-radius: var(--radio-tarjeta);
            padding: 1.7rem 1.5rem;
            box-shadow: var(--sombra-tarjeta);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .tarjeta-funcionalidad:hover {
            transform: translateY(-5px);
            box-shadow: var(--sombra-tarjeta-hover);
        }

        .tarjeta-funcionalidad__icono {
            width: 54px;
            height: 54px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            background: var(--turquesa-claro);
            color: #1E8D87;
            font-size: 1.45rem;
            margin-bottom: 1.1rem;
        }

        .tarjeta-funcionalidad__titulo {
            font-size: 1.12rem;
            margin-bottom: 0.5rem;
        }

        .tarjeta-funcionalidad__texto {
            margin: 0;
            font-size: 0.97rem;
        }

        /* Pasos: cómo funciona */
        .pasos-cuida {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.6rem;
            counter-reset: paso;
            position: relative;
        }

        .paso-cuida {
            position: relative;
            text-align: center;
            padding: 0 0.4rem;
        }

        /* Línea de progreso que conecta los pasos */
        .pasos-cuida::before {
            content: "";
            position: absolute;
            top: 44px;
            left: 12%;
            right: 12%;
            height: 3px;
            background: linear-gradient(90deg, rgba(54, 182, 176, 0.25), rgba(54, 182, 176, 0.55), rgba(54, 182, 176, 0.25));
            border-radius: 3px;
        }

        .paso-cuida__numero {
            position: absolute;
            top: -8px;
            left: 50%;
            transform: translateX(26px);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--degradado);
            color: var(--blanco);
            font-weight: 900;
            font-size: 0.9rem;
            box-shadow: 0 6px 14px rgba(54, 182, 176, 0.4);
        }

        .paso-cuida__icono {
            position: relative;
            width: 88px;
            height: 88px;
            margin: 0 auto 1.2rem;
            border-radius: 26px;
            display: grid;
            place-items: center;
            background: var(--blanco);
            color: var(--turquesa);
            font-size: 2.2rem;
            border: 1px solid #D9E7EE;
            box-shadow: var(--sombra-tarjeta);
        }

        .paso-cuida__titulo {
            font-size: 1.12rem;
            margin-bottom: 0.45rem;
        }

        .paso-cuida__texto {
            margin: 0 auto;
            max-width: 230px;
            font-size: 0.98rem;
        }

        /* Sección familiares: foto */
        .marco-foto {
            position: relative;
            max-width: 560px;
            margin-inline: auto;
        }

        .marco-foto__imagen {
            width: 100%;
            height: auto;
            border-radius: 26px;
            box-shadow: 0 22px 55px rgba(23, 59, 87, 0.22);
            display: block;
        }

        .marco-foto::before {
            content: "";
            position: absolute;
            inset: 18px -18px -18px 18px;
            border-radius: 26px;
            background: var(--turquesa-claro);
            z-index: -1;
        }

        .marco-foto__sello {
            position: absolute;
            bottom: -22px;
            right: -14px;
            display: flex;
            align-items: center;
            gap: 0.55rem;
            background: var(--blanco);
            border-radius: 16px;
            padding: 0.7rem 1.1rem;
            box-shadow: 0 12px 30px rgba(23, 59, 87, 0.18);
            font-weight: 800;
            font-size: 0.9rem;
            line-height: 1.25;
            color: var(--azul-oscuro);
        }

        .marco-foto__sello i {
            font-size: 1.5rem;
            color: var(--turquesa);
        }

        /* Lista de ventajas */
        .lista-ventajas {
            list-style: none;
            padding: 0;
            margin: 1.6rem 0 0;
            display: grid;
            gap: 0.9rem;
        }

        .lista-ventajas li {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            background: var(--blanco);
            border: 1px solid #E6EEF3;
            border-radius: 14px;
            padding: 0.85rem 1.1rem;
            font-weight: 600;
            color: var(--azul-oscuro);
            box-shadow: 0 4px 14px rgba(23, 59, 87, 0.05);
        }

        .lista-ventajas i {
            color: var(--turquesa);
            font-size: 1.25rem;
        }

        /* Tarjetas de seguridad */
        .tarjeta-seguridad {
            background: var(--blanco);
            border: 1px solid #E6EEF3;
            border-radius: var(--radio-tarjeta);
            padding: 1.7rem 1.5rem;
            box-shadow: var(--sombra-tarjeta);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .tarjeta-seguridad:hover {
            transform: translateY(-5px);
            box-shadow: var(--sombra-tarjeta-hover);
        }

        .tarjeta-seguridad__icono {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(23, 59, 87, 0.1), rgba(54, 182, 176, 0.16));
            color: var(--azul);
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }

        .tarjeta-seguridad__titulo {
            font-size: 1.1rem;
            margin-bottom: 0.45rem;
        }

        .tarjeta-seguridad__texto {
            margin: 0;
            font-size: 0.97rem;
        }

        .tarjeta-seguridad--legal {
            background: linear-gradient(150deg, #173B57, #245B7A);
            border: none;
        }

        .tarjeta-seguridad--legal .tarjeta-seguridad__titulo {
            color: var(--blanco);
        }

        .tarjeta-seguridad--legal .tarjeta-seguridad__texto {
            color: rgba(255, 255, 255, 0.85);
        }

        .tarjeta-seguridad--legal .tarjeta-seguridad__icono {
            background: rgba(255, 255, 255, 0.14);
            color: var(--blanco);
        }

        .tarjeta-seguridad--legal a {
            color: var(--turquesa);
            font-weight: 700;
        }

        .tarjeta-seguridad--legal a:hover {
            color: #6FD6D0;
        }

        /* ---------- Sección de descarga ---------- */
        .descarga {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(700px 400px at 90% 10%, rgba(54, 182, 176, 0.3), transparent 60%),
                linear-gradient(160deg, #173B57 0%, #1C4869 70%, #245B7A 100%);
            color: var(--blanco);
            padding: 6rem 0;
            scroll-margin-top: 70px;
        }

        .descarga__decoracion .descarga__circulo {
            position: absolute;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.14);
        }

        .descarga__circulo--1 {
            width: 260px;
            height: 260px;
            top: -80px;
            left: -70px;
        }

        .descarga__circulo--2 {
            width: 180px;
            height: 180px;
            bottom: -60px;
            left: 38%;
            opacity: 0.7;
        }

        .descarga__titulo {
            color: var(--blanco);
            font-size: clamp(1.9rem, 4vw, 2.7rem);
            line-height: 1.18;
            margin-bottom: 1rem;
        }

        .descarga__texto {
            font-size: 1.12rem;
            color: rgba(255, 255, 255, 0.88);
            max-width: 32rem;
        }

        .descarga__acciones {
            margin: 1.8rem 0 1.2rem;
        }

        .boton-play {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            background: var(--blanco);
            color: var(--azul-oscuro);
            border-radius: 14px;
            padding: 0.7rem 1.4rem;
            text-decoration: none;
            box-shadow: 0 10px 26px rgba(6, 26, 41, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .boton-play i {
            font-size: 1.9rem;
            color: var(--turquesa);
        }

        .boton-play small {
            display: block;
            font-size: 0.78rem;
            color: var(--gris-texto);
            line-height: 1.2;
        }

        .boton-play strong {
            display: block;
            font-size: 1.15rem;
            color: var(--azul-oscuro);
            line-height: 1.2;
        }

        .boton-play:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(6, 26, 41, 0.45);
            color: var(--azul-oscuro);
        }

        .boton-play.boton-play--pendiente {
            opacity: 0.75;
            cursor: default;
        }

        .boton-play.boton-play--pendiente:hover {
            transform: none;
        }

        .descarga__pronto {
            margin: 0.9rem 0 0;
            font-size: 0.92rem;
            color: rgba(255, 255, 255, 0.75);
            max-width: 30rem;
        }

        .descarga__pronto i {
            color: var(--turquesa);
        }

        .descarga__confianza {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem 1.6rem;
            list-style: none;
            padding: 0;
            margin: 1.4rem 0 0;
        }

        .descarga__confianza li {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
        }

        .descarga__confianza i {
            color: var(--turquesa);
        }

        /* ---------- Acordeón de preguntas ---------- */
        .acordeon-cuida {
            border-radius: var(--radio-tarjeta);
            overflow: hidden;
            box-shadow: var(--sombra-tarjeta);
            border: 1px solid #E6EEF3;
        }

        .acordeon-cuida .accordion-item {
            border: none;
            border-top: 1px solid #E6EEF3;
        }

        .acordeon-cuida .accordion-item:first-child {
            border-top: none;
        }

        .acordeon-cuida .accordion-button {
            font-family: "Nunito Sans", sans-serif;
            font-weight: 800;
            font-size: 1.08rem;
            color: var(--azul-oscuro);
            background: var(--blanco);
            padding: 1.15rem 1.4rem;
            box-shadow: none;
        }

        .acordeon-cuida .accordion-button:not(.collapsed) {
            background: var(--turquesa-claro);
            color: var(--azul);
        }

        .acordeon-cuida .accordion-button:focus {
            box-shadow: inset 0 0 0 3px rgba(54, 182, 176, 0.4);
        }

        .acordeon-cuida .accordion-button::after {
            background-size: 1.15rem;
            width: 1.15rem;
            height: 1.15rem;
        }

        .acordeon-cuida .accordion-body {
            padding: 1.1rem 1.4rem 1.3rem;
            color: var(--gris-texto);
            font-size: 1.02rem;
        }

        /* ---------- Pie de página ---------- */
        .pie {
            background: #0F2A3F;
            color: rgba(255, 255, 255, 0.8);
            padding: 4rem 0 2rem;
            font-size: 0.98rem;
        }

        .pie__descripcion {
            margin: 1.1rem 0 0;
            max-width: 20rem;
            font-size: 0.95rem;
        }

        .pie__titulo {
            color: var(--blanco);
            font-weight: 800;
            font-size: 1.02rem;
            margin-bottom: 1rem;
        }

        .pie__lista li {
            margin-bottom: 0.6rem;
        }

        .pie__lista a {
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            transition: color 0.2s ease, padding-left 0.2s ease;
        }

        .pie__lista a:hover {
            color: var(--turquesa);
            padding-left: 4px;
        }

        .pie__inferior {
            margin-top: 3rem;
            padding-top: 1.4rem;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 0.6rem;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.65);
        }

        .pie__inferior p {
            margin: 0;
        }

        .pie__inferior a {
            color: var(--turquesa);
            font-weight: 700;
        }

        /* ---------- Animaciones de aparición ---------- */
        html.js .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }

        html.js .reveal.visible {
            opacity: 1;
            transform: none;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 991.98px) {
            .hero {
                padding: 8.2rem 0 7rem;
                text-align: center;
            }

            .hero__subtitulo {
                margin-inline: auto;
            }

            .hero__acciones,
            .hero__confianza {
                justify-content: center;
            }

            .pasos-cuida {
                grid-template-columns: 1fr;
                max-width: 460px;
                margin-inline: auto;
            }

            .pasos-cuida::before {
                top: 12%;
                bottom: 12%;
                left: 43px;
                right: auto;
                width: 3px;
                height: auto;
                background: linear-gradient(180deg, rgba(54, 182, 176, 0.25), rgba(54, 182, 176, 0.55), rgba(54, 182, 176, 0.25));
            }

            .paso-cuida {
                display: grid;
                grid-template-columns: 88px 1fr;
                text-align: left;
                gap: 0 1.2rem;
                align-items: center;
            }

            .paso-cuida__numero {
                top: -8px;
                left: 50%;
                transform: translateX(26px);
            }

            .paso-cuida__icono {
                grid-row: 1 / span 3;
                margin: 0;
            }

            .paso-cuida__titulo {
                margin-bottom: 0.2rem;
                padding-top: 0.3rem;
            }

            .paso-cuida__texto {
                margin: 0;
                max-width: none;
                padding-bottom: 0.3rem;
            }

            .encabezado-seccion {
                margin-bottom: 2.4rem;
            }

            .seccion {
                padding: 4.2rem 0;
            }

            .descarga {
                text-align: center;
                padding: 4.6rem 0;
            }

            .descarga__texto {
                margin-inline: auto;
            }

            .descarga__confianza {
                justify-content: center;
            }

            .descarga__pronto {
                margin-inline: auto;
            }
        }

        @media (max-width: 767.98px) {
            body {
                font-size: 1rem;
            }

            .marca__lema {
                display: none;
            }

            .tarjeta-flotante {
                padding: 0.6rem 0.8rem;
                max-width: 250px;
            }

            .tarjeta-flotante__titulo {
                font-size: 0.8rem;
            }

            .tarjeta-flotante__texto {
                font-size: 0.72rem;
            }

            .tarjeta-flotante__icono {
                width: 34px;
                height: 34px;
                font-size: 0.9rem;
                border-radius: 10px;
            }

            .tarjeta-flotante--notificacion {
                left: -4px;
                top: -14px;
            }

            .tarjeta-flotante--recordatorio {
                right: -4px;
                bottom: -6px;
            }

            .marco-foto::before {
                inset: 12px -10px -10px 12px;
            }

            .marco-foto__sello {
                right: 8px;
                bottom: -18px;
                padding: 0.55rem 0.9rem;
                font-size: 0.82rem;
            }

            .marco-foto__sello i {
                font-size: 1.25rem;
            }

            .pie__inferior {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 575.98px) {
            .hero {
                padding: 7.4rem 0 6.4rem;
            }

            .boton--grande {
                width: 100%;
                justify-content: center;
            }

            .boton-play {
                width: 100%;
                justify-content: center;
            }

            .hero__visual {
                padding-bottom: 2rem;
            }
        }

        /* Menú desplegable en móvil: fondo blanco legible */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: var(--blanco);
                border-radius: 18px;
                padding: 0.8rem;
                margin-top: 0.8rem;
                box-shadow: 0 16px 40px rgba(23, 59, 87, 0.18);
            }

            .navbar .nav-link,
            .navbar.barra-compacta .nav-link {
                color: var(--azul-oscuro);
            }

            .navbar .nav-link:hover,
            .navbar .nav-link.active {
                color: var(--azul);
                background: var(--turquesa-claro);
            }

            .navbar .nav-link.active::after {
                display: none;
            }

            .navbar .boton--nav {
                margin-top: 0.4rem;
                width: 100%;
                justify-content: center;
            }

            .navbar-toggler-icon {
                filter: none;
            }

            .navbar:not(.barra-compacta) .navbar-toggler {
                border-color: rgba(255, 255, 255, 0.6);
            }

            .navbar:not(.barra-compacta) .navbar-toggler-icon {
                filter: invert(1) brightness(2);
            }
        }

        /* ---------- Accesibilidad: movimiento reducido ---------- */
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .tarjeta-flotante--notificacion,
            .tarjeta-flotante--recordatorio {
                animation: none;
            }

            html.js .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .boton,
            .tarjeta-valor,
            .tarjeta-funcionalidad,
            .tarjeta-seguridad,
            .boton-play {
                transition: none;
            }
        }

        /* ---------- Impresión ---------- */
        @media print {

            .navbar,
            .hero__decoracion,
            .descarga__decoracion,
            .enlace-salto {
                display: none !important;
            }

            .hero,
            .descarga {
                background: var(--blanco);
                color: var(--azul-oscuro);
                padding: 1.5rem 0;
            }

            .hero__titulo,
            .descarga__titulo {
                color: var(--azul-oscuro);
            }

            .pie {
                background: var(--blanco);
                color: var(--gris-texto);
            }
        }
    </style>
</head>

<body>

    <a class="enlace-salto" href="#inicio">Saltar al contenido principal</a>

    <!-- Encabezado -->
    <nav class="navbar navbar-expand-lg fixed-top" id="barraNavegacion" aria-label="Navegación principal">
        <div class="container">
            <a class="navbar-brand marca" href="#inicio" aria-label="Cuida — ir al inicio">
                <img src="{{ asset('build/img/logo_cuida.png') }}"
                    alt="Logotipo de Cuida" width="44" height="44" class="marca__logo">
                <span class="marca__texto">
                    <span class="marca__nombre">Cuida</span>
                    <span class="marca__lema">Tu bienestar, acompañado</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú de navegación">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#funcionalidades">Funcionalidades</a></li>
                    <li class="nav-item"><a class="nav-link" href="#como-funciona">Cómo funciona</a></li>
                    <li class="nav-item"><a class="nav-link" href="#beneficios">Beneficios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">Preguntas frecuentes</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="boton boton--degradado boton--nav" href="{{ asset('build/archivos/app-release.apk') }}">
                            <i class="bi bi-download" aria-hidden="true"></i> Descargar Cuida
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero principal -->
    <header class="hero" id="inicio">
        <div class="hero__decoracion" aria-hidden="true">
            <span class="hero__circulo hero__circulo--1"></span>
            <span class="hero__circulo hero__circulo--2"></span>
            <span class="hero__circulo hero__circulo--3"></span>
            <i class="bi bi-shield-check hero__icono hero__icono--escudo"></i>
            <i class="bi bi-heart-fill hero__icono hero__icono--corazon"></i>
            <i class="bi bi-people hero__icono hero__icono--personas"></i>
        </div>

        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6 hero__contenido">
                    <p class="hero__etiqueta reveal">
                        <i class="bi bi-shield-plus" aria-hidden="true"></i>
                        Aplicación para recordar medicamentos y acompañar tu bienestar
                    </p>
                    <h1 class="hero__titulo reveal">Tu salud merece estar <span class="texto-degradado">siempre
                            acompañada.</span></h1>
                    <p class="hero__subtitulo reveal">Con Cuida organizas tus medicamentos, recibes recordatorios
                        oportunos y mantén a tus seres queridos cerca de tu bienestar.</p>

                    <div class="hero__acciones reveal">
                        <a class="boton boton--degradado boton--grande" href="{{ asset('build/archivos/app-release.apk') }}">
                            <i class="bi bi-download" aria-hidden="true"></i> Descargar Cuida
                        </a>
                        <a class="boton boton--contorno boton--grande" href="#como-funciona">
                            <i class="bi bi-play-circle" aria-hidden="true"></i> Conoce cómo funciona
                        </a>
                    </div>

                    <ul class="hero__confianza reveal" aria-label="Razones para confiar en Cuida">
                        <li><i class="bi bi-bell-check" aria-hidden="true"></i> Recordatorios oportunos</li>
                        <li><i class="bi bi-people" aria-hidden="true"></i> Acompañamiento familiar</li>
                        <li><i class="bi bi-phone" aria-hidden="true"></i> Fácil a cualquier edad</li>
                    </ul>
                </div>

                <div class="col-lg-6 hero__visual reveal">
                    <!-- Teléfono con representación de la interfaz -->
                    <div class="telefono" role="img"
                        aria-label="Teléfono móvil mostrando la pantalla principal de la aplicación Cuida, con la próxima toma de medicamento y su botón de confirmación">
                        <div class="telefono__altavoz" aria-hidden="true"></div>
                        <div class="telefono__pantalla">
                            <div class="app">
                                <div class="app__cabecera">
                                    <img src="{{ asset('build/img/logo_cuida.png') }}"
                                        alt="" width="30" height="30" aria-hidden="true">
                                    <div>
                                        <p class="app__saludo">Hola, Marta</p>
                                        <p class="app__frase">Tu día, bien acompañado</p>
                                    </div>
                                    <span class="app__avatar" aria-hidden="true">M</span>
                                </div>

                                <div class="app__progreso">
                                    <p><i class="bi bi-check2-circle" aria-hidden="true"></i> Hoy: <strong>3 de 5
                                            tomas confirmadas</strong></p>
                                    <div class="app__barra"><span style="width:60%"></span></div>
                                </div>

                                <div class="app__tarjeta app__tarjeta--destacada">
                                    <p class="app__etiqueta">Próxima toma</p>
                                    <p class="app__medicina">Losartán 50 mg</p>
                                    <p class="app__detalle"><i class="bi bi-capsule" aria-hidden="true"></i> 1
                                        tableta · <i class="bi bi-clock" aria-hidden="true"></i> 8:00 a. m.</p>
                                    <span class="app__boton">Confirmar toma</span>
                                </div>

                                <ul class="app__lista">
                                    <li>
                                        <span class="app__icono app__icono--pendiente"><i class="bi bi-capsule"
                                                aria-hidden="true"></i></span>
                                        <div>
                                            <p class="app__nombre">Metformina 850 mg</p>
                                            <p class="app__mini">1 tableta · 2:00 p. m.</p>
                                        </div>
                                        <span class="app__estado app__estado--pendiente">Pendiente</span>
                                    </li>
                                    <li>
                                        <span class="app__icono app__icono--listo"><i class="bi bi-check-lg"
                                                aria-hidden="true"></i></span>
                                        <div>
                                            <p class="app__nombre">Paracetamol 500 mg</p>
                                            <p class="app__mini">1 tableta · 6:00 a. m.</p>
                                        </div>
                                        <span class="app__estado app__estado--listo">Confirmada</span>
                                    </li>
                                </ul>

                                <div class="app__pie" aria-hidden="true">
                                    <span class="activo"><i class="bi bi-house-door"></i>Inicio</span>
                                    <span><i class="bi bi-capsule"></i>Medicinas</span>
                                    <span><i class="bi bi-person-heart"></i>Familia</span>
                                    <span><i class="bi bi-person"></i>Perfil</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notificación flotante: medicamento pendiente -->
                    <div class="tarjeta-flotante tarjeta-flotante--notificacion" role="img"
                        aria-label="Notificación de Cuida: hora de tu medicamento, Losartán 50 miligramos, una tableta">
                        <span class="tarjeta-flotante__icono"><i class="bi bi-bell-fill"
                                aria-hidden="true"></i></span>
                        <div>
                            <p class="tarjeta-flotante__titulo">Hora de tu medicamento</p>
                            <p class="tarjeta-flotante__texto">Losartán 50 mg · 1 tableta</p>
                        </div>
                        <span class="tarjeta-flotante__tiempo">ahora</span>
                    </div>

                    <!-- Tarjeta flotante: recordatorio con dosis y horario -->
                    <div class="tarjeta-flotante tarjeta-flotante--recordatorio" role="img"
                        aria-label="Recordatorio programado en Cuida: Metformina 850 miligramos a las 2 de la tarde">
                        <span class="tarjeta-flotante__icono tarjeta-flotante__icono--turquesa"><i
                                class="bi bi-capsule" aria-hidden="true"></i></span>
                        <div>
                            <p class="tarjeta-flotante__titulo">Recordatorio programado</p>
                            <p class="tarjeta-flotante__texto">Metformina 850 mg · 2:00 p. m.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero__onda" aria-hidden="true">
            <svg viewBox="0 0 1440 90" preserveAspectRatio="none" focusable="false">
                <path d="M0,64 C240,10 480,10 720,48 C960,86 1200,86 1440,32 L1440,90 L0,90 Z" fill="currentColor">
                </path>
            </svg>
        </div>
    </header>

    <main>

        <!-- Propuesta de valor -->
        <section class="seccion" id="beneficios" aria-labelledby="titulo-beneficios">
            <div class="container">
                <div class="encabezado-seccion reveal">
                    <p class="encabezado-seccion__etiqueta"><i class="bi bi-heart-pulse" aria-hidden="true"></i> ¿Por
                        qué elegir Cuida?</p>
                    <h2 class="encabezado-seccion__titulo" id="titulo-beneficios">Más tranquilidad para ti y quienes
                        te quieren.</h2>
                    <p class="encabezado-seccion__texto">Cuida nació para que el control de tratamientos deje de ser
                        una preocupación: la organización queda en la aplicación y el tiempo, en lo que de verdad
                        importa.</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-4 reveal">
                        <article class="tarjeta-valor h-100">
                            <span class="tarjeta-valor__icono"><i class="bi bi-alarm" aria-hidden="true"></i></span>
                            <h3 class="tarjeta-valor__titulo">Recordatorios inteligentes</h3>
                            <p class="tarjeta-valor__texto">Recibe avisos cuando sea la hora de tomar tus medicamentos
                                y mantén tus tratamientos organizados.</p>
                        </article>
                    </div>
                    <div class="col-md-4 reveal">
                        <article class="tarjeta-valor h-100">
                            <span class="tarjeta-valor__icono tarjeta-valor__icono--verde"><i class="bi bi-people"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-valor__titulo">Acompañamiento familiar</h3>
                            <p class="tarjeta-valor__texto">Vincula a tus familiares o cuidadores para facilitar el
                                acompañamiento y seguimiento.</p>
                        </article>
                    </div>
                    <div class="col-md-4 reveal">
                        <article class="tarjeta-valor h-100">
                            <span class="tarjeta-valor__icono tarjeta-valor__icono--azul"><i
                                    class="bi bi-broadcast-pin" aria-hidden="true"></i></span>
                            <h3 class="tarjeta-valor__titulo">Alertas de emergencia</h3>
                            <p class="tarjeta-valor__texto">Solicita ayuda cuando lo necesites y comparte tu ubicación
                                con tus cuidadores vinculados.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Funcionalidades -->
        <section class="seccion seccion--gris" id="funcionalidades" aria-labelledby="titulo-funcionalidades">
            <div class="container">
                <div class="encabezado-seccion reveal">
                    <p class="encabezado-seccion__etiqueta"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                        Funcionalidades</p>
                    <h2 class="encabezado-seccion__titulo" id="titulo-funcionalidades">Todo lo que necesitas en un
                        solo lugar</h2>
                    <p class="encabezado-seccion__texto">Una aplicación para recordar medicamentos pensada para el día
                        a día: registro claro de medicamentos, control de tratamientos y acompañamiento de cuidadores,
                        con una experiencia sencilla también para adultos mayores.</p>
                </div>

                <div class="row g-4">
                    <div class="col-sm-6 col-lg-3 reveal">
                        <article class="tarjeta-funcionalidad h-100">
                            <span class="tarjeta-funcionalidad__icono"><i class="bi bi-journal-plus"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-funcionalidad__titulo">Registro de medicamentos</h3>
                            <p class="tarjeta-funcionalidad__texto">Guarda nombre, presentación y notas de cada
                                medicamento en un solo lugar.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal">
                        <article class="tarjeta-funcionalidad h-100">
                            <span class="tarjeta-funcionalidad__icono"><i class="bi bi-capsule"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-funcionalidad__titulo">Dosis y frecuencias</h3>
                            <p class="tarjeta-funcionalidad__texto">Configura la dosis de cada toma y la frecuencia
                                indicada en tu tratamiento.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal">
                        <article class="tarjeta-funcionalidad h-100">
                            <span class="tarjeta-funcionalidad__icono"><i class="bi bi-list-check"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-funcionalidad__titulo">Organización de tratamientos</h3>
                            <p class="tarjeta-funcionalidad__texto">Ten una vista clara del día y de la semana para no
                                perder ningún detalle.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal">
                        <article class="tarjeta-funcionalidad h-100">
                            <span class="tarjeta-funcionalidad__icono"><i class="bi bi-alarm"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-funcionalidad__titulo">Alarmas y recordatorios</h3>
                            <p class="tarjeta-funcionalidad__texto">Avisos oportunos en cada horario para que las tomas
                                no se pasen por alto.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal">
                        <article class="tarjeta-funcionalidad h-100">
                            <span class="tarjeta-funcionalidad__icono"><i class="bi bi-check2-circle"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-funcionalidad__titulo">Confirmación de tomas</h3>
                            <p class="tarjeta-funcionalidad__texto">Confirma cada toma con un toque y lleva el registro
                                de tu constancia.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal">
                        <article class="tarjeta-funcionalidad h-100">
                            <span class="tarjeta-funcionalidad__icono"><i class="bi bi-qr-code"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-funcionalidad__titulo">Vinculación por código QR</h3>
                            <p class="tarjeta-funcionalidad__texto">Conecta pacientes y cuidadores de forma segura con
                                un simple escaneo.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal">
                        <article class="tarjeta-funcionalidad h-100">
                            <span class="tarjeta-funcionalidad__icono"><i class="bi bi-person-hearts"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-funcionalidad__titulo">Acompañamiento de cuidadores</h3>
                            <p class="tarjeta-funcionalidad__texto">Familiares y cuidadores pueden apoyar el
                                seguimiento según los permisos concedidos.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal">
                        <article class="tarjeta-funcionalidad h-100">
                            <span class="tarjeta-funcionalidad__icono"><i class="bi bi-broadcast-pin"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-funcionalidad__titulo">Solicitudes de ayuda</h3>
                            <p class="tarjeta-funcionalidad__texto">Alertas de emergencia hacia tus cuidadores
                                vinculados, con tu ubicación si lo autorizas.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cómo funciona -->
        <section class="seccion" id="como-funciona" aria-labelledby="titulo-como-funciona">
            <div class="container">
                <div class="encabezado-seccion reveal">
                    <p class="encabezado-seccion__etiqueta"><i class="bi bi-signpost-split" aria-hidden="true"></i>
                        Paso a paso</p>
                    <h2 class="encabezado-seccion__titulo" id="titulo-como-funciona">¿Cómo funciona Cuida?</h2>
                    <p class="encabezado-seccion__texto">Cuatro pasos sencillos separan a tu familia de una rutina de
                        medicamentos más organizada y tranquila.</p>
                </div>

                <ol class="pasos-cuida list-unstyled reveal">
                    <li class="paso-cuida">
                        <span class="paso-cuida__numero" aria-hidden="true">1</span>
                        <span class="paso-cuida__icono"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
                        <h3 class="paso-cuida__titulo">Crea tu cuenta</h3>
                        <p class="paso-cuida__texto">Regístrate y configura tu perfil.</p>
                    </li>
                    <li class="paso-cuida">
                        <span class="paso-cuida__numero" aria-hidden="true">2</span>
                        <span class="paso-cuida__icono"><i class="bi bi-journal-plus" aria-hidden="true"></i></span>
                        <h3 class="paso-cuida__titulo">Registra tus medicamentos</h3>
                        <p class="paso-cuida__texto">Agrega los medicamentos, dosis y horarios de tus tratamientos.</p>
                    </li>
                    <li class="paso-cuida">
                        <span class="paso-cuida__numero" aria-hidden="true">3</span>
                        <span class="paso-cuida__icono"><i class="bi bi-alarm" aria-hidden="true"></i></span>
                        <h3 class="paso-cuida__titulo">Programa tus recordatorios</h3>
                        <p class="paso-cuida__texto">Cuida te avisará cuando llegue la hora de cada toma.</p>
                    </li>
                    <li class="paso-cuida">
                        <span class="paso-cuida__numero" aria-hidden="true">4</span>
                        <span class="paso-cuida__icono"><i class="bi bi-qr-code-scan" aria-hidden="true"></i></span>
                        <h3 class="paso-cuida__titulo">Vincula a tus cuidadores</h3>
                        <p class="paso-cuida__texto">Facilita el acompañamiento de tus familiares mediante la
                            vinculación por código QR.</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Familiares y cuidadores -->
        <section class="seccion seccion--gris" id="familiares" aria-labelledby="titulo-familiares">
            <div class="container">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-6 reveal">
                        <div class="marco-foto">
                            <img src="data:image/jpeg;base64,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"
                                alt="Una mujer adulta acompaña con cariño a su madre adulta mayor en casa; ambas sonríen juntas"
                                class="marco-foto__imagen" width="1152" height="864" loading="lazy">
                            <div class="marco-foto__sello">
                                <i class="bi bi-people" aria-hidden="true"></i>
                                <span>Acompañados,<br>mejor</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 reveal">
                        <p class="encabezado-seccion__etiqueta"><i class="bi bi-person-heart" aria-hidden="true"></i>
                            Familiares y cuidadores</p>
                        <h2 class="encabezado-seccion__titulo" id="titulo-familiares">Porque cuidar también significa
                            estar presentes.</h2>
                        <p class="encabezado-seccion__texto">Cuida facilita el acompañamiento de las personas que más
                            quieres. Mediante la vinculación entre pacientes y cuidadores, puedes ayudar a mantener una
                            mejor organización de los tratamientos y estar atento a las solicitudes de ayuda.</p>

                        <ul class="lista-ventajas" aria-label="Ventajas para familiares y cuidadores">
                            <li><i class="bi bi-qr-code" aria-hidden="true"></i> Vinculación segura mediante QR</li>
                            <li><i class="bi bi-people" aria-hidden="true"></i> Acompañamiento de personas vinculadas
                            </li>
                            <li><i class="bi bi-broadcast-pin" aria-hidden="true"></i> Notificaciones de alertas de
                                emergencia</li>
                            <li><i class="bi bi-shield-check" aria-hidden="true"></i> Información compartida según los
                                permisos de vinculación</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seguridad y privacidad -->
        <section class="seccion" id="seguridad" aria-labelledby="titulo-seguridad">
            <div class="container">
                <div class="encabezado-seccion reveal">
                    <p class="encabezado-seccion__etiqueta"><i class="bi bi-shield-lock" aria-hidden="true"></i>
                        Seguridad y privacidad</p>
                    <h2 class="encabezado-seccion__titulo" id="titulo-seguridad">Tu información merece el mayor
                        cuidado.</h2>
                    <p class="encabezado-seccion__texto">Cuida está diseñada para proteger la información de sus
                        usuarios y facilitar el acceso seguro a las funcionalidades de la aplicación.</p>
                </div>

                <div class="row g-4">
                    <div class="col-sm-6 col-lg-4 reveal">
                        <article class="tarjeta-seguridad h-100">
                            <span class="tarjeta-seguridad__icono"><i class="bi bi-person-lock"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-seguridad__titulo">Autenticación de usuarios</h3>
                            <p class="tarjeta-seguridad__texto">Cada persona accede con su propia cuenta para usar las
                                funcionalidades de la aplicación.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-4 reveal">
                        <article class="tarjeta-seguridad h-100">
                            <span class="tarjeta-seguridad__icono"><i class="bi bi-database-lock"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-seguridad__titulo">Protección mediante Firebase</h3>
                            <p class="tarjeta-seguridad__texto">La información de la aplicación se protege con la
                                infraestructura de Firebase.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-4 reveal">
                        <article class="tarjeta-seguridad h-100">
                            <span class="tarjeta-seguridad__icono"><i class="bi bi-person-badge"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-seguridad__titulo">Acceso asociado a cada usuario</h3>
                            <p class="tarjeta-seguridad__texto">La información a la que se ingresa está asociada a cada
                                usuario y su cuenta.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-4 reveal">
                        <article class="tarjeta-seguridad h-100">
                            <span class="tarjeta-seguridad__icono"><i class="bi bi-diagram-2"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-seguridad__titulo">Gestión de vínculos</h3>
                            <p class="tarjeta-seguridad__texto">Los vínculos entre pacientes y cuidadores se gestionan
                                de forma explícita y autorizada.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-4 reveal">
                        <article class="tarjeta-seguridad h-100">
                            <span class="tarjeta-seguridad__icono"><i class="bi bi-geo-alt"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-seguridad__titulo">Control de emergencias y ubicación</h3>
                            <p class="tarjeta-seguridad__texto">El usuario controla sus solicitudes de emergencia y el
                                uso de su ubicación.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-4 reveal">
                        <article class="tarjeta-seguridad tarjeta-seguridad--legal h-100">
                            <span class="tarjeta-seguridad__icono"><i class="bi bi-file-earmark-text"
                                    aria-hidden="true"></i></span>
                            <h3 class="tarjeta-seguridad__titulo">Transparencia documentada</h3>
                            <p class="tarjeta-seguridad__texto">Conoce los detalles en nuestra <a
                                    href="https://gijac.com/cuida/politica-privacidad" target="_blank"
                                    rel="noopener">Política de Privacidad</a> y <a
                                    href="https://gijac.com/cuida/terminos-condiciones" target="_blank"
                                    rel="noopener">Términos y Condiciones</a>.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Descarga -->
        <section class="descarga" id="descargar" aria-labelledby="titulo-descarga">
            <div class="descarga__decoracion" aria-hidden="true">
                <span class="descarga__circulo descarga__circulo--1"></span>
                <span class="descarga__circulo descarga__circulo--2"></span>
            </div>
            <div class="container">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-7 reveal">
                        <h2 class="descarga__titulo" id="titulo-descarga">Empieza a cuidar lo que más importa.</h2>
                        <p class="descarga__texto">Descarga Cuida y lleva contigo una herramienta para organizar tus
                            medicamentos y acompañar tu bienestar.</p>

                        <div class="descarga__acciones">
                            <!-- Ranura para el distintivo oficial de Google Play:
                                al estar publicada la app, define CONFIG.playStoreUrl en script.js
                                o reemplaza este bloque por la imagen oficial del distintivo. -->
                            <a class="boton-play" id="botonPlayStore" href="{{ asset('build/archivos/app-release.apk') }}" data-play-store>
                                <i class="bi bi-google-play" aria-hidden="true"></i>
                                <span>
                                    <small id="botonPlayEtiqueta">Disponible en</small>
                                    <strong>Google Play</strong>
                                </span>
                            </a>
                            <p class="descarga__pronto" id="avisoPlayStore">
                                <i class="bi bi-clock-history" aria-hidden="true"></i> Muy pronto en Google Play. La
                                URL oficial de descarga se incorporará cuando la app esté publicada.
                            </p>
                        </div>

                        <ul class="descarga__confianza" aria-label="Qué obtienes con Cuida">
                            <li><i class="bi bi-bell-check" aria-hidden="true"></i> Recordatorios de medicamentos</li>
                            <li><i class="bi bi-people" aria-hidden="true"></i> Acompañamiento de cuidadores</li>
                            <li><i class="bi bi-shield-check" aria-hidden="true"></i> Tu información, protegida</li>
                        </ul>
                    </div>
                    <div class="col-lg-5 reveal">
                        <!-- Vista simplificada del teléfono -->
                        <div class="telefono telefono--compacto" role="img"
                            aria-label="Representación de la aplicación Cuida en un teléfono móvil">
                            <div class="telefono__altavoz" aria-hidden="true"></div>
                            <div class="telefono__pantalla">
                                <div class="app">
                                    <div class="app__cabecera">
                                        <img src="{{ asset('build/img/logo_cuida.png') }}"
                                            alt="" width="30" height="30" aria-hidden="true">
                                        <div>
                                            <p class="app__saludo">Hola, Marta</p>
                                            <p class="app__frase">Tu día, bien acompañado</p>
                                        </div>
                                        <span class="app__avatar" aria-hidden="true">M</span>
                                    </div>
                                    <div class="app__tarjeta app__tarjeta--destacada">
                                        <p class="app__etiqueta">Próxima toma</p>
                                        <p class="app__medicina">Losartán 50 mg</p>
                                        <p class="app__detalle"><i class="bi bi-capsule" aria-hidden="true"></i> 1
                                            tableta · <i class="bi bi-clock" aria-hidden="true"></i> 8:00 a. m.</p>
                                        <span class="app__boton">Confirmar toma</span>
                                    </div>
                                    <ul class="app__lista">
                                        <li>
                                            <span class="app__icono app__icono--pendiente"><i class="bi bi-capsule"
                                                    aria-hidden="true"></i></span>
                                            <div>
                                                <p class="app__nombre">Metformina 850 mg</p>
                                                <p class="app__mini">1 tableta · 2:00 p. m.</p>
                                            </div>
                                            <span class="app__estado app__estado--pendiente">Pendiente</span>
                                        </li>
                                        <li>
                                            <span class="app__icono app__icono--listo"><i class="bi bi-check-lg"
                                                    aria-hidden="true"></i></span>
                                            <div>
                                                <p class="app__nombre">Paracetamol 500 mg</p>
                                                <p class="app__mini">1 tableta · 6:00 a. m.</p>
                                            </div>
                                            <span class="app__estado app__estado--listo">Confirmada</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Preguntas frecuentes -->
        <section class="seccion" id="faq" aria-labelledby="titulo-faq">
            <div class="container container-estrecho">
                <div class="encabezado-seccion reveal">
                    <p class="encabezado-seccion__etiqueta"><i class="bi bi-patch-question" aria-hidden="true"></i>
                        Resolvemos tus dudas</p>
                    <h2 class="encabezado-seccion__titulo" id="titulo-faq">Preguntas frecuentes</h2>
                    <p class="encabezado-seccion__texto">Todo lo que necesitas saber sobre la organización de
                        medicamentos, el acompañamiento familiar y la privacidad en Cuida.</p>
                </div>

                <div class="accordion acordeon-cuida reveal" id="acordeonFaq">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">¿Qué es
                                Cuida?</button>
                        </h3>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#acordeonFaq">
                            <div class="accordion-body">
                                Cuida es una aplicación móvil para recordar medicamentos y organizar tu bienestar: te
                                ayuda a registrar tus medicamentos, recibir recordatorios oportunos y facilitar el
                                acompañamiento de familiares y cuidadores. Está pensada especialmente para adultos
                                mayores, pacientes y sus familias.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">¿Cómo puedo
                                registrar mis medicamentos?</button>
                        </h3>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#acordeonFaq">
                            <div class="accordion-body">
                                Desde la sección de medicamentos de la aplicación: agregas el nombre, la dosis, la
                                frecuencia y los horarios de cada tratamiento. La aplicación te guía paso a paso y
                                puedes editar la información cuando lo necesites.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">¿Puedo configurar
                                diferentes horarios?</button>
                        </h3>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#acordeonFaq">
                            <div class="accordion-body">
                                Sí. Cada medicamento puede tener sus propios horarios y frecuencias. Si tu tratamiento
                                cambia, solo tienes que actualizar los horarios y los recordatorios se ajustan
                                automáticamente.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">¿Qué sucede si no
                                confirmo una toma?</button>
                        </h3>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#acordeonFaq">
                            <div class="accordion-body">
                                La toma queda marcada como pendiente en tu registro del día, para que no pase
                                desapercibida. Así mantienes un control claro de tus tratamientos y tus cuidadores
                                vinculados pueden apoyar el seguimiento según los permisos de acompañamiento.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">¿Cómo puedo
                                vincular a un familiar o cuidador?</button>
                        </h3>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#acordeonFaq">
                            <div class="accordion-body">
                                La vinculación se realiza mediante un código QR que se genera en la aplicación. El
                                familiar o cuidador lo escanea y la vinculación queda autorizada por el paciente,
                                definiendo qué información se comparte. La vinculación puede revocarse en cualquier
                                momento.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">¿Cómo funcionan las
                                alertas de emergencia?</button>
                        </h3>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#acordeonFaq">
                            <div class="accordion-body">
                                Puedes solicitar ayuda desde la aplicación y tu solicitud se envía a tus cuidadores
                                vinculados, junto con tu ubicación si has autorizado su uso. Importante: Cuida no
                                reemplaza los servicios oficiales de emergencia; ante una urgencia médica, comunícate
                                con la línea de emergencias de tu localidad (en Colombia, 123).
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq7" aria-expanded="false" aria-controls="faq7">¿Cuida comparte mi
                                ubicación permanentemente?</button>
                        </h3>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#acordeonFaq">
                            <div class="accordion-body">
                                No. La ubicación solo se comparte cuando tú lo autorizas y en el contexto de las
                                funcionalidades que la requieren, como las solicitudes de ayuda. Puedes revisar y
                                cambiar los permisos de ubicación en la configuración de tu dispositivo en cualquier
                                momento.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq8" aria-expanded="false" aria-controls="faq8">¿Cómo puedo
                                eliminar mi cuenta?</button>
                        </h3>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#acordeonFaq">
                            <div class="accordion-body">
                                Puedes solicitar la eliminación de tu cuenta en cualquier momento. El procedimiento
                                detallado, paso a paso, está disponible en la página de <a
                                    href="https://gijac.com/cuida/eliminacion-datos" target="_blank"
                                    rel="noopener">eliminación de cuenta</a>.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Pie de página -->
    <footer class="pie" aria-label="Pie de página">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <div class="marca marca--pie">
                        <img src="{{ asset('build/img/logo_cuida.png') }}"
                            alt="Logotipo de Cuida" width="48" height="48">
                        <div>
                            <p class="marca__nombre">Cuida</p>
                            <p class="marca__lema">Tu bienestar, acompañado en cada momento</p>
                        </div>
                    </div>
                    <p class="pie__descripcion">Aplicación móvil para recordar medicamentos, controlar tratamientos y
                        facilitar el acompañamiento de familiares y cuidadores.</p>
                </div>

                <div class="col-6 col-lg-2 offset-lg-2">
                    <p class="pie__titulo">Explora</p>
                    <ul class="pie__lista list-unstyled">
                        <li><a href="#inicio">Inicio</a></li>
                        <li><a href="#funcionalidades">Funcionalidades</a></li>
                        <li><a href="#faq">Preguntas frecuentes</a></li>
                        <li><a href="mailto:soporte@gijac.com">Contacto</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3 offset-lg-1">
                    <p class="pie__titulo">Legal</p>
                    <ul class="pie__lista list-unstyled">
                        <li>
                            <a href="{{ route('cuida.privacidad') }}" aria-current="page">
                                Política de Privacidad
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cuida.terminos-condiciones') }}" id="enlace-terminos"
                                title="Términos y condiciones">
                                Términos y condiciones
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cuida.eliminacion-datos') }}" id="enlace-eliminacion-datos"
                                title="Eliminación de datos">
                                Eliminar datos
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pie__inferior">
                <p>© <span id="anioActual">2026</span> Cuida. Todos los derechos reservados.</p>
                <p>Desarrollado por <a href="https://gijac.com" target="_blank" rel="noopener">GIJAC</a></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        /* =============================================================
       Cuida — Landing page oficial
       Funcionalidades JavaScript (independientes del HTML y el CSS)
       ============================================================= */

        /* ---------- Configuración editable ----------
           Define aquí la URL oficial de Google Play cuando la aplicación
           esté publicada. Mientras esté vacía, el botón muestra el estado
           "Muy pronto en Google Play".                                     */
        const CONFIG_CUIDA = {
            // Ejemplo: "https://play.google.com/store/apps/details?id=com.gijac.cuida"
            playStoreUrl: "",
        };

        /* Marca temprana: permite al CSS diferenciar "con JavaScript" de
           "sin JavaScript" (las animaciones de aparición solo aplican si
           hay JS, para que el contenido nunca quede oculto).               */
        document.documentElement.classList.add("js");

        /* ---------- Utilidades ---------- */
        const PREFIERE_REDUCIR_MOVIMIENTO =
            window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        /* ---------- Barra de navegación: estado compacto al desplazarse ---------- */
        function iniciarBarraNavegacion() {
            const barra = document.getElementById("barraNavegacion");
            if (!barra) return;

            let marcado = false;

            function actualizar() {
                marcado = false;
                barra.classList.toggle("barra-compacta", window.scrollY > 40);
            }

            window.addEventListener("scroll", () => {
                if (!marcado) {
                    marcado = true;
                    window.requestAnimationFrame(actualizar);
                }
            }, {
                passive: true
            });

            actualizar();
        }

        /* ---------- Menú móvil: cerrar al elegir una opción ---------- */
        function iniciarMenuMovil() {
            const colapso = document.getElementById("menuPrincipal");
            if (!colapso) return;

            colapso.addEventListener("click", (evento) => {
                const enlace = evento.target.closest("a");
                if (!enlace) return;

                // Solo se cierra si el menú está abierto en modo hamburguesa
                const instancia = bootstrap.Collapse.getInstance(colapso);
                if (instancia && colapso.classList.contains("show")) {
                    instancia.hide();
                }
                void evento;
            });
        }

        /* ---------- Animaciones de aparición al desplazarse ---------- */
        function iniciarRevelados() {
            const elementos = document.querySelectorAll(".reveal");
            if (elementos.length === 0) return;

            if (PREFIERE_REDUCIR_MOVIMIENTO || !("IntersectionObserver" in window)) {
                elementos.forEach((el) => el.classList.add("visible"));
                return;
            }

            const observador = new IntersectionObserver((entradas) => {
                entradas.forEach((entrada) => {
                    if (entrada.isIntersecting) {
                        entrada.target.classList.add("visible");
                        observador.unobserve(entrada.target);
                    }
                });
            }, {
                rootMargin: "0px 0px -8% 0px",
                threshold: 0.12
            });

            elementos.forEach((el) => observador.observe(el));
        }

        /* ---------- Botón de Google Play ---------- */
        function iniciarBotonPlayStore() {
            const boton = document.getElementById("botonPlayStore");
            const etiqueta = document.getElementById("botonPlayEtiqueta");
            const aviso = document.getElementById("avisoPlayStore");
            if (!boton) return;

            if (CONFIG_CUIDA.playStoreUrl) {
                // App publicada: botón activo con la URL oficial
                boton.href = CONFIG_CUIDA.playStoreUrl;
                boton.target = "_blank";
                boton.rel = "noopener";
                if (etiqueta) etiqueta.textContent = "Disponible en";
                if (aviso) aviso.hidden = true;
            } else {
                // App pendiente de publicación: estado informativo
                boton.classList.add("boton-play--pendiente");
                // boton.href = "{{ asset('build/archivos/app-release.apk') }}";
                boton.setAttribute("aria-disabled", "true");
                boton.title = "Muy pronto en Google Play";
                if (etiqueta) etiqueta.textContent = "Muy pronto en";
                if (aviso) aviso.hidden = false;
            }

            boton.addEventListener("click", (evento) => {
                if (!CONFIG_CUIDA.playStoreUrl) {
                    evento.preventDefault();
                    if (aviso) {
                        aviso.style.transform = "scale(1.03)";
                        aviso.style.transition = "transform 0.3s ease";
                        window.setTimeout(() => {
                            aviso.style.transform = "none";
                        }, 300);
                    }
                }
            });
        }

        /* ---------- ScrollSpy propio (resaltado del enlace activo) ----------
           Se implementa con IntersectionObserver sobre el viewport para que
           el comportamiento sea consistente en todos los navegadores.       */
        function iniciarScrollSpy() {
            const enlaces = Array.from(
                document.querySelectorAll("#menuPrincipal .nav-link")
            );
            if (enlaces.length === 0) return;

            // Secciones en el orden en que aparecen en el documento
            const secciones = enlaces
                .map((enlace) => {
                    const destino = enlace.hash && document.querySelector(enlace.hash);
                    return destino ? {
                        enlace,
                        destino
                    } : null;
                })
                .filter(Boolean)
                .sort((a, b) => a.destino.offsetTop - b.destino.offsetTop);

            function marcarActiva(seccion) {
                enlaces.forEach((enlace) => {
                    const activo = enlace === seccion.enlace;
                    enlace.classList.toggle("active", activo);
                    if (activo) {
                        enlace.setAttribute("aria-current", "true");
                    } else {
                        enlace.removeAttribute("aria-current");
                    }
                });
            }

            const primeraVisible = (visibles) =>
                secciones.find((item) => visibles.has(item.destino));

            if ("IntersectionObserver" in window && !PREFIERE_REDUCIR_MOVIMIENTO) {
                const visibles = new Map();

                const observador = new IntersectionObserver(
                    (entradas) => {
                        entradas.forEach((entrada) => {
                            if (entrada.isIntersecting) {
                                visibles.set(entrada.target, true);
                            } else {
                                visibles.delete(entrada.target);
                            }
                        });

                        const activa = primeraVisible(visibles);
                        if (activa) marcarActiva(activa);
                    }, {
                        rootMargin: "-30% 0px -55% 0px"
                    }
                );

                secciones.forEach((item) => observador.observe(item.destino));
            } else {
                // Alternativa por posición de desplazamiento
                window.addEventListener("scroll", () => {
                    const limite = window.scrollY + window.innerHeight * 0.35;
                    let activa = secciones[0];
                    secciones.forEach((item) => {
                        if (item.destino.offsetTop <= limite) activa = item;
                    });
                    marcarActiva(activa);
                }, {
                    passive: true
                });
            }
        }

        /* ---------- Año del pie de página ---------- */
        function iniciarAnio() {
            const nodo = document.getElementById("anioActual");
            if (nodo) nodo.textContent = String(new Date().getFullYear());
        }

        /* ---------- Inicio ---------- */
        iniciarBarraNavegacion();
        iniciarMenuMovil();
        iniciarRevelados();
        iniciarBotonPlayStore();
        iniciarScrollSpy();
        iniciarAnio();
    </script>
</body>

</html>
