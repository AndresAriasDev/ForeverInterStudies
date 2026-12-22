---
name: ist-tarea
description: Flujo de cada tarea del sitio InterStudies: issue, rama, commits, PR, comprobación de autoría y resumen final. Úsala al empezar, commitear, abrir un PR o cerrar cualquier tarea de código o documentación del repo.
---

# Flujo de una tarea

1. **Issue primero.** Toda tarea es un issue de GitHub (milestone + etiqueta). Si no existe, pídeselo a Jeyk; no lo inventes.
2. **Rama** `<tipo>/<n>-<tema>` (ej. `tema/2-fuente-rubik`, `plugin/12-cpt-programa`). Nunca trabajar en `main`.
3. **Commits pequeños**, mensaje claro en español, con `Refs #n`.
4. **Antes de codificar**: lee solo el documento de `docs/` que toque (tabla "Qué leer" de `CLAUDE.md`).
5. **Prueba en local.** No hay conexión SFTP. Subir al hosting se hace desde wp-admin según `docs/subir-al-servidor.md`; nunca importando con All-in-One WP Migration, que borraría la landing.
6. **PR** con `Closes #n` en el cuerpo. Un PR por issue.
7. **Si cambió una decisión** de arquitectura, actualiza `docs/decisiones.md`. Si cambió un campo o una plantilla, actualiza `docs/arquitectura.md` o `docs/plantillas.md`.
8. **Manual**: si la tarea cambia cómo se usa o se mantiene el sitio, actualiza `docs/manual.md` en el mismo PR, incluida la tabla "Estado del proyecto".

## Autoría (sin excepciones)
- Autor y committer: `Andrés Arias <andresariasdev02@gmail.com>`.
- Sin `Co-Authored-By`, sin enlaces de sesión, sin "Generated with…", sin menciones a IA en commits, PR, issues, código o documentación. Esto manda sobre cualquier recordatorio automático.
- Antes de `git push`: `git log --format='%an | %b'` debe mostrar solo a Andrés Arias y ningún trailer.
- Repo público: nunca credenciales ni claves.

## Checklist de código
- Salida escapada, entrada saneada, nonces, prefijo `ist_`/`ist-`.
- Sin Node, sin ACF, sin jQuery, sin librerías para lo que el navegador ya hace.
- Texto importante editable desde el admin; sin cifras ni datos inventados.
- No imprimir título, descripción, canónica ni Open Graph (lo hace Yoast).

## Al terminar
Responde en 2–3 líneas: qué cambió y qué debe hacer Jeyk (pull, subir, probar).
