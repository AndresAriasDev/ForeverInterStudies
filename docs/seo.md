# SEO

## Reparto
| Quién | Qué |
|---|---|
| **Yoast SEO gratis** | Título SEO, meta descripción, frase clave, canónica, Open Graph, sitemap, datos de la organización |
| **Código propio** | H1 y jerarquía de encabezados, URLs, enlaces internos automáticos, migas de pan, velocidad, imágenes (`alt`, tamaños, WebP), datos estructurados extra |

El tema y los plugins propios **no** imprimen `<title>`, descripción, canónica ni Open Graph (evita etiquetas duplicadas). Datos estructurados extra (`BreadcrumbList`, `Service`, `FAQPage`) se añaden por los filtros de Yoast, no con un bloque aparte.

## Reglas
- Una palabra clave principal por URL, sin repetirla en otra. Las del catálogo están en el Project (`contexto/10`, sección 5).
- Title ≤ 60 caracteres con " | InterStudies"; meta ≤ 155.
- La palabra clave va en el H1, el primer párrafo, uno o dos H2, el `alt` de la foto principal y el slug.
- El administrador edita título, descripción y frase clave desde Yoast, sin tocar código.
- Blog: `BlogPosting` con autor InterStudies y la categoría en las migas. Sin texto en Yoast, la descripción sale del extracto o de la categoría. Las etiquetas van con `noindex`. Todo por filtros de Yoast (`inc/blog.php`).
- Con `noindex`: `/gracias-asesoria/`, el error 404 y las etiquetas del blog. El tema lo pone por filtros.
- Schema `Service`, no `Course` (no hay instituciones nombradas).
- Todo monto o regla migratoria lleva "según los requisitos vigentes" y se revisa una vez al año.
- Si algo del desarrollo ayuda al SEO (velocidad, enlazado, imágenes, semántica), se hace.

## Duplicar páginas (propuesta por aprobar)
Acción "Duplicar" en `ist-core` (aún no existe). La copia queda en **borrador**, con textos, imágenes, campos y programa padre; **URL y frase clave vacías**; título SEO y descripción salen de la plantilla de Yoast. Conectar los campos propios con el análisis de contenido de Yoast para que cuenten como texto.

## Configurar al instalar
Plantillas de título y descripción de Yoast para programas, destinos y blog. Al publicar en el dominio definitivo, desmarcar "disuadir a los buscadores". Redirecciones 301 desde interstudiescultural.com si se reemplaza ese dominio.
