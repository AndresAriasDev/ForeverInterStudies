# Subir el sitio sin perder la landing

Todo se hace desde `https://interstudiescultural.com/wp-admin`, con un usuario administrador. No hace falta entrar al servidor.

La landing y el sitio nuevo quedan en el mismo WordPress. Al terminar los pasos 1 a 5, la gente sigue viendo la landing y el sitio nuevo solo lo ves tú. Cuando quieras mostrarlo, lo cambias con un botón.

**Dos cosas que no hay que hacer nunca en este sitio:**
- Importar con All-in-One WP Migration. Reemplaza el sitio completo y borra la landing. Solo sirve para exportar.
- Pulsar **Activar** en Apariencia → Temas, o borrar uno de los dos temas.

## Archivos

| Archivo | Qué es |
|---|---|
| `1-ist-traspaso.zip` | Plugin que mantiene la landing y el sitio nuevo juntos |
| `2-interstudies.zip` | Tema del sitio nuevo |
| `3-ist-core.zip` | Plugin de programas y destinos |
| `4-ist-forms.zip` | Plugin de los formularios de Zoho |
| `5-contenido-interstudies.zip` | Textos, fotos y ajustes. Este **no** se sube en Plugins ni en Temas |

Contienen el contenido del cliente, así que no se guardan en este repositorio, que es público.

## 1. Respaldo
1. **Plugins → Añadir plugin**, busca **All-in-One WP Migration**, instálalo y actívalo.
2. **All-in-One WP Migration → Exportar → Exportar a → Archivo**. Descarga el `.wpress` y guárdalo en tu computadora.

## 2. Plugin de la landing (va primero)
**Plugins → Añadir plugin → Subir plugin**, elige `1-ist-traspaso.zip`, instala y **activa**. Al activarlo anota cuál es la landing, por eso va antes que lo demás.

## 3. Tema nuevo, sin activarlo
**Apariencia → Temas → Añadir tema → Subir tema**, elige `2-interstudies.zip` e instala. Al terminar **no pulses Activar**: cierra esa página.

## 4. Los otros plugins
1. Sube y activa `3-ist-core.zip` y `4-ist-forms.zip`, igual que en el paso 2.
2. En **Plugins → Añadir plugin**, busca **Yoast SEO**, instálalo y actívalo. Si abre su asistente, ciérralo.

El plugin FIS Core que ya estaba se deja como está.

## 5. Contenido
1. **Herramientas → Landing y sitio nuevo**.
2. En **Importar el contenido**, elige `5-contenido-interstudies.zip` y pulsa **Importar**.
3. Deja la pestaña abierta hasta que diga "Contenido importado". Son 139 fotos y 53 páginas; tarda unos minutos.

El archivo se envía por partes, así que el límite de subida del hosting no importa. Si se corta, vuelve a pulsar **Importar** con el mismo archivo: sigue donde se quedó y no repite nada. Si falta algo por instalar o una dirección está ocupada, lo dice antes de importar.

## 6. Revisar en privado
1. En una ventana de incógnito, abre el sitio: tiene que verse la landing, y `/programas/` tiene que llevarte a ella. Envía también una solicitud de prueba desde la landing.
2. Con tu sesión iniciada, abre `/inicio/` y recorre programas, destinos, Nosotros y Blog, en computadora y en celular.
3. El logo y los colores del sitio nuevo se cambian desde **Herramientas → Landing y sitio nuevo → personalizar el sitio nuevo**. Los de la landing, desde el enlace de al lado. Son independientes.

Desde aquí, los textos y las fotos se editan en este sitio, no en el local.

## 7. Elegir qué ve la gente
En **Herramientas → Landing y sitio nuevo → Qué ve la gente**:

| Opción | Portada | Sitio nuevo | Landing |
|---|---|---|---|
| **Solo la landing** (al empezar) | Landing | Solo tú, con la sesión iniciada | En la portada |
| **La landing y el sitio nuevo** | Landing | Público en `/inicio/`, `/programas/`, `/destinos/`, `/nosotros/`, `/blog/` y `/contacto/` | En la portada |
| **El sitio nuevo es el principal** | Inicio nuevo | Público | En `/landing/`, fuera de Google |

