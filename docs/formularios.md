# Formulario de Zoho (`ist-forms`)

Las solicitudes las recibe y las gestiona **Zoho CRM**. WordPress no guarda solicitudes, no valida campos y no envía correos.

## Cómo funciona
- El código que entrega Zoho se pega completo en el menú **Formulario** del admin. Se guarda en la base de datos (opción `ist_forms_zoho`), nunca en el repo, que es público.
- Solo lo editan usuarios que pueden publicar HTML sin filtrar (administrador y editor), porque el código trae scripts.
- `ist_seccion_asesoria()` (`inc/asesoria.php` del tema, ancla `#formulario`) lo muestra en programas, destinos, `/programas/` y `/destinos/`. Sus textos están en **InterStudies → Datos generales**.
- En otra página se muestra con `[ist_formulario]`.
- Sin código pegado sale un botón de WhatsApp, y quien puede pegarlo ve un aviso.

## Diseño
"Usar el diseño del sitio" aplica `assets/formulario.css` sobre el HTML de Zoho (clases `zcwf_*`). Si el código es un `iframe`, esos estilos no entran: el diseño se cambia en Zoho. Al pegar el código real hay que revisarlo a 1400, 820 y 375 px.

## Programa y país
- Las listas del formulario que tengan una opción con el nombre del programa o del destino de la página llegan elegidas (`assets/formulario.js`).
- En campos ocultos se puede escribir `{{programa}}`, `{{destino}}` o `{{pagina}}` como valor.

## Qué debe entregar el cliente
El código del formulario web de Zoho CRM, con las opciones de programa y destino escritas como en el sitio, y la página de gracias configurada en Zoho.
