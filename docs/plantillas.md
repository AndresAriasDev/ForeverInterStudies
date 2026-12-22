# Plantillas: secciones por tipo de página

El orden de las secciones es **fijo** (lo decide la plantilla). El cliente solo cambia el contenido. Si una sección no tiene datos, no se muestra.

## Programa en país `/programas/<programa>/<pais>/` (piloto: Idiomas en Australia)
1. Hero: bandera, migas, **H1**, subtítulo en `<p>`, datos clave (duración, edad, idioma, temporada), botones Quiero aplicar y WhatsApp
2. Resumen (H2): 2–3 párrafos propios del país
3. Lo que vas a vivir (H2): una lista de máx. 6 ítems + fotos reales
4. Qué incluye (H2): foto a la izquierda; título, descripción editable y lista a la derecha. Los puntos con explicación se abren
5. Más información: bloques libres con H2 propio (áreas, modalidades). Salen como lista con foto al lado (si solo llevan nombres), columnas o filas, según lo que se llene; nunca como tarjetas con foto. Foto opcional por bloque: de fondo en los demás diseños. Después, Duración y fechas (H2): una tarjeta por dato lleno (duración, fechas, mínimo, más elegida, extensión)
6. Requisitos (H2); subgrupos en H3 (migratorios; Internship vs. Trainee como tabla)
7. Galería (H2 y descripción editables): mosaico de hasta 5 fotos reales, cada una elegida en su espacio; al abrir una se navega entre todas. En destinos, los espacios sin foto muestran "Foto de ejemplo" hasta completar 5
8. Cómo te acompañamos (H2): **bloque global**, se edita una vez en Datos generales. Pasos numerados unidos por una ruta punteada; línea de tiempo vertical en tablet y móvil
9. Preguntas frecuentes (H2): propias de la página, con schema, sobre fondo oscuro
10. Asesoría gratuita (H2), ancla `#formulario`: **bloque global** con pasos y el formulario de Zoho
11. Relacionados (H2): otros países del programa y otros programas del país (automático)

La duración **no lleva sección propia** (ya no sale la del punto 5): va en el pase de abordar y en la primera pregunta frecuente de cada programa.

**Lo que ganas, Qué incluye y Requisitos** comparten diseño (`ist_seccion_incluye()`): título, descripción y lista editables, con líneas y checks. La foto alterna de lado (izquierda, derecha, izquierda…) y sigue la secuencia en las listas de Más información; el fondo alterna entre claro y blanco, y la alternancia continúa en Más información, Galería y Cómo te acompañamos. Los requisitos migratorios van dentro de Requisitos, en H3. Un bloque de Más información con cuatro o más elementos cuyo detalle nombra destinos del programa sale como postales que se giran: delante, foto y frase; detrás, los destinos con su enlace (Idiomas).

## Hub de programa `/programas/<programa>/`
Hero con H1 e intro · qué es el programa (Work and Travel: modalidades; Pasantías: Internship vs. Trainee; Diplomados: áreas) · sección de opciones con las tarjetas de países (automática; título y descripción editables; carrusel en móvil) · bloque global · FAQ · sección de asesoría con el formulario.

## Programa de un solo país
Misma plantilla del programa en país, sin hub ni "otros países".

## Destino `/destinos/<pais>/`
Hero con bandera y H1 · intro propia (~300 palabras, sin repetir lo de programas) · programas disponibles (automático, misma sección de opciones) · bloques de Más información · FAQ · sección de asesoría con el formulario.

## Página Programas `/programas/`
1. Portada (`ist_banner()`) con hasta seis fotos de fondo que cambian solas y texto fijo: etiqueta, **H1**, texto, botones Quiero asesoría y Ver programas, datos
2. Programas, sin título visible (H2 solo para lectores de pantalla): filtros arriba y una sola grilla de tarjetas automáticas con foto, nombre y destinos (todas las banderas y el nombre del primero, luego "+4"); carrusel en móvil
3. Por qué elegir InterStudies (H2), con el diseño de Qué incluye
4. Cómo te acompañamos, preguntas frecuentes generales (con schema) y asesoría gratuita

Los fondos alternan entre claro y blanco. El código está en `inc/programas.php` y `assets/css/programas.css`.

## Listado `/destinos/`
1. Portada (`ist_banner()`) con **H1** y botones Quiero asesoría y Ver destinos. Sin fotos elegidas, usa las de los primeros países
2. Destinos (H2 y descripción editables): una tarjeta por país con foto completa, bandera, nombre y número de programas, en cuatro columnas. La frase aparece al pasar el mouse o al enfocar con el teclado; en móvil y pantallas táctiles está siempre visible. Sin filtros ni carrusel: se ven todos los países
3. Cómo elegir tu destino (H2), con el diseño de Qué incluye y botón a la asesoría
4. Galería (H2) con el mosaico de fotos (`ist_seccion_mosaico()`). Sin fotos elegidas, sale la primera de cada país
5. Preguntas frecuentes (con schema) y asesoría gratuita, con título propio

Yoast imprime `CollectionPage`; el tema le añade la lista de países (`ItemList`) con el filtro `wpseo_schema_webpage`. El código está en `inc/destinos.php` y `assets/css/destinos.css`.

