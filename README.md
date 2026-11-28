# Lance Seamless

Tema clasico de WordPress para lancegonzalez.com (direccion C Seamless, diseno r2.2). Sin page builder, sin jQuery, sin plugins de pago.

## Vista previa local (un comando)

Desde la raiz de este repo:

```
npx @wp-playground/cli@latest server --mount="$PWD:/wordpress/wp-content/themes/lance-seamless" --blueprint=./blueprint.json --port=9400
```

Abre http://127.0.0.1:9400/. Agrega `--login` para entrar a wp-admin. El blueprint instala Meta Box 5.15.5, activa el tema y carga el contenido demo (`tools/demo-content.php`, fotos en `tools/demo-fotos/`). Tarda un minuto. El correo no sale de Playground: los envios del formulario se ven en http://127.0.0.1:9400/?lance_mail_log=1.

## Estructura

- `assets/estilos.css` y `assets/sitio.js`: los del diseno, con el envio real del formulario.
- `inc/`: helpers, tipos y campos (Meta Box), opciones (Customizer), formulario (admin-post), SEO.
- Plantillas: `front-page`, `page-es` (Inicio en espanol), `page-fotografia`, `page-film`, `page-diseno`, `page-sobre`, `page-reserva`, `single-serie`, `single-film`, `index`, `404`.
- Paginas esperadas: `/` (pagina de inicio estatica), `/fotografia/`, `/film/`, `/diseno/`, `/sobre/`, `/reserva/`, `/es/` y `/es/reserva/` (hija de `es`). Se enlazan EN/ES con el campo "Translation".
- Opciones: Appearance > Customize > Lance site options. Vacio = se ve el hueco `[...]`.

## Contenido demo

Crear: `wp eval-file tools/demo-content.php`. Borrar todo lo demo: `wp eval 'define("LANCE_DEMO_REMOVE", true); require "tools/demo-content.php";'`. Como borradores: `define("LANCE_DEMO_STATUS", "draft")` antes de cargarlo.

## Zip para el website en vivo

`sh tools/build-zip.sh` arma `../lance-seamless.zip` desde el ultimo commit, SIN `tools/` (trae el mu-plugin `preview-mu.php` que atrapa el correo y muestra `/?lance_mail_log=1`, y el contenido demo), SIN `blueprint.json` y SIN `.git`. Falla si algo de eso se cuela. Nunca subas la carpeta del repo tal cual a `wp-content/themes/`. Hacer commit antes de armarlo.
