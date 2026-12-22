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
| Portada | Título grande, texto de entrada, datos del pase de abordar, botón y país. En celulares los dos botones de la portada no salen |
| Listas | Lo que ganas, Qué incluye y Requisitos, los tres con el mismo diseño: **título** (con *asteriscos* para resaltar; vacío sale el general), **descripción** corta, distinta en cada página porque ayuda en Google, y la lista, un punto por línea. `Matrícula: explicación` hace que ese punto se abra al tocarlo. Requisitos migratorios sale debajo de Requisitos, con su subtítulo |
| Más información | Bloques para lo que no cabe en las otras: áreas, comparar países, modalidades |
| Preguntas | Preguntas frecuentes. La primera es cuánto dura el programa; la duración corta va también en los datos del pase de abordar |
| Fotos | Cada espacio de foto, con su nombre |

4. **Actualizar**. Guarda todas las pestañas a la vez. Una sección que dejes vacía no se muestra.

En **Más información**, cada bloque lleva título, descripción y los elementos que quieras. Un elemento tiene ícono, nombre, detalle y, si hace falta, los países donde aplica separados por comas, con botones para añadir, quitar y ordenar. El diseño se elige solo:

| Qué llenas | Cómo sale |
|---|---|
| Nombre y detalle, hasta 3 elementos | Columnas para comparar. Con ` · ` entre los datos, cada dato sale en su línea |
| Nombre y detalle, 4 o más | Filas, como una tabla |
| Solo nombres | Título, descripción y lista a la izquierda, foto a la derecha (arriba en móvil). Con más de cinco nombres, la lista va en dos columnas. El título (con *asteriscos* para resaltar) y la descripción se escriben en el bloque |
| Algún elemento con países | Fichas con ícono, texto y las banderas de esos países |
| Dos elementos, cada uno con dos o más líneas `Rótulo: dato` en el detalle | Comparación de dos columnas con los rótulos al centro. Usa los mismos rótulos en las dos opciones para que queden en la misma fila. La línea sin rótulo sale como frase de entrada |
| Nombre y detalle, de 4 a 8, y cada detalle nombra uno o más destinos que el programa tiene (por ejemplo, Idiomas: "Malta para inglés, Alemania para alemán") | Postales que se giran: delante, una foto y la frase; detrás, los destinos con bandera, dato y enlace. Para cambiar los destinos de una postal, cambia los países del detalle; el resto del detalle y el ícono no se muestran. La foto es la primera de la galería del programa del primer país (pestaña Fotos) o, si falta, la de su tarjeta; el dato es el primero de "Datos del pase de abordar" |

El ícono es opcional: en Automático sale un check, o la bandera si el nombre es igual al de un destino (por ejemplo, España). Cada bloque puede llevar una **Foto**. Si solo lleva nombres, como Áreas, sale a la derecha de la lista; sin foto, la lista queda centrada. En los demás diseños va de fondo: se cubre con un velo azul parejo y el texto pasa a blanco. Dentro no llevan fotos: las tarjetas con foto se reservan para lo que lleva a otra página. El fondo de los bloques se alterna entre claro y blanco.

En los programas principales (sin Superior), Portada tiene también lo que sale en su tarjeta de la página Programas (**Para qué sirve este programa**, que decide con qué filtros aparece) y el **título y la descripción de la sección de opciones**, que salen sobre las tarjetas de los países. Si los dejas vacíos, sale un texto general. En los destinos, los mismos campos cambian el texto que va sobre sus programas.

En el **título grande**, lo que pongas entre asteriscos sale resaltado en naranja: `Estudiar inglés y *trabajar en Australia*`. La etiqueta de arriba del título es el nombre del programa padre.

El header es un pase de abordar que se arma solo: el país sale del campo **País**, los datos salen de **Datos del pase de abordar** y la foto es la **Foto principal** de la pestaña Fotos (sin foto, el pase sale igual).

## Poner fotos
En la ficha de cada programa o destino está la pestaña **Fotos**. Cada espacio tiene su nombre: pulsa **Elegir foto**, escoge la imagen y al final **Actualizar**.

