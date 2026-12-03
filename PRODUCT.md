# Product

<!-- impeccable:product-schema 1 -->

> Escrito a partir de la documentación del proyecto (Project "InterStudies": `contexto/01-brief.md`, `06-pendientes-y-decisiones.md`, `07-marca-provisional.md`, `09-copy-home.md` y `fuentes/`). Solo recoge hechos confirmados; lo que falta está marcado como pendiente.

## Platform

web

## Users

- **Principal:** personas de Ecuador que evalúan estudiar, aprender un idioma o trabajar en el extranjero y necesitan saber qué programa encaja con su perfil y su presupuesto. Cuatro situaciones confirmadas en el copy: terminó el colegio, está en la universidad, ya es profesional, quiere aprender un idioma.
- Llegan a decidir una cosa: si piden la **asesoría gratuita** (formulario o WhatsApp).
- **Secundario:** el equipo de InterStudies, sin perfil técnico, que edita contenido, crea páginas desde patrones y duplica programas en WordPress.

## Product Purpose

Sitio institucional de InterStudies (foreverinterstudies.com) que muestra sus programas internacionales y capta interesados. El éxito se mide en solicitudes de asesoría: formulario (`#asesoria`) y WhatsApp.

Catálogo vigente (D22): 8 programas (Idiomas, Pregrados, Maestrías, Diplomados, Work and Travel, Au Pair, Pasantías pagadas, Camp Counselor) en 9 destinos (Estados Unidos, Canadá, Australia, Nueva Zelanda, Malta, España, Alemania, Holanda, Emiratos Árabes). Algunos datos por programa siguen pendientes del cliente.

Hoy la prioridad es una **landing que funciona como home temporal**.

## Positioning

- Asesoría personalizada y gratuita desde Guayaquil, antes de recomendar cualquier programa.
- Acompañamiento antes, durante y después del viaje (requisitos, documentos, visa).
- Un solo lugar para comparar programas por etapa de vida y por destino.
- **No es Forever Experience.** Se toma su estructura como referencia, pero la marca se ve distinta y ningún texto se reutiliza.

## Operating Context

- Mercado Ecuador, solo español, trato de **tú**.
- La conversación sigue por WhatsApp (+593 98 954 0146) y correo; los datos de contacto viven solo en `inc/contact.php`.
- El formulario es de prueba y se reemplazará por el código de un CRM aún no elegido.
- Sitio temporal en Hostinger (no indexado); el dominio definitivo es foreverinterstudies.com.

## Capabilities and Constraints

- WordPress con tema propio `forever-interstudies` (diseño) y plugin propio `fis-core` (CPT `programa` jerárquico, `destino`, campos `fis_`).
- **Sin Divi, Elementor ni constructores. Sin ACF. Sin Node ni paso de compilación.** JS del editor sin JSX; frontend renderizado con PHP.
- CSS puro moderno + `theme.json` (tokens). Sin Bootstrap ni Tailwind. JS vanilla con `defer`, sin jQuery ni librerías de animación.
- Rendimiento: Lighthouse ≥ 95 en móvil y buenos Core Web Vitals. Fuente Rubik autoalojada.
- SEO: un H1 por página, una URL por intención (`/programas/<programa>/<pais>/`, `/destinos/<pais>/`), schema JSON-LD.
- El cliente edita contenido sin poder romper el diseño (bloques y patrones con opciones limitadas a la marca).
- **Pendiente:** manual de marca oficial y logo en SVG, CRM, plugin SEO, datos de varios programas.

## Brand Commitments

- Nombre: **InterStudies**. Logo: isologo (una "S" de ruta índigo con estela naranja, un avión y un globo con degradado amarillo → naranja) + "Inter" índigo / "Studies" en degradado ámbar → naranja.
- Paleta y tipografía **provisionales** (ver DESIGN.md), hasta que llegue el manual de marca.
- Decisiones del cliente: enlaces sin subrayado en ningún estado; botones naranjas con texto blanco, ícono y peso 500; hero con carrusel y flechas sólidas de 52 px.
- Voz: cercana, clara y concreta; en tú; sin promesas que el cliente no haya confirmado.

## Evidence on Hand

- Copy de la home escrito y aprobado como base (`contexto/09-copy-home.md` en el Project).
- Textos del cliente por programa (`fuentes/` en el Project), que se usan como datos y se reescriben.
- Logo e isologo en PNG (falta la versión SVG).
- **No existen todavía y no se inventan:** fotos reales de participantes, testimonios propios, aliados o convenios, cifras (participantes, satisfacción, años). Si una sección no tiene datos reales, no se muestra.

## Product Principles

1. **Todo lleva a la asesoría.** Cada página termina en una forma clara de pedirla (formulario o WhatsApp).
2. **Datos reales o nada.** Ninguna sección se rellena con cifras, testimonios, logos o fotos de muestra.
3. **La velocidad es parte de la marca.** Una decisión de diseño que cueste rendimiento se justifica o se descarta.
4. **El cliente edita sin romper.** El diseño vive en el código; el contenido en campos y bloques.
5. **Una página por intención de búsqueda.** Programas, destinos y programa + país no compiten entre sí.

## Accessibility & Inclusion

WCAG 2.2 AA: contraste verificado de cada combinación de color, foco de teclado visible (contorno ámbar), un H1 por página, `alt` en todas las imágenes, carrusel sin autoplay rápido (7 s o más) con botón de pausa y controles con nombre accesible.
