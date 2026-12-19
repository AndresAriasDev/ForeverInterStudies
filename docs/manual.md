# Manual del sitio InterStudies

Guía para la persona que administre o continúe este proyecto. Describe **lo que ya está hecho y cómo se usa**. Se actualiza con cada tarea.

- Si vas a **cambiar cosas desde WordPress**, lee la parte 1. No necesitas saber programar.
- Si vas a **tocar el código**, lee la parte 2.

---

# Parte 1. Uso diario, desde WordPress

Se entra por `https://<dominio>/wp-admin`. Los accesos no se guardan en este repositorio: pídelos al responsable del proyecto.

## Cambiar el logo
1. **Apariencia → Personalizar → Identidad del sitio**.
2. **Logo**: el del header, sobre fondo blanco.
3. **Logo claro para el footer**: el del pie de página, sobre fondo azul.
4. **Publicar**.

## Cambiar los colores de la marca
1. **Apariencia → Personalizar → Colores de la marca** (solo administradores).
2. Elige el color. Se aplica en todo el sitio: botones, títulos, íconos, header y footer.
3. **Publicar**. Para volver al original, usa **Por defecto** en ese color.

Después de cambiar un color, revisa que los textos se sigan leyendo bien sobre su fondo.

## Editar un programa
1. **Programas** en el menú de la izquierda. Los de un país están dentro de su programa: *Idiomas → Inglés en Australia*.
2. Arriba va el **nombre del programa**, que sale en los menús y las tarjetas. No es el título de la página.
3. Todo lo demás está en pestañas, en el orden de la página:

| Pestaña | Qué tiene |
|---|---|
| Portada | Título grande, texto de entrada, datos del pase de abordar, botón y país |
| Listas | Lo que ganas, Qué incluye, Requisitos y Requisitos migratorios. Un punto por línea |
| Más información | Bloques para lo que no cabe en las otras: áreas, comparar países, modalidades |
| Duración | Duración fija y fechas, o mínima, más elegida y extensión. Llena solo las que apliquen |
| Preguntas | Preguntas frecuentes |
| Fotos | Cada espacio de foto, con su nombre |

4. **Actualizar**. Guarda todas las pestañas a la vez. Una sección que dejes vacía no se muestra.

En **Más información**, cada bloque lleva título, descripción y los elementos que quieras. Un elemento tiene ícono, nombre, detalle y, si hace falta, los países donde aplica separados por comas, con botones para añadir, quitar y ordenar. El diseño se elige solo:

| Qué llenas | Cómo sale |
|---|---|
| Nombre y detalle, hasta 3 elementos | Columnas para comparar. Con ` · ` entre los datos, cada dato sale en su línea |
| Nombre y detalle, 4 o más | Filas, como una tabla |
| Solo nombres | Lista con íconos |
| Algún elemento con países | Fichas con ícono, texto y las banderas de esos países |
| Dos elementos, cada uno con dos o más líneas `Rótulo: dato` en el detalle | Comparación de dos columnas con los rótulos al centro. Usa los mismos rótulos en las dos opciones para que queden en la misma fila. La línea sin rótulo sale como frase de entrada |

El ícono es opcional: en Automático sale un check, o la bandera si el nombre es igual al de un destino (por ejemplo, España). Estos bloques son informativos y no llevan fotos: las tarjetas con foto se reservan para lo que lleva a otra página. El fondo de los bloques se alterna entre claro y blanco.

En los programas principales (sin Superior), Portada tiene también las casillas del filtro de la página Programas y el **título y la descripción de la sección de opciones**, que salen sobre las tarjetas de los países. Si los dejas vacíos, sale un texto general. En los destinos, los mismos campos cambian el texto que va sobre sus programas.

En el **título grande**, lo que pongas entre asteriscos sale resaltado en naranja: `Estudiar inglés y *trabajar en Australia*`. La etiqueta de arriba del título es el nombre del programa padre.