| Espacio | Dónde sale |
|---|---|
| Foto principal | Dentro del pase de abordar |
| Polaroid izquierda y derecha | Asomadas detrás del pase. Al pasar el cursor, la foto viene al frente |
| Junto a "Lo que ganas" / "Qué incluye" / "Requisitos" | Al lado de esa lista (arriba de ella en móvil). La de Qué incluye va siempre a la izquierda y las otras dos pasan a la derecha para alternar |
| Así se vive: grande y 2 a 5 | Mosaico de fotos; en móvil, grilla de dos columnas con todas a la vista (si son impares, la primera ocupa todo el ancho). Al abrir una, se pasa a las demás con flechas, teclado o el dedo. El título y la descripción se escriben debajo, en la misma pestaña |
| Foto de la tarjeta | Grande, en las tarjetas de opciones y en los listados de programas y destinos. Se recorta a 4:3 (horizontal), dando prioridad a la parte de arriba: mejor una foto horizontal, o vertical con la cara en la mitad superior |

Un espacio sin foto no se muestra, salvo en las polaroids del pase y en "Así se vive" de los destinos: ahí los espacios vacíos llevan "Foto de ejemplo" y cada foto que subes ocupa el lugar de una. Para que dejen de salir, borra de Medios la imagen "Foto de ejemplo". Ninguna foto se coloca sola. Usa fotos reales y con permiso de las personas que salen.

## Crear un programa nuevo o un país nuevo
- **Programa nuevo:** Programas → Añadir programa. Al publicarlo aparece solo en el menú, en el footer y en `/programas/`.
- **País dentro de un programa:** créalo igual y en **Atributos de página → Superior** elige el programa. En el campo **País** elige el destino, para que salga también en la página de ese destino.
- El orden en el menú se cambia con **Atributos de página → Orden** (en destinos, **Atributos de entrada**) (0 va primero).

## Editar un destino
**Destinos →** el país. Funciona igual, con las pestañas Portada, Datos del país, Más información, Preguntas y Fotos. La bandera sale sola para los nueve países actuales; una bandera nueva la agrega un desarrollador en `assets/img/banderas/`.

## Textos que se repiten
**InterStudies** en el menú de la izquierda (Datos generales): "Cómo te acompañamos", el título de las preguntas frecuentes y la sección del formulario. Se escriben una vez y cambian en todas las páginas.

En "Cómo te acompañamos", cada paso va en una línea: `Evaluación de perfil: Revisamos tu perfil académico`. Lo que está antes de los dos puntos sale como título. Puedes añadir o quitar pasos; el último sale resaltado.

Las preguntas se escriben en la pestaña **Preguntas** de cada programa o destino.

## Mensajes de WhatsApp
Todos los enlaces de WhatsApp (barra superior, botones, footer y botón flotante) abren el chat con un mensaje ya escrito, según la página. La persona puede cambiarlo antes de enviarlo.

| Página | Dónde se cambia el mensaje |
|---|---|
| Inicio, listados, blog y demás | InterStudies → Datos generales → Mensajes de WhatsApp → General |
| Programas | Ahí mismo, **Desde un programa**. `{programa}` se cambia solo por el nombre del programa |
| Destinos | Ahí mismo, **Desde un destino**. `{pais}` se cambia solo por el nombre del país |
| Artículos del blog | Ahí mismo, **Desde un artículo del blog**. `{articulo}` se cambia solo por el título |
| Nosotros | InterStudies → Página Nosotros → Oficina |
| Contacto | InterStudies → Página Contacto → Portada |
| Gracias | InterStudies → Página Gracias |

Para que un programa o país tenga un mensaje distinto, escríbelo en su ficha: pestaña **Portada → Mensaje de WhatsApp**. Vacío, sale el general. El número se cambia desde el código (`inc/contact.php`).

## Editar la página de inicio
**Páginas → Inicio**. Todo está en pestañas, en el orden de la página: Portada, Etapas, Programas y destinos, Por qué y proceso, Preguntas y Formulario. Al terminar, **Actualizar**.

- Una sección **sin título no sale**. Así se oculta sin borrar su contenido. Las preguntas se ocultan quitándolas; la portada, el buscador y el formulario salen siempre.
- **Buscador:** no tiene textos que editar. Los programas y destinos salen solos y, al elegir uno, la otra lista muestra solo lo disponible. Lleva a la página del programa en ese país; si solo se elige uno, a la de ese programa o destino.
- **Etapas:** cada una es una postal con foto, nombre, texto y los programas que marques. Quedan mejor cuatro, con hasta tres programas cada una.
- **Tarjetas de programas y países:** salen solas. La foto se cambia en la ficha de cada uno (Fotos → Foto de la tarjeta) y la frase del país en Destinos → el país → Portada → **Frase de la tarjeta**. Los países van en un carrusel: el del centro muestra su frase y el botón, y los demás solo el nombre y cuántos programas tienen. Avanza solo hasta que el visitante elige uno. Empieza por el primer país; el orden se cambia en la ficha del destino.

