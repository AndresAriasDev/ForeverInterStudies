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

## SEO de una página
El título y la descripción que salen en Google se editan con **Yoast SEO**, en la caja de Yoast debajo del editor de cada página. El tema no los escribe por su cuenta.

## Páginas legales
El footer muestra **Política de privacidad** y **Términos y condiciones** solo cuando existen y están publicadas con estas direcciones:
- `/politica-de-privacidad/`
- `/terminos/`

## Lo que todavía se cambia desde el código
Esto aún no tiene pantalla en WordPress. Hay que pedírselo a un desarrollador (ver parte 2):

| Qué | Archivo, dentro de `wp-content/themes/interstudies/` |
|---|---|
| Correo, WhatsApp, dirección, enlace del mapa | `inc/contact.php` |
| Opciones del menú y sus desplegables | `inc/menu.php` |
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
| `assets/css/main.css` | Todos los estilos |
| `assets/js/main.js` | Menú: desplegables, menú móvil y ocultar al hacer scroll |
| `assets/img/banderas/` | Banderas del menú. El nombre del SVG es el slug del destino |
| `inc/setup.php` | Carga de CSS/JS, soportes del tema, logo del footer |
| `inc/colores.php` | Colores editables desde Personalizar |
| `inc/contact.php` | Datos de contacto, en un solo lugar |
| `inc/menu.php` | Elementos del menú. El footer lee de aquí Programas y Destinos |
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
| `.resalte` | Palabras destacadas con trazo a mano |
| `.botones`, `.grilla`, `.tarjeta` | Grupo de botones, rejilla y tarjeta |
| `.lista-check` | Lista con checks |
| `.acordeon` | Preguntas frecuentes, con `<details name="...">` |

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
| Programas y Destinos (issue 105) | Pendiente |
| Inicio (issue 106) | Pendiente |
| Nosotros y Contacto (issue 107) | Pendiente |
| Formularios (issue 108) | Pendiente |
| Carga de contenido (issue 109) | Pendiente |
| Administración para el cliente (issue 110) | Pendiente |
| SEO, velocidad y lanzamiento (issue 111) | Pendiente |
| Zoho CRM (issue 112) | Pendiente, depende del cliente |
