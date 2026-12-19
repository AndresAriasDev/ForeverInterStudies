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
| Entorno: WSL + GitHub, todo en local, sin SFTP. Subida con All-in-One WP Migration (D33, reemplaza D23) | Feedback inmediato; migración completa mientras no haya sitio publicado con datos |
| Solo español, texto en "tú" | Mercado Ecuador |
| Un solo formulario, `[ist_formulario]`, que se adapta a la página (reemplaza a los tres de D27) | Mismo diseño y mismos campos en todo el sitio; un solo código que mantener |
| Plugin aparte `ist-forms` (D28) | Datos personales y CRM separados del contenido |
| Formularios a Zoho CRM: primero en local, luego se reemplaza el envío por el código de Zoho | Los leads llegan al CRM del cliente sin frenar el diseño |
| SEO con Yoast gratis (D30); el código no imprime metadatos | El administrador edita título, descripción y frase clave sin tocar código |
| Programas y destinos sin editor de bloques: una ficha con pestañas en el orden de la página | Todo se edita en un solo lugar; el diseño fijo no necesita bloques sueltos |
| Contenido editable desde el admin; diseño y orden fijos | Cambios sin desarrollador, sin romper el diseño |
| Eventos, Convenios, Plataforma, testimonios, cifras y logos de aliados fuera por ahora | Sin datos reales no se muestran |
| Skills de diseño: Impeccable + Emil Kowalski, con `PRODUCT.md` y `DESIGN.md` (D25) | Evitar el aspecto genérico sin reglas que se contradigan |
| Primero planificar y documentar; luego issues (D29) | Trabajar en orden |

Registro completo con fechas: Project de documentación (`contexto/06-pendientes-y-decisiones.md`).
