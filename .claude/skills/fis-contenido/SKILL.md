---
name: fis-contenido
description: Pasar textos del cliente o del Google Docs a campos, secciones o bloques del sitio InterStudies sin inventar datos, y procesar el formato Copiar/Pegar contenido. Úsala al cargar, redactar o corregir contenido de programas, destinos, páginas o blog.
---

# Contenido del sitio

## Fuente de verdad
- Textos finales y SEO por página: Google Docs del contenido y Project "InterStudies" (`contexto/10-programas-estructura-seo.md`, `fuentes/`). No están en el repo. Si no tienes el texto, **pídelo**; no lo reconstruyas de memoria.
- Los datos del cliente (requisitos, edades, duración, montos, temporadas) se usan tal cual. La redacción es nueva: nada copiado de foreverexperience.org ni de otros sitios.

## Reglas de redacción
1. Tú, mercado Ecuador, tono cercano y claro. Marca escrita **InterStudies**.
2. Cada página país empieza por lo que la distingue (ciudades, duración, trabajo permitido, idioma, visa), no por frases válidas para cualquier país.
3. Una palabra clave por URL, en H1, primer párrafo, uno o dos H2, `alt` de la foto principal y slug. Sin repetirla de más.
4. Listas de máximo 6 ítems.
5. Prohibido: "los mejores", "número uno", "visa garantizada", "experiencia garantizada". La visa la decide el consulado.
6. Montos y reglas migratorias con "según los requisitos vigentes".
7. Sin cifras, testimonios, aliados, fotos ni horarios que el cliente no haya entregado. Si falta, la sección no se muestra.

## Dónde va cada cosa
- Programas y países: campos `fis_*` (ver `docs/arquitectura.md`) y texto largo en el editor.
- Contacto y bloques repetidos: pantalla **Datos generales**, nunca en plantillas.
- Título SEO, descripción y frase clave: Yoast, no campos propios.

## Copiar / Pegar contenido
Formato: bloques `### nombre_del_campo` seguidos de texto plano; listas con `- `.
Al corregir o reescribir un texto pegado: respeta los nombres de campo tal cual, devuelve el mismo formato, no agregues campos nuevos ni HTML, y no cambies datos (cifras, edades, fechas) salvo que se pida. Marca aparte cualquier dato que parezca dudoso.
