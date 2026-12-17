# Formularios

Tres formularios, cada uno con su propio shortcode. Comparten el diseño, los campos base y el lugar donde llegan las solicitudes.

[fis_form_programa]: aparece en las páginas de programas. Ya sabe qué programa y qué país está viendo la persona.  
[fis_form_destino]: aparece en las páginas de países. La persona elige entre los programas disponibles en ese país.  
[fis_form_general]: aparece en Inicio, Nosotros, Blog y Contacto. La persona elige programa o marca "Todavía no sé".

Meta: que se llene en menos de un minuto. Cuatro campos y un selector como máximo.

## 1. Campos de los tres formularios

Nombre y apellido (obligatorio). Ejemplo: María Torres  
WhatsApp (obligatorio). Ejemplo: 09X XXX XXXX  
Correo electrónico (obligatorio). Ejemplo: tucorreo@ejemplo.com  
¿Cuándo te gustaría viajar? (obligatorio). Opciones: En los próximos 6 meses · En 6 a 12 meses · En más de un año · Todavía no sé  
Casilla (obligatoria): Acepto la política de privacidad y que InterStudies me contacte.

No se pide: cédula, fecha de nacimiento, presupuesto, documentos ni mensaje. Eso se conversa en la asesoría.

## 2. Formulario Programa

EN LA FICHA DE UN PAÍS (ejemplo: Inglés en Australia)  
Título: Pide tu asesoría sobre [programa en país]  
Texto: Te decimos qué requisitos ya cumples, cuáles te faltan y qué sigue. Gratis y sin compromiso.  
Selector: ninguno. El programa y el país ya vienen puestos.  
Botón: Quiero mi asesoría gratuita

EN LA PÁGINA GENERAL DE UN PROGRAMA (ejemplo: Idiomas)  
Título: Pide tu asesoría sobre [programa]  
Selector: ¿A qué país te gustaría ir? Muestra solo los países de ese programa y "Todavía no sé".  
En Work and Travel el selector pregunta por la temporada: Spring · Summer · Todavía no sé.  
Camp Counselor y Pregrados tienen un solo país, así que no llevan selector.

Sin preguntas extra: los estudios, el nivel de idioma y la experiencia los conversa el asesor en la primera llamada.

## 3. Formulario Destino

Título: ¿Quieres ir a [país]?  
Texto: Elige qué te gustaría hacer ahí y un asesor te escribe con los siguientes pasos.  
Selector: ¿Qué te gustaría hacer en [país]?  
Botón: Quiero mi asesoría gratuita

OPCIONES DEL SELECTOR SEGÚN EL PAÍS  
Estados Unidos: Work and Travel · Pasantías pagadas · Idiomas · Diplomados · Maestrías · Au Pair · Camp Counselor  
Canadá: Idiomas · Diplomados · Maestrías  
Australia: Idiomas · Diplomados · Maestrías  
España: Pregrados · Maestrías · Pasantías  
Alemania: Idiomas · Maestrías · Au Pair  
Nueva Zelanda: Idiomas · Diplomados  
Emiratos Árabes Unidos: Pasantías pagadas · Idiomas  
Malta: sin selector, ya viene puesto Idiomas  
Holanda: sin selector, ya viene puesto Au Pair  
Todos los selectores terminan con "Todavía no sé".

La lista se llena sola desde los programas publicados. Si se agrega o se quita un programa en un país, el formulario cambia sin tocarlo.

## 4. Formulario General

Título: Tu próximo destino empieza con una conversación  
Texto: Déjanos tus datos y un asesor te escribe para ayudarte a elegir tu programa. Gratis y sin compromiso.  
Selector: ¿Qué programa te interesa? Los ocho programas y "Todavía no sé".  
Botón: Quiero mi asesoría gratuita

El país no se pregunta aquí, para no sumar otro selector. Lo conversa el asesor.

## 5. Dónde va en la página

El formulario está visible en la misma página. No se abre en otra ni en una ventana emergente.  
Los botones de asesoría de la página bajan hasta él.  
Va al final, después de los requisitos y las preguntas frecuentes.  
En celular, una barra fija abajo con dos botones: Pedir asesoría · WhatsApp.

## 6. Mensajes y qué pasa al enviar

