# Arquitectura

## Piezas
| Pieza | Qué hace |
|---|---|
| Tema `interstudies` | Diseño: `theme.json` (v3), plantillas PHP, CSS/JS, menús, header y footer |
| Plugin `ist-core` | Contenido: CPT `programa` y `destino`, campos `ist_*`, relaciones, bloques, acción Duplicar, pantalla de datos generales |
| Plugin `ist-forms` | Muestra el formulario de Zoho: ver `formularios.md`. No depende de funciones del tema |
| Plugin `ist-traspaso` | Landing y sitio nuevo en el mismo WordPress, y traslado del contenido. Temporal: se quita cuando se retire la landing |
| Yoast SEO (gratis) | Título SEO, descripción, canónica, Open Graph, sitemap, datos de la organización |

Cambiar el diseño no debe perder programas, destinos ni el formulario.

## Tipos de contenido (`ist-core`)
- **`programa`**, jerárquico. Padre = hub (`/programas/idiomas/`), hijo = país (`/programas/idiomas/australia/`). Work and Travel: hijos `spring` y `summer`. Programas de un solo país (Camp Counselor, Pregrados) viven en `/programas/<programa>/`, sin hub.
- **`destino`**: una página por país, `/destinos/<pais>/`.
- Blog: entradas normales. `/blog/<slug>/`, `/blog/categoria/<tema>/`, `/blog/etiqueta/<etiqueta>/`.
- No existen `testimonio`, `evento` ni `convenio`: no hay datos reales y quedaron fuera por ahora.
- Slugs sin tildes ni ñ: `espana`, `canada`, `emiratos-arabes-unidos`.

## Campos (`register_post_meta`, prefijo `ist_`, `show_in_rest`)
**programa:** `ist_titulo`, `ist_subtitulo`, `ist_boton`, `ist_destino` (ID), `ist_whatsapp` (mensaje propio), `ist_filtros`, `ist_vivir`, `ist_incluye`, `ist_requisitos` (cada una con su `_titulo` y su `_texto`), `ist_requisitos_migratorios` (listas), `ist_opciones_titulo`, `ist_opciones_texto`, `ist_bloques` (título/texto/fondo/elementos con ícono, nombre, detalle y países; `ist_bloque()` lee también el formato anterior con puntos), `ist_vive_titulo`, `ist_vive_texto`, `ist_faq` (pregunta/respuesta).
**destino:** `ist_titulo`, `ist_frase` (tarjeta en Inicio y `/destinos/`), `ist_idioma`, `ist_moneda`, `ist_opciones_titulo`, `ist_opciones_texto`, `ist_whatsapp`, `ist_bloques`, `ist_vive_titulo`, `ist_vive_texto`, `ist_faq`. La bandera sale del tema por slug.
**Inicio** (páginas con la plantilla `plantilla-inicio.php`): campos en `ist-core/inc/inicio.php`, registrados para `page`. `ist_tipo_ficha()` decide qué pantalla de campos le toca a cada entrada; las demás páginas conservan el editor de bloques. No usa opciones globales para lo suyo, así que una copia es independiente.
**Fotos** (programa y destino): un campo por espacio, `ist_foto_*` con el ID del adjunto, definidos en `ist_fotos()`. La foto principal es la imagen destacada (`_thumbnail_id`). Nada se toma automáticamente de una galería.
`ist_filtros` (filtros de `/programas/`) solo se usa en programas principales (sin padre).
Los textos y fotos de las páginas `/programas/` y `/destinos/` se guardan con los datos generales, en la opción `ist_datos` (`ist_datos_programas()` e `ist_datos_destinos()`).
Definidos en `ist-core/inc/meta.php`, con la pestaña de cada uno. La pantalla de edición está en `inc/campos.php`.

## Catálogo
8 programas: Work and Travel, Pasantías pagadas, Idiomas, Diplomados, Maestrías, Au Pair, Camp Counselor, Pregrados.
9 destinos: EE. UU., Canadá, Australia, Nueva Zelanda, Malta, España, Alemania, Holanda, Emiratos Árabes Unidos.
32 páginas de programas = 6 hubs + 24 países + 2 de un solo país, más `/programas/`.

## Menú y URLs
Programas ▾ (8) · Destinos ▾ (9) · Nosotros · Blog · botón **Asesoría gratuita**, que hace de enlace de contacto. Definido en `inc/menu.php`; los desplegables salen de los CPT publicados, por `menu_order`. Botón flotante de WhatsApp en todas las páginas.
`/`, `/programas/`, `/programas/<programa>/`, `/programas/<programa>/<pais>/`, `/destinos/`, `/destinos/<pais>/`, `/blog/`, `/nosotros/`, `/asesoria-gratuita/`, `/politica-de-privacidad/`, `/terminos/`.
Sin Plataforma, Eventos ni Convenios por ahora.

## Archivos del código
- Tema: `functions.php` carga `inc/`. `inc/setup.php` (soportes, menús, precarga de fuente), `inc/contact.php` (`IST_EMAIL`, `IST_WHATSAPP`, `ist_whatsapp_url()`), `inc/sitio-pruebas.php` (desactiva caché solo en el dominio de pruebas).
- Plugin `ist-core`: `ist-core.php`, `inc/post-types.php`, `inc/meta.php`.
- Base heredada que se conserva: `theme.json`, `assets/css/main.css`, `assets/js/main.js`, fuente Rubik, `header.php`, `footer.php`. Se limpió todo lo de la home y el formulario anteriores; si en `main.css` quedan estilos sueltos que no estorban, se dejan.
- Cómo conectaba Zoho el formulario anterior sigue en el historial de git (`parts/formulario-zoho.php`, `page-gracias.php`).

## Pendiente de construir
Ver `plan.md`.