**Duplicar:** la página se puede copiar con un plugin de duplicar. La copia lleva sus propios textos y fotos, y editarla no cambia la original. Para que una copia sea la portada del sitio, elígela en **Ajustes → Lectura → Página de inicio**. Si vas a dejar las dos publicadas, cambia en la copia el título y la descripción de Yoast.

**Hacer otra desde cero:** crea una página, elige la plantilla **Inicio**, guarda y vuelve a abrirla: aparecen las pestañas.

## Editar la página Programas
**InterStudies → Página Programas** tiene, en el orden de la página, la portada con sus fotos de fondo, las razones para elegir InterStudies y las preguntas frecuentes.

- **Fotos de fondo:** hasta seis. Cambian solas cada 6 segundos, en el orden de los espacios, y el texto queda fijo. Con una sola foto, el fondo no cambia; sin fotos, sale azul. Si el visitante pidió menos movimiento en su equipo, ve solo la primera.
- **Datos debajo de los botones:** uno por línea, de preferencia tres y cortos. Si la línea empieza con un número (`8 programas`), el número sale destacado; las demás llevan un ícono: el de documento si hablan de documentos o visa, y un visto en otro caso.
- **Razones** y **Pasos junto al formulario:** uno por línea, `Título: explicación`. Sin pasos propios, salen los de Datos generales.
- **Preguntas:** una por línea, la pregunta con sus signos y luego la respuesta: `¿La asesoría tiene costo? No, es gratuita.`
- **Tarjetas:** se editan en la ficha de cada programa: la foto en Fotos → Foto de la tarjeta, y los filtros en Portada → Para qué sirve este programa. Los destinos salen solos de los países del programa: todas las banderas y el nombre del primero; si hay más, se suma la cantidad ("Estados Unidos +3").

## Editar la página Destinos
**InterStudies → Página Destinos** tiene, en el orden de la página, la portada, el título de los países, cómo elegir, la galería, las preguntas y el título del formulario. Se escribe igual que la página Programas.

- **Fotos:** si no eliges ninguna, la portada usa las fotos de los primeros países y la galería, la primera foto de cada país.
- **Tarjetas:** salen solas. En la ficha de cada destino se cambian la foto (Fotos → Foto de la tarjeta) y la frase (Portada → Frase de la tarjeta), que aparece al pasar el mouse y en celulares se ve siempre. El número de programas se cuenta solo.
- **Título y descripción de Google:** Yoast SEO → Ajustes → Destinos → Archivo de Destinos.

## Contacto, Gracias y error 404
- **InterStudies → Página Contacto:** portada, formas de contacto, preguntas y título del formulario. El número, el correo y la dirección salen solos. El **horario** está vacío: sale cuando lo escribas.
- **InterStudies → Página Gracias:** lo que ve la persona después de enviar el formulario. Los artículos salen solos.
- **InterStudies → Página de error 404:** etiqueta, título y texto de lo que sale cuando una dirección no existe. El buscador sale solo.

En un sitio nuevo, crea dos páginas vacías con las direcciones `contacto` y `gracias-asesoria`. No cambies esas direcciones: el diseño depende de ellas. `/gracias/` es la de la landing y no se toca.

## Blog
### Publicar un artículo
1. **Entradas → Añadir entrada**. Escribe el título: es el título grande de la página.
2. Escribe el texto. Responde la pregunta del título en el primer párrafo y usa **Encabezado H2** para cada parte.
3. En la columna derecha, pestaña **Entrada**:
   - **Imagen destacada:** horizontal, de 1600 px de ancho o más, con su texto alternativo. Sale en la tarjeta y arriba del artículo. Sin imagen, sale "Foto de ejemplo".
   - **Extracto:** una o dos frases. Sale en la tarjeta, debajo del título y en Google, si no escribes otra descripción en Yoast.
   - **Categorías:** elige una.
   - **Etiquetas:** de una a cuatro, de las que ya existen: Work and Travel, Visa J-1, Pasantías, Au Pair, Inglés, España y Documentos. No se ven en el artículo: sirven para ordenar las entradas en el admin y cada una tiene su página, `/blog/etiqueta/<etiqueta>/`. Crea una nueva solo si va a tener dos artículos o más, y ponle descripción.
   - **Slug:** la dirección, corta y sin fechas.