El header es un pase de abordar que se arma solo: el país sale del campo **País**, los datos salen de **Datos del pase de abordar** y la foto es la **Foto principal** de la pestaña Fotos (sin foto, el pase sale igual).

## Poner fotos
En la ficha de cada programa o destino está la pestaña **Fotos**. Cada espacio tiene su nombre: pulsa **Elegir foto**, escoge la imagen y al final **Actualizar**.

| Espacio | Dónde sale |
|---|---|
| Foto principal | Dentro del pase de abordar |
| Polaroid izquierda y derecha | Asomadas detrás del pase. Al pasar el cursor, la foto viene al frente |
| Junto a "Lo que ganas" / "Requisitos" | Al lado de esa lista (arriba de ella en móvil) |
| Junto a "Para quién es" | Solo en destinos, al lado de ese texto |
| Así se vive: grande y 2 a 5 | Mosaico de fotos; en móvil, carrusel. Al abrir una, se pasa a las demás con flechas, teclado o el dedo. El título y la descripción se escriben debajo, en la misma pestaña |
| Foto de la tarjeta | Grande, en las tarjetas de opciones y en los listados de programas y destinos. Se recorta a 4:3 (horizontal), dando prioridad a la parte de arriba: mejor una foto horizontal, o vertical con la cara en la mitad superior |

Un espacio sin foto no se muestra. Ninguna foto se coloca sola. Usa fotos reales y con permiso de las personas que salen.

## Crear un programa nuevo o un país nuevo
- **Programa nuevo:** Programas → Añadir programa. Al publicarlo aparece solo en el menú, en el footer y en `/programas/`.
- **País dentro de un programa:** créalo igual y en **Atributos de página → Superior** elige el programa. En el campo **País** elige el destino, para que salga también en la página de ese destino.
- El orden en el menú se cambia con **Atributos de página → Orden** (en destinos, **Atributos de entrada**) (0 va primero).

## Editar un destino
**Destinos →** el país. Funciona igual, con las pestañas Portada, Datos del país, Más información, Preguntas y Fotos. La bandera sale sola para los nueve países actuales; una bandera nueva la agrega un desarrollador en `assets/img/banderas/`.

## Textos que se repiten
**InterStudies** en el menú de la izquierda (Datos generales): "Cómo te acompañamos", el título y la invitación de las preguntas frecuentes, la sección del formulario, y los títulos de las páginas Programas y Destinos. Se escriben una vez y cambian en todas las páginas.

En "Cómo te acompañamos", cada paso va en una línea: `Evaluación de perfil: Revisamos tu perfil académico`. Lo que está antes de los dos puntos sale como título. Puedes añadir o quitar pasos; el último sale resaltado.

Las preguntas se escriben en la pestaña **Preguntas** de cada programa o destino. El botón de la invitación baja al formulario.

## Solicitudes del formulario
Cada envío queda en **Formularios → Solicitudes** y avisa por correo. Entra en una solicitud para ver los datos, abrir el WhatsApp de la persona y cambiar el estado (Nueva, Contactada, Cerrada). **Exportar todas (CSV)** las descarga para Excel.

- **Formularios → Formulario:** campos, opciones, título y botón, con vista previa. Ahí se añaden o esconden campos.
- **Formularios → Ajustes:** correos que reciben el aviso, mensajes, página de gracias y correo de confirmación.
- **InterStudies → Datos generales:** título, descripción y pasos que van al lado del formulario.
- A quien solo atiende solicitudes, créale un usuario con el perfil **Asesor**.
- Para poner el formulario en otra página, escribe `[ist_formulario]` en un bloque Shortcode.
- En el hosting, haz un envío de prueba y confirma que el correo llega. Si no llega, hay que configurar el envío por SMTP.

## SEO de una página
El título y la descripción que salen en Google se editan con **Yoast SEO**, en la caja de Yoast debajo del contenido de cada página. El tema no los escribe por su cuenta.

