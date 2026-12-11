<!DOCTYPE html>
<html lang="es-CO">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Términos y Condiciones de Uso | CUIDA</title>
    <meta name="description"
        content="Conoce las condiciones de uso de CUIDA: qué es la aplicación, cómo utilizarla correctamente, tus derechos y responsabilidades, los límites del servicio y las reglas que permiten una experiencia segura de acompañamiento y bienestar.">
    <meta name="author" content="CUIDA">
    <meta name="robots" content="index, follow">

    <!-- Metadatos para redes sociales -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CUIDA">
    <meta property="og:title" content="Términos y Condiciones de Uso | CUIDA">
    <meta property="og:image" content="{{ asset('build/img/logo_cuida.png') }}">
    <meta property="og:description"
        content="Conoce las condiciones de uso de CUIDA, tus derechos y responsabilidades y las reglas que nos permiten ofrecerte una experiencia segura de acompañamiento y bienestar.">
    <meta property="og:locale" content="es_CO">
    <meta name="twitter:card" content="summary">

    <meta name="theme-color" content="#173B57">
    <!-- Al publicar, define aquí la URL definitiva de la página:
  <link rel="canonical" href="https://www.TUDOMINIO.com/terminos-y-condiciones"> -->

    <link rel="shortcut icon" href="{{ asset('build/img/logo_cuida.png') }}" />

    <!-- Tipografías: Inter (cuerpo) y Nunito Sans (títulos) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito+Sans:opsz,wght@6..12,700;6..12,800;6..12,900&display=swap"
        rel="stylesheet">

    <style>
        /* ==========================================================================
            CUIDA — Política de Privacidad y Tratamiento de Datos Personales
            Hoja de estilos principal
            Paleta institucional: azul oscuro #173B57 · azul #2878B9 · turquesa #35B8A5
            verde #45B879 · fondo #F5F8FA · blanco #FFFFFF · texto #263746 ·
            texto secundario #718096 · bordes #E2EAF0
            Tipografía: Inter (cuerpo) · Nunito Sans (títulos)
            ========================================================================== */

        /* ---------- Variables de diseño ---------- */
        :root {
            /* Colores de marca */
            --azul-oscuro: #173B57;
            --azul: #2878B9;
            --azul-enlace: #1E629E;
            /* variante más oscura para cumplir contraste 4.5:1 */
            --azul-tinte: #E8F1F9;
            --turquesa: #35B8A5;
            --turquesa-oscuro: #15776A;
            --turquesa-tinte: #E4F5F2;
            --verde: #45B879;
            --verde-oscuro: #1F7A44;
            --verde-tinte: #E7F6EE;
            --fondo: #F5F8FA;
            --blanco: #FFFFFF;
            --texto: #263746;
            --texto-secundario: #718096;
            /* usar solo en textos grandes o en negrilla */
            --texto-suave: #5F7086;
            /* variante más oscura para textos pequeños */
            --borde: #E2EAF0;

            /* Colores funcionales */
            --ambar-oscuro: #7A5200;
            --ambar-borde: #D9A441;
            --ambar-tinte: #FFF6E5;

            /* Tipografía */
            --fuente-cuerpo: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            --fuente-titulos: "Nunito Sans", "Inter", system-ui, "Segoe UI", Roboto, Arial, sans-serif;

            /* Métricas */
            --radio-tarjeta: 18px;
            --radio-elemento: 12px;
            --sombra-sutil: 0 1px 2px rgba(23, 59, 87, 0.05), 0 4px 14px rgba(23, 59, 87, 0.05);
            --sombra-media: 0 6px 22px rgba(23, 59, 87, 0.10);
            --alto-header: 72px;
        }

        /* ---------- Restablecimiento básico ---------- */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        @media (prefers-reduced-motion: no-preference) {
            html {
                scroll-behavior: smooth;
            }
        }

        body {
            margin: 0;
            font-family: var(--fuente-cuerpo);
            font-size: 1.0625rem;
            /* 17 px: legible para adultos mayores */
            line-height: 1.75;
            color: var(--texto);
            background-color: var(--fondo);
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: var(--fuente-titulos);
            color: var(--azul-oscuro);
            line-height: 1.3;
            margin: 0 0 0.75rem;
            text-wrap: balance;
        }

        p {
            margin: 0 0 1rem;
        }

        img,
        svg,
        video {
            max-width: 100%;
            height: auto;
        }

        /* Enfocar con teclado: indicador visible y de alto contraste */
        :focus-visible {
            outline: 3px solid var(--azul);
            outline-offset: 2px;
            border-radius: 4px;
        }

        /* Enlaces de contenido */
        a {
            color: var(--azul-enlace);
            text-decoration-thickness: 1.5px;
            text-underline-offset: 3px;
        }

        a:hover {
            color: var(--azul-oscuro);
        }

        .texto-suave {
            color: var(--texto-suave);
        }

        /* ---------- Enlace para saltar al contenido ---------- */
        .enlace-salto {
            position: absolute;
            left: -9999px;
            top: 0;
            z-index: 200;
            background: var(--blanco);
            color: var(--azul-oscuro);
            font-weight: 700;
            padding: 0.75rem 1.25rem;
            border-radius: 0 0 12px 0;
            box-shadow: var(--sombra-media);
        }

        .enlace-salto:focus {
            left: 0;
        }

        /* ---------- Barra de progreso de lectura ---------- */
        .barra-progreso {
            position: fixed;
            inset: 0 0 auto 0;
            height: 4px;
            z-index: 120;
            background: linear-gradient(90deg, var(--azul-oscuro), var(--azul) 40%, var(--turquesa) 75%, var(--verde));
            transform: scaleX(0);
            transform-origin: left;
            will-change: transform;
        }

        /* ---------- Encabezado ---------- */
        .cabecera {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--blanco);
            border-bottom: 1px solid var(--borde);
            box-shadow: 0 1px 3px rgba(23, 59, 87, 0.06);
        }

        .cabecera__interior {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0.6rem clamp(1rem, 4vw, 2rem);
            display: flex;
            align-items: center;
            gap: 0.9rem;
            flex-wrap: wrap;
            min-height: 72px;
        }

        .marca {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--azul-oscuro);
            min-width: 0;
        }

        .marca__logo {
            width: clamp(40px, 7vw, 48px);
            height: clamp(40px, 7vw, 48px);
            flex-shrink: 0;
        }

        .marca__nombre {
            font-family: var(--fuente-titulos);
            font-weight: 800;
            font-size: clamp(1.3rem, 3.5vw, 1.5rem);
            letter-spacing: 0.04em;
            line-height: 1.1;
            display: block;
        }

        .marca__lema {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--texto-suave);
            line-height: 1.3;
        }

        .cabecera__acciones {
            margin-left: auto;
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        /* ---------- Botones ---------- */
        .boton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 44px;
            padding: 0.55rem 1.2rem;
            border-radius: 999px;
            border: 2px solid transparent;
            font-family: var(--fuente-cuerpo);
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }

        .boton .icono {
            width: 1.15em;
            height: 1.15em;
        }

        .boton .texto-corto {
            display: none;
        }

        .boton--primario {
            background: var(--azul);
            color: var(--blanco);
        }

        .boton--primario:hover {
            background: var(--azul-enlace);
            color: var(--blanco);
        }

        .boton--claro {
            background: var(--blanco);
            color: var(--azul-oscuro);
            border-color: #C6D7E6;
        }

        .boton--claro:hover {
            background: var(--azul-tinte);
            border-color: var(--azul);
        }

        .boton--blanco {
            background: var(--blanco);
            color: var(--azul-enlace);
        }

        .boton--blanco:hover {
            background: #EAF3FB;
            color: var(--azul-oscuro);
        }

        .boton[aria-disabled="true"] {
            opacity: 0.55;
            cursor: not-allowed;
        }

        /* ---------- Iconos SVG ---------- */
        .icono {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        /* ---------- Sección principal (hero) ---------- */
        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(150deg, var(--azul-oscuro) 0%, #1F567E 55%, #2878B9 130%);
            color: var(--blanco);
        }

        .hero::before,
        .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .hero::before {
            width: 46vw;
            height: 46vw;
            min-width: 320px;
            min-height: 320px;
            right: -12vw;
            top: -14vw;
            background: radial-gradient(circle, rgba(53, 184, 165, 0.28) 0%, rgba(53, 184, 165, 0) 70%);
        }

        .hero::after {
            width: 38vw;
            height: 38vw;
            min-width: 280px;
            min-height: 280px;
            left: -10vw;
            bottom: -16vw;
            background: radial-gradient(circle, rgba(69, 184, 121, 0.22) 0%, rgba(69, 184, 121, 0) 70%);
        }

        .hero__interior {
            position: relative;
            z-index: 1;
            max-width: 1180px;
            margin: 0 auto;
            padding: clamp(2.6rem, 7vw, 4.6rem) clamp(1rem, 4vw, 2rem) clamp(3rem, 7vw, 4.8rem);
        }

        .hero__icono {
            width: clamp(64px, 10vw, 76px);
            height: clamp(64px, 10vw, 76px);
            border-radius: 20px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            margin-bottom: 1.4rem;
        }

        .hero__icono .icono {
            width: 55%;
            height: 55%;
            color: #7FE3D2;
        }

        .hero__etiqueta {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: rgba(23, 59, 87, 0.32);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: var(--blanco);
            font-size: 0.92rem;
            font-weight: 600;
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            margin-bottom: 1.1rem;
        }

        .hero__etiqueta .icono {
            width: 1em;
            height: 1em;
        }

        .hero h1 {
            color: var(--blanco);
            font-size: clamp(2.05rem, 5.5vw, 3.05rem);
            font-weight: 800;
            margin-bottom: 0.9rem;
        }

        .hero__subtitulo {
            max-width: 46rem;
            font-size: clamp(1.08rem, 2.4vw, 1.3rem);
            font-weight: 600;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.94);
            margin-bottom: 1.2rem;
        }

        .hero__intro {
            max-width: 46rem;
            font-size: 1.02rem;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 1.6rem;
        }

        .hero__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            align-items: center;
        }

        .hero__chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(23, 59, 87, 0.34);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: var(--blanco);
            font-size: 0.95rem;
            font-weight: 600;
            padding: 0.45rem 1rem;
            border-radius: 999px;
        }

        .hero__chip .icono {
            width: 1.1em;
            height: 1.1em;
            color: #7FE3D2;
        }

        .hero__chip--suave {
            color: rgba(255, 255, 255, 0.92);
        }

        /* ---------- Estructura general ---------- */
        .contenedor {
            max-width: 1180px;
            margin: 0 auto;
            padding-inline: clamp(1rem, 4vw, 2rem);
        }

        .contenido-principal {
            padding-block: clamp(1.8rem, 4vw, 2.8rem) clamp(2.4rem, 5vw, 3.5rem);
        }

        .zona-contenido {
            display: grid;
            grid-template-columns: 272px minmax(0, 1fr);
            gap: clamp(1.4rem, 3.5vw, 2.8rem);
            align-items: start;
        }

        @media (max-width: 1023px) {
            .zona-contenido {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* ---------- Nota editorial / leyenda ---------- */
        .nota-equipo {
            background: #FFFDF6;
            border: 1.5px dashed var(--ambar-borde);
            border-radius: var(--radio-elemento);
            padding: 1rem 1.2rem;
            margin-bottom: 1.8rem;
            font-size: 0.95rem;
        }

        .nota-equipo__titulo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            color: var(--ambar-oscuro);
            margin-bottom: 0.4rem;
        }

        .nota-equipo__titulo .icono {
            width: 1.2em;
            height: 1.2em;
        }

        .nota-equipo p {
            color: var(--texto);
            margin-bottom: 0.5rem;
        }

        .nota-equipo p:last-child {
            margin-bottom: 0;
        }

        /* ---------- Índice de contenidos ---------- */
        .columna-indice {
            position: sticky;
            top: calc(var(--alto-header) + 1rem);
            max-height: calc(100vh - var(--alto-header) - 2.5rem);
            overflow-y: auto;
            padding-bottom: 0.25rem;
        }

        .indice {
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: var(--radio-tarjeta);
            padding: 1.1rem 0.9rem;
            box-shadow: var(--sombra-sutil);
        }

        .indice__titulo {
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--texto-suave);
            margin: 0.2rem 0.4rem 0.7rem;
        }

        .indice__lista {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .indice__lista a {
            display: flex;
            align-items: baseline;
            gap: 0.55rem;
            padding: 0.42rem 0.6rem;
            border-radius: 9px;
            border-left: 3px solid transparent;
            color: var(--texto);
            font-size: 0.93rem;
            line-height: 1.45;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .indice__lista a:hover {
            background: var(--fondo);
            color: var(--azul-oscuro);
        }

        .indice__lista a.activo {
            background: var(--azul-tinte);
            border-left-color: var(--azul);
            color: var(--azul-oscuro);
            font-weight: 700;
        }

        .indice__numero {
            font-family: var(--fuente-titulos);
            font-weight: 800;
            color: var(--texto-suave);
            font-variant-numeric: tabular-nums;
            flex-shrink: 0;
        }

        .indice__lista a.activo .indice__numero {
            color: var(--azul);
        }

        /* Versión móvil del índice (menú desplegable) */
        .indice-movil {
            display: none;
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: var(--radio-tarjeta);
            box-shadow: var(--sombra-sutil);
            margin-bottom: 1.5rem;
        }

        .indice-movil summary {
            list-style: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 1rem 1.2rem;
            font-family: var(--fuente-titulos);
            font-weight: 800;
            font-size: 1.05rem;
            color: var(--azul-oscuro);
            border-radius: var(--radio-tarjeta);
        }

        .indice-movil summary::-webkit-details-marker {
            display: none;
        }

        .indice-movil summary .icono {
            width: 1.25em;
            height: 1.25em;
            transition: transform 0.2s ease;
        }

        .indice-movil[open] summary .icono {
            transform: rotate(180deg);
        }

        .indice-movil .indice__lista {
            padding: 0 0.7rem 0.8rem;
        }

        @media (max-width: 1023px) {
            .indice {
                display: none;
            }

            .indice-movil {
                display: block;
            }

            /* En pantallas pequeñas el índice desplegable no se mantiene fijo:
     así no tapa los títulos al navegar por anclas */
            .columna-indice {
                position: static;
            }
        }

        @media (min-width: 1024px) {
            .indice-movil {
                display: none;
            }
        }

        /* ---------- Secciones de contenido ---------- */
        .seccion {
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: var(--radio-tarjeta);
            box-shadow: var(--sombra-sutil);
            padding: clamp(1.5rem, 3.5vw, 2.3rem);
            margin-bottom: 1.6rem;
            scroll-margin-top: calc(var(--alto-header) + 1.4rem);
        }

        .seccion__cabecera {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--borde);
        }

        .seccion__icono {
            width: 54px;
            height: 54px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            background: var(--tinte, var(--azul-tinte));
            color: var(--acento, var(--azul));
            flex-shrink: 0;
        }

        .seccion__icono .icono {
            width: 28px;
            height: 28px;
        }

        .seccion__numero {
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--acento, var(--azul));
        }

        .seccion h2 {
            font-size: clamp(1.3rem, 2.8vw, 1.62rem);
            font-weight: 800;
            margin: 0;
        }

        .seccion h3 {
            font-size: 1.13rem;
            font-weight: 800;
            margin: 1.4rem 0 0.6rem;
        }

        .seccion> :last-child {
            margin-bottom: 0;
        }

        /* Separador entre secciones */
        .separador {
            border: 0;
            height: 2px;
            margin: 0 0 1.6rem;
            background: linear-gradient(90deg, transparent, var(--borde) 18%, var(--borde) 82%, transparent);
            border-radius: 2px;
        }

        /* ---------- Tarjetas informativas ---------- */
        .tarjetas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(262px, 100%), 1fr));
            gap: 1.1rem;
            margin: 1.1rem 0;
        }

        .tarjeta {
            background: var(--fondo);
            border: 1px solid var(--borde);
            border-radius: 14px;
            padding: 1.15rem 1.2rem;
        }

        .tarjeta__cabecera {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 0.55rem;
        }

        .tarjeta__icono {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: var(--blanco);
            border: 1px solid var(--borde);
            color: var(--acento, var(--azul));
            flex-shrink: 0;
        }

        .tarjeta__icono .icono {
            width: 21px;
            height: 21px;
        }

        .tarjeta h3 {
            margin: 0;
            font-size: 1.05rem;
        }

        .tarjeta ul {
            margin: 0.4rem 0 0;
        }

        /* Etiqueta de estado de funcionalidad (implementada / proyectada) */
        .estado {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.2rem 0.7rem;
            border-radius: 999px;
            white-space: nowrap;
        }

        .estado::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .estado--implementada {
            background: var(--verde-tinte);
            color: var(--verde-oscuro);
            border: 1px solid #BFE6D2;
        }

        .estado--proyectada {
            background: #EDF2F7;
            color: #4A6076;
            border: 1px solid #D8E1EA;
        }

        /* Etiquetas informativas */
        .etiqueta {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.2rem 0.7rem;
            border-radius: 999px;
            background: var(--azul-tinte);
            color: var(--azul-enlace);
            border: 1px solid #C9DCF0;
            white-space: nowrap;
        }

        .etiqueta--sensible {
            background: var(--turquesa-tinte);
            color: var(--turquesa-oscuro);
            border-color: #BFDFD8;
        }

        .etiqueta--verde {
            background: var(--verde-tinte);
            color: var(--verde-oscuro);
            border-color: #BFE6D2;
        }

        .fila-etiquetas {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
            margin: 0.35rem 0 0.9rem;
        }

        /* ---------- Bloques destacados y avisos ---------- */
        .destacado {
            border-radius: 14px;
            padding: 1.2rem 1.35rem;
            margin: 1.2rem 0;
        }

        .destacado--sensible {
            background: var(--turquesa-tinte);
            border: 1px solid #CBE9E2;
            border-left: 6px solid var(--turquesa);
        }

        .destacado__titulo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-family: var(--fuente-titulos);
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--turquesa-oscuro);
            margin-bottom: 0.55rem;
        }

        .destacado__titulo .icono {
            width: 1.35em;
            height: 1.35em;
        }

        .destacado p:last-child {
            margin-bottom: 0;
        }

        .aviso {
            background: var(--azul-tinte);
            border: 1px solid #D8E6F2;
            border-left: 6px solid var(--azul);
            border-radius: 14px;
            padding: 1.05rem 1.25rem;
            margin: 1.2rem 0;
            font-size: 0.98rem;
        }

        .aviso__titulo {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            font-weight: 800;
            color: var(--azul-enlace);
            margin-bottom: 0.4rem;
        }

        .aviso__titulo .icono {
            width: 1.3em;
            height: 1.3em;
        }

        .aviso p:last-child {
            margin-bottom: 0;
        }

        .aviso--alerta {
            background: #FFF9EF;
            border-color: #F0DFB8;
            border-left-color: var(--ambar-borde);
        }

        .aviso--alerta .aviso__titulo {
            color: var(--ambar-oscuro);
        }

        /* ---------- Listas ---------- */
        .lista-check {
            list-style: none;
            margin: 0.8rem 0;
            padding: 0;
        }

        .lista-check li {
            position: relative;
            padding-left: 2.1rem;
            margin-bottom: 0.55rem;
        }

        .lista-check li:last-child {
            margin-bottom: 0;
        }

        .lista-check li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0.32em;
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            background-color: var(--verde-tinte);
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%231F7A44" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>');
            background-size: 62%;
            background-position: center;
            background-repeat: no-repeat;
        }

        .lista-simple {
            list-style: none;
            margin: 0.6rem 0;
            padding: 0;
        }

        .lista-simple li {
            position: relative;
            padding-left: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .lista-simple li::before {
            content: "";
            position: absolute;
            left: 0.25rem;
            top: 0.72em;
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 50%;
            background: var(--turquesa);
        }

        /* Lista en dos columnas en pantallas amplias */
        .lista-dos-columnas {
            columns: 2;
            column-gap: 2.5rem;
        }

        @media (max-width: 640px) {
            .lista-dos-columnas {
                columns: 1;
            }
        }

        .lista-dos-columnas li {
            break-inside: avoid;
        }

        /* ---------- Datos pendientes de completar ---------- */
        .pendiente {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: var(--ambar-tinte);
            border: 1.5px dashed var(--ambar-borde);
            color: var(--ambar-oscuro);
            border-radius: 10px;
            padding: 0.28rem 0.75rem;
            font-size: 0.92rem;
            font-weight: 600;
            line-height: 1.5;
        }

        .pendiente::before {
            content: "";
            width: 1em;
            height: 1em;
            flex-shrink: 0;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%237A5200" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>');
            background-size: 100%;
            background-position: center;
            background-repeat: no-repeat;
        }

        .pendiente--bloque {
            display: flex;
            width: 100%;
        }

        /* Ficha del responsable del tratamiento */
        .ficha {
            margin: 1rem 0;
        }

        .ficha__fila {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem 1.5rem;
            padding: 0.85rem 0.2rem;
            border-bottom: 1px dashed var(--borde);
        }

        .ficha__fila:first-child {
            border-top: 1px dashed var(--borde);
        }

        .ficha__etiqueta {
            font-weight: 700;
            color: var(--azul-oscuro);
        }

        .ficha__valor {
            color: var(--texto);
            min-width: min(240px, 100%);
        }

        /* ---------- Rejillas especiales ---------- */
        .rejilla-verticales {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr));
            gap: 1rem;
            margin: 1rem 0;
            padding: 0;
            list-style: none;
        }

        .vertical {
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
            background: var(--fondo);
            border: 1px solid var(--borde);
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.98rem;
        }

        .vertical .icono {
            width: 20px;
            height: 20px;
            color: var(--acento, var(--azul));
            margin-top: 0.25rem;
        }

        /* ---------- Sección de cierre (contacto) ---------- */
        .cierre {
            position: relative;
            overflow: hidden;
            background: linear-gradient(150deg, var(--azul-oscuro) 0%, #1F567E 55%, #2878B9 135%);
            border-radius: 20px;
            color: var(--blanco);
            text-align: center;
            padding: clamp(2rem, 5.5vw, 3.2rem) clamp(1.3rem, 4vw, 2.6rem);
            margin: 1.6rem 0 0;
        }

        .cierre::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            right: -120px;
            top: -140px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(53, 184, 165, 0.3) 0%, rgba(53, 184, 165, 0) 70%);
            pointer-events: none;
        }

        .cierre__icono {
            width: 62px;
            height: 62px;
            margin: 0 auto 1.1rem;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .cierre__icono .icono {
            width: 30px;
            height: 30px;
            color: #7FE3D2;
        }

        .cierre h2 {
            color: var(--blanco);
            font-size: clamp(1.4rem, 3.4vw, 1.9rem);
            margin-bottom: 0.8rem;
        }

        .cierre__titulo {
            color: var(--blanco);
            font-size: clamp(1.4rem, 3.4vw, 1.9rem);
            margin-bottom: 0.8rem;
            font-family: var(--fuente-titulos);
            font-weight: 800;
        }

        .cierre p {
            max-width: 42rem;
            margin-inline: auto;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 500;
        }

        .cierre__acciones {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.8rem;
            margin-top: 1.5rem;
        }

        .cierre__correo {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.92);
        }

        .cierre__correo a {
            color: #A9D8EC;
            font-weight: 600;
        }

        .cierre__correo a:hover {
            color: var(--blanco);
        }

        .cierre .boton--blanco:focus-visible {
            outline-color: var(--blanco);
        }

        /* ---------- Pie de página ---------- */
        .pie {
            background: var(--azul-oscuro);
            color: var(--blanco);
        }

        .pie__interior {
            max-width: 1180px;
            margin: 0 auto;
            padding: clamp(2rem, 5vw, 3rem) clamp(1rem, 4vw, 2rem) 1.6rem;
        }

        .pie__superior {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem 3rem;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 1.8rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .pie__marca {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .pie__marca img {
            width: 52px;
            height: 52px;
        }

        .pie__nombre {
            font-family: var(--fuente-titulos);
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: 0.04em;
            line-height: 1.15;
        }

        .pie__lema {
            font-size: 0.92rem;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
        }

        .pie__enlaces {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }

        .pie__enlaces-titulo {
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0.3rem;
        }

        .pie__enlaces a {
            color: #A9D8EC;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .pie__enlaces a:hover {
            color: var(--blanco);
            text-decoration: underline;
            text-decoration-thickness: 1.5px;
            text-underline-offset: 3px;
        }

        .pie__enlaces .icono {
            width: 1.05em;
            height: 1.05em;
        }

        .pie__inferior {
            padding-top: 1.3rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1.5rem;
            justify-content: space-between;
            align-items: center;
            font-size: 0.92rem;
            color: rgba(255, 255, 255, 0.85);
        }

        .pie__nota {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
        }

        /* ---------- Ajustes de impresión (guardar en PDF) ---------- */
        @media print {
            :root {
                --alto-header: 0px;
            }

            body {
                font-size: 11pt;
                background: var(--blanco);
                color: #000000;
            }

            .barra-progreso,
            .cabecera__acciones,
            .nota-equipo,
            .indice,
            .indice-movil,
            .enlace-salto,
            .boton,
            .hero__icono,
            .cierre__icono {
                display: none !important;
            }

            .cabecera {
                position: static;
                box-shadow: none;
                border-bottom: 1px solid #CCCCCC;
            }

            .hero,
            .cierre {
                background: var(--blanco);
                color: #000000;
            }

            .hero h1,
            .cierre h2 {
                color: #000000;
            }

            .hero__subtitulo,
            .hero__intro,
            .hero__chip,
            .hero__etiqueta,
            .cierre p,
            .cierre__correo {
                color: #333333;
                border-color: #CCCCCC;
                background: transparent;
            }

            .hero::before,
            .hero::after,
            .cierre::before {
                display: none;
            }

            .zona-contenido {
                display: block;
            }

            .seccion {
                box-shadow: none;
                border: none;
                border-bottom: 1px solid #DDDDDD;
                border-radius: 0;
                padding: 0 0 1.2rem;
                margin-bottom: 1.2rem;
                break-inside: auto;
            }

            .tarjeta,
            .vertical,
            .destacado,
            .aviso,
            .nota-equipo {
                break-inside: avoid;
            }

            .cierre {
                border: 1px solid #CCCCCC;
            }

            a {
                color: #000000;
                text-decoration: underline;
            }
        }

        /* ---------- Movimiento reducido ---------- */
        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
            }
        }

        /* ---------- Mejoras de legibilidad en pantallas pequeñas ---------- */
        @media (max-width: 599px) {
            .cabecera__interior {
                gap: 0.4rem;
                padding-block: 0.45rem;
                min-height: 0;
            }

            .marca__logo {
                width: 40px;
                height: 40px;
            }

            .cabecera__acciones .boton {
                min-height: 42px;
                padding: 0.4rem 0.8rem;
                font-size: 0.92rem;
            }

            .boton .texto-completo {
                display: none;
            }

            .boton .texto-corto {
                display: inline;
            }
        }

        @media (max-width: 480px) {
            .marca__lema {
                display: none;
            }

            .cabecera__acciones .boton {
                padding: 0.4rem 0.75rem;
                font-size: 0.9rem;
            }

            /* Permite que las etiquetas largas se dividan en varias líneas
     para evitar desbordamiento horizontal en pantallas estrechas */
            .estado,
            .etiqueta {
                white-space: normal;
            }
        }

        /* ==========================================================================
        Componentes propios de la página de eliminación de cuenta
        ========================================================================== */

        /* ---------- Pasos del procedimiento ---------- */
        .pasos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr));
            gap: 1.1rem;
            margin: 1.2rem 0;
            padding: 0;
            list-style: none;
        }

        .paso {
            background: var(--fondo);
            border: 1px solid var(--borde);
            border-radius: 14px;
            padding: 1.15rem 1.2rem;
        }

        .paso__cabecera {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            margin-bottom: 0.6rem;
        }

        .paso__numero {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--acento, var(--azul));
            color: var(--blanco);
            font-family: var(--fuente-titulos);
            font-weight: 800;
            font-size: 1.2rem;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .paso__cabecera h3 {
            margin: 0;
            font-size: 1.05rem;
            line-height: 1.35;
        }

        .paso__icono {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: var(--blanco);
            border: 1px solid var(--borde);
            color: var(--acento, var(--azul));
            display: grid;
            place-items: center;
            margin-left: auto;
            flex-shrink: 0;
        }

        .paso__icono .icono {
            width: 21px;
            height: 21px;
        }

        .paso p {
            margin: 0.35rem 0 0;
            font-size: 0.98rem;
        }

        .paso .fila-etiquetas {
            margin: 0.7rem 0 0;
        }

        /* Ilustración del paso 2 (acceso al perfil) */
        .ilustracion {
            display: block;
            width: min(200px, 80%);
            height: auto;
            margin: 0.9rem auto 0;
        }

        /* ---------- Acordeón de preguntas frecuentes ---------- */
        .preguntas {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            margin: 1.2rem 0 0;
        }

        .pregunta {
            background: var(--fondo);
            border: 1px solid var(--borde);
            border-radius: 12px;
        }

        .pregunta summary {
            list-style: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.2rem;
            min-height: 44px;
            font-weight: 700;
            font-size: 1rem;
            color: var(--azul-oscuro);
            border-radius: 12px;
        }

        .pregunta summary::-webkit-details-marker {
            display: none;
        }

        .pregunta summary:hover {
            color: var(--azul-enlace);
        }

        .pregunta summary .icono {
            width: 1.2em;
            height: 1.2em;
            flex-shrink: 0;
            color: var(--azul);
            transition: transform 0.2s ease;
        }

        .pregunta[open] summary .icono {
            transform: rotate(180deg);
        }

        .pregunta__respuesta {
            margin: 0;
            padding: 0 1.2rem 1.15rem;
            font-size: 0.98rem;
        }

        /* ---------- Plantilla del mensaje de solicitud ---------- */
        .plantilla {
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: 12px;
            padding: 1rem 1.2rem;
            margin: 0.9rem 0;
        }

        .plantilla ol {
            margin: 0.4rem 0 0;
            padding-left: 1.4rem;
        }

        .plantilla li {
            margin-bottom: 0.45rem;
        }

        .plantilla__acciones {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.8rem;
            margin-top: 0.9rem;
        }

        .estado-copiado {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--verde-oscuro);
        }

        /* Dos botones en fila dentro del cierre */
        .cierre__acciones--fila {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* ---------- Impresión adicional para esta página ---------- */
        @media print {

            .pasos,
            .paso,
            .pregunta,
            .plantilla {
                break-inside: avoid;
            }

            .pregunta summary {
                padding-left: 0;
                padding-right: 0;
            }
        }

        /* ==========================================================================
            Componentes propios de la página de Términos y Condiciones
            ========================================================================== */

        /* ---------- Banner de advertencia importante (ámbar) ---------- */
        .destacado--alerta {
            background: linear-gradient(165deg, #FFF6DE 0%, #FFFDF6 100%);
            border-color: #E8D08D;
        }

        .destacado--alerta .destacado__titulo {
            color: #7A5200;
        }

        .destacado--alerta .destacado__titulo .icono {
            color: #B07C00;
        }

        .destacado--alerta .destacado__titulo,
        .destacado--alerta .destacado__titulo .icono {
            font-size: 1.05rem;
        }

        /* ---------- Estados dentro de las listas de funcionalidades ---------- */
        .vertical .estado {
            margin-left: auto;
            flex-shrink: 0;
        }

        @media (max-width: 599px) {
            .vertical .estado {
                margin-left: 0;
            }
        }

        /* ---------- Impresión adicional para esta página ---------- */
        @media print {

            .ficha,
            .ficha__fila,
            .destacado--alerta {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <!-- Enlace accesible para saltar al contenido -->
    <a class="enlace-salto" href="#contenido">Saltar al contenido principal</a>

    <!-- Barra de progreso de lectura -->
    <div class="barra-progreso" id="barra-progreso" aria-hidden="true"></div>

    <!-- Biblioteca de iconos (sprite SVG reutilizable) -->
    <svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden"
        aria-hidden="true" focusable="false">
        <symbol id="i-casa" viewBox="0 0 24 24">
            <path d="M3 9.5 12 3l9 6.5V20a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 20Z" />
            <path d="M9 21.5v-8h6v8" />
        </symbol>
        <symbol id="i-impresora" viewBox="0 0 24 24">
            <path d="M6 9V3h12v6" />
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
            <rect x="6" y="14" width="12" height="8" rx="1" />
        </symbol>
        <symbol id="i-documento" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <path d="M14 2v6h6" />
            <path d="M16 13H8" />
            <path d="M16 17H8" />
            <path d="M10 9H8" />
        </symbol>
        <symbol id="i-usuario" viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
        </symbol>
        <symbol id="i-usuarios" viewBox="0 0 24 24">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </symbol>
        <symbol id="i-ajustes" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="3" />
            <path
                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
        </symbol>
        <symbol id="i-campana" viewBox="0 0 24 24">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
        </symbol>
        <symbol id="i-correo" viewBox="0 0 24 24">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
        </symbol>
        <symbol id="i-candado" viewBox="0 0 24 24">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
        </symbol>
        <symbol id="i-reloj" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 6v6l4 2" />
        </symbol>
        <symbol id="i-ayuda" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <circle cx="12" cy="12" r="4" />
            <path d="m4.93 4.93 4.24 4.24" />
            <path d="m14.83 14.83 4.24 4.24" />
            <path d="m14.83 9.17 4.24-4.24" />
            <path d="m4.93 19.07 4.24-4.24" />
        </symbol>
        <symbol id="i-mensaje" viewBox="0 0 24 24">
            <path
                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
        </symbol>
        <symbol id="i-check" viewBox="0 0 24 24">
            <path d="M20 6 9 17l-5-5" />
        </symbol>
        <symbol id="i-check-circulo" viewBox="0 0 24 24">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
            <path d="M22 4 12 14.01l-3-3" />
        </symbol>
        <symbol id="i-alerta" viewBox="0 0 24 24">
            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
            <path d="M12 9v4" />
            <path d="M12 17h.01" />
        </symbol>
        <symbol id="i-escudo" viewBox="0 0 24 24">
            <path
                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
        </symbol>
        <symbol id="i-escudo-check" viewBox="0 0 24 24">
            <path
                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
            <path d="m9 12 2 2 4-4" />
        </symbol>
        <symbol id="i-escudo-alerta" viewBox="0 0 24 24">
            <path
                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
            <path d="M12 8v4" />
            <path d="M12 16h.01" />
        </symbol>
        <symbol id="i-info" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 16v-4" />
            <path d="M12 8h.01" />
        </symbol>
        <symbol id="i-chevron-abajo" viewBox="0 0 24 24">
            <path d="m6 9 6 6 6-6" />
        </symbol>
        <symbol id="i-pastilla" viewBox="0 0 24 24">
            <path d="M10.5 20.5a5 5 0 0 1-7.07-7.07l9.9-9.9a5 5 0 0 1 7.07 7.07l-9.9 9.9Z" />
            <path d="m8.5 8.5 7 7" />
        </symbol>
        <symbol id="i-base-datos" viewBox="0 0 24 24">
            <ellipse cx="12" cy="5" rx="9" ry="3" />
            <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3" />
            <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5" />
        </symbol>
        <symbol id="i-qr" viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="2" />
            <path d="M8 8h3v3H8z" />
            <path d="M13 8h3v3h-3z" />
            <path d="M8 13h3v3H8z" />
            <path d="M13 13h3v3h-3z" />
        </symbol>
        <symbol id="i-credencial" viewBox="0 0 24 24">
            <rect x="2" y="5" width="20" height="14" rx="2" />
            <circle cx="8" cy="11" r="2" />
            <path d="M4.6 16.6c.8-1.6 2-2.3 3.4-2.3s2.6.7 3.4 2.3" />
            <path d="M14 9.5h5" />
            <path d="M14 12.5h5" />
            <path d="M14 15.5h3" />
        </symbol>
        <symbol id="i-mapa" viewBox="0 0 24 24">
            <path d="M1 6v16l7-4 8 4 7-4V2l-7 4-8-4-7 4z" />
            <path d="M8 2v16" />
            <path d="M16 6v16" />
        </symbol>
        <symbol id="i-microfono" viewBox="0 0 24 24">
            <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z" />
            <path d="M19 10v2a7 7 0 0 1-14 0v-2" />
            <path d="M12 19v4" />
            <path d="M8 23h8" />
        </symbol>
        <symbol id="i-refrescar" viewBox="0 0 24 24">
            <path d="M23 4v6h-6" />
            <path d="M1 20v-6h6" />
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10" />
            <path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14" />
        </symbol>
        <symbol id="i-balanza" viewBox="0 0 24 24">
            <path d="m16 16 3-8 3 8c-.9.7-1.9 1-3 1s-2.1-.3-3-1Z" />
            <path d="m2 16 3-8 3 8c-.9.7-1.9 1-3 1s-2.1-.3-3-1Z" />
            <path d="M7 21h10" />
            <path d="M12 3v18" />
            <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" />
        </symbol>
        <symbol id="i-pulso" viewBox="0 0 24 24">
            <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
        </symbol>
        <symbol id="i-destellos" viewBox="0 0 24 24">
            <path
                d="m12 3 1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3Z" />
        </symbol>
        <symbol id="i-globo" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
            <path d="M2 12h20" />
        </symbol>
        <symbol id="i-papelera" viewBox="0 0 24 24">
            <path d="M3 6h18" />
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            <path d="M10 11v6" />
            <path d="M14 11v6" />
        </symbol>
        <symbol id="i-movil" viewBox="0 0 24 24">
            <rect x="7" y="2" width="10" height="20" rx="2" />
            <path d="M12 18h.01" />
        </symbol>
    </svg>

    <!-- Encabezado -->
    <header class="cabecera">
        <div class="cabecera__interior">
            <a class="marca" href="#inicio"
                aria-label="CUIDA — Tu bienestar, siempre acompañado. Ir al inicio de la página">
                <img class="marca__logo"
                    src="{{ asset('build/img/logo_cuida.png') }}"
                    alt="Logotipo de CUIDA" width="48" height="48">
                <span class="marca__texto">
                    <span class="marca__nombre">CUIDA</span>
                    <span class="marca__lema">Tu bienestar, siempre acompañado</span>
                </span>
            </a>
            <div class="cabecera__acciones">
                <a class="boton boton--claro" href="{{ route('cuida.index') }}" id="boton-inicio">
                    <svg class="icono" aria-hidden="true" focusable="false">
                        <use href="#i-casa"></use>
                    </svg>
                    Volver al inicio
                </a>
                <button class="boton boton--primario" type="button" data-imprimir>
                    <svg class="icono" aria-hidden="true" focusable="false">
                        <use href="#i-impresora"></use>
                    </svg>
                    <span class="texto-completo">Imprimir o guardar en PDF</span>
                    <span class="texto-corto">Guardar en PDF</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Sección principal -->
    <section class="hero" id="inicio" aria-labelledby="titulo-principal">
        <div class="hero__interior">
            <div class="hero__icono">
                <svg class="icono" aria-hidden="true" focusable="false">
                    <use href="#i-documento"></use>
                </svg>
            </div>
            <p class="hero__etiqueta">
                <svg class="icono" aria-hidden="true" focusable="false">
                    <use href="#i-info"></use>
                </svg>
                Condiciones de uso de CUIDA
            </p>
            <h1 id="titulo-principal">Términos y Condiciones</h1>
            <p class="hero__subtitulo">Conoce las condiciones de uso de CUIDA, tus derechos y responsabilidades y las
                reglas que nos permiten ofrecerte una experiencia segura de acompañamiento y bienestar.</p>
            <p class="hero__intro">Estas condiciones forman el acuerdo entre tú y CUIDA. Te invitamos a leerlas con
                calma antes de registrarte: al aceptarlas confirmas que conoces cómo funciona la aplicación, qué puedes
                esperar de ella y qué responsabilidades acompañan su uso. Si tienes dudas, nuestro equipo puede ayudarte
                antes de comenzar.</p>
            <div class="hero__meta">
                <span class="hero__chip">
                    <svg class="icono" aria-hidden="true" focusable="false">
                        <use href="#i-reloj"></use>
                    </svg>
                    Última actualización: <span data-config="fecha-actualizacion">2 de diciembre de 2026</span>
                </span>
                <span class="hero__chip hero__chip--suave">
                    <svg class="icono" aria-hidden="true" focusable="false">
                        <use href="#i-escudo"></use>
                    </svg>
                    Versión <span data-config="version">1.0</span> · Borrador pendiente de revisión jurídica
                </span>
            </div>
        </div>
    </section>

    <main id="contenido">
        <div class="contenedor contenido-principal">

            <!-- Nota editorial: leyenda de marcadores -->
            <aside class="nota-equipo" aria-label="Nota para el equipo editorial de CUIDA">
                <p class="nota-equipo__titulo">
                    <svg class="icono" aria-hidden="true" focusable="false">
                        <use href="#i-info"></use>
                    </svg>
                    Nota para el equipo de CUIDA (retirar antes de publicar)
                </p>
                <p>Los recuadros con borde punteado <span class="pendiente">Pendiente de completar</span> indican datos
                    editables que deben diligenciarse antes de la publicación: la identificación del titular, los
                    contactos y el modelo comercial. Ningún dato empresarial, precio o proveedor fue inventado.</p>
                <p>Las etiquetas de estado diferencian funcionalidades <span
                        class="estado estado--implementada">Implementada</span> de <span
                        class="estado estado--proyectada">Proyectada</span>; ajústalas al alcance real de cada versión
                    de la aplicación.</p>
            </aside>

            <div class="zona-contenido">

                <!-- Índice de contenidos (barra lateral fija en escritorio) -->
                <aside class="columna-indice">
                    <nav class="indice" aria-label="Índice de contenidos de los términos y condiciones">
                        <p class="indice__titulo">Contenido</p>
                        <ol class="indice__lista" id="lista-indice">
                            <li><a href="#s1"><span class="indice__numero">1</span> Aceptación de los términos</a>
                            </li>
                            <li><a href="#s2"><span class="indice__numero">2</span> Identificación del titular</a>
                            </li>
                            <li><a href="#s3"><span class="indice__numero">3</span> ¿Qué es CUIDA?</a></li>
                            <li><a href="#s4"><span class="indice__numero">4</span> Requisitos para utilizar
                                    CUIDA</a></li>
                            <li><a href="#s5"><span class="indice__numero">5</span> Registro y administración de
                                    cuentas</a></li>
                            <li><a href="#s6"><span class="indice__numero">6</span> Registro y gestión de
                                    medicamentos</a></li>
                            <li><a href="#s7"><span class="indice__numero">7</span> Recordatorios y
                                    notificaciones</a></li>
                            <li><a href="#s8"><span class="indice__numero">8</span> Uso del asistente de voz</a>
                            </li>
                            <li><a href="#s9"><span class="indice__numero">9</span> Lectura de fórmulas e
                                    inteligencia artificial</a></li>
                            <li><a href="#s10"><span class="indice__numero">10</span> Vinculación de familiares y
                                    cuidadores</a></li>
                            <li><a href="#s11"><span class="indice__numero">11</span> Funciones de emergencia y
                                    ubicación</a></li>
                            <li><a href="#s12"><span class="indice__numero">12</span> Responsabilidades del
                                    usuario</a></li>
                            <li><a href="#s13"><span class="indice__numero">13</span> Responsabilidades de
                                    CUIDA</a></li>
                            <li><a href="#s14"><span class="indice__numero">14</span> Limitaciones del servicio</a>
                            </li>
                            <li><a href="#s15"><span class="indice__numero">15</span> CUIDA no reemplaza la
                                    atención médica</a></li>
                            <li><a href="#s16"><span class="indice__numero">16</span> Propiedad intelectual</a>
                            </li>
                            <li><a href="#s17"><span class="indice__numero">17</span> Servicios de terceros</a>
                            </li>
                            <li><a href="#s18"><span class="indice__numero">18</span> Planes, pagos y
                                    funcionalidades premium</a></li>
                            <li><a href="#s19"><span class="indice__numero">19</span> Suspensión y terminación de
                                    cuentas</a></li>
                            <li><a href="#s20"><span class="indice__numero">20</span> Protección de datos
                                    personales</a></li>
                            <li><a href="#s21"><span class="indice__numero">21</span> Modificaciones de los
                                    términos</a></li>
                            <li><a href="#s22"><span class="indice__numero">22</span> Disponibilidad y
                                    actualizaciones</a></li>
                            <li><a href="#s23"><span class="indice__numero">23</span> Legislación aplicable</a>
                            </li>
                            <li><a href="#s24"><span class="indice__numero">24</span> Contacto y soporte</a></li>
                        </ol>
                    </nav>

                    <!-- Índice desplegable en dispositivos móviles -->
                    <nav aria-label="Índice de contenidos (menú desplegable)">
                        <details class="indice-movil" id="indice-movil">
                            <summary>
                                <span>Ir a una sección</span>
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-chevron-abajo"></use>
                                </svg>
                            </summary>
                            <ol class="indice__lista" id="lista-indice-movil">
                                <li><a href="#s1"><span class="indice__numero">1</span> Aceptación de los
                                        términos</a></li>
                                <li><a href="#s2"><span class="indice__numero">2</span> Identificación del
                                        titular</a></li>
                                <li><a href="#s3"><span class="indice__numero">3</span> ¿Qué es CUIDA?</a></li>
                                <li><a href="#s4"><span class="indice__numero">4</span> Requisitos para utilizar
                                        CUIDA</a></li>
                                <li><a href="#s5"><span class="indice__numero">5</span> Registro y administración
                                        de cuentas</a></li>
                                <li><a href="#s6"><span class="indice__numero">6</span> Registro y gestión de
                                        medicamentos</a></li>
                                <li><a href="#s7"><span class="indice__numero">7</span> Recordatorios y
                                        notificaciones</a></li>
                                <li><a href="#s8"><span class="indice__numero">8</span> Uso del asistente de
                                        voz</a></li>
                                <li><a href="#s9"><span class="indice__numero">9</span> Lectura de fórmulas e
                                        inteligencia artificial</a></li>
                                <li><a href="#s10"><span class="indice__numero">10</span> Vinculación de familiares
                                        y cuidadores</a></li>
                                <li><a href="#s11"><span class="indice__numero">11</span> Funciones de emergencia y
                                        ubicación</a></li>
                                <li><a href="#s12"><span class="indice__numero">12</span> Responsabilidades del
                                        usuario</a></li>
                                <li><a href="#s13"><span class="indice__numero">13</span> Responsabilidades de
                                        CUIDA</a></li>
                                <li><a href="#s14"><span class="indice__numero">14</span> Limitaciones del
                                        servicio</a></li>
                                <li><a href="#s15"><span class="indice__numero">15</span> CUIDA no reemplaza la
                                        atención médica</a></li>
                                <li><a href="#s16"><span class="indice__numero">16</span> Propiedad intelectual</a>
                                </li>
                                <li><a href="#s17"><span class="indice__numero">17</span> Servicios de terceros</a>
                                </li>
                                <li><a href="#s18"><span class="indice__numero">18</span> Planes, pagos y
                                        funcionalidades premium</a></li>
                                <li><a href="#s19"><span class="indice__numero">19</span> Suspensión y terminación
                                        de cuentas</a></li>
                                <li><a href="#s20"><span class="indice__numero">20</span> Protección de datos
                                        personales</a></li>
                                <li><a href="#s21"><span class="indice__numero">21</span> Modificaciones de los
                                        términos</a></li>
                                <li><a href="#s22"><span class="indice__numero">22</span> Disponibilidad y
                                        actualizaciones</a></li>
                                <li><a href="#s23"><span class="indice__numero">23</span> Legislación aplicable</a>
                                </li>
                                <li><a href="#s24"><span class="indice__numero">24</span> Contacto y soporte</a>
                                </li>
                            </ol>
                        </details>
                    </nav>
                </aside>

                <!-- Texto de los términos -->
                <div class="columna-texto">

                    <!-- 1. Aceptación de los términos y condiciones -->
                    <section class="seccion" id="s1" aria-labelledby="encabezado-s1"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check-circulo"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 1</p>
                                <h2 id="encabezado-s1">1. Aceptación de los términos y condiciones</h2>
                            </div>
                        </div>

                        <p>Estos Términos y Condiciones regulan el acceso y la utilización de la aplicación CUIDA.
                            Describen qué es la aplicación, cómo debe utilizarse, qué puede esperar el usuario del
                            servicio y qué compromisos adquiere al usarlo.</p>
                        <p>Al utilizar CUIDA, el usuario reconoce este marco de juego limpio:</p>

                        <ul class="lista-check">
                            <li>Al registrarse, acceder o utilizar la aplicación, el usuario declara haber <strong>leído
                                    y comprendido</strong> estas condiciones.</li>
                            <li>El usuario debe <strong>aceptar expresamente</strong> los términos antes de utilizar las
                                funcionalidades que así lo requieran, como la creación de una cuenta.</li>
                            <li>Si no está de acuerdo con estas condiciones, debe <strong>abstenerse de
                                    utilizar</strong> la aplicación.</li>
                            <li>CUIDA podrá <strong>registrar y conservar evidencia de la aceptación</strong> de los
                                términos cuando corresponda, como parte de sus buenas prácticas y obligaciones legales.
                            </li>
                        </ul>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                La aceptación se solicita de forma expresa
                            </p>
                            <p>Cuando una funcionalidad requiera consentimiento o aceptación, CUIDA la solicitará de
                                manera expresa (por ejemplo, mediante una casilla de aceptación al crear la cuenta).
                                Instalar o desinstalar la aplicación no sustituye esa aceptación expresa.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 2. Identificación del titular de CUIDA -->
                    <section class="seccion" id="s2" aria-labelledby="encabezado-s2"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-credencial"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 2</p>
                                <h2 id="encabezado-s2">2. Identificación del titular de CUIDA</h2>
                            </div>
                        </div>

                        <p>CUIDA es operado por el responsable de la plataforma, cuyos datos de identificación se
                            relacionan a continuación. Esta información permite al usuario conocer con quién interactúa
                            y a quién dirigir sus solicitudes.</p>

                        <div class="tarjeta ficha" style="--acento:#35B8A5">
                            <div class="ficha__fila">
                                <span class="ficha__etiqueta">Nombre o razón social</span>
                                <span class="ficha__valor" data-config-slot="titular-nombre"><span
                                        class="pendiente">Pendiente de completar</span></span>
                            </div>
                            <div class="ficha__fila">
                                <span class="ficha__etiqueta">NIT o identificación tributaria</span>
                                <span class="ficha__valor" data-config-slot="titular-nit"><span
                                        class="pendiente">Pendiente de completar</span></span>
                            </div>
                            <div class="ficha__fila">
                                <span class="ficha__etiqueta">Domicilio</span>
                                <span class="ficha__valor" data-config-slot="titular-domicilio"><span
                                        class="pendiente">Pendiente de completar</span></span>
                            </div>
                            <div class="ficha__fila">
                                <span class="ficha__etiqueta">Correo electrónico de contacto</span>
                                <span class="ficha__valor" data-config-slot="titular-correo"><span
                                        class="pendiente">Pendiente de completar</span></span>
                            </div>
                            <div class="ficha__fila">
                                <span class="ficha__etiqueta">Teléfono de contacto</span>
                                <span class="ficha__valor" data-config-slot="titular-telefono"><span
                                        class="pendiente">Pendiente de completar</span></span>
                            </div>
                            <div class="ficha__fila">
                                <span class="ficha__etiqueta">Sitio web</span>
                                <span class="ficha__valor" data-config-slot="titular-web"><span
                                        class="pendiente">Pendiente de completar</span></span>
                            </div>
                        </div>

                        <div class="aviso aviso--alerta">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Información pendiente de diligenciar
                            </p>
                            <p>Los datos de esta ficha deben completarse con la información legal real del responsable
                                antes de publicar este documento (ver nota para el equipo al inicio de la página).</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 3. ¿Qué es CUIDA? -->
                    <section class="seccion" id="s3" aria-labelledby="encabezado-s3"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ajustes"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 3</p>
                                <h2 id="encabezado-s3">3. ¿Qué es CUIDA?</h2>
                            </div>
                        </div>

                        <p>CUIDA es una <strong>aplicación móvil de acompañamiento</strong> que ayuda a las personas a
                            organizar y seguir sus rutinas de cuidado, con especial atención en el seguimiento de
                            medicamentos. Está pensada para pacientes, adultos mayores, familiares y cuidadores que
                            desean llevar un control claro y tranquilo del día a día.</p>

                        <div class="fila-etiquetas">
                            <span class="estado estado--implementada">Funcionalidades activas en la aplicación</span>
                            <span class="estado estado--proyectada">Funcionalidades en desarrollo</span>
                        </div>

                        <p>Estas son las funcionalidades de CUIDA y su estado actual:</p>

                        <ul class="rejilla-verticales">
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuario"></use>
                                </svg> Registro de usuarios <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-credencial"></use>
                                </svg> Administración de perfiles de pacientes <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-pastilla"></use>
                                </svg> Registro de medicamentos <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-reloj"></use>
                                </svg> Configuración de dosis y horarios <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-campana"></use>
                                </svg> Recordatorios de medicamentos <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-mensaje"></use>
                                </svg> Notificaciones <span class="estado estado--implementada">Implementada</span>
                            </li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-microfono"></use>
                                </svg> Reproducción de recordatorios mediante voz <span
                                    class="estado estado--proyectada">Proyectada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg> Confirmación de medicamentos tomados <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-pulso"></use>
                                </svg> Seguimiento de actividades <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuarios"></use>
                                </svg> Vinculación de familiares y cuidadores <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-destellos"></use>
                                </svg> Lectura asistida de fórmulas médicas <span
                                    class="estado estado--implementada">Implementada</span></li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ayuda"></use>
                                </svg> Funciones de ayuda y emergencia <span
                                    class="estado estado--proyectada">Proyectada</span></li>
                        </ul>

                        <p>Las funcionalidades marcadas como <span class="estado estado--proyectada">Proyectada</span>
                            se encuentran en desarrollo: se describen aquí para informar la dirección del producto y
                            <strong>no deben entenderse como disponibles</strong> hasta que CUIDA lo comunique. Esta
                            página se actualizará a medida que se incorporen nuevas funciones.</p>
                    </section>

                    <hr class="separador">

                    <!-- 4. Requisitos para utilizar CUIDA -->
                    <section class="seccion" id="s4" aria-labelledby="encabezado-s4"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-candado"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 4</p>
                                <h2 id="encabezado-s4">4. Requisitos para utilizar CUIDA</h2>
                            </div>
                        </div>

                        <p>Para utilizar CUIDA de manera adecuada, el usuario necesita:</p>

                        <ul class="lista-check">
                            <li>Contar con un <strong>dispositivo compatible</strong> con la aplicación.</li>
                            <li>Tener <strong>acceso a internet</strong> cuando la funcionalidad lo requiera.</li>
                            <li>Proporcionar <strong>información verdadera y actualizada</strong>.</li>
                            <li>Mantener <strong>protegidas las credenciales de acceso</strong> a su cuenta.</li>
                            <li>Utilizar la aplicación de <strong>manera responsable</strong> y conforme a estas
                                condiciones.</li>
                            <li>Aceptar las <strong>condiciones y políticas aplicables</strong>, incluida la Política de
                                Privacidad.</li>
                        </ul>

                        <div class="destacado destacado--sensible">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuarios"></use>
                                </svg>
                                Uso por menores de edad
                            </p>
                            <p>Los menores de edad solo deben utilizar CUIDA bajo las condiciones de
                                <strong>autorización, representación y acompañamiento</strong> que resulten aplicables
                                conforme a la legislación colombiana. Cuando corresponda, la cuenta de un menor debe ser
                                gestionada con la participación de sus padres, representantes legales o personas
                                responsables de su cuidado, quienes acompañan el uso de la aplicación y las decisiones
                                sobre su información.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 5. Registro y administración de cuentas -->
                    <section class="seccion" id="s5" aria-labelledby="encabezado-s5"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuario"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 5</p>
                                <h2 id="encabezado-s5">5. Registro y administración de cuentas</h2>
                            </div>
                        </div>

                        <p>La cuenta se crea desde la propia aplicación: el usuario descarga CUIDA, se registra con sus
                            datos básicos y acepta estos términos y la Política de Privacidad. A partir de ese momento,
                            la cuenta le permite administrar su perfil, registrar medicamentos y configurar
                            recordatorios.</p>
                        <p>La administración de la cuenta implica los siguientes compromisos:</p>

                        <ul class="lista-check">
                            <li>Suministrar <strong>información correcta y vigente</strong>, pues ella sostiene el
                                funcionamiento del servicio.</li>
                            <li><strong>Proteger las credenciales de acceso</strong>: contraseñas y dispositivos no
                                deben compartirse con terceros.</li>
                            <li><strong>No suplantar</strong> a otras personas ni crear cuentas con identidades ajenas.
                            </li>
                            <li><strong>Informar</strong> a CUIDA sobre accesos no autorizados o pérdida de
                                credenciales, tan pronto se conozcan.</li>
                            <li><strong>Actualizar</strong> la información del perfil cuando cambie.</li>
                        </ul>

                        <p>Cada usuario es <strong>responsable de las actividades realizadas desde su cuenta</strong>,
                            sin perjuicio de las obligaciones de seguridad que corresponden a CUIDA conforme a estas
                            condiciones y a la normativa aplicable.</p>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo"></use>
                                </svg>
                                Suspensión o cierre con causa justificada
                            </p>
                            <p>CUIDA podrá suspender o cerrar una cuenta cuando exista una causa justificada, como el
                                incumplimiento grave de estos términos (ver sección 19). Salvo que las circunstancias lo
                                impidan, se informará al usuario sobre la decisión y las opciones de reclamación
                                disponibles.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 6. Registro y gestión de medicamentos -->
                    <section class="seccion" id="s6" aria-labelledby="encabezado-s6"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-pastilla"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 6</p>
                                <h2 id="encabezado-s6">6. Registro y gestión de medicamentos</h2>
                            </div>
                        </div>

                        <p>El corazón de CUIDA es la gestión de medicamentos. Los usuarios pueden registrar la
                            información de sus tratamientos, incluyendo:</p>

                        <ul class="lista-simple lista-dos-columnas">
                            <li>Nombre del medicamento.</li>
                            <li>Dosis.</li>
                            <li>Frecuencia.</li>
                            <li>Horarios.</li>
                            <li>Duración del tratamiento.</li>
                            <li>Instrucciones.</li>
                            <li>Información complementaria.</li>
                        </ul>

                        <p>Al registrar y gestionar medicamentos en CUIDA, se entiende que:</p>

                        <ul class="lista-check">
                            <li>El usuario es <strong>responsable de verificar</strong> que la información registrada
                                sea correcta.</li>
                            <li>Los datos deben corresponder a las <strong>indicaciones del profesional de
                                    salud</strong> cuando exista una prescripción.</li>
                            <li>CUIDA <strong>no prescribe medicamentos</strong>.</li>
                            <li>CUIDA <strong>no recomienda modificar dosis</strong>.</li>
                            <li>CUIDA <strong>no autoriza suspender tratamientos</strong>.</li>
                            <li>Cualquier cambio en el tratamiento debe ser <strong>consultado con un profesional de
                                    salud</strong>.</li>
                        </ul>

                        <div class="destacado destacado--alerta">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo-alerta"></use>
                                </svg>
                                Verifica siempre la información antes de confiar en un recordatorio
                            </p>
                            <p style="font-weight:700">Antes de utilizar cualquier recordatorio, verifica que el nombre
                                del medicamento, la dosis y los horarios registrados sean correctos.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 7. Recordatorios y notificaciones -->
                    <section class="seccion" id="s7" aria-labelledby="encabezado-s7"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-campana"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 7</p>
                                <h2 id="encabezado-s7">7. Recordatorios y notificaciones</h2>
                            </div>
                        </div>

                        <p>Los recordatorios de CUIDA funcionan así:</p>

                        <ul class="lista-check">
                            <li>El usuario <strong>configura los horarios</strong> de cada medicamento según sus
                                necesidades.</li>
                            <li>La aplicación <strong>programa notificaciones</strong> en los momentos definidos.</li>
                            <li>Cuando la funcionalidad esté disponible, las alertas podrán <strong>reproducirse
                                    mediante voz</strong> (sección 8).</li>
                            <li>El usuario puede <strong>confirmar la toma</strong> del medicamento desde la aplicación.
                            </li>
                            <li>Los confirmaciones alimentan el <strong>seguimiento de recordatorios</strong>, visible
                                para el usuario y para las personas autorizadas.</li>
                        </ul>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-movil"></use>
                                </svg>
                                Factores que pueden afectar las notificaciones
                            </p>
                            <p>Las notificaciones dependen de los permisos del dispositivo. El modo de ahorro de
                                batería, las restricciones del sistema operativo, la conectividad y otras
                                configuraciones pueden afectar su funcionamiento: <strong>CUIDA no puede garantizar que
                                    todas las notificaciones se reciban o reproduzcan en cualquier
                                    circunstancia</strong>.</p>
                            <p style="margin-bottom:0">Los recordatorios son <strong>herramientas de apoyo</strong>: no
                                sustituyen la supervisión del paciente ni las indicaciones médicas. Esta aclaración no
                                limita las responsabilidades legales que por ley no puedan excluirse.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 8. Uso del asistente de voz -->
                    <section class="seccion" id="s8" aria-labelledby="encabezado-s8"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-microfono"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 8</p>
                                <h2 id="encabezado-s8">8. Uso del asistente de voz</h2>
                            </div>
                        </div>

                        <div class="fila-etiquetas">
                            <span class="estado estado--proyectada">Funcionalidad en desarrollo</span>
                        </div>

                        <p>CUIDA proyecta funciones de voz para acercar la tecnología a quienes se sienten más cómodos
                            escuchando que leyendo. Estas funciones podrán incluir:</p>

                        <ul class="lista-simple lista-dos-columnas">
                            <li>Lectura de recordatorios.</li>
                            <li>Interacción mediante comandos.</li>
                            <li>Reproducción de mensajes.</li>
                            <li>Configuración de preferencias de audio.</li>
                        </ul>

                        <p>El usuario debe utilizar estas funciones de manera responsable: activarlas en contextos
                            apropiados, no compartir información sensible a través de comandos de voz y tener presente
                            que el resultado puede verse afectado por el ruido del entorno. El acceso al micrófono y a
                            la síntesis de voz depende de los <strong>permisos otorgados por el usuario y de las
                                capacidades del dispositivo</strong>.</p>

                        <p>El funcionamiento detallado del asistente de voz se documentará cuando la funcionalidad sea
                            liberada. Mientras tanto, esta sección describe su marco general de uso.</p>
                    </section>

                    <hr class="separador">

                    <!-- 9. Lectura de fórmulas médicas e inteligencia artificial -->
                    <section class="seccion" id="s9" aria-labelledby="encabezado-s9"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-destellos"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 9</p>
                                <h2 id="encabezado-s9">9. Lectura de fórmulas médicas e inteligencia artificial</h2>
                            </div>
                        </div>

                        <p>CUIDA incorpora herramientas de inteligencia artificial y reconocimiento de texto para
                            facilitar la lectura de documentos médicos, como las fórmulas. Estas herramientas permiten:
                        </p>

                        <ul class="lista-check">
                            <li>Reconocer la información visible en el documento.</li>
                            <li>Extraer los nombres de los medicamentos.</li>
                            <li>Identificar las dosis.</li>
                            <li>Ofrecer una interpretación asistida de las instrucciones.</li>
                            <li>Presentar la información de forma ordenada <strong>para revisión del usuario</strong>.
                            </li>
                        </ul>

                        <div class="aviso aviso--alerta">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Advertencias sobre el uso de la inteligencia artificial
                            </p>
                            <ul class="lista-simple" style="margin-bottom:0">
                                <li>La información extraída <strong>puede contener errores</strong>: caligrafía difícil
                                    de leer, fotografías poco claras o abreviaturas ambiguas.</li>
                                <li>El usuario <strong>debe verificar los resultados</strong> antes de registrarlos o
                                    confiar en ellos.</li>
                                <li>La inteligencia artificial <strong>no sustituye la valoración de un profesional de
                                        salud</strong>.</li>
                                <li>La información generada <strong>no debe utilizarse como una prescripción
                                        médica</strong>.</li>
                                <li>CUIDA <strong>no garantiza</strong> que el reconocimiento de documentos sea
                                    completamente exacto.</li>
                                <li>Ante cualquier duda, el usuario <strong>debe consultar al profesional de
                                        salud</strong> que emitió la fórmula.</li>
                            </ul>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 10. Vinculación de familiares y cuidadores -->
                    <section class="seccion" id="s10" aria-labelledby="encabezado-s10"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuarios"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 10</p>
                                <h2 id="encabezado-s10">10. Vinculación de familiares y cuidadores</h2>
                            </div>
                        </div>

                        <p>El acompañamiento familiar es una de las funciones centrales de CUIDA. La vinculación
                            funciona de la siguiente manera:</p>

                        <ul class="lista-check">
                            <li>El paciente puede <strong>vincular familiares y cuidadores</strong> mediante códigos QR
                                u otros mecanismos habilitados por la aplicación.</li>
                            <li>La vinculación requiere la <strong>autorización del paciente</strong> o de su
                                representante cuando corresponda.</li>
                            <li>Las personas vinculadas acceden <strong>solo a la información autorizada</strong> y
                                según los permisos concedidos.</li>
                            <li>Pueden consultar los <strong>medicamentos y recordatorios autorizados</strong>.</li>
                            <li>Su fin es el <strong>acompañamiento</strong> del paciente en su rutina de cuidado.</li>
                            <li>El paciente o su representante pueden <strong>revocar la vinculación</strong> en
                                cualquier momento.</li>
                        </ul>

                        <p>Las personas vinculadas se comprometen a:</p>

                        <ul class="lista-check">
                            <li><strong>Respetar la privacidad</strong> del paciente.</li>
                            <li><strong>No acceder a información sin autorización.</strong></li>
                            <li><strong>No modificar tratamientos médicos</strong>: esta no es una función de la
                                aplicación.</li>
                            <li>Utilizar la información <strong>exclusivamente para las finalidades
                                    autorizadas</strong>.</li>
                        </ul>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Qué implica y qué no implica la vinculación
                            </p>
                            <p>La vinculación <strong>no convierte automáticamente</strong> al cuidador en representante
                                legal del paciente ni en profesional de salud. El paciente debe mantener el control
                                sobre la información que comparte, de acuerdo con sus derechos y capacidades legales.
                            </p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 11. Funciones de emergencia y ubicación -->
                    <section class="seccion" id="s11" aria-labelledby="encabezado-s11"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ayuda"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 11</p>
                                <h2 id="encabezado-s11">11. Funciones de emergencia y ubicación</h2>
                            </div>
                        </div>

                        <div class="fila-etiquetas">
                            <span class="estado estado--proyectada">Funcionalidad en desarrollo</span>
                        </div>

                        <p>Las funciones de ayuda y emergencia se encuentran en desarrollo. Cuando estén disponibles,
                            podrán contemplar la <strong>solicitud de ayuda</strong>, el <strong>uso de la ubicación
                                cuando esté autorizado</strong>, la <strong>comunicación con contactos de
                                emergencia</strong> previamente definidos por el usuario y el <strong>envío de
                                información relevante</strong> para facilitar la atención.</p>

                        <div class="destacado destacado--alerta">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo-alerta"></use>
                                </svg>
                                CUIDA no reemplaza a los servicios oficiales de emergencia
                            </p>
                            <p style="font-weight:700">CUIDA no es un servicio de atención médica de urgencias ni
                                reemplaza los servicios oficiales de emergencia.</p>
                            <p>Ante una emergencia médica, comunícate directamente con los servicios oficiales de
                                emergencia de tu localidad (en Colombia, la línea única de emergencias es el
                                <strong>123</strong>). No dependas exclusivamente de CUIDA para obtener atención
                                urgente.</p>
                        </div>

                        <ul class="lista-check">
                            <li>La aplicación <strong>no garantiza la recepción</strong> de solicitudes de emergencia.
                            </li>
                            <li>El funcionamiento depende de la <strong>conectividad</strong> y de los <strong>permisos
                                    del dispositivo</strong>.</li>
                            <li>Las funciones de emergencia se describirán en detalle cuando estén implementadas y hayan
                                sido verificadas.</li>
                        </ul>
                    </section>

                    <hr class="separador">

                    <!-- 12. Responsabilidades del usuario -->
                    <section class="seccion" id="s12" aria-labelledby="encabezado-s12"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check-circulo"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 12</p>
                                <h2 id="encabezado-s12">12. Responsabilidades del usuario</h2>
                            </div>
                        </div>

                        <p>Al utilizar CUIDA, el usuario se compromete a:</p>

                        <ul class="lista-check">
                            <li>Proporcionar <strong>información verdadera</strong> al registrarse y al usar la
                                aplicación.</li>
                            <li>Mantener <strong>actualizados sus datos</strong>.</li>
                            <li>Utilizar CUIDA de <strong>manera adecuada</strong> y conforme a estas condiciones.</li>
                            <li>No intentar <strong>vulnerar la seguridad</strong> de la aplicación.</li>
                            <li>No utilizar la plataforma para <strong>actividades ilegales</strong>.</li>
                            <li>No <strong>suplantar identidades</strong>.</li>
                            <li>No <strong>acceder a cuentas ajenas</strong>.</li>
                            <li>No <strong>compartir información de otros usuarios</strong> sin autorización.</li>
                            <li>Respetar los <strong>derechos de pacientes, familiares y cuidadores</strong>.</li>
                        </ul>

                        <p>Estos compromisos protegen a todos los integrantes del ecosistema CUIDA, en especial a los
                            pacientes.</p>
                    </section>

                    <hr class="separador">

                    <!-- 13. Responsabilidades de CUIDA -->
                    <section class="seccion" id="s13" aria-labelledby="encabezado-s13"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo-check"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 13</p>
                                <h2 id="encabezado-s13">13. Responsabilidades de CUIDA</h2>
                            </div>
                        </div>

                        <p>CUIDA se compromete, dentro de los límites legales aplicables, a:</p>

                        <ul class="lista-check">
                            <li>Procurar el <strong>funcionamiento adecuado</strong> de los servicios.</li>
                            <li>Implementar <strong>medidas razonables de seguridad</strong> para proteger la
                                información.</li>
                            <li><strong>Informar sobre cambios relevantes</strong> en el servicio y en estas
                                condiciones.</li>
                            <li>Facilitar <strong>canales de atención</strong> para consultas y solicitudes.</li>
                            <li>Respetar la <strong>privacidad</strong> de los usuarios.</li>
                            <li>Tratar los datos personales conforme a la <strong>Política de Privacidad</strong>.</li>
                            <li>Gestionar las <strong>solicitudes de los titulares</strong> de datos.</li>
                            <li>Informar sobre <strong>interrupciones relevantes</strong> del servicio cuando
                                corresponda.</li>
                        </ul>

                        <p>CUIDA trabaja para mantener el servicio disponible y seguro; sin embargo, <strong>no promete
                                un funcionamiento ininterrumpido ni infalible</strong>, pues ningún servicio tecnológico
                            puede garantizarlo (ver sección 14).</p>
                    </section>

                    <hr class="separador">

                    <!-- 14. Limitaciones del servicio -->
                    <section class="seccion" id="s14" aria-labelledby="encabezado-s14"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-refrescar"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 14</p>
                                <h2 id="encabezado-s14">14. Limitaciones del servicio</h2>
                            </div>
                        </div>

                        <p>El funcionamiento de CUIDA puede verse afectado por circunstancias que escapan al control
                            directo de la plataforma:</p>

                        <ul class="rejilla-verticales">
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-globo"></use>
                                </svg> Fallas de conectividad.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-movil"></use>
                                </svg> Problemas del dispositivo del usuario.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-campana"></use>
                                </svg> Restricciones de notificaciones del sistema.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-base-datos"></use>
                                </svg> Interrupciones de proveedores tecnológicos.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ajustes"></use>
                                </svg> Mantenimientos programados.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-refrescar"></use>
                                </svg> Actualizaciones del sistema operativo.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg> Errores técnicos imprevistos.</li>
                        </ul>

                        <p>Cuando ocurran interrupciones, CUIDA <strong>procurará restablecer el servicio</strong> y,
                            cuando corresponda, informará a los usuarios sobre su evolución.</p>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-balanza"></use>
                                </svg>
                                Derechos que se conservan
                            </p>
                            <p>Nada en esta sección limita los derechos <strong>irrenunciables</strong> de los usuarios
                                conforme a la legislación aplicable, en particular el Estatuto del Consumidor.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 15. Salud y limitación de responsabilidad médica -->
                    <section class="seccion" id="s15" aria-labelledby="encabezado-s15"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-pulso"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 15</p>
                                <h2 id="encabezado-s15">15. Importante: CUIDA no reemplaza la atención médica</h2>
                            </div>
                        </div>

                        <div class="destacado destacado--alerta">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-pulso"></use>
                                </svg>
                                CUIDA acompaña tu cuidado; las decisiones de salud se toman con profesionales
                            </p>
                            <p>CUIDA es una <strong>herramienta tecnológica de apoyo</strong> para la organización y el
                                seguimiento de rutinas de cuidado. No es una institución prestadora de servicios de
                                salud:</p>
                            <ul class="lista-simple">
                                <li>No realiza diagnósticos médicos.</li>
                                <li>No prescribe medicamentos.</li>
                                <li>No modifica tratamientos.</li>
                                <li>No sustituye consultas médicas.</li>
                                <li>No reemplaza la supervisión de familiares o cuidadores.</li>
                                <li>No garantiza que un usuario tome sus medicamentos.</li>
                                <li>No garantiza resultados clínicos ni beneficios médicos específicos.</li>
                            </ul>
                            <p style="margin-bottom:0">Las decisiones relacionadas con tratamientos y cuidados de salud
                                deben tomarse con el <strong>acompañamiento de profesionales de salud</strong>. CUIDA
                                existe para que ese día a día sea más organizado y tranquilo, no para reemplazarlo.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 16. Propiedad intelectual -->
                    <section class="seccion" id="s16" aria-labelledby="encabezado-s16"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 16</p>
                                <h2 id="encabezado-s16">16. Propiedad intelectual</h2>
                            </div>
                        </div>

                        <p>Los elementos que conforman CUIDA —incluidos el nombre, los logotipos, el diseño visual, la
                            interfaz, el código fuente, el contenido, las ilustraciones, los elementos gráficos, la
                            documentación y los materiales audiovisuales— <strong>pueden estar protegidos</strong> por
                            derechos de propiedad intelectual y otras normas aplicables.</p>
                        <p>En consecuencia, el usuario <strong>no puede</strong> copiar, distribuir, modificar,
                            comercializar o explotar estos elementos <strong>sin autorización</strong> del titular de
                            los derechos, salvo los usos permitidos por la legislación.</p>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Sobre los registros de propiedad
                            </p>
                            <p>Esta sección reconoce la titularidad de los elementos de la plataforma y no implica una
                                declaración sobre registros específicos de marca, patente o derecho de autor; su
                                situación registral corresponde al titular y será actualizada cuando se confirme.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 17. Servicios de terceros -->
                    <section class="seccion" id="s17" aria-labelledby="encabezado-s17"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-globo"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 17</p>
                                <h2 id="encabezado-s17">17. Servicios de terceros</h2>
                            </div>
                        </div>

                        <p>Algunas funcionalidades de CUIDA pueden depender de servicios tecnológicos externos, como los
                            relacionados con:</p>

                        <ul class="rejilla-verticales">
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-base-datos"></use>
                                </svg> Alojamiento de la aplicación y sus datos.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-campana"></use>
                                </svg> Envío de notificaciones.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-destellos"></use>
                                </svg> Inteligencia artificial.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-microfono"></use>
                                </svg> Reconocimiento de voz.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-mapa"></use>
                                </svg> Mapas y geolocalización.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-documento"></use>
                                </svg> Almacenamiento de archivos.</li>
                        </ul>

                        <p>Estos servicios <strong>pueden tener sus propias condiciones y políticas de
                                privacidad</strong>, que se aplicarán a lo que concierne a cada proveedor. Cuando una
                            funcionalidad dependa de un servicio externo, CUIDA informará lo necesario para que el
                            usuario conozca el alcance del tratamiento de su información.</p>
                    </section>

                    <hr class="separador">

                    <!-- 18. Planes, pagos y funcionalidades premium -->
                    <section class="seccion" id="s18" aria-labelledby="encabezado-s18"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-destellos"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 18</p>
                                <h2 id="encabezado-s18">18. Planes, pagos y funcionalidades premium</h2>
                            </div>
                        </div>

                        <p>El modelo comercial de CUIDA se encuentra en definición:</p>

                        <p><span class="pendiente pendiente--bloque">Estado actual del modelo comercial (planes
                                gratuitos o de pago): pendiente de confirmar por CUIDA</span></p>

                        <p>Si en el futuro CUIDA habilita planes de pago o funcionalidades premium, se informará
                            previamente al usuario, con claridad, sobre:</p>

                        <ul class="lista-check">
                            <li>Las <strong>características de cada plan</strong> y las funcionalidades incluidas.</li>
                            <li>Las <strong>limitaciones</strong> de cada modalidad.</li>
                            <li>El <strong>precio</strong> y la <strong>periodicidad de cobro</strong>.</li>
                            <li>Los <strong>métodos de pago</strong> aceptados.</li>
                            <li>Las condiciones de <strong>renovación</strong> y de <strong>cancelación</strong>.</li>
                            <li>Las condiciones de <strong>reembolso</strong>, cuando correspondan.</li>
                        </ul>

                        <p>Todo lo anterior se regirá por la normativa aplicable, incluido el <strong>Estatuto del
                                Consumidor</strong>, y ningún cambio de condiciones comerciales se aplicará sin la
                            previa información al usuario.</p>
                    </section>

                    <hr class="separador">

                    <!-- 19. Suspensión y terminación de cuentas -->
                    <section class="seccion" id="s19" aria-labelledby="encabezado-s19"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-papelera"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 19</p>
                                <h2 id="encabezado-s19">19. Suspensión y terminación de cuentas</h2>
                            </div>
                        </div>

                        <p>Una cuenta puede suspenderse o terminarse cuando exista una causa justificada, como:</p>

                        <ul class="lista-simple lista-dos-columnas">
                            <li>Incumplimiento grave de estos términos.</li>
                            <li>Uso fraudulento de la plataforma.</li>
                            <li>Suplantación de identidad.</li>
                            <li>Actividades ilegales.</li>
                            <li>Intentos de vulnerar la seguridad.</li>
                            <li>Uso abusivo de la plataforma.</li>
                        </ul>

                        <p>Cuando corresponda, CUIDA <strong>informará al usuario</strong> sobre las razones de la
                            decisión y las posibilidades de presentar una <strong>reclamación</strong> ante el equipo de
                            soporte.</p>

                        <div class="destacado destacado--sensible">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-papelera"></use>
                                </svg>
                                También puedes cerrar tu cuenta por voluntad propia
                            </p>
                            <p>El usuario puede solicitar en cualquier momento la <strong>eliminación voluntaria de su
                                    cuenta</strong> y de sus datos personales. El procedimiento, paso a paso, se
                                describe en la <a href="../cuida-eliminacion-cuenta/index.html"
                                    id="enlace-eliminacion">Política de Eliminación de Cuenta</a>.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 20. Protección de datos personales -->
                    <section class="seccion" id="s20" aria-labelledby="encabezado-s20"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-candado"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 20</p>
                                <h2 id="encabezado-s20">20. Protección de datos personales</h2>
                            </div>
                        </div>

                        <p>El tratamiento de los datos personales en CUIDA se rige por la <a
                                href="../cuida-politica-privacidad/index.html" id="enlace-privacidad-texto">Política
                                de Privacidad de CUIDA</a>, donde se explica de forma detallada qué datos se recogen,
                            con qué finalidades y cómo ejercer los derechos del titular.</p>
                        <p>Entre la información que puede tratarse se encuentran:</p>

                        <ul class="rejilla-verticales">
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-credencial"></use>
                                </svg> Datos de identificación.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-pulso"></use>
                                </svg> Información de salud.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-pastilla"></use>
                                </svg> Datos de medicamentos.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-documento"></use>
                                </svg> Documentos médicos.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuarios"></use>
                                </svg> Información de familiares y cuidadores.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-candado"></use>
                                </svg> Permisos de acceso.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-mapa"></use>
                                </svg> Información de ubicación, cuando corresponda.</li>
                        </ul>

                        <div class="aviso aviso--alerta">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Aceptación de los términos no es autorización de datos
                            </p>
                            <p>La aceptación de estos términos <strong>no sustituye</strong> las autorizaciones
                                específicas que puedan requerirse para el tratamiento de datos personales sensibles,
                                como la información de salud. Dichas autorizaciones se solicitan por separado conforme a
                                la Política de Privacidad y a la legislación colombiana.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 21. Modificaciones de los términos -->
                    <section class="seccion" id="s21" aria-labelledby="encabezado-s21"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-refrescar"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 21</p>
                                <h2 id="encabezado-s21">21. Modificaciones de los términos</h2>
                            </div>
                        </div>

                        <p>CUIDA puede actualizar estos términos cuando existan cambios en las funcionalidades, los
                            servicios, los requisitos legales, las condiciones técnicas o el modelo de funcionamiento.
                            Cada actualización tendrá presente la <strong>fecha de actualización</strong> al inicio de
                            la página.</p>

                        <ul class="lista-check">
                            <li>Se <strong>informarán los cambios relevantes</strong> por los canales previstos para
                                ello.</li>
                            <li>Cuando corresponda, se <strong>solicitará nuevamente la aceptación</strong> del usuario.
                            </li>
                            <li>Si el usuario no está de acuerdo con las modificaciones, podrá <strong>dejar de utilizar
                                    la aplicación</strong>, sin perjuicio de las obligaciones pendientes que legalmente
                                correspondan.</li>
                        </ul>
                    </section>

                    <hr class="separador">

                    <!-- 22. Disponibilidad y actualizaciones de la aplicación -->
                    <section class="seccion" id="s22" aria-labelledby="encabezado-s22"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ajustes"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 22</p>
                                <h2 id="encabezado-s22">22. Disponibilidad y actualizaciones de la aplicación</h2>
                            </div>
                        </div>

                        <p>CUIDA evoluciona con el tiempo. La aplicación puede recibir actualizaciones para:</p>

                        <ul class="lista-check">
                            <li>Corregir errores.</li>
                            <li>Mejorar funcionalidades.</li>
                            <li>Incrementar la seguridad.</li>
                            <li>Adaptarse a nuevos dispositivos.</li>
                            <li>Incorporar nuevas características.</li>
                        </ul>

                        <p>Para beneficiarse de estas mejoras, el usuario puede actualizar la aplicación desde su tienda
                            habitual. Algunas actualizaciones <strong>pueden ser necesarias para continuar utilizando
                                determinados servicios</strong>; en esos casos, la aplicación lo informará de manera
                            clara.</p>
                    </section>

                    <hr class="separador">

                    <!-- 23. Legislación aplicable y resolución de controversias -->
                    <section class="seccion" id="s23" aria-labelledby="encabezado-s23"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-balanza"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 23</p>
                                <h2 id="encabezado-s23">23. Legislación aplicable y resolución de controversias</h2>
                            </div>
                        </div>

                        <p>Estos términos se interpretarán y aplicarán conforme a la <strong>legislación
                                colombiana</strong>. Las controversias se atenderán mediante los mecanismos legales y
                            las autoridades competentes. Estas son las principales normas de referencia:</p>

                        <div class="preguntas">
                            <details class="pregunta">
                                <summary>
                                    Constitución Política de Colombia
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Marco superior del ordenamiento jurídico, con especial
                                    relevancia de los derechos fundamentales, entre ellos la protección de los datos
                                    personales (artículo 15) y la habeas data.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    Ley 1581 de 2012 — Protección de datos personales
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Régimen general del tratamiento de datos personales en
                                    Colombia: autorizaciones, derechos de los titulares y deberes de los responsables,
                                    desarrollada en la Política de Privacidad de CUIDA.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    Decreto 1074 de 2015 — Decreto Reglamentario Único del Sector Comercio, Industria y
                                    Turismo
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Compila la reglamentación aplicable al tratamiento de
                                    datos personales, en lo pertinente a estas condiciones.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    Ley 1480 de 2011 — Estatuto del Consumidor
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Protege los derechos de los consumidores en las
                                    relaciones con proveedores de bienes y servicios, cuando resulte aplicable a CUIDA.
                                </p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    Ley 527 de 1999 — Mensajes de datos y comercio electrónico
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Reconoce el valor jurídico de los mensajes de datos y
                                    las firmas electrónicas, cuando corresponda a las interacciones del usuario con
                                    CUIDA.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    Demás normas aplicables
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Cualesquiera otras disposiciones legales y
                                    reglamentarias aplicables al servicio, incluidas las normas de protección al
                                    consumidor, de derechos de autor y sectoriales que resulten pertinentes.</p>
                            </details>
                        </div>

                        <p>Ninguna cláusula de estos términos implica <strong>renuncias anticipadas a derechos del
                                consumidor</strong> ni condiciones abusivas; las cláusulas se interpretan siempre dentro
                            de los límites de la ley.</p>
                    </section>

                    <hr class="separador">

                    <!-- 24. Contacto y soporte -->
                    <section class="seccion" id="s24" aria-labelledby="encabezado-s24"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ayuda"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 24</p>
                                <h2 id="encabezado-s24">24. Contacto y soporte</h2>
                            </div>
                        </div>

                        <div class="cierre">
                            <div class="cierre__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-mensaje"></use>
                                </svg>
                            </div>
                            <h3 class="cierre__titulo">¿Tienes preguntas sobre el uso de CUIDA?</h3>
                            <p>Queremos que tengas una experiencia segura y tranquila. Si tienes preguntas sobre estas
                                condiciones, necesitas asistencia o deseas reportar algún inconveniente, puedes
                                comunicarte con nuestro equipo.</p>
                            <div class="cierre__acciones cierre__acciones--fila">
                                <a class="boton boton--blanco" id="boton-contactar" href="#s24">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-mensaje"></use>
                                    </svg>
                                    Contactar soporte
                                </a>
                            </div>
                            <p class="cierre__correo">
                                Correo: <span data-config-slot="correo-soporte"><span class="pendiente">Pendiente de
                                        completar</span></span>
                                · Teléfono: <span data-config-slot="telefono-soporte"><span
                                        class="pendiente">Pendiente de completar</span></span>
                                · Sitio web: <span data-config-slot="sitio-web-soporte"><span
                                        class="pendiente">Pendiente de completar</span></span>
                            </p>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </main>

    <!-- Pie de página -->
    <footer class="pie">
        <div class="pie__interior">
            <div class="pie__superior">
                <div class="pie__marca">
                    <img src="{{ asset('build/img/logo_cuida.png') }}"
                        alt="Logotipo de CUIDA" width="52" height="52">
                    <div>
                        <p class="pie__nombre" style="margin:0">CUIDA</p>
                        <p class="pie__lema" style="margin:0">Tu bienestar, siempre acompañado</p>
                    </div>
                </div>
                <nav aria-label="Enlaces del pie de página">
                    <ul class="pie__enlaces">
                        <li>
                            <p class="pie__enlaces-titulo">Enlaces</p>
                        </li>
                        <li>
                            <a href="{{ route('cuida.privacidad') }}" aria-current="page">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo"></use>
                                </svg>
                                Política de Privacidad
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cuida.terminos-condiciones') }}" id="enlace-terminos"
                                title="Términos y condiciones">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-documento"></use>
                                </svg>
                                Términos y condiciones
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cuida.eliminacion-datos') }}" id="enlace-eliminacion-datos"
                                title="Eliminación de datos">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-papelera"></use>
                                </svg>
                                Eliminar datos
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="pie__inferior">
                <p style="margin:0">© <span data-config="anio">2026</span> CUIDA. Todos los derechos reservados.</p>
                <p class="pie__nota" style="margin:0">Documento sujeto a revisión jurídica antes de su publicación.
                </p>
            </div>
        </div>
    </footer>

    <script>
        /* =============================================================
       CUIDA — Términos y Condiciones de Uso
       Lógica de interacción de la página
       ============================================================= */

        /* ---------- Configuración editable ----------
           Completa estos valores con los datos reales de CUIDA antes de
           publicar. Los campos vacíos muestran en la página un marcador
           "Pendiente de completar".                                        */
        const CONFIG_CUIDA = {
            // Datos del titular de la plataforma (sección 2)
            nombreResponsable: "", // Nombre o razón social
            nit: "", // NIT o identificación tributaria
            domicilio: "", // Domicilio
            correoContacto: "", // Correo electrónico de contacto
            telefonoContacto: "", // Teléfono de contacto
            sitioWeb: "", // Sitio web (por ejemplo "https://cuida.co")

            // Contacto de soporte (sección 24)
            correoSoporte: "",
            telefonoSoporte: "",

            // Enlaces a las demás páginas legales. Si se dejan vacíos, se usan
            // los enlaces relativos definidos en el HTML (carpetas vecinas)
            enlacePrivacidad: "",
            enlaceEliminacion: "",

            // Enlace del botón "Volver al inicio" (por ejemplo "https://cuida.app").
            // Si se deja vacío, el botón desplaza al inicio de esta misma página.
            enlaceInicio: "",

            // Fecha mostrada como última actualización de la página
            fechaActualizacion: "2 de diciembre de 2026",

            // Versión del documento
            version: "1.0",
        };

        /* ---------- Utilidades ---------- */
        const PREFIERE_REDUCIR_MOVIMIENTO =
            window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        const ASUNTO_SOPORTE = "Consulta sobre Términos y Condiciones - CUIDA";

        function desplazarASeccion(enlace) {
            const destino = document.querySelector(enlace.hash);
            if (!destino) return;

            enlace.setAttribute("aria-current", "true");
            destino.scrollIntoView({
                behavior: PREFIERE_REDUCIR_MOVIMIENTO ? "auto" : "smooth",
                block: "start",
            });
            // Lleva el foco a la sección para navegar con teclado sin perder el punto de lectura
            destino.setAttribute("tabindex", "-1");
            destino.focus({
                preventScroll: true
            });
        }

        function crearChipPendiente(texto) {
            const marcador = document.createElement("span");
            marcador.className = "pendiente";
            marcador.textContent = texto || "Pendiente de completar";
            return marcador;
        }

        function crearEnlaceTexto(texto, tipo) {
            const enlace = document.createElement("a");
            enlace.textContent = texto;
            if (tipo === "correo") {
                enlace.href = "mailto:" + texto;
            } else if (tipo === "telefono") {
                enlace.href = "tel:" + texto.replace(/[^+\d]/g, "");
            } else {
                enlace.href = /^https?:\/\//i.test(texto) ? texto : "https://" + texto;
                enlace.target = "_blank";
                enlace.rel = "noopener";
            }
            return enlace;
        }

        /* ---------- Aplicación de la configuración editable ---------- */
        function aplicarConfiguracion() {
            // Ranuras de texto configurable (ficha del titular y contactos)
            const ranuras = {
                "titular-nombre": {
                    valor: CONFIG_CUIDA.nombreResponsable
                },
                "titular-nit": {
                    valor: CONFIG_CUIDA.nit
                },
                "titular-domicilio": {
                    valor: CONFIG_CUIDA.domicilio
                },
                "titular-correo": {
                    valor: CONFIG_CUIDA.correoContacto,
                    tipo: "correo"
                },
                "titular-telefono": {
                    valor: CONFIG_CUIDA.telefonoContacto,
                    tipo: "telefono"
                },
                "titular-web": {
                    valor: CONFIG_CUIDA.sitioWeb,
                    tipo: "web"
                },
                "correo-soporte": {
                    valor: CONFIG_CUIDA.correoSoporte,
                    tipo: "correo"
                },
                "telefono-soporte": {
                    valor: CONFIG_CUIDA.telefonoSoporte,
                    tipo: "telefono"
                },
                "sitio-web-soporte": {
                    valor: CONFIG_CUIDA.sitioWeb,
                    tipo: "web"
                },
            };

            Object.keys(ranuras).forEach((clave) => {
                const datos = ranuras[clave];
                document.querySelectorAll('[data-config-slot="' + clave + '"]').forEach((ranura) => {
                    ranura.innerHTML = "";
                    if (datos.valor) {
                        ranura.appendChild(crearEnlaceTexto(datos.valor, datos.tipo));
                    } else {
                        ranura.appendChild(crearChipPendiente());
                    }
                });
            });

            // Botón "Contactar soporte" (mailto cuando haya correo configurado)
            const botonContactar = document.getElementById("boton-contactar");
            if (botonContactar) {
                if (CONFIG_CUIDA.correoSoporte) {
                    botonContactar.href = "mailto:" + CONFIG_CUIDA.correoSoporte +
                        "?subject=" + encodeURIComponent(ASUNTO_SOPORTE);
                    botonContactar.removeAttribute("title");
                } else {
                    botonContactar.href = "#s24";
                    botonContactar.title = "Correo pendiente de configurar en script.js";
                }
            }

            // Enlaces a la Política de Privacidad
            if (CONFIG_CUIDA.enlacePrivacidad) {
                document.querySelectorAll('a[href*="cuida-politica-privacidad"]').forEach((enlace) => {
                    enlace.href = CONFIG_CUIDA.enlacePrivacidad;
                });
            }

            // Enlaces a la Política de Eliminación de Cuenta
            if (CONFIG_CUIDA.enlaceEliminacion) {
                document.querySelectorAll('a[href*="cuida-eliminacion-cuenta"]').forEach((enlace) => {
                    enlace.href = CONFIG_CUIDA.enlaceEliminacion;
                });
            }

            // Botón "Volver al inicio"
            const botonInicio = document.getElementById("boton-inicio");
            if (botonInicio && CONFIG_CUIDA.enlaceInicio) {
                botonInicio.href = CONFIG_CUIDA.enlaceInicio;
            }

            // Fecha y versión en todas las apariciones
            document.querySelectorAll('[data-config="fecha-actualizacion"]').forEach((nodo) => {
                nodo.textContent = CONFIG_CUIDA.fechaActualizacion;
            });
            document.querySelectorAll('[data-config="version"]').forEach((nodo) => {
                nodo.textContent = CONFIG_CUIDA.version;
            });

            // Año del pie de página, siempre actualizado
            document.querySelectorAll('[data-config="anio"]').forEach((nodo) => {
                nodo.textContent = String(new Date().getFullYear());
            });
        }

        /* ---------- Altura real del encabezado (para anclas y barra lateral) ---------- */
        function iniciarAlturaHeader() {
            const interior = document.querySelector(".cabecera__interior");
            if (!interior) return;

            function actualizar() {
                // Se mide el interior (sin el borde de la cabecera) para evitar un ciclo
                // de realimentación que haría crecer el encabezado indefinidamente
                document.documentElement.style.setProperty(
                    "--alto-header",
                    interior.offsetHeight + "px"
                );
            }

            if ("ResizeObserver" in window) {
                new ResizeObserver(actualizar).observe(interior);
            }
            window.addEventListener("resize", actualizar, {
                passive: true
            });
            actualizar();
        }

        /* ---------- Barra de progreso de lectura ---------- */
        function iniciarBarraProgreso() {
            const barra = document.getElementById("barra-progreso");
            if (!barra) return;

            let marcado = false;

            function actualizar() {
                marcado = false;
                const total = document.documentElement.scrollHeight - window.innerHeight;
                const avance = total > 0 ? window.scrollY / total : 0;
                barra.style.transform = "scaleX(" + Math.min(Math.max(avance, 0), 1) + ")";
            }

            window.addEventListener("scroll", () => {
                if (!marcado) {
                    marcado = true;
                    window.requestAnimationFrame(actualizar);
                }
            }, {
                passive: true
            });

            window.addEventListener("resize", actualizar, {
                passive: true
            });
            actualizar();
        }

        /* ---------- Índice de contenidos ---------- */
        function iniciarIndice() {
            const menuMovil = document.getElementById("indice-movil");
            const enlaces = document.querySelectorAll(
                "#lista-indice a, #lista-indice-movil a"
            );

            enlaces.forEach((enlace) => {
                enlace.addEventListener("click", (evento) => {
                    evento.preventDefault();
                    // Cierra primero el menú desplegable: así el desplazamiento se calcula
                    // con la posición definitiva del contenido y el título queda a la vista
                    if (menuMovil && menuMovil.hasAttribute("open")) {
                        menuMovil.removeAttribute("open");
                    }
                    desplazarASeccion(enlace);
                });
            });
        }

        /* ---------- Resaltado de la sección activa (scroll-spy) ---------- */
        function iniciarScrollSpy() {
            const secciones = Array.from(document.querySelectorAll(".seccion"));
            const enlaces = Array.from(
                document.querySelectorAll("#lista-indice a, #lista-indice-movil a")
            );
            if (secciones.length === 0) return;

            function marcarActiva(id) {
                enlaces.forEach((enlace) => {
                    const activo = enlace.hash === "#" + id;
                    enlace.classList.toggle("activo", activo);
                    if (activo) {
                        enlace.setAttribute("aria-current", "true");
                    } else {
                        enlace.removeAttribute("aria-current");
                    }
                });
            }

            if ("IntersectionObserver" in window) {
                const visibles = new Map();

                const observador = new IntersectionObserver(
                    (entradas) => {
                        entradas.forEach((entrada) => {
                            if (entrada.isIntersecting) {
                                visibles.set(entrada.target.id, entrada.intersectionRatio);
                            } else {
                                visibles.delete(entrada.target.id);
                            }
                        });

                        if (visibles.size > 0) {
                            // Se prioriza la primera sección visible dentro del área de lectura
                            const activa = secciones.find((seccion) => visibles.has(seccion.id));
                            if (activa) marcarActiva(activa.id);
                        }
                    }, {
                        rootMargin: "-35% 0px -55% 0px",
                        threshold: [0, 0.25, 0.5]
                    }
                );

                secciones.forEach((seccion) => observador.observe(seccion));
            } else {
                // Alternativa para navegadores sin IntersectionObserver
                window.addEventListener("scroll", () => {
                    const limite = window.scrollY + 140;
                    let activa = secciones[0];
                    secciones.forEach((seccion) => {
                        if (seccion.offsetTop <= limite) activa = seccion;
                    });
                    marcarActiva(activa.id);
                }, {
                    passive: true
                });
            }
        }

        /* ---------- Acordeón: abrir todos los elementos al imprimir ---------- */
        function iniciarAcordeonImpresion() {
            const elementos = Array.from(document.querySelectorAll("details.pregunta"));

            window.addEventListener("beforeprint", () => {
                elementos.forEach((elemento) => {
                    elemento.dataset.abiertaAntes = elemento.hasAttribute("open") ? "1" : "0";
                    elemento.setAttribute("open", "");
                });
            });

            window.addEventListener("afterprint", () => {
                elementos.forEach((elemento) => {
                    if (elemento.dataset.abiertaAntes !== "1") {
                        elemento.removeAttribute("open");
                    }
                });
            });
        }

        /* ---------- Botón de impresión / guardar en PDF ---------- */
        function iniciarImpresion() {
            document.querySelectorAll("[data-imprimir]").forEach((boton) => {
                boton.addEventListener("click", () => window.print());
            });
        }

        /* ---------- Inicio ---------- */
        aplicarConfiguracion();
        iniciarAlturaHeader();
        iniciarBarraProgreso();
        iniciarIndice();
        iniciarScrollSpy();
        iniciarAcordeonImpresion();
        iniciarImpresion();
    </script>
</body>

</html>