- La landing no enlaza al sitio nuevo: en la segunda opción, la gente llega por Google o por el enlace que compartas.
- `/gracias/` es de la landing y funciona igual en las tres. El sitio nuevo usa `/gracias-asesoria/`.
- Después de cambiar, compruébalo en incógnito. Si ves lo anterior, vacía la caché: menú de LiteSpeed Cache o de Hostinger, si aparece en la barra de arriba.

## Volver atrás
- **Al estado anterior:** elige otra opción en el paso 7. Es inmediato y no se pierde nada.
- **Quitar lo importado:** en la misma pantalla, escribe QUITAR. Manda a la papelera las páginas importadas y deja los ajustes como estaban. Las fotos siguen en Medios.
- **Si algo falla del todo:** elige "Solo la landing". No desactives IST Traspaso mientras haya contenido importado: la landing seguiría en la portada, pero `/programas/` y las demás páginas quedarían públicas con el diseño de la landing.
- **Último recurso:** el `.wpress` del paso 1. Restaurarlo reemplaza todo el sitio y puede pedir la versión de pago si el archivo es grande.

## Antes de mostrarlo a la gente

**Sin esto no conviene publicar:**
- [ ] **Formularios.** Los tres espacios de **Formularios** están vacíos: el sitio nuevo muestra un ejemplo que no envía nada. Pega el código de Zoho en Programas, Destinos y General, con `https://interstudiescultural.com/gracias-asesoria/` como página de retorno, y envía una prueba de cada uno. La landing sigue con `/gracias/`: no cambies su formulario.
- [ ] **Datos por confirmar con el cliente.** Requisitos, montos, visas y los nueve artículos del blog: lista en [`textos/pendientes-del-cliente.md`](textos/pendientes-del-cliente.md).
- [ ] **Foto de ejemplo.** Sale en Malta, en la foto de la oficina y en las galerías incompletas. Pon las fotos reales o borra "Foto de ejemplo" de Medios.

**Se puede completar después:**
- [ ] Título y descripción para Google de los 9 destinos y los 32 programas (caja de Yoast en cada ficha). Mientras tanto sale el nombre de la página, por ejemplo "Malta - Inter Studies".
- [ ] Política de privacidad y términos: el pie los muestra solos cuando existan `/politica-de-privacidad/` y `/terminos/`.

**No hace falta:** configurar SMTP para los formularios. Las solicitudes van directo a Zoho y WordPress no envía correos por ellas.

## Actualizar después
La landing y la opción elegida en el paso 7 no cambian al actualizar. En este orden:

1. **Respaldo**, como en el paso 1.
2. **Plugins → Añadir plugin → Subir plugin**: sube el ZIP nuevo y pulsa **Reemplazar el actual con el subido**. IST Traspaso va primero, después IST Core e IST Forms.
3. **Apariencia → Temas → Añadir tema → Subir tema**: el ZIP del tema, igual. Al terminar **no pulses Activar**.
4. **Herramientas → Landing y sitio nuevo → Importar el contenido**, si la actualización trae contenido.

Qué hace la importación cuando ya hay contenido:

| En este sitio | Resultado |
|---|---|
| No existe y es nuevo en el paquete | Se agrega |
| Existe y nadie lo cambió desde la última importación | Se actualiza, campo por campo |
| Se editó aquí | Se deja como está; si el paquete traía otro valor, lo avisa al terminar |
| Se borró aquí o está en la papelera | No vuelve |

Repetirla no duplica nada. "Reemplazarlo todo" se salta estas reglas y pisa lo editado aquí.

Para saber qué cambió, el sitio guarda el contenido de la última importación (opción `ist_traspaso_base`). La versión 1.0 del plugin no lo guardaba: por eso el primer paquete de actualización lo trae dentro, en `anterior`, y no lleva fotos porque ya están subidas.

## Retirar la landing para siempre
Cuando ya no haga falta y ningún formulario vuelva a `/gracias/`:
1. **Apariencia → Temas**: activa InterStudies.
2. **Ajustes → Lectura**: página estática, con Inicio en la portada y Blog en las entradas.
3. Desactiva IST Traspaso y revisa el sitio. El logo se elige otra vez en **Apariencia → Personalizar**.
4. Borra el tema Forever InterStudies y los plugins FIS Core e IST Traspaso.
