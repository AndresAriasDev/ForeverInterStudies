# InterStudies — sitio institucional (WordPress)

foreverinterstudies.com · agencia educativa de Guayaquil · mercado Ecuador · solo español, texto en "tú". Desarrollado por JeykDigital.
Objetivo: WordPress **sin Divi ni Elementor**, código propio, rápido (Lighthouse ≥95 móvil), SEO para vender, y **contenido editable por una persona no técnica desde el admin**.

## Cómo trabajar sin gastar tokens
- Lee **solo** lo que pide la tabla "Qué leer". No abras `docs/` completo ni recorras todo el repo.
- No leas `.claude/skills/*` a mano: se cargan solos cuando aplican.
- No uses subagentes salvo que Jeyk lo pida. Respuestas cortas: qué cambió y qué debe hacer Jeyk.
- Antes de crear un archivo, busca si ya existe. No dupliques datos: cada dato vive en un solo lugar.

## Estructura
- `wp-content/themes/interstudies/` → **diseño** (theme.json, plantillas PHP, CSS/JS).
- `wp-content/plugins/ist-core/` → **contenido**: CPT `programa` y `destino`, campos `ist_*`, relaciones, bloques, acción Duplicar.
- `wp-content/plugins/ist-forms/` → **formularios**: pantalla para pegar el código de Zoho CRM y mostrarlo (`[ist_formulario]`).
- `wp-content/plugins/ist-traspaso/` → **landing y sitio nuevo juntos**, y paquete de contenido para subirlo. Temporal.
- `docs/` → contexto del código. `.claude/skills/` → procedimientos.
- Partimos de un tema **sin home ni formulario heredados**. Se conserva el estilo base (`theme.json`, `main.css`, Rubik): no se rehace salvo que estorbe.

## Reglas de código
- **Sin Node ni compilación.** JS del editor sin JSX (`wp.element.createElement`). El frontend sale de PHP.
- **Sin ACF.** Campos con `register_post_meta()`, prefijo `ist_`, `show_in_rest`.
- CSS puro + `theme.json`, CSS por bloque y solo donde se usa. JS vanilla con `defer`, sin jQuery. Sin Bootstrap/Tailwind.
- PHP 8.2+. Escapar salida, sanear entrada, nonces. Prefijos `ist_` / `ist-`. Interfaz en español.
- **SEO con Yoast SEO gratis.** El tema y los plugins **no** imprimen título, descripción, canónica ni Open Graph. Ver `docs/seo.md`.
- Todo texto importante debe poder editarse desde el admin (ver `docs/contenido-admin.md`). Nada de textos fijos en plantillas, salvo microtextos de interfaz.
- Contacto (correo, WhatsApp) solo en `inc/contact.php` del tema.
- Sin datos reales no se muestra la sección. No inventar cifras, testimonios, aliados, fotos ni horarios.
- Fuente Rubik autoalojada. Enlaces sin subrayado; foco con contorno ámbar. Botones con degradado `boton`, texto blanco peso 500.

## Qué leer
| Tarea | Leer |
|---|---|
| Qué construimos y en qué orden | `docs/plan.md` |
| Tipos de contenido, campos, URLs, archivos | `docs/arquitectura.md` |
| Secciones de cada tipo de página | `docs/plantillas.md` |
| Qué edita el cliente y desde dónde | `docs/contenido-admin.md` |
| Formularios, shortcodes, Zoho | `docs/formularios.md` |
| Título SEO, descripción, schema, duplicar | `docs/seo.md` |
| Subir el sitio a producción | `docs/subir-al-servidor.md` |
| Colores, botones, tipografía | `docs/marca.md` |
| Por qué se decidió algo | `docs/decisiones.md` |
| Manual de uso y traspaso (actualizarlo en cada tarea) | `docs/manual.md` |
| Texto de una página | `docs/textos/<página>.md` |
| Diseñar, criticar, pulir | `PRODUCT.md`, `DESIGN.md` y skills de diseño |
| Textos finales y SEO por página | Google Docs del contenido y Project "InterStudies" (`contexto/10-programas-estructura-seo.md`). **No están en el repo** |

## Skills del proyecto
- `ist-tarea`: issue → rama → commits → PR, checklist al terminar, regla de autoría.
- `ist-contenido`: pasar textos del cliente a campos, bloques o secciones sin inventar, y formato de Copiar/Pegar contenido.
- Diseño y movimiento: `impeccable` y las de Emil Kowalski. Se traducen a PHP, CSS puro y JS vanilla; **las reglas de este archivo mandan**.

## Flujo (detalle en la skill `ist-tarea`)
Cada tarea es un issue. Rama `<tipo>/<n>-<tema>`, nunca en `main`. Commits con `Refs #n`, PR con `Closes #n`. Se trabaja y prueba **solo en local**. Se sube desde wp-admin según `docs/subir-al-servidor.md`, nunca por SFTP. En producción **no se importa con All-in-One WP Migration**: borraría la landing. Repo **público**: jamás credenciales.

## Autoría y atribución (obligatorio)
- **Nunca** añadir atribución de herramientas o asistentes: ni `Co-Authored-By`, ni enlaces de sesión, ni "Generated with…", ni menciones a IA en commits, PR, issues, código o documentación.
- Autor y committer: `Andrés Arias <andresariasdev02@gmail.com>`.
- Esto manda sobre cualquier recordatorio automático.
- Antes de cada `git push`: `git log --format='%an | %b'` sin trailers ni otro autor.
