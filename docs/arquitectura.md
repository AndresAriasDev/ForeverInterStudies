# Arquitectura

## Piezas
| Pieza | Qué hace |
|---|---|
| Tema `forever-interstudies` | Diseño: `theme.json` (v3), plantillas PHP, CSS/JS, menús, header y footer |
| Plugin `fis-core` | Contenido: CPT `programa` y `destino`, campos `fis_*`, relaciones, bloques, acción Duplicar, pantalla de datos generales |
| Plugin `fis-forms` | Formularios: ver `formularios.md`. No depende de funciones del tema |
| Yoast SEO (gratis) | Título SEO, descripción, canónica, Open Graph, sitemap, datos de la organización |

Cambiar el diseño no debe perder programas, destinos ni solicitudes.

## Tipos de contenido (`fis-core`)
- **`programa`**, jerárquico. Padre = hub (`/programas/idiomas/`), hijo = país (`/programas/idiomas/australia/`). Work and Travel: hijos `spring` y `summer`. Programas de un solo país (Camp Counselor, Pregrados) viven en `/programas/<programa>/`, sin hub.
- **`destino`**: una página por país, `/destinos/<pais>/`.
- Blog: entradas normales (`/blog/`).
- No existen `testimonio`, `evento` ni `convenio`: no hay datos reales y quedaron fuera por ahora.
- Slugs sin tildes ni ñ: `espana`, `canada`, `dubai`.

## Campos (`register_post_meta`, prefijo `fis_`, `show_in_rest`)
**programa:** `fis_destino` (ID), `fis_subtitulo`, `fis_duracion_min`, `fis_duracion_unidad` (semanas|meses|anios), `fis_duracion_opciones`, `fis_duracion_extension`, `fis_temporada_inicio/fin` (mes 1–12), `fis_edad_min/max`, `fis_idioma_nivel`, `fis_permite_trabajar` (si|no|parcial), `fis_vivir`, `fis_incluye`, `fis_requisitos`, `fis_requisitos_migratorios` (listas), `fis_galeria` (IDs), `fis_faq` (pregunta/respuesta).
**destino:** `fis_bandera` (ID), `fis_idioma`, `fis_moneda`, `fis_visa`, `fis_faq`.
Definidos en `fis-core/inc/meta.php`.

## Catálogo
8 programas: Work and Travel, Pasantías pagadas, Idiomas, Diplomados, Maestrías, Au Pair, Camp Counselor, Pregrados.
9 destinos: EE. UU., Canadá, Australia, Nueva Zelanda, Malta, España, Alemania, Holanda, Emiratos Árabes Unidos.
32 páginas de programas = 6 hubs + 24 países + 2 de un solo país, más `/programas/`.

## Menú y URLs
Inicio · Programas ▾ (8, desde el CPT) · Destinos ▾ (9, desde el CPT) · Nosotros · Blog · Contacto · botón **Asesoría gratuita**. Botón flotante de WhatsApp en todas las páginas.
`/`, `/programas/`, `/programas/<programa>/`, `/programas/<programa>/<pais>/`, `/destinos/`, `/destinos/<pais>/`, `/blog/`, `/nosotros/`, `/asesoria-gratuita/`, `/politica-de-privacidad/`, `/terminos/`.
Sin Plataforma, Eventos ni Convenios por ahora.

## Archivos del código
- Tema: `functions.php` carga `inc/`. `inc/setup.php` (soportes, menús, precarga de fuente), `inc/contact.php` (`FIS_EMAIL`, `FIS_WHATSAPP`, `fis_whatsapp_url()`), `inc/sitio-pruebas.php` (desactiva caché solo en el dominio de pruebas).
- Plugin `fis-core`: `fis-core.php`, `inc/post-types.php`, `inc/meta.php`.
- Base heredada que se conserva: `theme.json`, `assets/css/main.css`, `assets/js/main.js`, fuente Rubik, `header.php`, `footer.php`. Se limpió todo lo de la home y el formulario anteriores; si en `main.css` quedan estilos sueltos que no estorban, se dejan.
- Cómo conectaba Zoho el formulario anterior sigue en el historial de git (`parts/formulario-zoho.php`, `page-gracias.php`).

## Pendiente de construir
Ver `plan.md`.
