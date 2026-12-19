# Formularios (`ist-forms`)

## Un solo formulario
`[ist_formulario]` sirve para todo el sitio y acepta `titulo` y `boton`. En un programa llega con el programa (y el país) elegido; en un destino, con el destino elegido; en el resto, vacío.

La sección "Asesoría gratuita" (`inc/asesoria.php` del tema, ancla `#formulario`) lo muestra en programas, destinos, `/programas/` y `/destinos/`. Sus textos están en **InterStudies → Datos generales**.

## Campos
Se editan en **Formularios → Formulario**: nombre, texto de ejemplo, orden, mostrar, obligatorio, ancho y opciones; también se añaden campos de texto o de lista. Nombre, WhatsApp y correo no se pueden ocultar. Los campos base están en `inc/campos.php`; lo guardado vive en la opción `ist_forms_formulario`. De fábrica:
- Obligatorios: nombre, apellidos, WhatsApp, correo, programa (incluye "Todavía no sé") y casilla de consentimiento.
- Opcionales: destino, temporada y universidad o institución.
- Sin cédula, nacimiento, presupuesto, documentos ni mensaje.

Programas y destinos se leen de `ist-core`. Si está apagado, el formulario sigue sin esos campos. El enlace a la política de privacidad sale solo cuando esa página está publicada.

## Cómo funciona
- **Guarda primero y envía después.** Si el correo falla, la solicitud queda guardada y lo avisa en su ficha.
- Funciona sin JavaScript. Con JavaScript valida campo por campo y no recarga la página.
- Antispam: nonce (si venció por la caché, se renueva solo), campo trampa y máximo 15 envíos cada 10 minutos por conexión.
- Menú **Formularios** en el admin: Solicitudes (buscar, filtrar por estado y programa, exportar CSV; estado Nueva, Contactada o Cerrada) y Ajustes (correos que reciben, mensajes, página de gracias, correo de confirmación).
- Rol **Asesor**: solo ve las solicitudes. Se crea al activar el plugin.
- El aviso llega por defecto al correo de `inc/contact.php`.

## Pendiente
- Borrado automático a los 24 meses.
- Medir los envíos por programa y país.

## Zoho CRM
Las solicitudes van a Zoho CRM (formulario web). Orden de trabajo:
1. Construir el formulario **en local**, con diseño final, validación y mensajes, sin depender de Zoho. Hecho.
2. Con el diseño aprobado, enviar cada solicitud a Zoho desde la acción `ist_forms_solicitud_guardada`, que corre después de guardarla. Campos y aspecto no cambian.
3. Datos de conexión en Ajustes del plugin, nunca en el código ni en el repo (es público).
4. Enviar a Zoho: nombre, apellidos, WhatsApp, correo, programa, destino, temporada, universidad y página de origen y los campos añadidos.
El cliente debe entregar el formulario web de Zoho (código y nombres de campos).
