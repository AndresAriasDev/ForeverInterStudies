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
- Botones: texto blanco peso 500, con ícono. Flechas de carrusel: círculos sólidos de 52 px.
- Enlaces: sin subrayado en ningún estado. Foco: `outline: 3px solid #F3A83C`.
- Tipografía: **Rubik** variable autoalojada (`assets/fonts/rubik-variable.woff2`), peso variable 300–900, `font-display: swap`. Declarada en `theme.json` (`fontFace`) y precargada desde `inc/setup.php`.
- Escala (móvil → escritorio): sm 14 · md 16→17 · lg 18→20 · xl 22→28 · 2xl 30→40 · 3xl 36→56 px.
- Layout: contenido 760 px, ancho 1240 px.
- Contraste mínimo WCAG AA. Cualquier color nuevo se valida antes.
