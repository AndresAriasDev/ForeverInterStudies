# Decisiones técnicas

| Decisión | Motivo |
|---|---|
| Sin Divi, Elementor ni constructores | Velocidad y control del código |
| Tema (diseño) + plugin `ist-core` (contenido) + plugin `ist-forms` (formularios) | Cambiar diseño o formularios sin perder programas ni destinos |
| Sin ACF; `register_post_meta()` | Sin licencias ni dependencias |
| CSS puro + `theme.json`; JS vanilla | Peso mínimo |
| Sin Node ni compilación (D24) | Lo que está en el repo es lo que corre en el servidor |
| CPT `programa` jerárquico, `destino` aparte | Una URL por intención de búsqueda; hubs y países sin competir |
| Schema `Service`, no `Course` | Google exige la institución; el cliente aún no las nombra |
| Todo se trabaja en local, sin SFTP. Se sube con ZIP desde wp-admin y el contenido con `ist-traspaso` (reemplaza a D33) | En producción ya hay una landing que no se puede perder, y All-in-One WP Migration reemplaza el sitio completo |
| La landing y el sitio nuevo conviven con dos temas en el mismo WordPress; el tema activo no se cambia | Cambiar de uno a otro es un botón y se deshace igual; si el plugin se apaga, queda la landing |
| Solo español, texto en "tú" | Mercado Ecuador |
| El formulario es el de Zoho: su código se pega en el admin (reemplaza a los formularios propios de D27) | Las solicitudes se gestionan en el CRM del cliente; no se duplican campos ni datos en WordPress |
| Plugin aparte `ist-forms` (D28) | Datos personales y CRM separados del contenido |
| SEO con Yoast gratis (D30); el código no imprime metadatos | El administrador edita título, descripción y frase clave sin tocar código |
| Programas y destinos sin editor de bloques: una ficha con pestañas en el orden de la página | Todo se edita en un solo lugar; el diseño fijo no necesita bloques sueltos |
| Inicio es una página con plantilla y campos propios, no una pantalla de Datos generales | Se puede duplicar, probar una copia y elegir cuál es la portada |
| Blog con entradas nativas y editor de bloques limitado, sin constructor ni plugin | Es lo que WordPress ya hace bien: categorías, borradores, programación y Yoast; el tema pone el diseño |
| Los artículos los firma InterStudies, sin páginas de autor | Lo pidió el cliente y evita páginas repetidas |
| Entrada suave del contenido al bajar, sin pantalla de carga ni skeletons | El HTML llega completo desde el servidor: no hay nada que esperar, y una pantalla de carga retrasaría lo primero que se ve |
| Contenido editable desde el admin; diseño y orden fijos | Cambios sin desarrollador, sin romper el diseño |
| La duración va en el pase de abordar y en las preguntas frecuentes, sin sección ni campos propios | Se repetía en la página y rompía la armonía con la galería |
| Eventos, Convenios, Plataforma, testimonios, cifras y logos de aliados fuera por ahora | Sin datos reales no se muestran |
| Skills de diseño: Impeccable + Emil Kowalski, con `PRODUCT.md` y `DESIGN.md` (D25) | Evitar el aspecto genérico sin reglas que se contradigan |
| Primero planificar y documentar; luego issues (D29) | Trabajar en orden |

Registro completo con fechas: Project de documentación (`contexto/06-pendientes-y-decisiones.md`).
