# Decisiones técnicas

| Decisión | Motivo |
|---|---|
| Sin Divi, Elementor ni constructores | Velocidad y control del código |
| Tema (diseño) + plugin (datos) separados | Cambiar de diseño sin perder tipos de contenido ni campos |
| Sin ACF; `register_post_meta()` | Sin licencias ni dependencias |
| CSS puro + `theme.json`; JS vanilla | Peso mínimo |
| Sin Node ni compilación (D24) | Lo que está en el repo es lo que corre en el servidor |
| CPT `programa` jerárquico | Una URL por intención de búsqueda; hubs y países sin competir |
| Schema `Service`, no `Course` | Google exige la institución; el cliente aún no las nombra |
| Entorno: WSL + GitHub + SFTP al sitio temporal (D23) | Hostinger accesible por FTP; un solo entorno |
| Caché desactivada en el dominio de pruebas (`inc/sitio-pruebas.php`); `?ver=` de CSS/JS por `filemtime()` | El plugin y la caché de LiteSpeed de Hostinger ocultaban los archivos recién subidos por SFTP; el `?ver=` fijo tampoco cambiaba con cada subida |
| Verificación visual en local (Local/LocalWP) antes de subir por SFTP; el sitio temporal sigue siendo solo `wp-content` vía SFTP, nunca un import completo | La caché de LiteSpeed de Hostinger hacía dudar si un cambio sí se había aplicado en cada subida; local da feedback inmediato sin esa caché. Un import completo del sitio arriesga pisar contenido o configuración que staging ya tiene y local no; local tampoco reproduce el comportamiento real de LiteSpeed, así que staging sigue siendo la prueba final |
| Solo español, texto en "tú" | Mercado Ecuador |
| Galería de la home: `<dialog>` nativo para el visor de fotos (sin librería de lightbox); columnas flex en vez de masonry calculado por JS | El navegador ya resuelve el modal (foco, `Esc`, backdrop) y el reparto en 3 columnas; menos JS, más rápido |
| Formulario de asesoría: Web-to-Lead de Zoho CRM con marcado propio (`parts/formulario-zoho.php`); scripts de Zoho cargados al acercarse al formulario; tras enviar, Zoho redirige a `/gracias/` (`page-gracias.php`, noindex) | Los leads deben llegar al CRM del cliente. Se conserva el diseño del sitio sin el CSS de Zoho y los scripts externos no pesan en la carga inicial |


El registro completo, con fechas, está en el Project de documentación del proyecto (`contexto/06-pendientes-y-decisiones.md`).
