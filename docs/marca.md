# Marca (provisional)

Paleta sacada del logo, con el azul (`indigo`) ajustado a pedido del cliente a #17194F (issue #87) para que no se perciba morado. Se reemplaza cuando el cliente entregue su manual de marca definitivo. Todo vive en `theme.json`: cambiarla es editar un archivo.

| Slug | HEX | Uso |
|---|---|---|
| `indigo` | #17194F | Títulos, texto, header |
| `indigo-noche` | #17194F | Footer, barra superior, secciones oscuras (mismo código que `indigo`, sin variación) |
| `naranja` | #F28A3C | Íconos y detalles. **No** como fondo de texto blanco (2.5:1) |
| `ambar` | #F3A83C | Degradados, etiquetas sobre oscuro, foco de teclado |
| `sol` | #FED207 | Detalles puntuales |
| `naranja-texto` | #B84E17 | Links y texto naranja sobre claro (5.1:1) |
| `arena` | #F8F6F2 | Fondos de sección alternos |
| `gris-indigo` | #17194F | Texto secundario |
| `blanco` | #FFFFFF | Fondo base |

- Degradado de marca (`marca`): `135deg, #F3A83C → #F2703C`. Solo en detalles.
- Degradado de botón (`boton`): `135deg, #B85A0C → #C4481E`. Hover: `#A34F0A → #A93A16`. Sombra: `0 6px 18px rgba(196,72,30,.28)`.
- Botones: peso 500, con flecha dentro, todos del mismo ancho (19rem). Tres versiones: `.btn` (degradado), `.btn--secundario` (índigo sólido) y `.btn--terciario` (contorno). Flechas de carrusel: círculos sólidos de 52 px.
- Enlaces: sin subrayado en ningún estado. Foco: `outline: 3px solid #F3A83C`.
- Tipografía: **Rubik** variable autoalojada (`assets/fonts/rubik-variable.woff2`), peso variable, se usa hasta 600, `font-display: swap`. Declarada en `theme.json` (`fontFace`) y precargada desde `inc/setup.php`.
- Escala (móvil → escritorio): h1 32→48 · h2 28→36 · h3 22→26 · h4 18→20 px. Párrafo 16 px siempre. Peso máximo 600. Los slugs de tamaño en `theme.json` no llevan números (WordPress convierte `3xl` en `3-xl`).
- Layout: contenido 760 px, ancho 1180 px.
- Contraste mínimo WCAG AA. Cualquier color nuevo se valida antes.
- Preguntas frecuentes: `.acordeon` con dos `.acordeon__columna`. Solo una abierta a la vez: todos los `<details>` de un mismo acordeón llevan el mismo atributo `name` (nativo, sin JS). Se abren y cierran con una animación corta en CSS, igual que los puntos de `.incluye`.
- Títulos de sección: `.cabecera` con `.etiqueta` (texto entre una ruta de vuelo punteada, de un punto a un avión) arriba. Una sola parte del título puede llevar `<span class="resalte">` (solo color naranja). Los títulos nunca llevan subrayado ni trazo debajo.
- Espaciados (escritorio / móvil), siempre con las variables de `main.css`, sin valores sueltos: entre secciones `--ist-espacio-seccion` 80/56 · de la cabecera al contenido `--ist-espacio-bloque` 48/32 · del texto a los botones `--ist-espacio-accion` 32/24 · entre tarjetas `--ist-espacio-grilla` 24/16 · entre etiqueta, título y párrafo `--ist-espacio-texto` 16/16. Dos secciones blancas seguidas no suman su padding.
- Colores editables en Apariencia → Personalizar → Colores de la marca (`inc/colores.php`). En el CSS no se escribe ningún color de marca a mano: se usan las variables y `color-mix()`; los íconos SVG de color van como `mask`.