## Páginas legales
El footer muestra **Política de privacidad** y **Términos y condiciones** solo cuando existen y están publicadas con estas direcciones:
- `/politica-de-privacidad/`
- `/terminos/`

## Lo que todavía se cambia desde el código
Esto aún no tiene pantalla en WordPress. Hay que pedírselo a un desarrollador (ver parte 2):

| Qué | Archivo, dentro de `wp-content/themes/interstudies/` |
|---|---|
| Correo, WhatsApp, dirección, enlace del mapa | `inc/contact.php` |
| Opciones fijas del menú (Nosotros, Blog). Programas y Destinos salen solos | `inc/menu.php` |
| Texto y columnas del footer, mensaje del WhatsApp flotante | `footer.php` |
| Textos de la página de error 404 | `404.php` |
| Pixel de Meta y Google Tag Manager | `header.php` |

**Apariencia → Menús** todavía no controla el header ni el footer: cambiar algo ahí no se verá en el sitio.

---

# Parte 2. Para desarrolladores

## Qué es
WordPress con tema propio. Sin Divi, sin Elementor, sin ACF, sin Node y sin compilación. PHP 8.2+, CSS puro, JavaScript sin librerías. La prioridad es que cargue rápido.

## Dónde está cada cosa

| Carpeta o archivo | Qué contiene |
|---|---|
| `wp-content/themes/interstudies/` | El diseño: plantillas, CSS, JS |
| `wp-content/plugins/ist-core/` | El contenido: tipos `programa` y `destino` y sus campos |
| `docs/` | Documentación. Arquitectura en `arquitectura.md`, decisiones en `decisiones.md` |
| `docs/textos/` | Textos aprobados de cada página. No se inventa ni se reescribe copy |
| `CLAUDE.md` | Reglas de trabajo del proyecto |

Dentro del tema:

| Archivo | Para qué |
|---|---|
| `header.php`, `footer.php` | Cabecera y pie de todas las páginas |
| `404.php` | Página de error |
| `index.php` | Plantilla de respaldo |
| `theme.json` | Paleta, tipografía y ancho de contenido |
| `assets/css/main.css` | Estilos de todo el sitio |
| `assets/css/paginas.css` | Estilos que solo cargan en programas y destinos |
| `assets/js/main.js` | Menú: desplegables, menú móvil y ocultar al hacer scroll |
| `assets/img/banderas/` | Banderas del menú. El nombre del SVG es el slug del destino |
| `inc/setup.php` | Carga de CSS/JS, soportes del tema, logo del footer |
| `inc/colores.php` | Colores editables desde Personalizar |
| `inc/contact.php` | Datos de contacto, en un solo lugar |
| `inc/menu.php` | Elementos del menú, con Programas y Destinos leídos de WordPress. El footer usa lo mismo |
| `inc/paginas.php` | Piezas compartidas por las páginas de programa y destino |
| `single-*.php`, `archive-*.php` | Plantillas de programa, destino y sus listados |
| `inc/sitio-pruebas.php` | Apaga la caché solo en dominios `hostingersite.com` |

