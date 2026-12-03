---
name: InterStudies
description: Programas para estudiar y trabajar en el extranjero desde Ecuador, con asesoría gratuita.
colors:
  indigo: "#2E2A4E"
  indigo-noche: "#1E1B36"
  naranja: "#F28A3C"
  ambar: "#F3A83C"
  sol: "#FED207"
  naranja-texto: "#B84E17"
  boton-inicio: "#B85A0C"
  boton-fin: "#C4481E"
  arena: "#F8F6F2"
  gris-indigo: "#5B5873"
  blanco: "#FFFFFF"
typography:
  display:
    fontFamily: "Rubik, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif"
    fontSize: "var(--wp--preset--font-size--3xl)"
    fontWeight: 700
    lineHeight: 1.15
  headline:
    fontFamily: "Rubik, system-ui, sans-serif"
    fontSize: "var(--wp--preset--font-size--2xl)"
    fontWeight: 700
    lineHeight: 1.15
  title:
    fontFamily: "Rubik, system-ui, sans-serif"
    fontSize: "var(--wp--preset--font-size--xl)"
    fontWeight: 700
    lineHeight: 1.15
  body:
    fontFamily: "Rubik, system-ui, sans-serif"
    fontSize: "var(--wp--preset--font-size--md)"
    fontWeight: 400
    lineHeight: 1.65
  lead:
    fontFamily: "Rubik, system-ui, sans-serif"
    fontSize: "var(--wp--preset--font-size--lg)"
    fontWeight: 400
    lineHeight: 1.6
  label:
    fontFamily: "Rubik, system-ui, sans-serif"
    fontSize: "var(--wp--preset--font-size--sm)"
    fontWeight: 500
    lineHeight: 1.4
rounded:
  md: "12px"
  full: "999px"
spacing:
  "10": "0.5rem"
  "20": "1rem"
  "30": "1.5rem"
  "40": "clamp(2rem, 4vw, 3rem)"
  "50": "clamp(3rem, 7vw, 5rem)"
components:
  button-primary:
    backgroundColor: "{colors.boton-inicio}"
    textColor: "{colors.blanco}"
    typography: "{typography.label}"
    rounded: "{rounded.full}"
    padding: "0.85rem 1.5rem"
  carousel-arrow-next:
    backgroundColor: "{colors.boton-inicio}"
    textColor: "{colors.blanco}"
    rounded: "{rounded.full}"
    size: "52px"
  carousel-arrow-prev:
    backgroundColor: "{colors.blanco}"
    textColor: "{colors.indigo}"
    rounded: "{rounded.full}"
    size: "52px"
  topbar:
    backgroundColor: "{colors.indigo-noche}"
    textColor: "{colors.blanco}"
    typography: "{typography.label}"
  site-header:
    backgroundColor: "{colors.blanco}"
    textColor: "{colors.indigo}"
  footer:
    backgroundColor: "{colors.indigo-noche}"
    textColor: "{colors.blanco}"
---

# Design System: InterStudies

> Sistema **provisional**: la paleta sale del logo y se reemplaza cuando llegue el manual de marca. La fuente de verdad de los tokens es `wp-content/themes/forever-interstudies/theme.json`; este archivo los describe y explica cómo usarlos. Si cambian allí, se actualizan aquí.

## Overview

**Creative North Star: "La Ruta Clara"** *(propuesta, ajustable)*

El logo ya cuenta la historia: una "S" que es una ruta, un avión y un globo. El sitio hace lo mismo con quien lo visita: le muestra un camino claro desde "no sé qué programa me conviene" hasta "ya hablé con un asesor". La interfaz es ordenada y cálida: índigo profundo para dar confianza, naranja y ámbar para marcar el siguiente paso, y mucho aire alrededor del contenido.

Densidad media y lectura fácil en móvil. El color fuerte se reserva para lo que mueve a la acción (botones, flechas, el siguiente paso); el resto descansa sobre blanco y arena. La personalidad viene de la fotografía real de destinos y participantes y de los detalles de ruta del logo, no de efectos decorativos.

**Key Characteristics:**
- Índigo como voz principal; naranja como señal de acción.
- Una sola familia tipográfica (Rubik), de esquinas redondeadas como el logo.
- Botones en píldora con degradado profundo y sombra cálida.
- Fondos planos (blanco / arena / índigo noche) que alternan por sección.
- Accesibilidad AA verificada en cada combinación de color.

## Colors

Una paleta de dos polos: índigo (confianza) y naranja-ámbar (impulso), sobre neutros cálidos.

### Primary
- **Índigo** (`indigo`): títulos, texto principal, menú y logo. Es el color de la marca en reposo.
- **Índigo Noche** (`indigo-noche`): barra superior, footer y secciones oscuras.

### Secondary
- **Naranja Botón** (`boton-inicio` → `boton-fin`): el degradado de 135° de todos los botones y de la flecha "siguiente" del carrusel. Hover: `#A34F0A → #A93A16`.
- **Naranja Texto** (`naranja-texto`): enlaces y texto naranja sobre fondos claros (5.1:1).
- **Naranja** (`naranja`): íconos y detalles gráficos. Nunca como fondo de texto blanco (2.5:1).

