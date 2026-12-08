# C&G Redes — tema de WordPress

Tema de bloques a medida para **cygingenieriaenredes.com** (C&G Ingeniería en Redes S.A.S.).

## Qué se edita desde WordPress (sin código)

| Qué | Dónde |
|---|---|
| Logo | Apariencia → Editor → Patrones → Encabezado → clic en el logo → Reemplazar |
| Textos, fotos y botones del inicio | Apariencia → Editor → Páginas/Plantillas → Página de inicio |
| Menú | Apariencia → Editor → Navegación |
| Teléfono, correo (barra superior y pie) | Apariencia → Editor → Patrones → Encabezado / Pie de página |
| Colores y tipografías globales | Apariencia → Editor → Estilos |
| Páginas (política de datos, etc.) | Páginas → Añadir |

Los bloques de la sección **"C&G — Secciones"** del insertador se pueden agregar a cualquier página.

> Si editas una plantilla desde el Editor, esa versión queda guardada en la base de datos y tiene prioridad sobre el archivo del tema. Para volver a la versión del repositorio: Plantilla → ⋮ → **Restablecer**.

## Estructura

```
theme.json          Colores, tipografías, espaciados
style.css           Cabecera del tema
functions.php       Carga de estilos y estilos de bloque
assets/css/theme.css  Estilos complementarios
templates/          Plantillas (inicio, página, entrada, 404)
parts/              Encabezado y pie
patterns/           Secciones reutilizables
```

## Publicación

El repositorio se clona en `wp-content/themes/cg-redes` del hosting (Hostinger → Git). Cada cambio aprobado se sube a `main` y se vuelve a desplegar.

No subir contraseñas ni datos sensibles a este repositorio (es público).

## llms.txt

`docs/llms.txt` es la copia maestra del archivo que se publica en `public_html/llms.txt` (https://cygingenieriaenredes.com/llms.txt). Se mantiene a mano: al agregar páginas nuevas, actualizar este archivo y volver a subirlo a `public_html`. Guardado en UTF-8 con BOM para que las tildes se vean bien.
