<!doctype html>
<html lang="es-CO">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>
        Política de Privacidad y Tratamiento de Datos Personales | CUIDA
    </title>
    <meta name="description"
        content="Política de Privacidad de CUIDA, la aplicación de cuidado de salud, seguimiento de medicamentos y acompañamiento de pacientes por familiares y cuidadores. Conoce qué información recopilamos, cómo la protegemos y cuáles son tus derechos conforme a la legislación colombiana." />
    <meta name="author" content="CUIDA" />
    <meta name="robots" content="index, follow" />

    <!-- Metadatos para redes sociales -->
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="CUIDA" />
    <meta property="og:title" content="Política de Privacidad y Tratamiento de Datos Personales | CUIDA" />
    <meta property="og:image" content="{{ asset('build/img/logo_cuida.png') }}">
    <meta property="og:description"
        content="En CUIDA protegemos tu información personal y trabajamos para que tus datos estén seguros mientras te acompañamos en el cuidado de tu bienestar." />
    <meta property="og:locale" content="es_CO" />
    <meta name="twitter:card" content="summary" />

    <meta name="theme-color" content="#173B57" />
    <!-- Al publicar, define aquí la URL definitiva de la página:
  <link rel="canonical" href="https://www.TUDOMINIO.com/politica-de-privacidad"> -->

    <link rel="shortcut icon" href="{{ asset('build/img/logo_cuida.png') }}" />

    <!-- Tipografías: Inter (cuerpo) y Nunito Sans (títulos) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito+Sans:opsz,wght@6..12,700;6..12,800;6..12,900&display=swap"
        rel="stylesheet" />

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
            --azul-oscuro: #173b57;
            --azul: #2878b9;
            --azul-enlace: #1e629e;
            /* variante más oscura para cumplir contraste 4.5:1 */
            --azul-tinte: #e8f1f9;
            --turquesa: #35b8a5;
            --turquesa-oscuro: #15776a;
            --turquesa-tinte: #e4f5f2;
            --verde: #45b879;
            --verde-oscuro: #1f7a44;
            --verde-tinte: #e7f6ee;
            --fondo: #f5f8fa;
            --blanco: #ffffff;
            --texto: #263746;
            --texto-secundario: #718096;
            /* usar solo en textos grandes o en negrilla */
            --texto-suave: #5f7086;
            /* variante más oscura para textos pequeños */
            --borde: #e2eaf0;

            /* Colores funcionales */
            --ambar-oscuro: #7a5200;
            --ambar-borde: #d9a441;
            --ambar-tinte: #fff6e5;

            /* Tipografía */
            --fuente-cuerpo:
                "Inter", system-ui, -apple-system, "Segoe UI", Roboto, Arial,
                sans-serif;
            --fuente-titulos:
                "Nunito Sans", "Inter", system-ui, "Segoe UI", Roboto, Arial,
                sans-serif;

            /* Métricas */
            --radio-tarjeta: 18px;
            --radio-elemento: 12px;
            --sombra-sutil:
                0 1px 2px rgba(23, 59, 87, 0.05), 0 4px 14px rgba(23, 59, 87, 0.05);
            --sombra-media: 0 6px 22px rgba(23, 59, 87, 0.1);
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
            background: linear-gradient(90deg,
                    var(--azul-oscuro),
                    var(--azul) 40%,
                    var(--turquesa) 75%,
                    var(--verde));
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
            /* antes: var(--alto-header) */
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
            transition:
                background-color 0.2s ease,
                color 0.2s ease,
                border-color 0.2s ease;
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
            border-color: #c6d7e6;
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
            background: #eaf3fb;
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
            background: linear-gradient(150deg,
                    var(--azul-oscuro) 0%,
                    #1f567e 55%,
                    #2878b9 130%);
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
            background: radial-gradient(circle,
                    rgba(53, 184, 165, 0.28) 0%,
                    rgba(53, 184, 165, 0) 70%);
        }

        .hero::after {
            width: 38vw;
            height: 38vw;
            min-width: 280px;
            min-height: 280px;
            left: -10vw;
            bottom: -16vw;
            background: radial-gradient(circle,
                    rgba(69, 184, 121, 0.22) 0%,
                    rgba(69, 184, 121, 0) 70%);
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
            color: #7fe3d2;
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
            color: #7fe3d2;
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
            background: #fffdf6;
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
            transition:
                background-color 0.15s ease,
                border-color 0.15s ease;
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
            background: linear-gradient(90deg,
                    transparent,
                    var(--borde) 18%,
                    var(--borde) 82%,
                    transparent);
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
            border: 1px solid #bfe6d2;
        }

        .estado--proyectada {
            background: #edf2f7;
            color: #4a6076;
            border: 1px solid #d8e1ea;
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
            border: 1px solid #c9dcf0;
            white-space: nowrap;
        }

        .etiqueta--sensible {
            background: var(--turquesa-tinte);
            color: var(--turquesa-oscuro);
            border-color: #bfdfd8;
        }

        .etiqueta--verde {
            background: var(--verde-tinte);
            color: var(--verde-oscuro);
            border-color: #bfe6d2;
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
            border: 1px solid #cbe9e2;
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
            border: 1px solid #d8e6f2;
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
            background: #fff9ef;
            border-color: #f0dfb8;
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
            background: linear-gradient(150deg,
                    var(--azul-oscuro) 0%,
                    #1f567e 55%,
                    #2878b9 135%);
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
            background: radial-gradient(circle,
                    rgba(53, 184, 165, 0.3) 0%,
                    rgba(53, 184, 165, 0) 70%);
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
            color: #7fe3d2;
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
            color: #a9d8ec;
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
            color: #a9d8ec;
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
                border-bottom: 1px solid #cccccc;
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
                border-color: #cccccc;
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
                border-bottom: 1px solid #dddddd;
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
                border: 1px solid #cccccc;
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
        }
    </style>
</head>

<body>
    <!-- Enlace accesible para saltar al contenido -->
    <a class="enlace-salto" href="#contenido">Saltar al contenido principal</a>

    <!-- Barra de progreso de lectura -->
    <div class="barra-progreso" id="barra-progreso" aria-hidden="true"></div>

    <!-- Biblioteca de iconos (sprite SVG reutilizable) -->
    <svg xmlns="http://www.w3.org/2000/svg" style="position: absolute; width: 0; height: 0; overflow: hidden"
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
        <symbol id="i-pulso" viewBox="0 0 24 24">
            <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
        </symbol>
        <symbol id="i-pastilla" viewBox="0 0 24 24">
            <path d="M10.5 20.5a5 5 0 0 1-7.07-7.07l9.9-9.9a5 5 0 0 1 7.07 7.07l-9.9 9.9Z" />
            <path d="m8.5 8.5 7 7" />
        </symbol>
        <symbol id="i-credencial" viewBox="0 0 24 24">
            <rect x="2" y="5" width="20" height="14" rx="2" />
            <circle cx="8" cy="11" r="2" />
            <path d="M4.6 16.6c.8-1.6 2-2.3 3.4-2.3s2.6.7 3.4 2.3" />
            <path d="M14 9.5h5" />
            <path d="M14 12.5h5" />
            <path d="M14 15.5h3" />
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
            <path d="M21 4h-7" />
            <path d="M10 4H3" />
            <path d="M21 12h-9" />
            <path d="M8 12H3" />
            <path d="M21 20h-5" />
            <path d="M12 20H3" />
            <path d="M14 2v4" />
            <path d="M8 10v4" />
            <path d="M16 18v4" />
        </symbol>
        <symbol id="i-campana" viewBox="0 0 24 24">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
        </symbol>
        <symbol id="i-microfono" viewBox="0 0 24 24">
            <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z" />
            <path d="M19 10v2a7 7 0 0 1-14 0v-2" />
            <path d="M12 19v4" />
            <path d="M8 23h8" />
        </symbol>
        <symbol id="i-mapa" viewBox="0 0 24 24">
            <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z" />
            <circle cx="12" cy="10" r="3" />
        </symbol>
        <symbol id="i-qr" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
            <path d="M14 14h3v3h-3z" />
            <path d="M21 14v3" />
            <path d="M14 21h3" />
            <path d="M21 21h.01" />
            <path d="M6 6h1v1H6z" />
            <path d="M17 6h1v1h-1z" />
            <path d="M6 17h1v1H6z" />
        </symbol>
        <symbol id="i-candado" viewBox="0 0 24 24">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
        </symbol>
        <symbol id="i-reloj" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 6v6l4 2" />
        </symbol>
        <symbol id="i-base-datos" viewBox="0 0 24 24">
            <ellipse cx="12" cy="5" rx="9" ry="3" />
            <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3" />
            <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5" />
        </symbol>
        <symbol id="i-documento" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <path d="M14 2v6h6" />
            <path d="M16 13H8" />
            <path d="M16 17H8" />
            <path d="M10 9H8" />
        </symbol>
        <symbol id="i-balanza" viewBox="0 0 24 24">
            <path d="m16 16 3-8 3 8c-.9.7-1.9 1-3 1s-2.1-.3-3-1Z" />
            <path d="m2 16 3-8 3 8c-.9.7-1.9 1-3 1s-2.1-.3-3-1Z" />
            <path d="M7 21h10" />
            <path d="M12 3v18" />
            <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" />
        </symbol>
        <symbol id="i-destellos" viewBox="0 0 24 24">
            <path d="M12 3l1.9 5.9 5.9 1.9-5.9 1.9L12 18.6l-1.9-5.9-5.9-1.9 5.9-1.9Z" />
            <path d="M19 2v4" />
            <path d="M21 4h-4" />
            <path d="M4 17v3" />
            <path d="M5.5 18.5h-3" />
        </symbol>
        <symbol id="i-globo" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
            <path d="M2 12h20" />
        </symbol>
        <symbol id="i-refrescar" viewBox="0 0 24 24">
            <path d="M23 4v6h-6" />
            <path d="M1 20v-6h6" />
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10" />
            <path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14" />
        </symbol>
        <symbol id="i-correo" viewBox="0 0 24 24">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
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
        <symbol id="i-check-circulo" viewBox="0 0 24 24">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
            <path d="M22 4 12 14.01l-3-3" />
        </symbol>
        <symbol id="i-check" viewBox="0 0 24 24">
            <path d="M20 6 9 17l-5-5" />
        </symbol>
        <symbol id="i-info" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 16v-4" />
            <path d="M12 8h.01" />
        </symbol>
        <symbol id="i-alerta" viewBox="0 0 24 24">
            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
            <path d="M12 9v4" />
            <path d="M12 17h.01" />
        </symbol>
        <symbol id="i-chevron-abajo" viewBox="0 0 24 24">
            <path d="m6 9 6 6 6-6" />
        </symbol>
    </svg>

    <!-- Encabezado -->
    <header class="cabecera">
        <div class="cabecera__interior">
            <a class="marca" href="#inicio"
                aria-label="CUIDA — Tu bienestar, siempre acompañado. Ir al inicio de la página">
                <img class="marca__logo" src="{{ asset('build/img/logo_cuida.png') }}" alt="Logotipo de CUIDA"
                    width="48" height="48" />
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
                    <use href="#i-escudo-check"></use>
                </svg>
            </div>
            <p class="hero__etiqueta">
                <svg class="icono" aria-hidden="true" focusable="false">
                    <use href="#i-info"></use>
                </svg>
                Transparencia y protección de tus datos
            </p>
            <h1 id="titulo-principal">Política de Privacidad</h1>
            <p class="hero__subtitulo">
                En CUIDA protegemos tu información personal y trabajamos para que tus
                datos estén seguros mientras te acompañamos en el cuidado de tu
                bienestar.
            </p>
            <p class="hero__intro">
                CUIDA es una aplicación de cuidado de la salud que acompaña a
                pacientes, adultos mayores, familiares y cuidadores. Esta política
                explica, en lenguaje claro, qué información tratamos, para qué la
                usamos, cómo la protegemos y qué derechos tienes sobre ella conforme a
                la legislación colombiana.
            </p>
            <div class="hero__meta">
                <span class="hero__chip">
                    <svg class="icono" aria-hidden="true" focusable="false">
                        <use href="#i-reloj"></use>
                    </svg>
                    Última actualización:
                    <span data-config="fecha-actualizacion">2 de diciembre de 2026</span>
                </span>
                <span class="hero__chip hero__chip--suave">
                    <svg class="icono" aria-hidden="true" focusable="false">
                        <use href="#i-escudo"></use>
                    </svg>
                    Versión <span data-config="version">1.0</span> · Borrador pendiente
                    de revisión jurídica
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
                <p>
                    Esta página usa marcadores editables para la información que aún no
                    ha sido definida: los recuadros con borde punteado
                    <span class="pendiente">Pendiente de completar</span> indican datos
                    que deben diligenciarse antes de la publicación.
                </p>
                <p>
                    Las etiquetas de estado diferencian funcionalidades
                    <span class="estado estado--implementada">Implementada</span> de
                    <span class="estado estado--proyectada">Proyectada</span>; ajústalas
                    al alcance real de cada versión de la aplicación. Ningún dato de
                    empresa, proveedor, plazo o medida de seguridad fue inventado: todo
                    lo no confirmado quedó marcado como pendiente.
                </p>
            </aside>

            <div class="zona-contenido">
                <!-- Índice de contenidos (barra lateral fija en escritorio) -->
                <aside class="columna-indice">
                    <nav class="indice" aria-label="Índice de contenidos de la política">
                        <p class="indice__titulo">Contenido</p>
                        <ol class="indice__lista" id="lista-indice">
                            <li>
                                <a href="#s1"><span class="indice__numero">1</span> Introducción</a>
                            </li>
                            <li>
                                <a href="#s2"><span class="indice__numero">2</span> Responsable del
                                    tratamiento</a>
                            </li>
                            <li>
                                <a href="#s3"><span class="indice__numero">3</span> Información que
                                    recopilamos</a>
                            </li>
                            <li>
                                <a href="#s4"><span class="indice__numero">4</span> Finalidades del
                                    tratamiento</a>
                            </li>
                            <li>
                                <a href="#s5"><span class="indice__numero">5</span> Tratamiento de datos
                                    sensibles</a>
                            </li>
                            <li>
                                <a href="#s6"><span class="indice__numero">6</span> Menores de edad</a>
                            </li>
                            <li>
                                <a href="#s7"><span class="indice__numero">7</span> Inteligencia
                                    artificial</a>
                            </li>
                            <li>
                                <a href="#s8"><span class="indice__numero">8</span> Asistente de voz y
                                    permisos</a>
                            </li>
                            <li>
                                <a href="#s9"><span class="indice__numero">9</span> Ubicación y
                                    emergencias</a>
                            </li>
                            <li>
                                <a href="#s10"><span class="indice__numero">10</span> Familiares y
                                    cuidadores</a>
                            </li>
                            <li>
                                <a href="#s11"><span class="indice__numero">11</span> Compartición con
                                    terceros</a>
                            </li>
                            <li>
                                <a href="#s12"><span class="indice__numero">12</span> Almacenamiento y
                                    seguridad</a>
                            </li>
                            <li>
                                <a href="#s13"><span class="indice__numero">13</span> Conservación de la
                                    información</a>
                            </li>
                            <li>
                                <a href="#s14"><span class="indice__numero">14</span> Derechos de los
                                    titulares</a>
                            </li>
                            <li>
                                <a href="#s15"><span class="indice__numero">15</span> Consultas y
                                    reclamos</a>
                            </li>
                            <li>
                                <a href="#s16"><span class="indice__numero">16</span> Transferencia y
                                    transmisión</a>
                            </li>
                            <li>
                                <a href="#s17"><span class="indice__numero">17</span> Cambios en la
                                    política</a>
                            </li>
                            <li>
                                <a href="#s18"><span class="indice__numero">18</span> Contacto</a>
                            </li>
                        </ol>
                    </nav>

                    <!-- Índice desplegable en dispositivos móviles -->
                    <nav aria-label="Índice de contenidos de la política (menú desplegable)">
                        <details class="indice-movil" id="indice-movil">
                            <summary>
                                <span>Ir a una sección</span>
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-chevron-abajo"></use>
                                </svg>
                            </summary>
                            <ol class="indice__lista" id="lista-indice-movil">
                                <li>
                                    <a href="#s1"><span class="indice__numero">1</span> Introducción</a>
                                </li>
                                <li>
                                    <a href="#s2"><span class="indice__numero">2</span> Responsable del
                                        tratamiento</a>
                                </li>
                                <li>
                                    <a href="#s3"><span class="indice__numero">3</span> Información que
                                        recopilamos</a>
                                </li>
                                <li>
                                    <a href="#s4"><span class="indice__numero">4</span> Finalidades del
                                        tratamiento</a>
                                </li>
                                <li>
                                    <a href="#s5"><span class="indice__numero">5</span> Tratamiento de
                                        datos sensibles</a>
                                </li>
                                <li>
                                    <a href="#s6"><span class="indice__numero">6</span> Menores de edad</a>
                                </li>
                                <li>
                                    <a href="#s7"><span class="indice__numero">7</span> Inteligencia
                                        artificial</a>
                                </li>
                                <li>
                                    <a href="#s8"><span class="indice__numero">8</span> Asistente de voz y
                                        permisos</a>
                                </li>
                                <li>
                                    <a href="#s9"><span class="indice__numero">9</span> Ubicación y
                                        emergencias</a>
                                </li>
                                <li>
                                    <a href="#s10"><span class="indice__numero">10</span> Familiares y
                                        cuidadores</a>
                                </li>
                                <li>
                                    <a href="#s11"><span class="indice__numero">11</span> Compartición con
                                        terceros</a>
                                </li>
                                <li>
                                    <a href="#s12"><span class="indice__numero">12</span> Almacenamiento y
                                        seguridad</a>
                                </li>
                                <li>
                                    <a href="#s13"><span class="indice__numero">13</span> Conservación de la
                                        información</a>
                                </li>
                                <li>
                                    <a href="#s14"><span class="indice__numero">14</span> Derechos de los
                                        titulares</a>
                                </li>
                                <li>
                                    <a href="#s15"><span class="indice__numero">15</span> Consultas y
                                        reclamos</a>
                                </li>
                                <li>
                                    <a href="#s16"><span class="indice__numero">16</span> Transferencia y
                                        transmisión</a>
                                </li>
                                <li>
                                    <a href="#s17"><span class="indice__numero">17</span> Cambios en la
                                        política</a>
                                </li>
                                <li>
                                    <a href="#s18"><span class="indice__numero">18</span> Contacto</a>
                                </li>
                            </ol>
                        </details>
                    </nav>
                </aside>

                <!-- Texto de la política -->
                <div class="columna-texto">
                    <!-- 1. Introducción -->
                    <section class="seccion" id="s1" aria-labelledby="encabezado-s1"
                        style="--acento: #2878b9; --tinte: #e8f1f9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-documento"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 1</p>
                                <h2 id="encabezado-s1">1. Introducción</h2>
                            </div>
                        </div>

                        <p>
                            CUIDA es una aplicación móvil enfocada en el cuidado de la
                            salud: permite registrar medicamentos, programar recordatorios,
                            confirmar la toma de cada dosis y mantener a familiares y
                            cuidadores autorizados informados durante el tratamiento de un
                            paciente. Su propósito es acompañar a las personas en el manejo
                            de su bienestar y dar tranquilidad a quienes las cuidan.
                        </p>
                        <p>
                            Para prestar estos servicios, CUIDA necesita tratar determinados
                            datos personales: sin conocer el nombre del paciente, los
                            medicamentos registrados o los horarios de cada dosis, la
                            aplicación no puede generar recordatorios ni facilitar el
                            acompañamiento del círculo familiar. Esta política explica, en
                            lenguaje claro, qué información se recopila, con qué finalidades
                            se utiliza, cómo se protege, con quién podría compartirse y qué
                            derechos tienen los titulares de los datos.
                        </p>
                        <p>
                            El alcance de esta política cubre la aplicación móvil de CUIDA,
                            sus canales de soporte y los mecanismos de vinculación entre
                            pacientes, familiares y cuidadores. Te invitamos a leerla antes
                            de usar la aplicación y de otorgar las autorizaciones que se
                            soliciten; si tienes dudas, puedes consultar los canales de
                            contacto indicados en la sección 18.
                        </p>

                        <div class="tarjeta">
                            <div class="tarjeta__cabecera">
                                <span class="tarjeta__icono">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-balanza"></use>
                                    </svg>
                                </span>
                                <h3>Marco normativo de referencia</h3>
                            </div>
                            <p class="texto-suave" style="margin-bottom: 0.6rem">
                                Esta política toma como marco la legislación colombiana
                                aplicable en materia de protección de datos personales, en
                                particular:
                            </p>
                            <ul class="lista-simple">
                                <li>
                                    <strong>Ley Estatutaria 1581 de 2012</strong>, por la cual
                                    se dictan disposiciones generales para la protección de
                                    datos personales.
                                </li>
                                <li>
                                    <strong>Decreto 1074 de 2015</strong> (Decreto Único
                                    Reglamentario del Sector Comercio, Industria y Turismo), que
                                    compila la reglamentación de protección de datos personales,
                                    incluida la del <strong>Decreto 1377 de 2013</strong> sobre
                                    autorización, aviso de privacidad, consultas y reclamos.
                                </li>
                                <li>
                                    La normativa aplicable al tratamiento de
                                    <strong>datos sensibles</strong> y al tratamiento de
                                    <strong>datos personales de niños, niñas y adolescentes</strong>, incluida la
                                    <strong>Ley 1098 de 2006</strong> (Código de
                                    la Infancia y la Adolescencia).
                                </li>
                                <li>
                                    La
                                    <strong>Superintendencia de Industria y Comercio (SIC)</strong>
                                    ejerce como autoridad nacional de protección de datos
                                    personales.
                                </li>
                            </ul>
                        </div>

                        <div class="aviso aviso--alerta">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Revisión jurídica pendiente
                            </p>
                            <p>
                                Esta versión de la política es un documento de trabajo: debe
                                ser revisada y validada jurídicamente antes de su publicación
                                definitiva, junto con los datos del responsable y los plazos
                                marcados como pendientes de definir.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 2. Responsable del tratamiento -->
                    <section class="seccion" id="s2" aria-labelledby="encabezado-s2"
                        style="--acento: #35b8a5; --tinte: #e4f5f2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-balanza"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 2</p>
                                <h2 id="encabezado-s2">
                                    2. Responsable del tratamiento de datos
                                </h2>
                            </div>
                        </div>

                        <p>
                            El responsable del tratamiento es la persona natural o jurídica
                            que decide sobre las finalidades y los medios del tratamiento de
                            los datos personales recolectados por CUIDA. Conforme a la Ley
                            1581 de 2012, el responsable debe garantizar los derechos de los
                            titulares y responder por el tratamiento de la información bajo
                            su control.
                        </p>

                        <div class="ficha" role="list" aria-label="Datos del responsable del tratamiento">
                            <div class="ficha__fila" role="listitem">
                                <span class="ficha__etiqueta">Razón social o nombre del responsable</span>
                                <span class="ficha__valor"><span class="pendiente">Pendiente de
                                        completar</span></span>
                            </div>
                            <div class="ficha__fila" role="listitem">
                                <span class="ficha__etiqueta">Identificación tributaria (NIT)</span>
                                <span class="ficha__valor"><span class="pendiente">Pendiente de completar</span>
                                    <span class="texto-suave">cuando corresponda según la naturaleza del
                                        responsable</span></span>
                            </div>
                            <div class="ficha__fila" role="listitem">
                                <span class="ficha__etiqueta">Domicilio</span>
                                <span class="ficha__valor"><span class="pendiente">Pendiente de
                                        completar</span></span>
                            </div>
                            <div class="ficha__fila" role="listitem">
                                <span class="ficha__etiqueta">Correo electrónico de contacto</span>
                                <span class="ficha__valor"><span data-config-slot="correo-privacidad"><span
                                            class="pendiente">Pendiente de completar</span></span></span>
                            </div>
                            <div class="ficha__fila" role="listitem">
                                <span class="ficha__etiqueta">Canal para consultas de privacidad</span>
                                <span class="ficha__valor"><span class="pendiente">Pendiente de
                                        completar</span></span>
                            </div>
                        </div>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Importante
                            </p>
                            <p>
                                Estos campos deben diligenciarse con la información real del
                                responsable antes de la publicación de esta política. Los
                                titulares deben contar con información veraz, clara, expresa e
                                informada sobre el tratamiento de sus datos, como lo exigen
                                los principios de la Ley 1581 de 2012.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 3. Información que recopilamos -->
                    <section class="seccion" id="s3" aria-labelledby="encabezado-s3"
                        style="--acento: #45b879; --tinte: #e7f6ee">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-base-datos"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 3</p>
                                <h2 id="encabezado-s3">3. Información que recopilamos</h2>
                            </div>
                        </div>

                        <p>
                            Según las funcionalidades que utilices y las autorizaciones que
                            otorgues, CUIDA puede recopilar las siguientes categorías de
                            información. No todas las categorías se recopilan en todos los
                            casos: el tratamiento depende de las funcionalidades que uses y
                            de los permisos que hayas concedido en la aplicación y en tu
                            dispositivo.
                        </p>

                        <div class="tarjetas">
                            <article class="tarjeta" style="--acento: #2878b9">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-credencial"></use>
                                        </svg>
                                    </span>
                                    <h3>Datos de identificación</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>Nombres y apellidos.</li>
                                    <li>Tipo y número de documento.</li>
                                    <li>Correo electrónico.</li>
                                    <li>Número de teléfono.</li>
                                </ul>
                                <div class="fila-etiquetas">
                                    <span class="etiqueta">Autorización requerida</span>
                                </div>
                            </article>

                            <article class="tarjeta" style="--acento: #35b8a5">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-pulso"></use>
                                        </svg>
                                    </span>
                                    <h3>Información relacionada con la salud</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>Medicamentos registrados.</li>
                                    <li>Dosis e instrucciones introducidas por el usuario.</li>
                                    <li>Horarios y frecuencia de los medicamentos.</li>
                                    <li>Fotografías o documentos de fórmulas médicas.</li>
                                    <li>Historial de confirmaciones de medicamentos.</li>
                                    <li>Información de seguimiento del tratamiento.</li>
                                </ul>
                                <div class="fila-etiquetas">
                                    <span class="etiqueta etiqueta--sensible">Dato sensible</span>
                                    <span class="etiqueta">Autorización expresa</span>
                                </div>
                            </article>

                            <article class="tarjeta" style="--acento: #45b879">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-ajustes"></use>
                                        </svg>
                                    </span>
                                    <h3>Información de uso de la aplicación</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>Preferencias de usuario.</li>
                                    <li>Configuración de recordatorios.</li>
                                    <li>Interacciones con el asistente de voz.</li>
                                    <li>
                                        Registros técnicos necesarios para el funcionamiento del
                                        servicio.
                                    </li>
                                </ul>
                                <div class="fila-etiquetas">
                                    <span class="etiqueta">Configurable por el usuario</span>
                                </div>
                            </article>

                            <article class="tarjeta" style="--acento: #2878b9">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-mapa"></use>
                                        </svg>
                                    </span>
                                    <h3>Información de ubicación</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>
                                        Ubicación del usuario cuando autorice su utilización, para
                                        funciones de emergencia que la requieran.
                                    </li>
                                </ul>
                                <div class="fila-etiquetas">
                                    <span class="estado estado--proyectada">Proyectada</span>
                                    <span class="etiqueta">Permiso del dispositivo</span>
                                </div>
                            </article>
                        </div>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Tratamiento limitado a lo autorizado
                            </p>
                            <p>
                                CUIDA recopila únicamente la información necesaria para las
                                funcionalidades que utilices. Antes de acceder a datos de
                                salud, al micrófono, a las notificaciones o a la ubicación, la
                                aplicación solicitará la autorización correspondiente, que
                                puedes administrar o revocar en cualquier momento desde la
                                configuración de la aplicación y de tu dispositivo.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 4. Finalidades del tratamiento -->
                    <section class="seccion" id="s4" aria-labelledby="encabezado-s4"
                        style="--acento: #2878b9; --tinte: #e8f1f9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check-circulo"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 4</p>
                                <h2 id="encabezado-s4">4. Finalidades del tratamiento</h2>
                            </div>
                        </div>

                        <p>
                            La información que CUIDA recopila se utiliza exclusivamente para
                            las finalidades descritas en esta política. Cada uso está
                            asociado a las funcionalidades de la aplicación y, cuando
                            corresponde, a la autorización otorgada por el usuario o su
                            representante legal.
                        </p>

                        <ul class="rejilla-verticales lista-verticales">
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Crear y administrar las cuentas de usuario.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Gestionar los perfiles de pacientes y cuidadores.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Registrar los medicamentos y tratamientos indicados por el
                                usuario.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Programar recordatorios de medicamentos y del tratamiento.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Enviar notificaciones sobre recordatorios y eventos
                                importantes.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Registrar las confirmaciones de medicamentos tomados.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Facilitar el acompañamiento de familiares y cuidadores
                                autorizados.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Permitir la lectura de fórmulas médicas mediante tecnologías
                                de reconocimiento de texto e inteligencia artificial.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Procesar comandos de voz cuando el usuario utilice el
                                asistente.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Facilitar solicitudes de ayuda o emergencia.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Mejorar la seguridad y el funcionamiento de la plataforma.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Atender las solicitudes de soporte.
                            </li>
                        </ul>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Sin finalidades ocultas
                            </p>
                            <p>
                                CUIDA no utilizará tu información para finalidades distintas
                                de las descritas en esta política. Si en el futuro se
                                requieren nuevas finalidades, te informaremos y, cuando la ley
                                lo exija, solicitaremos la autorización correspondiente antes
                                de tratar tus datos.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 5. Tratamiento de datos sensibles -->
                    <section class="seccion" id="s5" aria-labelledby="encabezado-s5"
                        style="--acento: #35b8a5; --tinte: #e4f5f2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo-alerta"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 5</p>
                                <h2 id="encabezado-s5">5. Tratamiento de datos sensibles</h2>
                            </div>
                        </div>

                        <p>
                            Dado el propósito de la aplicación, CUIDA puede tratar
                            información relacionada con la salud, considerada
                            <strong>dato sensible</strong> bajo la legislación colombiana.
                            Esta categoría exige un nivel de protección superior al de los
                            datos personales comunes.
                        </p>

                        <div class="destacado destacado--sensible">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo-alerta"></use>
                                </svg>
                                ¿Qué significa que un dato sea sensible?
                            </p>
                            <p>
                                La Ley 1581 de 2012 considera datos sensibles aquellos que
                                afectan la intimidad del titular o cuyo uso indebido puede
                                generar su discriminación, tales como los relacionados con la
                                salud, los datos biométricos y otros descritos en la ley. La
                                información sobre medicamentos, tratamientos, fórmulas médicas
                                y confirmaciones de toma registradas en CUIDA hace parte de
                                esta categoría y recibe, por ello, protección reforzada.
                            </p>
                            <p>
                                En principio, el tratamiento de datos sensibles está
                                prohibido; la ley permite tratarlos, entre otras excepciones,
                                cuando el titular otorga una
                                <strong>autorización explícita, previa e informada</strong>.
                                Por eso CUIDA solicita una autorización expresa y diferenciada
                                para el tratamiento de información de salud, separada de la
                                autorización general de esta política.
                            </p>
                        </div>

                        <h3>Nuestras reglas para el tratamiento de datos de salud</h3>
                        <ul class="lista-check">
                            <li>
                                <strong>El suministro de datos sensibles es facultativo:</strong>
                                puedes usar la aplicación sin registrar información de salud,
                                salvo en los casos en que una funcionalidad específica — como
                                los recordatorios de medicamentos — requiera determinada
                                información para funcionar.
                            </li>
                            <li>
                                <strong>Requieren medidas especiales de protección:</strong>
                                los datos de salud se protegen con medidas reforzadas frente a
                                accesos no autorizados, pérdidas o usos indebidos (ver sección
                                12).
                            </li>
                            <li>
                                <strong>Solo para finalidades autorizadas:</strong> la
                                información de salud no se utilizará para finalidades
                                diferentes a las autorizadas por el titular ni para decisiones
                                que puedan generar discriminación.
                            </li>
                            <li>
                                <strong>Tus derechos aplican siempre:</strong> puedes conocer,
                                actualizar, rectificar y solicitar la supresión de esta
                                información, y revocar la autorización en los casos permitidos
                                por la ley (ver sección 14).
                            </li>
                        </ul>
                    </section>

                    <hr class="separador" />

                    <!-- 6. Información de menores de edad -->
                    <section class="seccion" id="s6" aria-labelledby="encabezado-s6"
                        style="--acento: #45b879; --tinte: #e7f6ee">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuarios"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 6</p>
                                <h2 id="encabezado-s6">6. Información de menores de edad</h2>
                            </div>
                        </div>

                        <p>
                            Cuando la aplicación sea utilizada por menores de edad, el
                            tratamiento de sus datos personales exige medidas reforzadas,
                            conforme al artículo 7 de la Ley 1581 de 2012 y a la Ley 1098 de
                            2006 (Código de la Infancia y la Adolescencia). En el
                            tratamiento se asegurará el respeto por los derechos prevalentes
                            de los niños, niñas y adolescentes.
                        </p>

                        <ul class="lista-check">
                            <li>
                                <strong>Protección reforzada:</strong> los datos de niños,
                                niñas y adolescentes reciben una protección especial, de
                                acuerdo con la normativa aplicable y con los principios de la
                                Ley 1581 de 2012.
                            </li>
                            <li>
                                <strong>Representación legal:</strong> el tratamiento debe
                                contar con la autorización de su representante legal cuando
                                corresponda, siguiendo las reglas de edad previstas en la
                                reglamentación vigente.
                            </li>
                            <li>
                                <strong>Interés superior del menor:</strong> el tratamiento
                                respetará los derechos e intereses superiores de los menores,
                                de conformidad con la Constitución Política y el Código de la
                                Infancia y la Adolescencia.
                            </li>
                            <li>
                                <strong>Finalidades limitadas:</strong> sus datos solo se
                                tratarán para finalidades legítimas, explícitas y autorizadas,
                                proporcionales a las funcionalidades disponibles para menores.
                            </li>
                        </ul>

                        <p>
                            Si se identifica el uso de la aplicación por parte de un menor
                            sin la autorización de su representante legal cuando esta
                            corresponda, CUIDA podrá adoptar medidas para suspender el
                            tratamiento o eliminar los datos, en los términos permitidos por
                            la ley.
                        </p>
                    </section>

                    <hr class="separador" />

                    <!-- 7. Uso de inteligencia artificial -->
                    <section class="seccion" id="s7" aria-labelledby="encabezado-s7"
                        style="--acento: #2878b9; --tinte: #e8f1f9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-destellos"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 7</p>
                                <h2 id="encabezado-s7">7. Uso de inteligencia artificial</h2>
                            </div>
                        </div>

                        <div class="fila-etiquetas">
                            <span class="estado estado--implementada">Lectura de fórmulas · Implementada</span>
                            <span class="estado estado--proyectada">Otros usos · Según versión</span>
                        </div>

                        <p>
                            CUIDA puede utilizar tecnologías de inteligencia artificial (IA)
                            y de reconocimiento de texto para facilitar determinadas
                            funcionalidades:
                        </p>

                        <ul class="lista-simple">
                            <li>
                                Lectura y extracción de información de fórmulas médicas
                                (fotografías o documentos cargados por el usuario).
                            </li>
                            <li>
                                Reconocimiento de instrucciones y datos visibles en
                                documentos.
                            </li>
                            <li>
                                Procesamiento de comandos de voz cuando el usuario activa el
                                asistente.
                            </li>
                            <li>Interacción con el asistente virtual de la aplicación.</li>
                        </ul>

                        <div class="destacado destacado--sensible">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Aclaraciones importantes sobre la IA
                            </p>
                            <ul class="lista-check">
                                <li>
                                    <strong>La inteligencia artificial es una herramienta de
                                        apoyo:</strong>
                                    ayuda a agilizar el registro de información; no toma
                                    decisiones médicas.
                                </li>
                                <li>
                                    <strong>El usuario siempre confirma:</strong> la información
                                    extraída de documentos debe ser revisada y confirmada por el
                                    usuario antes de guardarla en la aplicación.
                                </li>
                                <li>
                                    <strong>No se inventa información:</strong> CUIDA no debe
                                    inventar datos que no aparezcan en los documentos; solo
                                    extrae y organiza lo que es visible en ellos.
                                </li>
                                <li>
                                    <strong>No sustituye a profesionales de la salud:</strong>
                                    CUIDA no reemplaza a médicos ni a profesionales de la salud,
                                    ni busca sustituir la consulta médica.
                                </li>
                                <li>
                                    <strong>No prescribe ni modifica tratamientos:</strong> la
                                    aplicación no prescribe medicamentos ni modifica
                                    tratamientos médicos; únicamente organiza y recuerda lo que
                                    el usuario registra.
                                </li>
                                <li>
                                    <strong>No se entrena con tus datos:</strong> los datos no
                                    se utilizarán para entrenar modelos de terceros sin la
                                    autorización del titular y las condiciones legales
                                    correspondientes.
                                </li>
                            </ul>
                        </div>

                        <p>
                            El tratamiento de la información asociada a estas herramientas
                            se realiza únicamente para prestar las funcionalidades
                            descritas, bajo las mismas garantías y autorizaciones de esta
                            política.
                        </p>
                    </section>

                    <hr class="separador" />

                    <!-- 8. Asistente de voz y permisos del dispositivo -->
                    <section class="seccion" id="s8" aria-labelledby="encabezado-s8"
                        style="--acento: #35b8a5; --tinte: #e4f5f2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-microfono"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 8</p>
                                <h2 id="encabezado-s8">
                                    8. Asistente de voz y permisos del dispositivo
                                </h2>
                            </div>
                        </div>

                        <div class="fila-etiquetas">
                            <span class="estado estado--implementada">Asistente de voz · Implementada</span>
                        </div>

                        <p>
                            Las funciones de voz de CUIDA permiten interactuar con la
                            aplicación de forma sencilla, algo especialmente útil para
                            adultos mayores o personas con dificultades para leer pantallas
                            pequeñas. Estas funciones involucran los siguientes permisos y
                            comportamientos:
                        </p>

                        <ul class="lista-simple">
                            <li>
                                <strong>Uso del micrófono:</strong> se accede al micrófono
                                únicamente cuando el usuario activa las funciones de voz y ha
                                concedido el permiso correspondiente.
                            </li>
                            <li>
                                <strong>Procesamiento de comandos:</strong> los comandos de
                                voz se procesan para que la aplicación entienda la instrucción
                                y actúe en consecuencia.
                            </li>
                            <li>
                                <strong>Recordatorios por voz:</strong> la aplicación puede
                                reproducir los recordatorios mediante voz cuando el usuario lo
                                configure.
                            </li>
                            <li>
                                <strong>Volumen y preferencias:</strong> el usuario configura
                                el volumen y las preferencias de audio desde la aplicación.
                            </li>
                            <li>
                                <strong>Permisos de notificaciones:</strong> las
                                notificaciones de recordatorios requieren un permiso que el
                                usuario otorga y puede administrar en cualquier momento.
                            </li>
                        </ul>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-microfono"></use>
                                </svg>
                                Sobre tu micrófono
                            </p>
                            <p>
                                El micrófono no se activa de forma permanente ni se utiliza
                                sin el conocimiento del usuario: la escucha se limita a los
                                momentos en que activas una función de voz. Puedes revocar el
                                permiso del micrófono y de las notificaciones en cualquier
                                momento desde la configuración de tu dispositivo; la
                                aplicación te indicará qué funciones dejarán de estar
                                disponibles.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 9. Ubicación y funciones de emergencia -->
                    <section class="seccion" id="s9" aria-labelledby="encabezado-s9"
                        style="--acento: #45b879; --tinte: #e7f6ee">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-mapa"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 9</p>
                                <h2 id="encabezado-s9">
                                    9. Ubicación y funciones de emergencia
                                </h2>
                            </div>
                        </div>

                        <div class="fila-etiquetas">
                            <span class="estado estado--proyectada">Emergencias con ubicación · Proyectada</span>
                        </div>

                        <p>
                            Cuando el usuario utilice funcionalidades de ayuda o emergencia,
                            CUIDA podría tratar su ubicación para facilitar la respuesta.
                            Este tratamiento se regirá por las siguientes reglas:
                        </p>

                        <ul class="lista-check">
                            <li>
                                <strong>Solicitud de permisos:</strong> la ubicación solo se
                                accederá si el usuario concede el permiso correspondiente en
                                el dispositivo, de forma expresa y previa a su uso.
                            </li>
                            <li>
                                <strong>Finalidad de la ubicación:</strong> se utilizará
                                únicamente para atender las solicitudes de ayuda o emergencia
                                iniciadas por el usuario.
                            </li>
                            <li>
                                <strong>Contactos autorizados:</strong> durante una solicitud
                                de ayuda, la información de ubicación podría comunicarse a los
                                familiares o cuidadores que el paciente haya autorizado
                                previamente.
                            </li>
                            <li>
                                <strong>Uso limitado:</strong> la información de ubicación no
                                se utilizará para finalidades distintas de las informadas y
                                autorizadas, ni se conservará más allá de lo necesario para
                                atender la solicitud.
                            </li>
                        </ul>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Funcionalidad en proyección
                            </p>
                            <p>
                                Las funciones de emergencia que utilizan la ubicación se
                                encuentran proyectadas. Cuando se implementen, esta sección se
                                actualizará con el detalle definitivo de su funcionamiento,
                                los permisos que solicitarán y los canales involucrados.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 10. Vinculación con familiares y cuidadores -->
                    <section class="seccion" id="s10" aria-labelledby="encabezado-s10"
                        style="--acento: #2878b9; --tinte: #e8f1f9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-qr"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 10</p>
                                <h2 id="encabezado-s10">
                                    10. Vinculación con familiares y cuidadores
                                </h2>
                            </div>
                        </div>

                        <div class="fila-etiquetas">
                            <span class="estado estado--implementada">Vinculación de cuidadores · Implementada</span>
                        </div>

                        <p>
                            Uno de los propósitos de CUIDA es que el paciente nunca esté
                            solo: familiares y cuidadores pueden acompañar el tratamiento
                            desde sus propias cuentas, viendo únicamente la información que
                            el paciente autorice. El acompañamiento funciona así:
                        </p>

                        <ul class="lista-check">
                            <li>
                                <strong>Vinculación autorizada:</strong> la conexión entre
                                cuentas se realiza mediante códigos QR u otros mecanismos de
                                autorización generados por el paciente o su representante
                                legal.
                            </li>
                            <li>
                                <strong>Acceso limitado:</strong> cada familiar o cuidador
                                solo puede consultar la información que el paciente (o su
                                representante) autorice compartir.
                            </li>
                            <li>
                                <strong>Administración y revocación:</strong> las
                                vinculaciones pueden revisarse, administrarse o revocarse en
                                cualquier momento desde la aplicación.
                            </li>
                            <li>
                                <strong>Protección de lo compartido:</strong> la información
                                compartida con personas vinculadas recibe las mismas medidas
                                de seguridad que el resto de la información.
                            </li>
                            <li>
                                <strong>Niveles de acceso:</strong> existen diferentes niveles
                                de permisos según el rol asignado a cada persona vinculada, de
                                modo que cada quien ve solo lo necesario.
                            </li>
                        </ul>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuario"></use>
                                </svg>
                                La decisión parte del paciente
                            </p>
                            <p>
                                Nadie puede acceder a la información de un paciente sin una
                                autorización previa y expresa. Toda vinculación parte del
                                paciente o de su representante legal y puede terminarse cuando
                                este lo decida.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 11. Compartición de información con terceros -->
                    <section class="seccion" id="s11" aria-labelledby="encabezado-s11"
                        style="--acento: #35b8a5; --tinte: #e4f5f2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-mensaje"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 11</p>
                                <h2 id="encabezado-s11">
                                    11. Compartición de información con terceros
                                </h2>
                            </div>
                        </div>

                        <p>
                            Para prestar el servicio, CUIDA podría valerse de proveedores
                            tecnológicos y de terceros que intervengan en el funcionamiento
                            de la aplicación. Cuando ello ocurra, la información solo se
                            compartirá en la medida necesaria para cada servicio, bajo
                            compromisos de confidencialidad y con las garantías exigidas por
                            la legislación colombiana.
                        </p>

                        <ul class="rejilla-verticales">
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-base-datos"></use>
                                </svg>
                                Servicios de alojamiento y almacenamiento.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-campana"></use>
                                </svg>
                                Servicios de envío de notificaciones.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-destellos"></use>
                                </svg>
                                Servicios de inteligencia artificial.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-microfono"></use>
                                </svg>
                                Servicios de reconocimiento de voz.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-mapa"></use>
                                </svg>
                                Servicios de mapas y ubicación.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Proveedores tecnológicos relacionados con funcionalidades de
                                emergencia.
                            </li>
                        </ul>

                        <p>
                            Estas categorías describen los <strong>tipos</strong> de
                            servicios que podrían intervenir en la operación de CUIDA. No
                            indican que existan contratos vigentes con proveedores
                            específicos: la lista definitiva de proveedores y sus
                            ubicaciones se publicará cuando sean definidos y contratados.
                        </p>

                        <p>
                            <span class="pendiente pendiente--bloque">Lista de proveedores y servicios contratados:
                                pendiente de
                                definir y publicar</span>
                        </p>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo"></use>
                                </svg>
                                Sin venta ni publicidad
                            </p>
                            <p>
                                CUIDA no vende ni alquila tu información personal, y no la
                                comparte con terceros para fines publicitarios. Cualquier
                                compartición responderá a una finalidad autorizada por el
                                titular o a una obligación legal.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 12. Almacenamiento y seguridad -->
                    <section class="seccion" id="s12" aria-labelledby="encabezado-s12"
                        style="--acento: #45b879; --tinte: #e7f6ee">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-candado"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 12</p>
                                <h2 id="encabezado-s12">
                                    12. Almacenamiento y seguridad de la información
                                </h2>
                            </div>
                        </div>

                        <p>
                            La protección de la información es una prioridad de CUIDA.
                            Conforme al principio de seguridad de la Ley 1581 de 2012, la
                            información debe mantenerse protegida frente a accesos no
                            autorizados, pérdidas o falsificaciones. Las medidas que se
                            describen a continuación corresponden al marco de seguridad que
                            CUIDA se compromete a mantener y a evaluar de forma continua:
                        </p>

                        <ul class="rejilla-verticales">
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuario"></use>
                                </svg>
                                Control de acceso a la información.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-credencial"></use>
                                </svg>
                                Autenticación de las cuentas de usuario.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-candado"></use>
                                </svg>
                                Protección de credenciales de acceso.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo"></use>
                                </svg>
                                Cifrado de la información cuando aplique.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ajustes"></use>
                                </svg>
                                Restricción de permisos al mínimo necesario.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-documento"></use>
                                </svg>
                                Protección de los documentos y fórmulas cargadas.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo-check"></use>
                                </svg>
                                Medidas para prevenir accesos no autorizados.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-refrescar"></use>
                                </svg>
                                Copias de seguridad y recuperación de información.
                            </li>
                        </ul>

                        <div class="aviso aviso--alerta">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Estado de implementación pendiente de confirmación
                            </p>
                            <p>
                                La confirmación detallada del alcance de cada medida —
                                incluido el cifrado aplicado a cada componente y el estado de
                                las copias de seguridad — será incluida en próximas versiones
                                de esta política. Este documento no afirma que una medida esté
                                operativa hasta que haya sido verificada por el equipo de
                                CUIDA.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 13. Conservación de la información -->
                    <section class="seccion" id="s13" aria-labelledby="encabezado-s13"
                        style="--acento: #2878b9; --tinte: #e8f1f9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-reloj"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 13</p>
                                <h2 id="encabezado-s13">
                                    13. Conservación de la información
                                </h2>
                            </div>
                        </div>

                        <p>
                            La información se conservará durante el tiempo necesario para
                            cumplir con las finalidades descritas en esta política, atender
                            consultas y reclamos, y cumplir con las obligaciones legales
                            aplicables. Cuando la información deje de ser necesaria para
                            estos propósitos, se eliminará o se anonimizará, salvo que deba
                            conservarse por mandato legal.
                        </p>

                        <h3>
                            Criterios para la eliminación, anonimización o conservación
                        </h3>
                        <ul class="lista-simple">
                            <li>Que la finalidad del tratamiento se haya cumplido.</li>
                            <li>
                                Que existan obligaciones legales o contractuales que exijan
                                conservar determinada información.
                            </li>
                            <li>
                                Que haya consultas, reclamos o procesos en trámite que
                                requieran la información.
                            </li>
                            <li>
                                Que el titular haya revocado la autorización o solicitado la
                                supresión, en los casos permitidos por la ley.
                            </li>
                        </ul>

                        <h3>Plazos de retención</h3>
                        <p>
                            <span class="pendiente pendiente--bloque">Plazos de conservación por categoría de
                                información:
                                pendientes de definir</span>
                        </p>
                        <p>
                            <span class="pendiente pendiente--bloque">Política de eliminación y anonimización:
                                pendiente de
                                definir</span>
                        </p>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Información pendiente de definición
                            </p>
                            <p>
                                Los plazos específicos de retención no han sido definidos
                                todavía. Esta sección se actualizará cuando el equipo de CUIDA
                                los establezca, en coherencia con las obligaciones legales
                                aplicables y el principio de temporariedad.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 14. Derechos de los titulares -->
                    <section class="seccion" id="s14" aria-labelledby="encabezado-s14"
                        style="--acento: #35b8a5; --tinte: #e4f5f2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuario"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 14</p>
                                <h2 id="encabezado-s14">14. Derechos de los titulares</h2>
                            </div>
                        </div>

                        <p>
                            Conforme al artículo 8 de la Ley 1581 de 2012, como titular de
                            los datos tienes los siguientes derechos:
                        </p>

                        <ul class="rejilla-verticales">
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Conocer tus datos personales que reposen en las bases de datos
                                de CUIDA.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Actualizar y rectificar tu información cuando sea inexacta o
                                incompleta.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Solicitar prueba de la autorización otorgada para el
                                tratamiento.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Ser informado del uso que se ha dado a tus datos personales.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Presentar consultas y reclamos sobre el tratamiento de tus
                                datos.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Solicitar la supresión de tus datos cuando proceda.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Revocar la autorización en los casos permitidos por la ley.
                            </li>
                            <li class="vertical">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg>
                                Acceder en forma gratuita a tus datos personales que hayan
                                sido objeto de tratamiento.
                            </li>
                        </ul>

                        <p>
                            El ejercicio de estos derechos es gratuito y puede realizarse a
                            través de los canales indicados en la sección 15. La
                            <strong>Superintendencia de Industria y Comercio (SIC)</strong>
                            es la autoridad ante la cual puedes presentar quejas sobre el
                            tratamiento de tus datos, una vez agotado el trámite de consulta
                            o reclamo ante el responsable (artículo 16 de la Ley 1581 de
                            2012).
                        </p>
                    </section>

                    <hr class="separador" />

                    <!-- 15. Procedimiento para consultas y reclamos -->
                    <section class="seccion" id="s15" aria-labelledby="encabezado-s15"
                        style="--acento: #45b879; --tinte: #e7f6ee">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ayuda"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 15</p>
                                <h2 id="encabezado-s15">
                                    15. Procedimiento para consultas y reclamos
                                </h2>
                            </div>
                        </div>

                        <p>
                            Puedes presentar consultas, solicitudes y reclamos relacionados
                            con tus datos personales a través de los siguientes canales:
                        </p>

                        <div class="ficha" role="list" aria-label="Canales para consultas y reclamos">
                            <div class="ficha__fila" role="listitem">
                                <span class="ficha__etiqueta">Correo electrónico de privacidad</span>
                                <span class="ficha__valor"><span data-config-slot="correo-privacidad"><span
                                            class="pendiente">Pendiente de completar</span></span></span>
                            </div>
                            <div class="ficha__fila" role="listitem">
                                <span class="ficha__etiqueta">Canal de atención</span>
                                <span class="ficha__valor"><span class="pendiente">Pendiente de
                                        completar</span></span>
                            </div>
                        </div>

                        <p>
                            <span class="pendiente pendiente--bloque">Procedimiento interno de recepción (plataforma,
                                formato de
                                solicitud y confirmación de recibo): pendiente de
                                definir</span>
                        </p>

                        <div class="tarjeta">
                            <div class="tarjeta__cabecera">
                                <span class="tarjeta__icono">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-reloj"></use>
                                    </svg>
                                </span>
                                <h3>
                                    Plazos de respuesta conforme a la legislación aplicable
                                </h3>
                            </div>
                            <ul class="lista-check">
                                <li>
                                    <strong>Consultas:</strong> se responden en un término
                                    máximo de diez (10) días hábiles contados desde su recibo.
                                    Si no es posible atenderlas en ese término, se informará al
                                    interesado la fecha de respuesta, con una prórroga de hasta
                                    cinco (5) días hábiles adicionales.
                                </li>
                                <li>
                                    <strong>Reclamos:</strong> se atienden en un término máximo
                                    de quince (15) días hábiles contados desde el día siguiente
                                    a su recibo. Si no es posible atenderlos en ese término, se
                                    informará al interesado la fecha en que se dará respuesta,
                                    la cual no podrá superar los ocho (8) días hábiles
                                    adicionales.
                                </li>
                                <li>
                                    Estos términos corresponden a la reglamentación de la Ley
                                    1581 de 2012 (Decreto 1377 de 2013, compilado en el Decreto
                                    1074 de 2015).
                                </li>
                            </ul>
                        </div>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-balanza"></use>
                                </svg>
                                Requisito de procedibilidad
                            </p>
                            <p>
                                Para elevar una queja ante la Superintendencia de Industria y
                                Comercio, el titular debe haber agotado antes el trámite de
                                consulta o reclamo ante el responsable del tratamiento, como
                                lo establece el artículo 16 de la Ley 1581 de 2012.
                            </p>
                        </div>
                    </section>

                    <hr class="separador" />

                    <!-- 16. Transferencia y transmisión de datos -->
                    <section class="seccion" id="s16" aria-labelledby="encabezado-s16"
                        style="--acento: #2878b9; --tinte: #e8f1f9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-globo"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 16</p>
                                <h2 id="encabezado-s16">
                                    16. Transferencia y transmisión de datos
                                </h2>
                            </div>
                        </div>

                        <p>
                            Cuando CUIDA utilice proveedores tecnológicos, la información
                            podría ser procesada o almacenada por sistemas ubicados dentro o
                            fuera de Colombia. En ese caso, la transferencia o transmisión
                            se realizará cumpliendo las condiciones y garantías previstas en
                            la Ley 1581 de 2012 y su reglamentación, incluido el Decreto
                            1074 de 2015.
                        </p>

                        <ul class="lista-check">
                            <li>
                                <strong>Autorización:</strong> cuando la ley la exija, se
                                solicitará la autorización del titular para la transmisión
                                internacional de sus datos.
                            </li>
                            <li>
                                <strong>Nivel de protección adecuado:</strong> se verificará
                                que el proveedor o el país de destino ofrezca un nivel
                                adecuado de protección de datos, conforme a los criterios de
                                la autoridad nacional.
                            </li>
                            <li>
                                <strong>Compromisos contractuales:</strong> los proveedores
                                asumirán obligaciones de confidencialidad, seguridad y
                                tratamiento limitado a las finalidades autorizadas.
                            </li>
                            <li>
                                <strong>Derechos intactos:</strong> los derechos del titular
                                permanecen vigentes frente al responsable y al encargado del
                                tratamiento, sin importar dónde se almacene la información.
                            </li>
                        </ul>

                        <p>
                            Los proveedores definitivos y sus ubicaciones están pendientes
                            de definir; esta sección se actualizará cuando sean contratados.
                        </p>
                        <p>
                            <span class="pendiente pendiente--bloque">Destinos y ubicaciones de almacenamiento y
                                procesamiento:
                                pendientes de definir</span>
                        </p>
                    </section>

                    <hr class="separador" />

                    <!-- 17. Cambios en la política de privacidad -->
                    <section class="seccion" id="s17" aria-labelledby="encabezado-s17"
                        style="--acento: #35b8a5; --tinte: #e4f5f2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-refrescar"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 17</p>
                                <h2 id="encabezado-s17">
                                    17. Cambios en la política de privacidad
                                </h2>
                            </div>
                        </div>

                        <p>
                            CUIDA puede actualizar esta Política de Privacidad para reflejar
                            cambios en la aplicación, en la legislación o en las buenas
                            prácticas de protección de datos. Cuando existan modificaciones
                            relevantes, los usuarios serán informados a través de los medios
                            disponibles, como avisos dentro de la aplicación o en los
                            canales oficiales de CUIDA.
                        </p>
                        <p>
                            La versión vigente estará siempre disponible en esta página, con
                            su fecha de última actualización indicada al inicio del
                            documento. Te recomendamos revisar esta política periódicamente
                            para conocer los cambios.
                        </p>

                        <div class="tarjeta">
                            <div class="tarjeta__cabecera">
                                <span class="tarjeta__icono">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-reloj"></use>
                                    </svg>
                                </span>
                                <h3>Versión actual</h3>
                            </div>
                            <p style="margin-bottom: 0">
                                Última actualización:
                                <strong data-config="fecha-actualizacion">2 de diciembre de 2026</strong>
                                · Versión <strong data-config="version">1.0</strong>
                            </p>
                        </div>
                    </section>

                    <!-- 18. Contacto -->
                    <section class="seccion" id="s18" aria-labelledby="encabezado-s18"
                        style="--acento: #45b879; --tinte: #e7f6ee">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-correo"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 18</p>
                                <h2 id="encabezado-s18">18. Contacto</h2>
                            </div>
                        </div>

                        <div class="cierre">
                            <div class="cierre__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-correo"></use>
                                </svg>
                            </div>
                            <h3 class="cierre__titulo">
                                ¿Tienes preguntas sobre tu privacidad?
                            </h3>
                            <p>
                                En CUIDA queremos que tengas tranquilidad sobre el uso de tu
                                información. Si tienes preguntas, solicitudes o deseas ejercer
                                tus derechos sobre tus datos personales, puedes comunicarte
                                con nosotros a través de nuestros canales de atención.
                            </p>
                            <div class="cierre__acciones">
                                <a class="boton boton--blanco" id="boton-contactar" href="#inicio">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-mensaje"></use>
                                    </svg>
                                    Contactar soporte
                                </a>
                                <p class="cierre__correo">
                                    Correo de contacto:
                                    <span data-config-slot="correo-soporte"><span class="pendiente">Pendiente de
                                            completar</span></span>
                                </p>
                            </div>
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
                    <img src="{{ asset('build/img/logo_cuida.png') }}" alt="Logotipo de CUIDA" width="52"
                        height="52" />
                    <div>
                        <p class="pie__nombre" style="margin: 0">CUIDA</p>
                        <p class="pie__lema" style="margin: 0">
                            Tu bienestar, siempre acompañado
                        </p>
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
                <p style="margin: 0">
                    © <span data-config="anio">2026</span> CUIDA. Todos los derechos
                    reservados.
                </p>
                <p class="pie__nota" style="margin: 0">
                    Documento sujeto a revisión jurídica antes de su publicación.
                </p>
            </div>
        </div>
    </footer>

    <script>
        /* =============================================================
       CUIDA — Política de Privacidad
       Lógica de interacción de la página
       ============================================================= */

        /* ---------- Configuración editable ----------
       Completa estos valores con los datos reales de CUIDA antes de
       publicar. Los campos vacíos muestran en la página un marcador
       "Pendiente de completar".                                        */
        const CONFIG_CUIDA = {
            // Correo del canal de soporte / contacto (sección 18)
            correoSoporte: "",

            // Correo del canal de privacidad (secciones 2 y 15)
            correoPrivacidad: "",

            // Enlace del botón "Volver al inicio" (por ejemplo "https://cuida.app").
            // Si se deja vacío, el botón desplaza al inicio de esta misma página.
            enlaceInicio: "",

            // Enlace a los Términos y Condiciones del pie de página
            enlaceTerminos: "",

            // Fecha mostrada como última actualización de la política
            fechaActualizacion: "2 de diciembre de 2026",

            // Versión del documento
            version: "1.0",
        };

        /* ---------- Utilidades ---------- */
        const PREFIERE_REDUCIR_MOVIMIENTO = window.matchMedia(
            "(prefers-reduced-motion: reduce)",
        ).matches;

        const ASUNTO_CORREO = "Consulta de privacidad - CUIDA";

        function crearEnlaceCorreo(correo) {
            const enlace = document.createElement("a");
            enlace.href =
                "mailto:" + correo + "?subject=" + encodeURIComponent(ASUNTO_CORREO);
            enlace.textContent = correo;
            enlace.rel = "noopener";
            return enlace;
        }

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

        /* ---------- Aplicación de la configuración editable ---------- */
        function aplicarConfiguracion() {
            // Correos de privacidad y de soporte en todas las ranuras de la página
            const ranuras = {
                "correo-privacidad": CONFIG_CUIDA.correoPrivacidad,
                "correo-soporte": CONFIG_CUIDA.correoSoporte,
            };

            Object.entries(ranuras).forEach(([clave, valor]) => {
                document
                    .querySelectorAll('[data-config-slot="' + clave + '"]')
                    .forEach((ranura) => {
                        ranura.innerHTML = "";
                        if (valor) {
                            ranura.appendChild(crearEnlaceCorreo(valor));
                        } else {
                            const marcador = document.createElement("span");
                            marcador.className = "pendiente";
                            marcador.textContent = "Pendiente de completar";
                            ranura.appendChild(marcador);
                        }
                    });
            });

            // Botón "Contactar soporte"
            const botonContactar = document.getElementById("boton-contactar");
            if (botonContactar) {
                if (CONFIG_CUIDA.correoSoporte) {
                    botonContactar.href =
                        "mailto:" +
                        CONFIG_CUIDA.correoSoporte +
                        "?subject=" +
                        encodeURIComponent(ASUNTO_CORREO);
                } else {
                    // Mientras el correo no se configure, el botón lleva a los canales de la sección 15
                    botonContactar.href = "#s15";
                    botonContactar.title =
                        "Correo pendiente de configurar en script.js";
                }
            }

            // Enlace "Volver al inicio"
            const botonInicio = document.getElementById("boton-inicio");
            if (botonInicio && CONFIG_CUIDA.enlaceInicio) {
                botonInicio.href = CONFIG_CUIDA.enlaceInicio;
            }

            // Enlace a Términos y Condiciones
            const enlaceTerminos = document.getElementById("enlace-terminos");
            if (enlaceTerminos && CONFIG_CUIDA.enlaceTerminos) {
                enlaceTerminos.href = CONFIG_CUIDA.enlaceTerminos;
                enlaceTerminos.removeAttribute("title");
            }

            // Fecha y versión en todas las apariciones
            document
                .querySelectorAll('[data-config="fecha-actualizacion"]')
                .forEach((nodo) => {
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

        /* ---------- Barra de progreso de lectura ---------- */
        function iniciarBarraProgreso() {
            const barra = document.getElementById("barra-progreso");
            if (!barra) return;

            let marcado = false;

            function actualizar() {
                marcado = false;

                const alturaDocumento = document.documentElement.scrollHeight;
                const alturaDesplazable = alturaDocumento - window.innerHeight;

                const posicionActual = window.scrollY;

                const progreso =
                    alturaDesplazable > 0 ? posicionActual / alturaDesplazable : 0;

                barra.style.transform = `scaleX(${Math.min(Math.max(progreso, 0), 1)})`;
            }

            function solicitarActualizacion() {
                if (!marcado) {
                    marcado = true;
                    requestAnimationFrame(actualizar);
                }
            }

            window.addEventListener("scroll", solicitarActualizacion, {
                passive: true,
            });

            window.addEventListener("resize", solicitarActualizacion, {
                passive: true,
            });

            actualizar();
        }

        /* ---------- Índice de contenidos ---------- */
        function iniciarIndice() {
            const menuMovil = document.getElementById("indice-movil");
            const enlaces = document.querySelectorAll(
                "#lista-indice a, #lista-indice-movil a",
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
                document.querySelectorAll("#lista-indice a, #lista-indice-movil a"),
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
                            const activa = secciones.find((seccion) =>
                                visibles.has(seccion.id),
                            );
                            if (activa) marcarActiva(activa.id);
                        }
                    }, {
                        rootMargin: "-35% 0px -55% 0px",
                        threshold: [0, 0.25, 0.5]
                    },
                );

                secciones.forEach((seccion) => observador.observe(seccion));
            } else {
                // Alternativa para navegadores sin IntersectionObserver
                window.addEventListener(
                    "scroll",
                    () => {
                        const limite = window.scrollY + 140;
                        let activa = secciones[0];
                        secciones.forEach((seccion) => {
                            if (seccion.offsetTop <= limite) activa = seccion;
                        });
                        marcarActiva(activa.id);
                    }, {
                        passive: true
                    },
                );
            }
        }

        /* ---------- Altura real del encabezado (para anclas y barra lateral) ---------- */
        function iniciarAlturaHeader() {
            const cabecera = document.querySelector(".cabecera");
            if (!cabecera) return;

            function actualizar() {
                const alto = cabecera.offsetHeight + "px";
                if (document.documentElement.style.getPropertyValue("--alto-header") !== alto) {
                    document.documentElement.style.setProperty("--alto-header", alto);
                }
            }

            if ("ResizeObserver" in window) {
                new ResizeObserver(actualizar).observe(cabecera);
            }
            window.addEventListener("resize", actualizar, {
                passive: true
            });
            actualizar();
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
        iniciarImpresion();
    </script>
</body>

</html>
