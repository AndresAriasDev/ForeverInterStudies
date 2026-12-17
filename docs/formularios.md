# Formularios (`fis-forms`)

## Tres shortcodes
| Shortcode | Dónde | Selector |
|---|---|---|
| `[fis_form_programa]` | Programas y países | Ninguno: ya sabe programa y país |
| `[fis_form_destino]` | Destinos | Programas disponibles en ese país |
| `[fis_form_general]` | Inicio, Nosotros, Blog, Contacto | Programa, o "Todavía no sé" |

Por dentro comparten el mismo código para validar, guardar y enviar.

## Campos
Nombre y apellido · WhatsApp · correo · ¿Cuándo te gustaría viajar? (En los próximos 6 meses · En 6 a 12 meses · En más de un año · Todavía no sé) · casilla de privacidad. **Todos obligatorios. Sin preguntas opcionales** (las hace el asesor). Máximo un selector. Sin cédula, nacimiento, presupuesto, documentos ni mensaje.

## Cómo funciona
- Las opciones del selector se arman en el servidor leyendo `fis-core`. Si `fis-core` está apagado, el formulario sigue sin selector.
- **Guarda primero y envía después.** Si el correo o Zoho fallan, el contacto no se pierde.
- Antispam: campo trampa + límite de envíos. Sin captcha externo ni librerías.
- Menú "Formularios" en el admin: Solicitudes (buscar, filtrar, exportar CSV; estado Nueva, Contactada, Cerrada), Ajustes (correos, WhatsApp, página de gracias, textos de mensajes, datos de Zoho).
- Rol "Asesor": solo ve ese menú.
- Correo de solicitudes a info@interstudiescultural.com. Correo corto de confirmación a la persona. Datos se guardan 24 meses.
- Medir cada envío por programa, país y formulario.

## Zoho CRM
Las solicitudes van a Zoho CRM (formulario web). Orden de trabajo:
1. Construir los tres formularios **en local**, con diseño final, validación y mensajes, sin depender de Zoho.
2. Con el diseño aprobado, **reemplazar el envío** por el código de Zoho. Campos y aspecto no cambian.
3. Datos de conexión en Ajustes del plugin, nunca en el código ni en el repo (es público).
4. Enviar a Zoho: nombre y apellido, WhatsApp, correo, cuándo viajar, programa, país, formulario de origen y página.
El cliente debe entregar el formulario web de Zoho (código y nombres de campos).
