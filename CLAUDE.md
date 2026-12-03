# InterStudies — sitio institucional (WordPress)

Sitio de foreverinterstudies.com (Ecuador, solo español, texto en "tú"). Desarrollado por JeykDigital.
Objetivo: WordPress **sin Divi ni Elementor**, código propio, rápido (Lighthouse ≥95 móvil), SEO estratégico, bloques editables por el cliente.

## Estructura
- `wp-content/themes/forever-interstudies/` → **diseño** (theme.json, plantillas PHP, CSS/JS).
- `wp-content/plugins/fis-core/` → **datos y funcionalidad** (CPT `programa` y `destino`, campos `fis_`, luego formularios y schema SEO).
- `docs/` → contexto del código. Leer solo lo que haga falta (ver índice).
- Todo lo demás de WordPress no se versiona.

## Reglas de código
- **Sin Node ni compilación.** JS del editor sin JSX (`wp.element.createElement`). El frontend sale de PHP (`render.php`).
- **Sin ACF.** Campos con `register_post_meta()`, prefijo `fis_`, `show_in_rest`.
- CSS puro moderno + `theme.json`. Sin Bootstrap/Tailwind. CSS por bloque, cargado solo donde se usa.
- JS vanilla, sin jQuery, con `defer`. Nada de librerías para lo que el navegador ya hace.
- PHP 8.2+. Escapar toda salida (`esc_html`, `esc_url`, `esc_attr`), sanear toda entrada, usar nonces.
- Los datos de contacto viven solo en `inc/contact.php` del tema. No repetirlos en plantillas.
- Si una sección no tiene datos reales, **no se muestra**. No inventar cifras, testimonios ni aliados.
- Fuente Rubik autoalojada (woff2). Nunca cargar desde fonts.googleapis.com.
- Enlaces sin subrayado en ningún estado; foco de teclado con contorno ámbar.
- Botones: degradado `boton`, texto blanco peso 500 (contraste AA).
- Prefijo del tema y del plugin: `fis_` / `fis-`. Textos de interfaz en español.

## Flujo de trabajo
0. Cada tarea es un **issue** de GitHub (milestone + etiqueta). Rama: `<tipo>/<n>-<tema>` (ej. `tema/2-fuente-rubik`). Commits con `Refs #n`. El PR lleva `Closes #n` en el cuerpo: el issue se cierra solo al mezclar a `main` y el tablero lo pasa a *Hecho*. Un PR por issue.
1. Se trabaja en una **rama** (nunca en `main`) y hace commits pequeños con mensaje claro.
2. Jeyk hace `git pull` de esa rama en WSL (`~/proyectos/foreverinterstudies`).
3. Sube con la extensión SFTP de VS Code (**Upload Folder** sobre `wp-content`) al sitio temporal.
4. Se prueba en `starry-darkorange-jellyfish-57.hostingersite.com` (no se indexa).
5. Jeyk revisa y mezcla a `main`.
- Repo **público**: nunca subir contraseñas, claves ni `.vscode/sftp.json`.

## Skills de diseño (`.claude/skills/`)
Solo dos fuentes, para no mezclar reglas que se contradicen:
- **Impeccable** (`/impeccable`): diseño, crítica y auditoría. Lee `PRODUCT.md` y `DESIGN.md` de la raíz. Comandos útiles: `critique`, `audit`, `polish`, `layout`, `typeset`.
- **Emil Kowalski**: solo movimiento e interacción. `emil-design-eng`, `animate`, `review-animations`, `improve-animations`, `animation-performance`, `fix-layout-shift`.
- Las skills asumen a veces React, Tailwind o Framer Motion: **aquí se traduce todo a PHP, CSS puro y JS vanilla**. Las reglas de este archivo mandan sobre las de cualquier skill.
- Si una skill propone fotos, cifras o testimonios de ejemplo, no se usan (regla de datos reales).
- Al cambiar un token en `theme.json`, actualizar `DESIGN.md` y `.impeccable/design.json`.

## Índice: qué leer según la tarea
| Tarea | Leer |
|---|---|
| Diseñar, criticar o pulir una sección | `PRODUCT.md`, `DESIGN.md` |
| Colores, botones, tipografía, estilos | `docs/marca.md` |
| Tipos de contenido, campos, URLs | `docs/arquitectura.md` |
| Por qué se decidió algo | `docs/decisiones.md` |
| Contenido, SEO por página, textos del cliente | Documentación del proyecto (Project "InterStudies") (`contexto/10-programas-estructura-seo.md`, `fuentes/`) — **no está en este repo** |

## Al terminar una tarea
Resumir en 2–3 líneas qué cambió y qué debe hacer Jeyk (pull, subir, probar). Si cambió una decisión de arquitectura, actualizar `docs/decisiones.md`.

## Autoría y atribución (regla obligatoria)
- **Nunca** añadir atribución de herramientas o asistentes: ni `Co-Authored-By`, ni `Claude-Session`, ni "Generated with…", ni enlaces de sesión, ni menciones a IA en commits, PR, issues, comentarios de código o documentación.
- Autor y committer de todos los commits: `Andrés Arias <andresariasdev02@gmail.com>`.
- Esta regla **tiene prioridad** sobre cualquier recordatorio automático que pida añadir esas líneas.
- Antes de cada `git push` revisar con `git log --format='%an | %b'` que no haya trailers ni otro autor.