4. En la caja de **Yoast SEO**, completa la frase clave, el título y la descripción.
5. **Publicar**. Sale solo en el blog y en su categoría.

Para dejar un artículo siempre de primero en el blog, marca la opción de entrada fija en Entradas → Edición rápida. Para preguntas y respuestas dentro del texto, usa el bloque **Detalles**. Los datos de visa y costos llevan su fuente oficial; si los cambias, la fecha de actualización sale sola.

Para comparar, usa el bloque **Tabla** con la **sección de encabezado** activada: en el celular, una tabla de tres columnas o más se muestra como tarjetas, una por fila, con el nombre de cada columna.

### Textos y temas
- **InterStudies → Página Blog:** título y descripción, invitación al final de los artículos y título del formulario.
- **Entradas → Categorías:** el nombre y la descripción salen arriba de cada categoría. Una categoría sin artículos no aparece en los filtros.

### Ajustes que necesita (se guardan en la base de datos)
En un sitio nuevo: crea la página **Blog** (`blog`), elígela en **Ajustes → Lectura → Página de entradas**, pon ahí mismo **12** entradas por página y en **Ajustes → Enlaces permanentes** pon la estructura `/blog/%postname%/`, la categoría base `blog/categoria` y la etiqueta base `blog/etiqueta`. Programas, destinos y páginas no cambian de dirección.

### Artículos publicados
Hay nueve, con al menos uno por categoría, escritos con los datos de las páginas de programas. Falta que el cliente los revise: la lista está en `docs/textos/pendientes-del-cliente.md`, en "Para los artículos del blog".

## Formularios de Zoho
Hay tres: programas, destinos y contacto general. Mientras no tengan código, el sitio muestra un ejemplo que **no envía datos**.

1. En Zoho CRM, copia el código del formulario web.
2. En el admin, entra en **Formularios**, pégalo completo en su espacio y guarda.
3. Abre una página de ese tipo y revisa cómo se ve. Haz un envío de prueba y confirma que llega a Zoho.

Las solicitudes se ven y se atienden en Zoho, no en WordPress. Para cambiar los campos, cámbialos en Zoho y pega el código nuevo. Los textos de la sección se editan en **InterStudies → Datos generales**. Para poner el formulario en otra página, escribe `[ist_formulario]` en un bloque Shortcode.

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
| Opciones fijas del menú (Inicio, Nosotros, Blog). El botón "Asesoría gratuita" lleva a Contacto. Programas y Destinos salen solos | `inc/menu.php` |
| Texto y columnas del footer | `footer.php` |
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
| `404.php`, `inc/error.php` | Página de error |
| `page-contacto.php`, `inc/contacto.php` | Contacto |
| `page-gracias-asesoria.php`, `inc/gracias.php`, `assets/js/gracias.js` | Gracias y aviso de conversión |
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
| `plantilla-inicio.php`, `inc/inicio.php` | Plantilla y secciones de la página de inicio |
| `page-nosotros.php`, `inc/nosotros.php` | Plantilla y secciones de la página Nosotros |
| `home.php`, `archive.php`, `single-post.php`, `inc/blog.php` | Plantillas y piezas del blog |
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
| `.carrusel` + `data-carrusel` | Convierte cualquier grupo de elementos en carrusel en móvil, deslizable con el dedo y con puntos (`assets/js/carrusel.js`). Con un número, `data-carrusel="5"`, además no tiene fin y avanza solo cada 5 segundos; se detiene con el cursor encima, al tocarlo, con algo desplegado dentro o si el visitante pidió menos movimiento |
| `ist_banner()` | Banner con texto fijo y hasta seis fotos de fondo que cambian solas con un fundido, sin flechas ni puntos (`inc/banner.php`, `assets/css/banner.css`, `assets/js/banner.js`). Recibe fotos, etiqueta, título, texto, botones y datos. Para usarlo en otra plantilla, llámalo y agrega esa página a la condición que carga sus archivos |
| `.paises` + `data-paises="6"` | Carrusel de destinos del inicio, con la tarjeta central activa (`assets/js/paises.js`, `assets/css/inicio.css`). El número son los segundos entre países. Se maneja con flechas, puntos, teclado, clic en una tarjeta o arrastrando; sin JavaScript queda como fila deslizable |
| `data-galeria` | Abre en grande las fotos enlazadas que contiene, con flechas, teclado, contador y desplazamiento con el dedo (`assets/js/visor.js`) |
| `ist_seccion_acompanamos()` | Pasos de "Cómo te acompañamos" con la ruta punteada (`inc/pasos.php`, `assets/css/pasos.css`). Para usarla en otra plantilla, llámala y agrega esa página a la condición que carga el CSS |
| `.incluye` | Sección "Qué incluye": foto a la izquierda; título, descripción y puntos a la derecha, que se abren si tienen explicación. Si hay puntos que se abren, la foto tiene proporción fija y no cambia de tamaño. Con `.incluye--derecha`, la foto va a la derecha (`ist_seccion_nombres()`, bloques como Áreas) |
| `.section--foto` + `ist_fondo()` | Sección con foto de fondo y velo azul. Va junto a `.section--oscura` |
| `.postales` + `data-postales` | Postales que se giran, en Más información (`ist_info_postales()`, `assets/js/postales.js`, que solo se carga donde hay postales). En móvil usan `.carrusel` |
| `.info`, `.info--columnas`, `.info--filas`, `.info--fichas`, `.duo` | Bloques de Más información: solo texto e ícono, nunca con aspecto de enlace |
| `.acordeon` | Preguntas frecuentes, con `<details name="...">` |
| Entrada al bajar | Cada bloque de `.section > .wrap` aparece con un movimiento corto la primera vez que se ve (`assets/js/main.js`), sin poner clases ni atributos. Las rejillas entran tarjeta por tarjeta: si creas una, agrégala a la lista `rejillas`. Un carrusel entra completo. No se anima lo que ya se ve al abrir la página, el texto de los artículos, el header, el pie ni el botón de WhatsApp |