Enviado: lleva a la página de gracias (pestaña Contacto y textos generales).  
Error general: No pudimos enviar tus datos. Intenta de nuevo o escríbenos por WhatsApp.  
Errores por campo: Escribe tu nombre · Revisa tu número de WhatsApp · Revisa tu correo · Elige una opción · Acepta la política de privacidad para continuar

LO QUE RECIBE INTERSTUDIES  
Datos de la persona, programa, país, página desde donde escribió, fecha y hora.  
La solicitud se guarda en el panel de WordPress y además llega por correo a info@interstudiescultural.com.  
Cuando haya CRM, se conecta en un solo lugar y los tres formularios siguen igual.

## 7. Notas para desarrollo

• Tres shortcodes en el plugin fis-forms (sección 8): [fis_form_programa], [fis_form_destino] y [fis_form_general]. Por dentro comparten el mismo código para validar, guardar y enviar.  
• El programa y el país salen de la página donde está el formulario. Las opciones se arman en el servidor.  
• Sin plugins de formularios ni librerías. JavaScript mínimo para validar y enviar. También funciona sin JavaScript.  
• Contra el spam: campo trampa invisible y límite de envíos. Sin captcha externo.  
• Los datos se validan otra vez en el servidor. Solo los ven los usuarios autorizados de WordPress.  
• Se mide cada envío por programa, país y formulario.

## 8. El plugin de formularios: fis-forms

Los formularios van en un plugin propio, separado de fis-core. Así se pueden cambiar, actualizar o apagar sin tocar los programas ni los destinos.

QUÉ HACE CADA PIEZA  
fis-core: programas, destinos y la relación entre ellos.  
fis-forms: los tres shortcodes, la validación, el antispam, las solicitudes guardadas, los correos y el CRM.  
Tema: colores y tipografía. Los formularios los toman para verse igual que el sitio.

MENÚ EN WORDPRESS: FORMULARIOS  
Solicitudes: lista con nombre, WhatsApp, correo, programa, país, formulario, página y fecha. Se puede buscar, filtrar y exportar a Excel (CSV).  
Estado de cada solicitud: Nueva · Contactada · Cerrada.  
Ajustes: correos que reciben las solicitudes, número de WhatsApp, página de gracias y textos de los mensajes.  
CRM: Zoho CRM. Las solicitudes del sitio oficial se envían a Zoho CRM.\\n\\nCÓMO SE TRABAJA ZOHO\\n• Primero se construyen los tres formularios en local, con el diseño final, sus validaciones y sus mensajes. Así se ven y se prueban sin depender de Zoho.\\n• Con el diseño aprobado, se reemplaza el envío por el código de Zoho. Los campos y el aspecto no cambian.\\n• Los datos de conexión se guardan en los Ajustes del plugin, nunca dentro del código.\\n\\nQUÉ SE ENVÍA A ZOHO\\nNombre y apellido, WhatsApp, correo, cuándo viajar, programa, país, formulario de origen y página desde donde escribió.\\n\\nQUÉ SE MANTIENE\\n• La solicitud se guarda primero en WordPress y después se envía a Zoho. Si Zoho falla, el contacto no se pierde.\\n• El correo a info@interstudiescultural.com sigue llegando.\\n\\nQUÉ DEBE ENTREGAR EL CLIENTE\\nEl formulario web de Zoho: el código y los nombres de sus campos.

CÓMO SE CONECTA CON FIS-CORE  
• Lee de fis-core qué programas hay en cada país. No guarda una copia de esa lista.  
• Si fis-core está apagado, el formulario sigue funcionando sin selector, para no perder contactos.  
• No depende de funciones del tema. El correo y el WhatsApp salen de sus propios ajustes.  
• Primero guarda la solicitud y después envía el correo. Si el correo falla, el contacto no se pierde.

DECISIONES: las solicitudes llegan a info@interstudiescultural.com. Se puede cambiar en Ajustes.  
• La persona recibe un correo corto: Recibimos tus datos. Un asesor te escribirá por WhatsApp o correo.  
• Los datos se guardan 24 meses y después se borran. La política de privacidad lo dice.  
• Las ven los administradores y un rol Asesor, que solo entra a ese menú.