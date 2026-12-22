# Administración del contenido

**Meta:** una persona no técnica cambia el contenido importante desde el admin de WordPress, sin depender de un desarrollador. Diseño y orden de secciones son fijos: no se pueden romper. Los colores de la marca solo los cambia el administrador.

## Qué se edita y dónde
| Contenido | Pantalla | Cómo |
|---|---|---|
| Programas y países | Ficha de cada `programa` | Una pantalla con pestañas: Portada, Listas, Más información, Preguntas, Fotos |
| Destinos | Ficha de cada `destino` | Pestañas: Portada, Datos del país, Más información, Preguntas, Fotos |
| Inicio | Páginas → Inicio | Pestañas, en el orden de la página |
| Datos generales | Menú **InterStudies → Datos generales** | WhatsApp, correo, redes, pie de página, bloques globales (p. ej. "Cómo te acompañamos") |
| Página Programas | Menú **InterStudies → Página Programas** | Portada (hasta seis fotos de fondo), título de los programas, razones y preguntas |
| Página Destinos | Menú **InterStudies → Página Destinos** | Portada, cómo elegir, galería, preguntas y título del formulario |
| Página Nosotros | Menú **InterStudies → Página Nosotros** | Portada, historia, qué puedes esperar, misión y visión, países, oficina y formulario. Cifras, equipo y testimonios son opcionales |
| Página Blog | Menú **InterStudies → Página Blog** | Título y descripción, invitación al final de cada artículo y título del formulario |
| Página Contacto | Menú **InterStudies → Página Contacto** | Portada, formas de contacto, horario, preguntas y formulario |
| Página Gracias | Menú **InterStudies → Página Gracias** | Confirmación, botones y título de los artículos |
| Página de error 404 | Menú **InterStudies → Página de error 404** | Título, texto, accesos y botón |
| Artículos del blog | Entradas | Editor de bloques limitado a los que cubre el diseño (`ist-core/inc/blog.php`) |
| SEO | Caja de Yoast en cada página | Título, descripción, frase clave |
| Formularios | Menú Formularios: pegar el código de Zoho | Ver `formularios.md` |

**Lo repetido se escribe una vez** (datos de contacto, "Cómo te acompañamos") y se muestra donde corresponda.
Las pestañas y campos se hacen en PHP, sin compilación (D24). Programas y destinos no usan el editor de bloques: el texto de entrada es un campo más y se guarda en el contenido de la entrada.

## Qué no se puede cambiar
Orden de secciones, estructura de plantillas, tipografías, tamaños. Los colores, solo el administrador desde Apariencia → Personalizar → Colores de la marca. Bloques core permitidos: párrafo, encabezado h2–h4, lista, imagen, cita, botones, separador, tabla, YouTube diferido. El resto se oculta.

## Roles
Administrador: Jeyk. Editor: cliente, sin acceso a temas, plugins ni ajustes técnicos.

## Copiar contenido / Pegar contenido (propuesta por aprobar)
Para que el cliente pida cambios a Claude sin tocar código:
1. En la ficha o página, botón **Copiar contenido**: genera un texto plano con los campos y sus nombres.
2. El cliente lo pega en Claude y pide el cambio ("hazlo más corto", "corrige la ortografía").
3. Pega el resultado en **Pegar contenido**.
4. WordPress valida los nombres de los campos, **muestra qué cambia** y guarda al confirmar. Queda en revisiones para volver atrás.
Formato: bloques `### nombre_del_campo` seguidos del texto. Solo texto plano, listas con `- `, nunca HTML, PHP ni código. Campos desconocidos se rechazan. Todo se sanea al guardar.