Los espacios salen de las variables `--ist-espacio-*`. En móvil, `--ist-aire` (53 px) separa cada foto de su texto y los puntos de un carrusel de lo que tienen arriba y abajo; una sección nueva con la foto encima del texto usa `--ist-espacio-foto`. Las tarjetas, donde la foto y el texto van dentro del mismo recuadro, conservan su espacio propio. Los colores de marca se usan siempre por variable (`var(--wp--preset--color--...)`), nunca con el valor escrito, o dejan de responder al Personalizador. Peso máximo de texto: 600.

## Publicar en el hosting
- La guía paso a paso está en [`subir-al-servidor.md`](subir-al-servidor.md). Se hace todo desde wp-admin, sin SFTP.
- **All-in-One WP Migration solo se usa para exportar** el respaldo. Importar con él reemplaza el sitio completo y borraría la landing.
- El plugin `ist-traspaso` decide qué ve la gente (**Herramientas → Landing y sitio nuevo**) y trae el contenido sin borrar nada. En el sitio local, esa misma pantalla crea el paquete.
- Un cambio de código se sube como ZIP del plugin o del tema, y WordPress ofrece reemplazar el que está.

---

# Estado del proyecto

| Parte | Estado |
|---|---|
| Estilos base y componentes | Hecho |
| Colores editables | Hecho |
| Header, menú, footer y 404 | Hecho |
| Programas y Destinos: estructura y plantillas (issue 105) | Hecho, con Inglés en Australia de ejemplo |
| Página Programas | Hecho; faltan fotos reales en siete tarjetas |
| Inicio (issue 106) | Hecho; faltan fotos reales de seis países |
| Nosotros (issue 107) | Hecho; faltan foto de la oficina y, si las quieren, cifras, equipo y testimonios |
| Contacto, Gracias y error 404 (issue 107) | Hecho. Falta el horario y el código de Zoho |
| Blog | Hecho; faltan los artículos reales. Hay tres de ejemplo |
| Subida al servidor (plugin `ist-traspaso`) | Instalado en producción junto a la landing. Para actualizar: `subir-al-servidor.md`, "Actualizar después" |
| Formularios (issue 108) | Pantalla y ejemplos listos; falta el código de Zoho |
| Carga de contenido (issue 109) | Pendiente |
| Administración para el cliente (issue 110) | Pendiente |
| SEO, velocidad y lanzamiento (issue 111) | Pendiente |
| Zoho CRM (issue 112) | Pendiente, depende del cliente |