## Trabajar en local
1. Crea un sitio en [LocalWP](https://localwp.com) con PHP 8.2.
2. Clona el repositorio. Solo versiona el tema, el plugin y la documentación; WordPress no está en git.
3. Copia `wp-content/themes/interstudies` y `wp-content/plugins/ist-core` al sitio de LocalWP (o enlázalos).
4. Activa el tema **InterStudies**, el plugin propio y **Yoast SEO**.

Si trabajas con copias en lugar de enlaces, recuerda volver a copiar después de cada cambio o no lo verás.

## Flujo de una tarea
1. Cada tarea es un issue de GitHub.
2. Rama `<tipo>/<número>-<tema>` desde `main`. Nunca se trabaja sobre `main`.
3. Commits con `Refs #n`, PR con `Closes #n`. Un PR por issue.
4. Se prueba en local, en PC y en móvil.
5. Si la tarea cambia algo de lo que cuenta este manual, el manual se actualiza en el mismo PR.

## Reglas
- El repositorio es **público**: nunca subas contraseñas, claves ni credenciales.
- Sin comentarios dentro del código.
- Prefijos `ist_` en PHP e `ist-` en CSS, handles y archivos.
- Escapar la salida y sanear la entrada.
- El tema no imprime título, descripción, canónica ni Open Graph: lo hace Yoast.
- No quitar el Pixel de Meta ni GTM de `header.php`.
- No mostrar secciones sin datos reales: nada de cifras, testimonios o fotos inventadas.

## Componentes de diseño
Antes de crear un estilo nuevo, revisa si ya existe en `main.css`:

| Clase | Qué es |
|---|---|
| `.btn`, `.btn--secundario`, `.btn--terciario` | Botón principal, azul y de contorno |
| `.btn--compacto` | Botón más pequeño, el del header |
| `.section`, `.section--arena`, `.section--oscura` | Secciones: blanca, fondo suave y oscura |
| `.wrap` | Contenedor de 1180 px |
| `.cabecera`, `.etiqueta`, `.lead` | Encabezado de sección, etiqueta con ruta de avión, párrafo de entrada |
| `.resalte` | Palabras de un título destacadas en naranja |
| `.botones`, `.grilla`, `.tarjeta` | Grupo de botones, rejilla y tarjeta |
| `.opciones`, `.opcion` | Tarjetas con foto que enlazan a un programa o destino. Se pintan con `ist_opciones()`; la sección con título, con `ist_seccion_opciones()` (`inc/paginas.php`) |
| `.carrusel` + `data-carrusel` | Convierte cualquier grupo de elementos en carrusel en móvil, con flechas y contador (`assets/js/carrusel.js`) |
| `data-galeria` | Abre en grande las fotos enlazadas que contiene, con flechas, teclado, contador y desplazamiento con el dedo (`assets/js/visor.js`) |
| `ist_seccion_acompanamos()` | Pasos de "Cómo te acompañamos" con la ruta punteada (`inc/pasos.php`, `assets/css/pasos.css`). Para usarla en otra plantilla, llámala y agrega esa página a la condición que carga el CSS |
| `.info`, `.info--lista`, `.info--columnas`, `.info--filas`, `.info--fichas`, `.duo` | Bloques de Más información: solo texto e ícono, nunca con aspecto de enlace |
| `.lista-check` | Lista con checks |
| `.acordeon` | Preguntas frecuentes, con `<details name="...">` |
| `.boleto` | Invitación con forma de boleto, debajo de las preguntas |

Los espacios salen de las variables `--ist-espacio-*`. Los colores de marca se usan siempre por variable (`var(--wp--preset--color--...)`), nunca con el valor escrito, o dejan de responder al Personalizador. Peso máximo de texto: 600.

## Publicar en el hosting
- Se sube el sitio completo con **All-in-One WP Migration**. No se usa SFTP.
- **Cuando el sitio esté publicado y reciba solicitudes, no se importa encima**: se perderían.

---

# Estado del proyecto

| Parte | Estado |
|---|---|
| Estilos base y componentes | Hecho |
| Colores editables | Hecho |
| Header, menú, footer y 404 | Hecho |
| Programas y Destinos: estructura y plantillas (issue 105) | Hecho, con Inglés en Australia de ejemplo |
| Inicio (issue 106) | Pendiente |
| Nosotros y Contacto (issue 107) | Pendiente |
| Formularios (issue 108) | Hecho en local: formulario, solicitudes y correo |
| Carga de contenido (issue 109) | Pendiente |
| Administración para el cliente (issue 110) | Pendiente |
| SEO, velocidad y lanzamiento (issue 111) | Pendiente |
| Zoho CRM (issue 112) | Pendiente, depende del cliente |
