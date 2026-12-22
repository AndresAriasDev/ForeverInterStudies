# Formularios de Zoho (`ist-forms`)

Las solicitudes las recibe y las gestiona **Zoho CRM**. WordPress no guarda solicitudes, no valida campos y no envía correos.

## Tres formularios
| Tipo | Dónde sale | Ejemplo visual |
|---|---|---|
| `programa` | Programas y `/programas/` | Datos de contacto, programa, destino, temporada y universidad |
| `destino` | Destinos y `/destinos/` | Datos de contacto, destino, programas de ese país y universidad |
| `general` | Inicio; Nosotros y Contacto (pendientes) | Datos de contacto y programa, con "Todavía no sé" |

Cada uno tiene su espacio para pegar el código. Vacío, muestra el ejemplo de `ejemplo.php`: no envía ni guarda nada, y al pulsar el botón lo avisa. **No publicar el sitio con ejemplos**: se perderían contactos. Cuando los tres tengan código, se borra `ejemplo.php`.

## Cómo funciona
- El código que entrega Zoho se pega completo en el menú **Formularios** del admin. Se guarda en la base de datos (opción `ist_forms_zoho`), nunca en el repo, que es público.
- Solo lo editan usuarios que pueden publicar HTML sin filtrar (administrador y editor), porque el código trae scripts.
- `ist_seccion_asesoria()` (`inc/asesoria.php` del tema, ancla `#formulario`) lo muestra en programas, destinos, `/programas/` y `/destinos/`. Sus textos están en **InterStudies → Datos generales**.
- En otra página se muestra con `[ist_formulario]`. El tipo se elige solo; para fijarlo, `[ist_formulario tipo="general"]`.
- Si el plugin está apagado sale un botón de WhatsApp.

## Diseño
"Usar el diseño del sitio" aplica `assets/formulario.css` sobre el HTML de Zoho (clases `zcwf_*`). Si el código es un `iframe`, esos estilos no entran: el diseño se cambia en Zoho. Al pegar el código real hay que revisarlo a 1400, 820 y 375 px.

## Programa y país
- Las listas del formulario que tengan una opción con el nombre del programa o del destino de la página llegan elegidas (`assets/formulario.js`).
- En campos ocultos se puede escribir `{{programa}}`, `{{destino}}` o `{{pagina}}` como valor.

## Qué debe entregar el cliente
El código de los tres formularios web de Zoho CRM, con las opciones de programa y destino escritas como en el sitio, y la página de gracias configurada en Zoho.
