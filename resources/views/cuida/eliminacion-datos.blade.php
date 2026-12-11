<!DOCTYPE html>
<html lang="es-CO">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Política de Eliminación de Cuenta y Datos Personales | CUIDA</title>
    <meta name="description"
        content="Aprende cómo solicitar la eliminación de tu cuenta de CUIDA, qué información se eliminará, qué sucede con tus datos, medicamentos, documentos y con tus familiares y cuidadores vinculados. Procedimiento gratuito, claro y conforme a la legislación colombiana.">
    <meta name="author" content="CUIDA">
    <meta name="robots" content="index, follow">

    <!-- Metadatos para redes sociales -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CUIDA">
    <meta property="og:title" content="Política de Eliminación de Cuenta y Datos Personales | CUIDA">
    <meta property="og:image" content="{{ asset('build/img/logo_cuida.png') }}">
    <meta property="og:description"
        content="En CUIDA respetamos tu decisión. Aquí encontrarás los pasos para solicitar la eliminación de tu cuenta y conocer qué sucede con tu información personal.">
    <meta property="og:locale" content="es_CO">
    <meta name="twitter:card" content="summary">

    <meta name="theme-color" content="#173B57">
    <!-- Al publicar, define aquí la URL definitiva de la página:
  <link rel="canonical" href="https://www.TUDOMINIO.com/eliminacion-de-cuenta"> -->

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
        <symbol id="i-usuario-x" viewBox="0 0 24 24">
            <path d="M15 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="8" cy="7" r="4" />
            <path d="M17 3l4 4" />
            <path d="M21 3l-4 4" />
        </symbol>
        <symbol id="i-usuarios" viewBox="0 0 24 24">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </symbol>
        <symbol id="i-lupa" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.35-4.35" />
        </symbol>
        <symbol id="i-movil" viewBox="0 0 24 24">
            <rect x="7" y="2" width="10" height="20" rx="2" />
            <path d="M12 18h.01" />
        </symbol>
        <symbol id="i-papelera" viewBox="0 0 24 24">
            <path d="M3 6h18" />
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            <path d="M10 11v6" />
            <path d="M14 11v6" />
        </symbol>
        <symbol id="i-copiar" viewBox="0 0 24 24">
            <rect x="9" y="9" width="13" height="13" rx="2" />
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
        </symbol>
        <symbol id="i-imagen" viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="2" />
            <circle cx="8.5" cy="8.5" r="1.5" />
            <path d="m21 15-5-5L5 21" />
        </symbol>
        <symbol id="i-correo" viewBox="0 0 24 24">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
        </symbol>
        <symbol id="i-credencial" viewBox="0 0 24 24">
            <rect x="2" y="5" width="20" height="14" rx="2" />
            <circle cx="8" cy="11" r="2" />
            <path d="M4.6 16.6c.8-1.6 2-2.3 3.4-2.3s2.6.7 3.4 2.3" />
            <path d="M14 9.5h5" />
            <path d="M14 12.5h5" />
            <path d="M14 15.5h3" />
        </symbol>
        <symbol id="i-pastilla" viewBox="0 0 24 24">
            <path d="M10.5 20.5a5 5 0 0 1-7.07-7.07l9.9-9.9a5 5 0 0 1 7.07 7.07l-9.9 9.9Z" />
            <path d="m8.5 8.5 7 7" />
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
        <symbol id="i-alerta" viewBox="0 0 24 24">
            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
            <path d="M12 9v4" />
            <path d="M12 17h.01" />
        </symbol>
        <symbol id="i-info" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 16v-4" />
            <path d="M12 8h.01" />
        </symbol>
        <symbol id="i-check" viewBox="0 0 24 24">
            <path d="M20 6 9 17l-5-5" />
        </symbol>
        <symbol id="i-check-circulo" viewBox="0 0 24 24">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
            <path d="M22 4 12 14.01l-3-3" />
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
        <symbol id="i-mensaje" viewBox="0 0 24 24">
            <path
                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
        </symbol>
        <symbol id="i-ayuda" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <circle cx="12" cy="12" r="4" />
            <path d="m4.93 4.93 4.24 4.24" />
            <path d="m14.83 14.83 4.24 4.24" />
            <path d="m14.83 9.17 4.24-4.24" />
            <path d="m4.93 19.07 4.24-4.24" />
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
                    <use href="#i-usuario-x"></use>
                </svg>
            </div>
            <p class="hero__etiqueta">
                <svg class="icono" aria-hidden="true" focusable="false">
                    <use href="#i-info"></use>
                </svg>
                Tú tienes el control de tu información
            </p>
            <h1 id="titulo-principal">Eliminación de cuenta</h1>
            <p class="hero__subtitulo">En CUIDA respetamos tu decisión. Si deseas dejar de utilizar nuestra aplicación,
                aquí encontrarás los pasos para solicitar la eliminación de tu cuenta y conocer qué sucede con tu
                información personal.</p>
            <div class="hero__meta">
                <span class="hero__chip">
                    <svg class="icono" aria-hidden="true" focusable="false">
                        <use href="#i-check"></use>
                    </svg>
                    Procedimiento gratuito
                </span>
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
                    editables que deben diligenciarse antes de la publicación: el correo de soporte y los plazos de
                    procesamiento y conservación. Ningún correo, plazo o funcionalidad fue inventado.</p>
                <p>Las etiquetas de estado diferencian funcionalidades <span
                        class="estado estado--implementada">Implementada</span> de <span
                        class="estado estado--proyectada">Proyectada</span>; ajústalas al alcance real de cada versión
                    de la aplicación.</p>
            </aside>

            <div class="zona-contenido">

                <!-- Índice de contenidos (barra lateral fija en escritorio) -->
                <aside class="columna-indice">
                    <nav class="indice" aria-label="Índice de contenidos de la página de eliminación de cuenta">
                        <p class="indice__titulo">Contenido</p>
                        <ol class="indice__lista" id="lista-indice">
                            <li><a href="#s1"><span class="indice__numero">1</span> ¿Qué significa eliminar tu
                                    cuenta?</a></li>
                            <li><a href="#s2"><span class="indice__numero">2</span> Cómo solicitar la
                                    eliminación</a></li>
                            <li><a href="#s3"><span class="indice__numero">3</span> Solicitud por correo
                                    electrónico</a></li>
                            <li><a href="#s4"><span class="indice__numero">4</span> ¿Qué información se
                                    eliminará?</a></li>
                            <li><a href="#s5"><span class="indice__numero">5</span> ¿Qué información podría
                                    conservarse?</a></li>
                            <li><a href="#s6"><span class="indice__numero">6</span> Familiares y cuidadores
                                    vinculados</a></li>
                            <li><a href="#s7"><span class="indice__numero">7</span> ¿Puedo recuperar mi
                                    cuenta?</a></li>
                            <li><a href="#s8"><span class="indice__numero">8</span> ¿Cuánto tiempo tarda el
                                    proceso?</a></li>
                            <li><a href="#s9"><span class="indice__numero">9</span> Preguntas frecuentes</a></li>
                            <li><a href="#s10"><span class="indice__numero">10</span> Derechos del usuario</a></li>
                            <li><a href="#s11"><span class="indice__numero">11</span> Estamos para ayudarte</a>
                            </li>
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
                                <li><a href="#s1"><span class="indice__numero">1</span> ¿Qué significa eliminar tu
                                        cuenta?</a></li>
                                <li><a href="#s2"><span class="indice__numero">2</span> Cómo solicitar la
                                        eliminación</a></li>
                                <li><a href="#s3"><span class="indice__numero">3</span> Solicitud por correo
                                        electrónico</a></li>
                                <li><a href="#s4"><span class="indice__numero">4</span> ¿Qué información se
                                        eliminará?</a></li>
                                <li><a href="#s5"><span class="indice__numero">5</span> ¿Qué información podría
                                        conservarse?</a></li>
                                <li><a href="#s6"><span class="indice__numero">6</span> Familiares y cuidadores
                                        vinculados</a></li>
                                <li><a href="#s7"><span class="indice__numero">7</span> ¿Puedo recuperar mi
                                        cuenta?</a></li>
                                <li><a href="#s8"><span class="indice__numero">8</span> ¿Cuánto tiempo tarda el
                                        proceso?</a></li>
                                <li><a href="#s9"><span class="indice__numero">9</span> Preguntas frecuentes</a>
                                </li>
                                <li><a href="#s10"><span class="indice__numero">10</span> Derechos del usuario</a>
                                </li>
                                <li><a href="#s11"><span class="indice__numero">11</span> Estamos para ayudarte</a>
                                </li>
                            </ol>
                        </details>
                    </nav>
                </aside>

                <!-- Texto de la política -->
                <div class="columna-texto">

                    <!-- 1. ¿Qué significa eliminar tu cuenta? -->
                    <section class="seccion" id="s1" aria-labelledby="encabezado-s1"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuario-x"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 1</p>
                                <h2 id="encabezado-s1">1. ¿Qué significa eliminar tu cuenta?</h2>
                            </div>
                        </div>

                        <p>Eliminar tu cuenta significa solicitar el <strong>cierre definitivo de tu acceso a
                                CUIDA</strong> y la eliminación de la información personal asociada a ella, de acuerdo
                            con las condiciones legales aplicables. Es una decisión que respetamos y que puedes
                            solicitar en cualquier momento de forma gratuita.</p>
                        <p>Antes de solicitarla, es importante que conozcas qué implica esta acción. Al eliminar tu
                            cuenta:</p>

                        <ul class="lista-simple lista-dos-columnas">
                            <li>Pierdes el acceso a tu cuenta.</li>
                            <li>Se eliminan los datos de tu perfil.</li>
                            <li>Se eliminan los medicamentos registrados.</li>
                            <li>Se eliminan los horarios y recordatorios.</li>
                            <li>Se elimina el historial de confirmaciones de medicamentos.</li>
                            <li>Se eliminan tus configuraciones personales.</li>
                            <li>Finalizan las vinculaciones con familiares y cuidadores.</li>
                            <li>Se revocan los permisos asociados a la cuenta, cuando corresponda.</li>
                        </ul>

                        <div class="destacado destacado--sensible">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo-alerta"></use>
                                </svg>
                                Desinstalar la aplicación no es lo mismo que eliminar la cuenta
                            </p>
                            <p>Si borras CUIDA de tu teléfono, la aplicación dejará de aparecer en tu dispositivo, pero
                                <strong>tu cuenta y tus datos almacenados en los servidores de CUIDA seguirán
                                    existiendo</strong>. Desinstalar la aplicación no elimina automáticamente tu cuenta
                                ni la información personal guardada.</p>
                            <p style="margin-bottom:0">Para eliminar definitivamente tu cuenta y tu información,
                                utiliza el procedimiento descrito en la siguiente sección.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 2. ¿Cómo solicitar la eliminación de tu cuenta? -->
                    <section class="seccion" id="s2" aria-labelledby="encabezado-s2"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-lupa"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 2</p>
                                <h2 id="encabezado-s2">2. ¿Cómo solicitar la eliminación de tu cuenta?</h2>
                            </div>
                        </div>

                        <div class="fila-etiquetas">
                            <span class="estado estado--proyectada">Opción «Eliminar mi cuenta» en la app ·
                                Proyectada</span>
                            <span class="etiqueta">Alternativa por correo electrónico</span>
                        </div>

                        <p>El procedimiento está pensado para que cualquier persona pueda realizarlo con tranquilidad,
                            sin conocimientos técnicos avanzados. Estos son los pasos:</p>

                        <ol class="pasos">
                            <li class="paso" style="--acento:#2878B9">
                                <div class="paso__cabecera">
                                    <span class="paso__numero" aria-hidden="true">1</span>
                                    <h3>Accede a la aplicación CUIDA</h3>
                                    <span class="paso__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-movil"></use>
                                        </svg>
                                    </span>
                                </div>
                                <p>Abre CUIDA desde tu dispositivo móvil e inicia sesión con la cuenta que deseas
                                    eliminar.</p>
                            </li>

                            <li class="paso" style="--acento:#35B8A5">
                                <div class="paso__cabecera">
                                    <span class="paso__numero" aria-hidden="true">2</span>
                                    <h3>Ingresa a tu perfil</h3>
                                    <span class="paso__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-usuario"></use>
                                        </svg>
                                    </span>
                                </div>
                                <p>Dirígete a la sección de perfil o configuración de tu cuenta.</p>
                                <svg class="ilustracion" viewBox="0 0 200 120" role="img"
                                    aria-label="Ilustración: acceso al perfil dentro de la aplicación CUIDA">
                                    <path d="M30 60h30" fill="none" stroke="#45B879" stroke-width="3"
                                        stroke-linecap="round" />
                                    <path d="m52 54 8 6-8 6" fill="none" stroke="#45B879" stroke-width="3"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <rect x="70" y="8" width="60" height="104" rx="10" fill="none"
                                        stroke="#2878B9" stroke-width="3" />
                                    <path d="M92 16h16" fill="none" stroke="#2878B9" stroke-width="3"
                                        stroke-linecap="round" />
                                    <circle cx="100" cy="46" r="12" fill="#E8F1F9" stroke="#2878B9"
                                        stroke-width="3" />
                                    <path d="M84 78c0-10 7-15 16-15s16 5 16 15" fill="#E8F1F9" stroke="#2878B9"
                                        stroke-width="3" stroke-linecap="round" />
                                    <path d="M84 92h32" fill="none" stroke="#35B8A5" stroke-width="3"
                                        stroke-linecap="round" />
                                    <path d="M92 100h16" fill="none" stroke="#7FE3D2" stroke-width="3"
                                        stroke-linecap="round" />
                                </svg>
                            </li>

                            <li class="paso" style="--acento:#2878B9">
                                <div class="paso__cabecera">
                                    <span class="paso__numero" aria-hidden="true">3</span>
                                    <h3>Busca la opción de eliminación</h3>
                                    <span class="paso__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-lupa"></use>
                                        </svg>
                                    </span>
                                </div>
                                <p>Selecciona la opción <strong>«Eliminar mi cuenta»</strong>.</p>
                                <div class="fila-etiquetas">
                                    <span class="estado estado--proyectada">Proyectada</span>
                                </div>
                                <p>Esta opción aún no está disponible dentro de la aplicación: se encuentra proyectada
                                    para próximas versiones. Mientras tanto, utiliza el <strong>procedimiento
                                        alternativo por correo electrónico</strong> descrito en la sección 3.</p>
                            </li>

                            <li class="paso" style="--acento:#35B8A5">
                                <div class="paso__cabecera">
                                    <span class="paso__numero" aria-hidden="true">4</span>
                                    <h3>Confirma tu solicitud</h3>
                                    <span class="paso__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-escudo-check"></use>
                                        </svg>
                                    </span>
                                </div>
                                <p>Confirma que realmente deseas eliminar tu cuenta. Para proteger tu información, CUIDA
                                    podrá solicitar una verificación de identidad que impida que terceros eliminen
                                    cuentas sin autorización.</p>
                                <p><strong>Nunca te pediremos tu contraseña ni códigos de acceso:</strong> no los
                                    compartas por correo ni por ningún canal no seguro.</p>
                            </li>

                            <li class="paso" style="--acento:#45B879">
                                <div class="paso__cabecera">
                                    <span class="paso__numero" aria-hidden="true">5</span>
                                    <h3>Revisión de la solicitud</h3>
                                    <span class="paso__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-documento"></use>
                                        </svg>
                                    </span>
                                </div>
                                <p>CUIDA recibirá tu solicitud y realizará las verificaciones necesarias para confirmar
                                    que quien la presenta es el titular de la cuenta o una persona legalmente
                                    autorizada.</p>
                            </li>

                            <li class="paso" style="--acento:#2878B9">
                                <div class="paso__cabecera">
                                    <span class="paso__numero" aria-hidden="true">6</span>
                                    <h3>Eliminación de la cuenta</h3>
                                    <span class="paso__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-papelera"></use>
                                        </svg>
                                    </span>
                                </div>
                                <p>Una vez validada la solicitud, CUIDA procederá con la eliminación de la cuenta y de
                                    los datos personales correspondientes, conforme a las condiciones legales aplicables
                                    (ver secciones 4 y 5).</p>
                            </li>

                            <li class="paso" style="--acento:#35B8A5">
                                <div class="paso__cabecera">
                                    <span class="paso__numero" aria-hidden="true">7</span>
                                    <h3>Confirmación</h3>
                                    <span class="paso__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-correo"></use>
                                        </svg>
                                    </span>
                                </div>
                                <p>Recibirás una notificación o comunicación confirmando el resultado de tu solicitud.
                                    Si necesitas ayuda durante el proceso, nuestro equipo puede orientarte (sección 11).
                                </p>
                            </li>
                        </ol>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Sin costos ni trámites complicados
                            </p>
                            <p>Solicitar la eliminación de tu cuenta es un procedimiento <strong>gratuito</strong>. Solo
                                se solicitará la información necesaria para confirmar tu identidad como titular y así
                                proteger tu cuenta frente a solicitudes de terceros no autorizados.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 3. Solicitud por correo electrónico -->
                    <section class="seccion" id="s3" aria-labelledby="encabezado-s3"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-correo"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 3</p>
                                <h2 id="encabezado-s3">3. Solicitar eliminación por correo electrónico</h2>
                            </div>
                        </div>

                        <div class="destacado destacado--sensible">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                ¿No puedes acceder a tu cuenta?
                            </p>
                            <p>Si no puedes ingresar a CUIDA o prefieres solicitar la eliminación de tu cuenta por otro
                                medio, puedes comunicarte con nuestro equipo de soporte.</p>
                        </div>

                        <div class="tarjeta" style="--acento:#45B879">
                            <div class="tarjeta__cabecera">
                                <span class="tarjeta__icono">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-correo"></use>
                                    </svg>
                                </span>
                                <h3>Escríbenos para solicitar la eliminación</h3>
                            </div>
                            <p>Envía tu solicitud al siguiente correo electrónico con el asunto <strong>«Solicitud de
                                    eliminación de cuenta CUIDA»</strong>. El botón abre tu aplicación de correo con el
                                asunto ya escrito:</p>

                            <p>Correo de contacto: <span data-config-slot="correo-soporte"><span
                                        class="pendiente">Pendiente de completar</span></span></p>

                            <div class="fila-etiquetas">
                                <a class="boton boton--primario" data-solicitar-eliminacion href="#s3">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-papelera"></use>
                                    </svg>
                                    Solicitar eliminación de cuenta
                                </a>
                            </div>

                            <h3 style="margin-top:1.2rem">¿Qué debe incluir tu mensaje?</h3>
                            <p class="texto-suave" style="margin-bottom:0.6rem">Para agilizar la revisión, incluye
                                estos datos en el cuerpo del mensaje (el botón «Copiar plantilla» te deja el formato
                                listo para completar):</p>

                            <div class="plantilla">
                                <ol>
                                    <li>Nombre del titular de la cuenta.</li>
                                    <li>Correo electrónico registrado en CUIDA.</li>
                                    <li>Número de teléfono asociado a la cuenta, si corresponde.</li>
                                    <li>Declaración expresa de que deseas solicitar la eliminación de tu cuenta.</li>
                                </ol>
                                <div class="plantilla__acciones">
                                    <button class="boton boton--claro" type="button" data-copiar-plantilla>
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-copiar"></use>
                                        </svg>
                                        Copiar plantilla
                                    </button>
                                    <span class="estado-copiado" data-estado-copiado role="status"
                                        aria-live="polite"></span>
                                </div>
                            </div>
                        </div>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo"></use>
                                </svg>
                                Sobre la verificación de identidad
                            </p>
                            <p>No envíes fotografías de tu documento de identidad ni contraseñas al escribir tu
                                solicitud. Si excepcionalmente se necesita verificar tu identidad, te indicaremos un
                                procedimiento proporcional y seguro por los canales oficiales de CUIDA.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 4. ¿Qué información se eliminará? -->
                    <section class="seccion" id="s4" aria-labelledby="encabezado-s4"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-papelera"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 4</p>
                                <h2 id="encabezado-s4">4. ¿Qué información se eliminará?</h2>
                            </div>
                        </div>

                        <p>La eliminación de la cuenta abarca la información personal asociada a ella. Estas son las
                            categorías principales:</p>

                        <div class="tarjetas">
                            <article class="tarjeta" style="--acento:#2878B9">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-credencial"></use>
                                        </svg>
                                    </span>
                                    <h3>Información de usuario</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>Nombre y apellidos.</li>
                                    <li>Correo electrónico.</li>
                                    <li>Número de teléfono.</li>
                                    <li>Información del perfil.</li>
                                </ul>
                            </article>

                            <article class="tarjeta" style="--acento:#35B8A5">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-pastilla"></use>
                                        </svg>
                                    </span>
                                    <h3>Información de medicamentos</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>Medicamentos registrados.</li>
                                    <li>Dosis e instrucciones.</li>
                                    <li>Horarios y frecuencias.</li>
                                    <li>Duración de tratamientos.</li>
                                    <li>Recordatorios configurados.</li>
                                </ul>
                            </article>

                            <article class="tarjeta" style="--acento:#45B879">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-reloj"></use>
                                        </svg>
                                    </span>
                                    <h3>Historial de actividad</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>Confirmaciones de medicamentos.</li>
                                    <li>Registros de seguimiento.</li>
                                    <li>Preferencias y configuraciones personales.</li>
                                </ul>
                            </article>

                            <article class="tarjeta" style="--acento:#2878B9">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-usuarios"></use>
                                        </svg>
                                    </span>
                                    <h3>Información de acompañamiento</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>Vinculaciones con familiares.</li>
                                    <li>Vinculaciones con cuidadores.</li>
                                    <li>Permisos de acceso compartidos.</li>
                                </ul>
                            </article>

                            <article class="tarjeta" style="--acento:#35B8A5">
                                <div class="tarjeta__cabecera">
                                    <span class="tarjeta__icono">
                                        <svg class="icono" aria-hidden="true" focusable="false">
                                            <use href="#i-imagen"></use>
                                        </svg>
                                    </span>
                                    <h3>Documentos</h3>
                                </div>
                                <ul class="lista-simple">
                                    <li>Fórmulas médicas.</li>
                                    <li>Fotografías y documentos cargados.</li>
                                    <li>Archivos asociados al perfil.</li>
                                </ul>
                            </article>
                        </div>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-info"></use>
                                </svg>
                                Cómo se realiza la eliminación
                            </p>
                            <p>La eliminación se realizará de acuerdo con las funcionalidades implementadas en la
                                plataforma, las políticas de conservación y las obligaciones legales aplicables. No
                                todos los datos se eliminan de manera inmediata o automática: el detalle definitivo del
                                comportamiento técnico de cada categoría se incluirá a medida que se confirme (ver
                                sección 5).</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 5. ¿Qué información podría conservarse? -->
                    <section class="seccion" id="s5" aria-labelledby="encabezado-s5"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-base-datos"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 5</p>
                                <h2 id="encabezado-s5">5. ¿Qué información podría conservarse?</h2>
                            </div>
                        </div>

                        <div class="destacado destacado--sensible">
                            <p class="destacado__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo"></use>
                                </svg>
                                Conservación temporal solo cuando exista una causa válida
                            </p>
                            <p>Aunque se solicite la eliminación de una cuenta, determinada información podría tener que
                                conservarse durante un periodo limitado cuando exista una obligación legal, una
                                obligación contractual o una necesidad legítima reconocida por la normativa aplicable.
                            </p>
                        </div>

                        <h3>Nuestras reglas para la información conservada</h3>
                        <ul class="lista-check">
                            <li>La información conservada se limita a lo <strong>estrictamente necesario</strong> para
                                la causa que la justifica.</li>
                            <li>No se utiliza para finalidades diferentes a aquellas que justifican su conservación.
                            </li>
                            <li>Cuando desaparezca la causa que justifica su conservación, se eliminará o se tratará
                                conforme a la normativa aplicable.</li>
                            <li>Los datos personales no se conservan indefinidamente sin una justificación válida.</li>
                        </ul>

                        <h3>Plazos de conservación</h3>
                        <p><span class="pendiente pendiente--bloque">Plazos específicos de conservación tras la
                                solicitud: pendientes de definir por CUIDA, previa revisión de los procesos técnicos y
                                jurídicos</span></p>
                    </section>

                    <hr class="separador">

                    <!-- 6. Familiares y cuidadores vinculados -->
                    <section class="seccion" id="s6" aria-labelledby="encabezado-s6"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuarios"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 6</p>
                                <h2 id="encabezado-s6">6. ¿Qué sucede con los familiares y cuidadores vinculados?</h2>
                            </div>
                        </div>

                        <p>Si tu cuenta estaba vinculada con familiares o cuidadores mediante códigos QR u otros
                            mecanismos de autorización, la eliminación de tu cuenta tiene estos efectos:</p>

                        <ul class="lista-check">
                            <li>La eliminación de la cuenta <strong>finaliza las vinculaciones</strong> asociadas a ella
                                cuando corresponda.</li>
                            <li>Los familiares y cuidadores podrían <strong>perder el acceso</strong> a la información
                                que el paciente les había autorizado consultar.</li>
                            <li>Los permisos de acompañamiento se <strong>revocan</strong> cuando desaparece la
                                autorización que los justificaba.</li>
                            <li>Los datos que hayan sido compartidos con otros usuarios se gestionan conforme a las
                                responsabilidades y condiciones de tratamiento aplicables.</li>
                        </ul>

                        <div class="aviso">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-usuarios"></use>
                                </svg>
                                Las cuentas de tus familiares y cuidadores son independientes
                            </p>
                            <p>Eliminar la cuenta de un paciente <strong>no elimina automáticamente</strong> las cuentas
                                independientes de sus familiares o cuidadores: cada cuenta y sus propios datos se tratan
                                por separado, conforme a esta política.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 7. ¿Puedo recuperar mi cuenta? -->
                    <section class="seccion" id="s7" aria-labelledby="encabezado-s7"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-refrescar"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 7</p>
                                <h2 id="encabezado-s7">7. ¿Puedo recuperar mi cuenta?</h2>
                            </div>
                        </div>

                        <p>La eliminación de una cuenta se trata como una <strong>acción definitiva</strong>. Por eso te
                            recomendamos asegurarte de tu decisión antes de solicitarla. Una vez completada la
                            eliminación:</p>

                        <ul class="lista-simple lista-dos-columnas">
                            <li>Podrías perder permanentemente el acceso a tus registros.</li>
                            <li>Los medicamentos y recordatorios eliminados podrían no ser recuperables.</li>
                            <li>Las vinculaciones anteriores podrían dejar de estar disponibles.</li>
                            <li>Para utilizar nuevamente CUIDA podría ser necesario crear una nueva cuenta.</li>
                        </ul>

                        <div class="aviso aviso--alerta">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Sin garantía de recuperación
                            </p>
                            <p>CUIDA no garantiza la recuperación de la información eliminada ni la restauración de
                                cuentas eliminadas.</p>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 8. ¿Cuánto tiempo tarda la eliminación? -->
                    <section class="seccion" id="s8" aria-labelledby="encabezado-s8"
                        style="--acento:#35B8A5;--tinte:#E4F5F2">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-reloj"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 8</p>
                                <h2 id="encabezado-s8">8. ¿Cuánto tiempo tarda la eliminación?</h2>
                            </div>
                        </div>

                        <p>El tiempo de procesamiento de las solicitudes es:</p>
                        <p><span data-config-slot="plazo-procesamiento"><span class="pendiente">Plazo pendiente de
                                    definir</span></span></p>

                        <p>Este tiempo puede depender de varios factores:</p>

                        <ul class="rejilla-verticales">
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-escudo-check"></use>
                                </svg> La validación de identidad del solicitante.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-documento"></use>
                                </svg> La revisión de la solicitud.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-base-datos"></use>
                                </svg> La existencia de información que deba conservarse por obligación legal.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-refrescar"></use>
                                </svg> Los procesos técnicos de eliminación y actualización de respaldos.</li>
                        </ul>

                        <p>Además, cuando la solicitud se presente como consulta o reclamo de protección de datos
                            personales, aplican los plazos de respuesta previstos en la Ley 1581 de 2012 y su
                            reglamentación, que puedes consultar en la <a
                                href="../cuida-politica-privacidad/index.html#s15">sección 15 de la Política de
                                Privacidad</a>.</p>
                    </section>

                    <hr class="separador">

                    <!-- 9. Preguntas frecuentes -->
                    <section class="seccion" id="s9" aria-labelledby="encabezado-s9"
                        style="--acento:#45B879;--tinte:#E7F6EE">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-mensaje"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 9</p>
                                <h2 id="encabezado-s9">9. Preguntas frecuentes</h2>
                            </div>
                        </div>

                        <p>Respuestas breves a las dudas más comunes sobre la eliminación de cuentas en CUIDA:</p>

                        <div class="preguntas">
                            <details class="pregunta">
                                <summary>
                                    ¿Desinstalar la aplicación elimina mi cuenta?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">No. Desinstalar CUIDA de tu teléfono solo quita la
                                    aplicación de tu dispositivo. Tu cuenta y tus datos almacenados en los servidores
                                    siguen existiendo. Para eliminarlos debes seguir el procedimiento de la sección 2.
                                </p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Puedo solicitar la eliminación sin ingresar a CUIDA?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Sí. Si no puedes ingresar a la aplicación, puedes
                                    solicitar la eliminación por correo electrónico siguiendo las instrucciones de la
                                    sección 3.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Tiene algún costo eliminar mi cuenta?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">No. Solicitar la eliminación de tu cuenta es un
                                    procedimiento completamente gratuito.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Qué sucede con mis medicamentos registrados?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Los medicamentos registrados, sus dosis, instrucciones,
                                    horarios y los recordatorios configurados forman parte de la información que se
                                    elimina con tu cuenta (sección 4), siempre conforme a las políticas de conservación
                                    y a las obligaciones legales aplicables.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Qué pasa con los familiares y cuidadores vinculados?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Las vinculaciones finalizan y las personas vinculadas
                                    podrían perder el acceso a tu información. Sus propias cuentas son independientes y
                                    no se eliminan por esta razón (sección 6).</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Puedo recuperar mi información después de eliminar mi cuenta?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">La eliminación es una acción definitiva: no se garantiza
                                    la recuperación de la información eliminada ni la restauración de la cuenta (sección
                                    7).</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Cuánto tiempo tarda el proceso?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">El plazo de procesamiento está pendiente de definir por
                                    CUIDA (sección 8). El tiempo puede variar según la validación de identidad, la
                                    revisión de la solicitud y los procesos técnicos de eliminación.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Se eliminarán también mis documentos y fotografías?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Las fórmulas médicas, fotografías y archivos cargados
                                    forman parte de la información asociada a tu cuenta (sección 4). Su eliminación se
                                    realiza conforme a las funcionalidades implementadas y a las obligaciones legales
                                    aplicables.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Puedo solicitar la eliminación de mis datos sin eliminar mi cuenta, cuando
                                    legalmente proceda?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Puedes presentar solicitudes específicas sobre tus datos
                                    personales a través de los canales de la Política de Privacidad. Cada solicitud será
                                    evaluada conforme a la legislación colombiana, que prevé condiciones y excepciones
                                    para el derecho de supresión.</p>
                            </details>

                            <details class="pregunta">
                                <summary>
                                    ¿Qué sucede con la información que debe conservarse por obligaciones legales?
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-chevron-abajo"></use>
                                    </svg>
                                </summary>
                                <p class="pregunta__respuesta">Esa información se conserva solo durante el tiempo y
                                    para las finalidades que justifican su conservación, y se elimina o anonimiza cuando
                                    desaparece la causa (sección 5).</p>
                            </details>
                        </div>
                    </section>

                    <hr class="separador">

                    <!-- 10. Derechos del usuario -->
                    <section class="seccion" id="s10" aria-labelledby="encabezado-s10"
                        style="--acento:#2878B9;--tinte:#E8F1F9">
                        <div class="seccion__cabecera">
                            <span class="seccion__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-balanza"></use>
                                </svg>
                            </span>
                            <div>
                                <p class="seccion__numero">Sección 10</p>
                                <h2 id="encabezado-s10">10. Derechos del usuario</h2>
                            </div>
                        </div>

                        <p>Además del procedimiento descrito en esta página, puedes ejercer los derechos reconocidos por
                            la legislación colombiana en materia de protección de datos personales:</p>

                        <ul class="rejilla-verticales">
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg> Conocer tus datos personales.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg> Solicitar actualización y rectificación.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg> Solicitar información sobre el tratamiento.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg> Solicitar la supresión de tus datos cuando proceda.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg> Revocar la autorización en los casos permitidos por la ley.</li>
                            <li class="vertical"><svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-check"></use>
                                </svg> Presentar consultas y reclamos.</li>
                        </ul>

                        <div class="tarjeta">
                            <div class="tarjeta__cabecera">
                                <span class="tarjeta__icono">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-balanza"></use>
                                    </svg>
                                </span>
                                <h3>Marco normativo de referencia</h3>
                            </div>
                            <p style="margin-bottom:0.6rem">Esta página toma como marco la legislación colombiana
                                aplicable, en particular la <strong>Ley Estatutaria 1581 de 2012</strong> y el
                                <strong>Decreto 1074 de 2015</strong>, que compila su reglamentación, así como la
                                normativa relacionada con los derechos de los titulares de datos personales. El derecho
                                de supresión y el de revocatoria de la autorización están <strong>sujetos a las
                                    condiciones y excepciones previstas en la legislación</strong>: no todos los datos
                                deben eliminarse sin excepción.</p>
                            <p style="margin-bottom:0">Para conocer el detalle completo del tratamiento de datos en
                                CUIDA, consulta la <a href="../cuida-politica-privacidad/index.html">Política de
                                    Privacidad</a>.</p>
                        </div>

                        <div class="aviso aviso--alerta">
                            <p class="aviso__titulo">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-alerta"></use>
                                </svg>
                                Revisión jurídica pendiente
                            </p>
                            <p>Esta versión de la página es un documento de trabajo: debe ser revisada y validada
                                jurídicamente antes de su publicación definitiva, junto con los datos de contacto y los
                                plazos marcados como pendientes.</p>
                        </div>
                    </section>

                    <!-- 11. Estamos para ayudarte -->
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
                                <h2 id="encabezado-s11">11. Estamos para ayudarte</h2>
                            </div>
                        </div>

                        <div class="cierre">
                            <div class="cierre__icono">
                                <svg class="icono" aria-hidden="true" focusable="false">
                                    <use href="#i-ayuda"></use>
                                </svg>
                            </div>
                            <h3 class="cierre__titulo">¿Necesitas ayuda para eliminar tu cuenta?</h3>
                            <p>En CUIDA respetamos tus decisiones y queremos que tengas el control de tu información. Si
                                tienes dificultades para realizar el proceso o necesitas ayuda, nuestro equipo está
                                disponible para orientarte.</p>
                            <div class="cierre__acciones cierre__acciones--fila">
                                <a class="boton boton--blanco" data-solicitar-eliminacion href="#s3">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-papelera"></use>
                                    </svg>
                                    Solicitar eliminación de cuenta
                                </a>
                                <a class="boton boton--blanco" id="boton-contactar" href="#s3">
                                    <svg class="icono" aria-hidden="true" focusable="false">
                                        <use href="#i-mensaje"></use>
                                    </svg>
                                    Contactar soporte
                                </a>
                            </div>
                            <p class="cierre__correo">Correo de contacto: <span
                                    data-config-slot="correo-soporte"><span class="pendiente">Pendiente de
                                        completar</span></span></p>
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
       CUIDA — Eliminación de Cuenta y Datos Personales
       Lógica de interacción de la página
       ============================================================= */

        /* ---------- Configuración editable ----------
           Completa estos valores con los datos reales de CUIDA antes de
           publicar. Los campos vacíos muestran en la página un marcador
           "Pendiente de completar".                                        */
        const CONFIG_CUIDA = {
            // Correo del equipo de soporte que recibe las solicitudes de
            // eliminación y de contacto (dato configurable)
            correoSoporte: "",

            // Plazo de procesamiento de las solicitudes, por ejemplo
            // "Entre 5 y 10 días hábiles" (dejar vacío si aún no se define)
            plazoProcesamiento: "",

            // URL de la Política de Privacidad. Si se deja vacío, se usa el
            // enlace relativo definido en el HTML ("../cuida-politica-privacidad/")
            enlacePrivacidad: "",

            // Enlace a los Términos y Condiciones del pie de página
            enlaceTerminos: "",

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

        const ASUNTO_ELIMINACION = "Solicitud de eliminación de cuenta CUIDA";
        const ASUNTO_SOPORTE = "Consulta de soporte - CUIDA";

        const PLANTILLA_MENSAJE = [
            "Nombre del titular de la cuenta: ",
            "Correo electrónico registrado en CUIDA: ",
            "Número de teléfono asociado (si corresponde): ",
            "",
            "Declaro expresamente que deseo solicitar la eliminación de mi cuenta y de mis datos personales en CUIDA.",
        ].join("\r\n");

        function crearEnlaceCorreo(correo, asunto, incluirCuerpo) {
            const enlace = document.createElement("a");
            let href = "mailto:" + correo + "?subject=" + encodeURIComponent(asunto);
            if (incluirCuerpo) {
                href += "&body=" + encodeURIComponent(PLANTILLA_MENSAJE);
            }
            enlace.href = href;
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
            // Correo de soporte en todas las ranuras de la página
            document.querySelectorAll('[data-config-slot="correo-soporte"]').forEach((ranura) => {
                ranura.innerHTML = "";
                if (CONFIG_CUIDA.correoSoporte) {
                    ranura.appendChild(crearEnlaceCorreo(CONFIG_CUIDA.correoSoporte, ASUNTO_SOPORTE, false));
                } else {
                    const marcador = document.createElement("span");
                    marcador.className = "pendiente";
                    marcador.textContent = "Pendiente de completar";
                    ranura.appendChild(marcador);
                }
            });

            // Plazo de procesamiento en todas las ranuras de la página
            document.querySelectorAll('[data-config-slot="plazo-procesamiento"]').forEach((ranura) => {
                ranura.innerHTML = "";
                if (CONFIG_CUIDA.plazoProcesamiento) {
                    const texto = document.createElement("strong");
                    texto.textContent = CONFIG_CUIDA.plazoProcesamiento;
                    ranura.appendChild(texto);
                } else {
                    const marcador = document.createElement("span");
                    marcador.className = "pendiente";
                    marcador.textContent = "Plazo pendiente de definir";
                    ranura.appendChild(marcador);
                }
            });

            // Botones "Solicitar eliminación de cuenta" (mailto con asunto y cuerpo preconfigurados)
            document.querySelectorAll("[data-solicitar-eliminacion]").forEach((boton) => {
                if (CONFIG_CUIDA.correoSoporte) {
                    boton.href = "mailto:" + CONFIG_CUIDA.correoSoporte +
                        "?subject=" + encodeURIComponent(ASUNTO_ELIMINACION) +
                        "&body=" + encodeURIComponent(PLANTILLA_MENSAJE);
                    boton.removeAttribute("title");
                } else {
                    // Mientras el correo no se configure, el botón lleva a la sección 3
                    boton.href = "#s3";
                    boton.title = "Correo pendiente de configurar en script.js";
                }
            });

            // Botón "Contactar soporte"
            const botonContactar = document.getElementById("boton-contactar");
            if (botonContactar) {
                if (CONFIG_CUIDA.correoSoporte) {
                    botonContactar.href = "mailto:" + CONFIG_CUIDA.correoSoporte +
                        "?subject=" + encodeURIComponent(ASUNTO_SOPORTE);
                    botonContactar.removeAttribute("title");
                } else {
                    botonContactar.href = "#s3";
                    botonContactar.title = "Correo pendiente de configurar en script.js";
                }
            }

            // Enlaces configurables
            const enlacePrivacidad = document.getElementById("enlace-privacidad");
            if (enlacePrivacidad && CONFIG_CUIDA.enlacePrivacidad) {
                enlacePrivacidad.href = CONFIG_CUIDA.enlacePrivacidad;
            }
            document.querySelectorAll('a[href="../cuida-politica-privacidad/index.html"]').forEach((enlace) => {
                if (CONFIG_CUIDA.enlacePrivacidad && !enlace.id) {
                    enlace.href = CONFIG_CUIDA.enlacePrivacidad;
                }
            });

            const botonInicio = document.getElementById("boton-inicio");
            if (botonInicio && CONFIG_CUIDA.enlaceInicio) {
                botonInicio.href = CONFIG_CUIDA.enlaceInicio;
            }

            const enlaceTerminos = document.getElementById("enlace-terminos");
            if (enlaceTerminos && CONFIG_CUIDA.enlaceTerminos) {
                enlaceTerminos.href = CONFIG_CUIDA.enlaceTerminos;
                enlaceTerminos.removeAttribute("title");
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

        /* ---------- Copiar plantilla del mensaje ---------- */
        function iniciarCopiarPlantilla() {
            const boton = document.querySelector("[data-copiar-plantilla]");
            const estado = document.querySelector("[data-estado-copiado]");
            if (!boton) return;

            function avisarExito() {
                if (estado) estado.textContent = "¡Plantilla copiada!";
            }

            function avisarFallo() {
                if (estado) estado.textContent =
                    "No se pudo copiar automáticamente; selecciona el texto y cópialo manualmente.";
            }

            boton.addEventListener("click", async () => {
                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(PLANTILLA_MENSAJE);
                        avisarExito();
                        return;
                    }
                    throw new Error("sin clipboard API");
                } catch (error) {
                    // Alternativa compatible con navegadores antiguos
                    try {
                        const area = document.createElement("textarea");
                        area.value = PLANTILLA_MENSAJE;
                        area.setAttribute("readonly", "");
                        area.style.position = "absolute";
                        area.style.left = "-9999px";
                        document.body.appendChild(area);
                        area.select();
                        const ok = document.execCommand("copy");
                        document.body.removeChild(area);
                        if (ok) {
                            avisarExito();
                        } else {
                            avisarFallo();
                        }
                    } catch (errorInterno) {
                        avisarFallo();
                    }
                }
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

        /* ---------- Acordeón: abrir todas las preguntas al imprimir ---------- */
        function iniciarAcordeonImpresion() {
            const preguntas = Array.from(document.querySelectorAll("details.pregunta"));

            window.addEventListener("beforeprint", () => {
                preguntas.forEach((pregunta) => {
                    pregunta.dataset.abiertaAntes = pregunta.hasAttribute("open") ? "1" : "0";
                    pregunta.setAttribute("open", "");
                });
            });

            window.addEventListener("afterprint", () => {
                preguntas.forEach((pregunta) => {
                    if (pregunta.dataset.abiertaAntes !== "1") {
                        pregunta.removeAttribute("open");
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
        iniciarCopiarPlantilla();
        iniciarAcordeonImpresion();
        iniciarImpresion();
    </script>
</body>

</html>
