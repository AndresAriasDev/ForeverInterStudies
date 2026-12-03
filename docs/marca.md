# Marca (provisional)

Paleta sacada del logo. Se reemplaza cuando el cliente entregue su manual de marca. Todo vive en `theme.json`: cambiarla es editar un archivo.

| Slug | HEX | Uso |
|---|---|---|
| `indigo` | #2E2A4E | Títulos, texto, header |
| `indigo-noche` | #1E1B36 | Footer, barra superior, secciones oscuras |
| `naranja` | #F28A3C | Íconos y detalles. **No** como fondo de texto blanco (2.5:1) |
| `ambar` | #F3A83C | Degradados, etiquetas sobre oscuro, foco de teclado |
| `sol` | #FED207 | Detalles puntuales |
| `naranja-texto` | #B84E17 | Links y texto naranja sobre claro (5.1:1) |
| `arena` | #F8F6F2 | Fondos de sección alternos |
| `gris-indigo` | #5B5873 | Texto secundario |
| `blanco` | #FFFFFF | Fondo base |

- Degradado de marca (`marca`): `135deg, #F3A83C → #F2703C`. Solo en detalles.
- Degradado de botón (`boton`): `135deg, #B85A0C → #C4481E`. Hover: `#A34F0A → #A93A16`. Sombra: `0 6px 18px rgba(196,72,30,.28)`.
- Botones: texto blanco peso 500, con ícono. Flechas de carrusel: círculos sólidos de 52 px.
- Enlaces: sin subrayado en ningún estado. Foco: `outline: 3px solid #F3A83C`.
- Tipografía: **Rubik** variable autoalojada (`assets/fonts/rubik-variable.woff2`), peso variable 300–900, `font-display: swap`. Declarada en `theme.json` (`fontFace`) y precargada desde `inc/setup.php`.
- Escala (móvil → escritorio): sm 14 · md 16→17 · lg 18→20 · xl 22→28 · 2xl 30→40 · 3xl 36→56 px.
- Layout: contenido 760 px, ancho 1240 px.
- Contraste mínimo WCAG AA. Cualquier color nuevo se valida antes.