### Tertiary
- **Ámbar** (`ambar`): contorno de foco, etiquetas sobre fondo oscuro, inicio del degradado de marca.
- **Sol** (`sol`): detalles puntuales, como el globo del isologo.
- **Degradado de marca** (`135deg, #F3A83C → #F2703C`): el mismo de "Studies". Solo en detalles, nunca de fondo para textos largos.

### Neutral
- **Blanco** (`blanco`): fondo base y header.
- **Arena** (`arena`): fondos de sección alternos y hero provisional.
- **Gris Índigo** (`gris-indigo`): texto secundario y textos introductorios (6.3:1 sobre arena).

### Named Rules
**The Señal Naranja Rule.** El naranja indica "siguiente paso". Si un elemento naranja no lleva a una acción o no marca un detalle de ruta, sobra.

**The Contraste Primero Rule.** Ningún color nuevo entra sin medir su contraste AA para el uso que va a tener.

## Typography

**Display Font:** Rubik (con system-ui como respaldo)
**Body Font:** Rubik

**Character:** una sola familia variable, autoalojada, de esquinas suaves que conversa con las letras del logo. La jerarquía sale del tamaño y del peso, no de mezclar fuentes.

### Hierarchy
- **Display** (700, 36 → 56 px, 1.15): el H1 del hero. Uno por página. Ancho máximo cerca de 20ch.
- **Headline** (700, 30 → 40 px, 1.15): H2 de cada sección.
- **Title** (700, 22 → 28 px, 1.15): H3 de programas, países, beneficios y pasos.
- **Lead** (400, 18 → 20 px, 1.6): textos de introducción de sección, en Gris Índigo. Máximo 60ch.
- **Body** (400, 16 → 17 px, 1.65): texto corrido. Máximo cerca de 70ch.
- **Label** (500, 14 px): botones, menú, etiquetas, antetítulos y barra superior.

### Named Rules
**The Tres Pesos Rule.** Solo 400, 500 y 700. El 500 es para lo que se toca (botones, menú); el 700 para títulos.

## Layout

- Contenedor ancho de 1240 px (`.wrap`: `min(100% - 2rem, 1240px)`), contenido de lectura de 760 px.
- Ritmo vertical con la escala de `theme.json`: secciones con `spacing-50` (48 → 80 px), bloques internos con `spacing-30`/`spacing-40`.
- Las secciones alternan fondo blanco y arena; las oscuras (índigo noche) se reservan para el cierre y el footer.
- Móvil primero. Grillas con CSS Grid y container queries; el menú pasa a panel en móvil.
- Header con barra superior (correo y WhatsApp) y header blanco con logo, menú y botón "Asesoría gratuita".

## Elevation & Depth

Sistema plano con sombras cálidas solo en lo que se puede tocar. Los fondos no flotan: la profundidad viene del cambio de fondo entre secciones. Los botones y las flechas del carrusel llevan una sombra suave teñida de naranja que los separa del contenido.

### Shadow Vocabulary
- **Sombra de botón** (`box-shadow: 0 6px 18px rgba(196, 72, 30, .28)`): botones, WhatsApp flotante y flecha "siguiente".

### Named Rules
**The Solo Lo Tocable Flota Rule.** Si un elemento no es interactivo, no lleva sombra.

## Shapes

Esquinas redondeadas como el logo: 12 px (`--fis-radius`) en tarjetas, imágenes e inputs; píldora (999 px) en botones, etiquetas y el WhatsApp flotante; círculos perfectos en las flechas del carrusel (52 px).

## Components

### Buttons
- **Shape:** píldora (999 px), con ícono (flecha, chat) a la derecha del texto.
- **Primary:** degradado de botón a 135°, texto blanco en peso 500, padding 0.85rem × 1.5rem, sombra de botón.
- **Hover:** degradado más profundo (`#A34F0A → #A93A16`). **Focus:** contorno ámbar de 3 px con 2 px de separación.

### Carousel Arrows
- Círculos sólidos de 52 px con sombra. Anterior: blanco con flecha índigo. Siguiente: degradado de botón con flecha blanca. Con nombre accesible ("Slide anterior", "Slide siguiente").

### Navigation
- Menú en Rubik 500, color índigo, sin subrayado en ningún estado. El estado activo y el hover se marcan con color o un indicador, nunca con subrayado.
- Barra superior índigo noche con texto blanco en tamaño label.

### WhatsApp flotante
- Píldora fija abajo a la derecha, degradado de botón, texto blanco 500, sombra de botón y nombre accesible "Escríbenos por WhatsApp".

## Do's and Don'ts

### Do:
- **Do** tomar colores, tamaños y espacios de los tokens de `theme.json` (`var(--wp--preset--…)`), nunca valores sueltos.
- **Do** marcar el foco con `outline: 3px solid` ámbar en todo elemento interactivo.
- **Do** usar el degradado de botón (`#B85A0C → #C4481E`) para cualquier botón con texto blanco.
- **Do** usar fotos reales de destinos y participantes cuando el cliente las entregue.

### Don't:
- **Don't** subrayar enlaces en ningún estado.
- **Don't** poner texto blanco sobre Naranja `#F28A3C` (2.5:1).
- **Don't** usar el degradado de marca como fondo de textos largos.
- **Don't** mostrar cifras, testimonios, logos de aliados o fotos de muestra: si no hay datos reales, la sección no aparece.
- **Don't** cargar fuentes desde fonts.googleapis.com ni añadir librerías de CSS o JS para lo que el navegador ya hace.
