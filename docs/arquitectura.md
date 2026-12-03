# Arquitectura

## Tipos de contenido (plugin `fis-core`)
- **`programa`** — jerárquico. Padre = hub (`/programas/idiomas/`), hijo = país (`/programas/idiomas/australia/`).
  Programas de un solo país (Camp Counselor, Pregrados) viven en `/programas/<programa>/`, sin hub.
- **`destino`** — una página por país: `/destinos/<pais>/`.
- Slugs sin tildes ni ñ: `espana`, `canada`, `dubai`.

## Campos (`register_post_meta`, prefijo `fis_`)
**programa:** `fis_destino` (ID), `fis_subtitulo`, `fis_duracion_min`, `fis_duracion_unidad` (semanas|meses|anios), `fis_duracion_opciones`, `fis_duracion_extension`, `fis_temporada_inicio/fin` (mes 1–12), `fis_edad_min/max`, `fis_idioma_nivel`, `fis_permite_trabajar` (si|no|parcial), `fis_vivir`, `fis_incluye`, `fis_requisitos`, `fis_requisitos_migratorios` (listas), `fis_galeria` (IDs), `fis_faq` (pregunta/respuesta).
**destino:** `fis_bandera` (ID), `fis_idioma`, `fis_moneda`, `fis_visa`, `fis_faq`.
Definidos en `wp-content/plugins/fis-core/inc/meta.php`.

## Catálogo
8 programas (Work and Travel, Pasantías, Idiomas, Diplomados, Maestrías, Au Pair, Camp Counselor, Pregrados) y 9 destinos (EE. UU., Canadá, Australia, Nueva Zelanda, Malta, España, Alemania, Holanda, Emiratos).

## Tema
- Plantillas PHP + `theme.json` (versión 3). `front-page.php` es la landing/home temporal.
- Contacto centralizado en `inc/contact.php` (`FIS_EMAIL`, `FIS_WHATSAPP`, `fis_whatsapp_url()`).

## Pendiente de construir
Plantilla de página programa-país y de hub, bloques propios, formulario de asesoría, schema JSON-LD (`BreadcrumbList`, `Service`, `FAQPage`) en el plugin.