## Inicio
Página normal con la plantilla **Inicio** (`plantilla-inicio.php`). Sus textos están en los campos de la propia página.
1. Portada (`ist_banner()`): fotos que cambian solas y texto fijo, con el **H1**
2. Buscador, sin título: programa y destino. Al elegir en una lista, la otra muestra solo lo disponible; `ist_buscador_url()` lleva a la página que corresponde, también sin JavaScript
3. Etapas (H2): postales que se giran (`ist_postales()`) con sus programas
4. Programas (H2): las tarjetas automáticas de `/programas/`, sin filtros
5. Por qué InterStudies (H2), con el diseño de Qué incluye
6. Proceso (H2), con el diseño de Cómo te acompañamos
7. Destinos (H2): carrusel automático sin fin (`assets/js/paises.js`); la tarjeta del centro muestra frase y botón, las demás solo país y número de programas
8. Preguntas (H2, con schema), sin botón debajo
9. Asesoría gratuita con el formulario general

El código está en `inc/inicio.php`, `assets/css/inicio.css` y `assets/js/buscador.js`.

## Nosotros `/nosotros/`
Página normal con la dirección `nosotros` (`page-nosotros.php`). Sus textos están en InterStudies → Página Nosotros; la página solo guarda el SEO de Yoast.
1. Portada (`ist_banner()`) con el **H1** y botones a la asesoría y a Programas
2. Nuestra historia (H2): foto y texto
3. Qué puedes esperar (H2): un boleto por punto, con talón azul e ícono, que sale según el título
4. Misión y visión (H2): dos bloques con frase principal y texto de apoyo, sobre una foto con velo azul
5. Cifras (H2), opcional
6. Dónde puedes estudiar (H2): bandera y nombre de los países con programas publicados, con su enlace (automático)
7. Equipo y testimonios (H2), opcionales
8. Oficina (H2): foto, dirección, WhatsApp y correo de `inc/contact.php`, y botón de WhatsApp con mensaje editable
9. Asesoría gratuita con el formulario

Las secciones opcionales no salen sin datos. Las fotos de historia y oficina muestran "Foto de ejemplo" hasta elegir una. Yoast imprime la organización; el tema le añade dirección y contacto (`LocalBusiness`) y marca la página como `AboutPage`. El código está en `inc/nosotros.php` y `assets/css/nosotros.css`.

## Contacto
Página normal con la dirección `contacto` (`page-contacto.php`). Sus textos están en InterStudies → Página Contacto; la página solo guarda el SEO de Yoast.
1. Portada (`ist_banner()`) con el **H1** y botones al formulario y a WhatsApp
2. Formas de contacto (H2): un boleto para WhatsApp, correo y oficina, con los datos de `inc/contact.php`. El mapa es un enlace a Google Maps, sin incrustarlo. El horario sale solo si se escribe
3. Preguntas frecuentes (H2, con schema)
4. Asesoría gratuita con el formulario general

Yoast marca la página como `ContactPage` y la organización lleva dirección y contacto, igual que en Nosotros. El código está en `inc/contacto.php`; los estilos, en `assets/css/nosotros.css`.

## Gracias `/gracias-asesoria/`
Página normal con la dirección `gracias-asesoria` (`page-gracias-asesoria.php`). Ahí vuelve la persona después de enviar el formulario. Textos en InterStudies → Página Gracias.
1. Confirmación con el **H1**, qué pasa después y botones a Programas y WhatsApp
2. Los tres artículos más recientes del blog

Lleva `noindex` y no sale en el mapa del sitio. `/gracias/` es de la landing y no se usa aquí. La medición está en `formularios.md`. El código está en `inc/gracias.php`, `assets/js/gracias.js` y `assets/css/aviso.css`.

## Error 404
`404.php`, con textos en InterStudies → Página de error 404: **H1**, buscador de programa y destino (el de Inicio, `ist_buscador()`), accesos a Programas, Destinos, Blog y Contacto, y botón de WhatsApp. El código está en `inc/error.php` y `assets/css/aviso.css`.

## Blog
Entradas normales de WordPress. Los textos fijos están en InterStudies → Página Blog.

**Portada `/blog/`, categorías `/blog/categoria/<tema>/` y etiquetas** (`home.php`; `archive.php` la reutiliza)
1. Listado, sin banner: **H1** y descripción (en una categoría, los suyos), enlaces a las categorías con entradas, y una tarjeta horizontal por artículo, con forma de boleto (en móvil, foto arriba), solo con la fecha. Paginación de WordPress, cada 12
2. Asesoría gratuita con el formulario

**Artículo `/blog/<slug>/`** (`single-post.php`)
1. Migas, **H1**, extracto, firma "InterStudies" y fecha (o la de actualización); debajo, la imagen destacada
2. Texto en una sola columna centrada de 750 px, sin tabla de contenido
3. Invitación a la asesoría y a WhatsApp, con el título del artículo en el mensaje
4. Hasta tres relacionados: primero los de su categoría, luego los más recientes
5. Asesoría gratuita con el formulario

Sin imagen destacada sale "Foto de ejemplo". Las páginas de autor y de fecha llevan al blog. El código está en `inc/blog.php` y `assets/css/blog.css`. Cada artículo enlaza a la página del programa del que habla.

## Reglas de las páginas
- Un solo H1 por página, jerarquía de encabezados limpia.
- Largo orientativo: 600–1.000 palabras por país, 400–700 por hub.
- Sin "los mejores", "número uno" ni "visa garantizada".
