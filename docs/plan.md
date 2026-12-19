# Plan de construcción (orden propuesto)

Estado: el contenido se está cerrando en el Google Docs. **Los issues de GitHub se crean cuando Jeyk dé por cerrado el plan**, no antes.

| Fase | Qué | Notas |
|---|---|---|
| 0 | Planificar y documentar (Docs, `docs/`, skills) | En curso |
| 1 | Base: limpiar lo heredado (home, formulario y sus archivos), instalar y configurar Yoast, header/footer/menús, botón de WhatsApp, bloques permitidos y roles | Mantener el estilo base. `inc/contact.php` es la única fuente de contacto |
| 2 | `ist-core`: CPT, campos, relaciones, cajas de edición, Duplicar, Datos generales | Piloto con Idiomas en Australia |
| 3 | Plantillas: programa-país, hub, destino, listados | Ver `plantillas.md` |
| 4 | Inicio, Nosotros, Contacto, Blog | Textos en el Google Docs |
| 5 | `ist-forms`: pantalla para pegar el formulario de Zoho | Ver `formularios.md` |
| 6 | Carga de contenido (orden: reescrituras obligatorias, Work and Travel y Pasantías, resto de Idiomas, Diplomados, Maestrías, destinos) | Fotos reales y textos legales los entrega el cliente |
| 7 | Copiar/Pegar contenido, rendimiento, redirecciones 301, hosting definitivo | |

## Entorno
Todo se trabaja y prueba en local (WSL, `~/proyectos/foreverinterstudies`; repo `github.com/AndresAriasDev/ForeverInterStudies`). Sin conexión SFTP. Para subir al hosting se usa **All-in-One WP Migration** (sitio completo). Una importación reemplaza todo el sitio de destino, así que **una vez publicado y recibiendo solicitudes no se importa encima**: se perderían las solicitudes guardadas y cualquier cambio hecho allá. Después del lanzamiento, los cambios de código se suben de otra forma.

## Pendiente del cliente
Fotos reales con autorización · política de privacidad y términos · formulario web de Zoho · manual de marca y logo SVG · redes y dirección.
