# UCA Emprende — plugin de bloques y contenidos

Bloques Gutenberg a medida para la web de UCA Emprende. Cada sección del diseño aprobado
(`wp-content/uca-emprende-preview/`, maqueta React sin build) es un bloque `mwm/{slug}`.
El tema `themes/ucaemprende` pone los tokens, la tipografía y los estilos base; este plugin pone
los bloques, los CPT y los datos.

## Estructura

```
ucaemprende.php               bootstrap + constantes MWM_UCA_*
includes/class-plugin.php     registro de bloques (glob blocks/*), categorías, assets del editor
includes/class-meta-schema.php esquema de metacampos de los CPT (mismo formato que los attributes)
includes/class-post-types.php CPT actividad, programa, convocatoria, startup + taxonomías + meta
includes/class-queries.php    consultas: upcoming_activities, home_activities, calls, startups, home_projects, related
includes/class-rest.php       proyección pública de actividades para el JSON del explorador (sin rutas REST)
includes/class-settings.php   Ajustes → UCA Emprende (datos globales) → mwm_uca_setting()
includes/class-front.php      menú activo, búsqueda (índice _mwm_search_text), SEO básico, 301 de slugs antiguos
includes/class-newsletter.php boletín: validación de suscripciones públicas (plugin Newsletter)
includes/class-cookies.php   banner y panel de cookies (mwm_uca_consent)
includes/helpers.php          iconos, títulos destacados, botones, imágenes, fechas, breadcrumb…
assets/editor.js              editor genérico (controles a partir de los attributes)
blocks/{slug}/                block.json + render.php + style.css (+ view.js)
cli/seed.php                  wp mwm-uca seed content|forms|pages|all [--update] (no pisa lo existente sin --update)
```

## Cómo se hace un bloque

Carpeta `blocks/{slug}/` con:

### `block.json`

```json
{
	"$schema": "https://schemas.wp.org/trunk/block.json",
	"apiVersion": 3,
	"name": "mwm/{slug}",
	"title": "Nombre legible",
	"category": "uca-secciones",
	"icon": "dashicon-sin-prefijo",
	"description": "Qué es y de qué página de la maqueta sale.",
	"textdomain": "ucaemprende",
	"attributes": {
		"eyebrow": { "type": "string", "default": "…", "control": "text", "label": "Antetítulo" },
		"title":   { "type": "string", "default": "…", "control": "textarea", "label": "Título", "help": "*cursiva* y ==naranja== para destacar" },
		"variant": { "type": "string", "default": "simple", "control": "select", "label": "Variante", "options": [ { "value": "simple", "label": "Simple" } ], "panel": "Diseño" },
		"items":   { "type": "array", "default": [ … ], "control": "repeater", "label": "Elementos", "item": {
			"title": { "type": "string", "control": "text", "label": "Título" },
			"icon":  { "type": "string", "control": "select", "label": "Icono", "options": [ … ] }
		} },
		"align":   { "type": "string", "default": "full" }
	},
	"supports": { "html": false, "align": [ "full" ] },
	"render": "file:./render.php",
	"style": "file:./style.css",
	"viewScript": "file:./view.js"
}
```

- Categorías: `uca-secciones` (secciones de página), `uca-dinamicos` (listados), `uca-single` (fichas de actividad, programa y artículo), `uca-layout` (cabecera y pie).
- **Los `default` son el contenido de la maqueta**: al insertar el bloque debe verse igual que el diseño.
- Controles (`control`): `text`, `textarea`, `richtext` (negrita/cursiva/enlace), `url` (admite `/pagina/`), `number`, `toggle`, `select` (+`options`), `date`, `time`, `media` ({id,url,alt}), `list` (array de strings, una línea por elemento), `repeater` (+`item`), `color`.
- Claves extra: `panel` agrupa campos en paneles del sidebar (por defecto "Contenido"); `showIf: { "attr": valor | [valores] }` muestra el campo solo si se cumple; `help`.
- Un attribute **sin `control` ni `label`** es técnico y no tiene UI.
- `formId` (string) activa el panel de Contact Form 7.
- `"supports": { "mwmInnerBlocks": true }` = bloque con InnerBlocks (el render recibe `$content`).
- Opciones de icono: las mismas que `mwm_uca_icon_options()` (lightbulb, graduationCap, target, euro, award, sparkles, users, home, briefcase, book, calendar, clock, mapPin, play, star, send, phone, mail, wifi, coffee, monitor, lock, heart, globe, trendingUp, check).

### `render.php`

```php
<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-{slug} mwm-section alignfull' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<div class="mwm-container"> … </div>
</section>
```

- Variables locales con prefijo `$mwm_` (render.php comparte ámbito).
- Escapar todo: `esc_html`, `esc_attr`, `esc_url`; richtext con `mwm_uca_kses()`.
- Helpers (`includes/helpers.php`):
  - `mwm_uca_title( $text, $underline = false )`: `*x*` → cursiva light, `==x==` → naranja (con subrayado ondulado si `$underline`), saltos de línea → `<br>`. Úsalo en **todos** los H1/H2 que en la maqueta llevan palabra destacada.
  - `mwm_uca_icon( $name, $size, $stroke, $class )`.
  - `mwm_uca_button( $label, $url, $variant, $size, [ 'icon' => …, 'iconRight' => …, 'class' => … ] )`. Variantes: primary (naranja), secondary (azul), outline, ghost, white, outline-inverse.
  - `mwm_uca_image( $media, $size, $attrs, $fallback_url )`: `<img>` desde {id,url,alt}. **Nunca `background-image` para fotos.**
  - `mwm_uca_url( $url )`: `/pagina/` → absoluta; vacío → `#`.
  - `mwm_uca_breadcrumb( $extra, $current )`, `mwm_uca_page_url( $slug )`.
  - `mwm_uca_activity( $post )` (datos normalizados de una actividad), `mwm_uca_activity_thumb( $a, $size )`.
  - `mwm_uca_date_parts( 'Y-m-d' )`, `mwm_uca_date_short()`, `mwm_uca_days_until()`, `mwm_uca_month()`, `mwm_uca_weekday()`.
  - `mwm_uca_meta( $post_id, $key )` (metacampo con default), `mwm_uca_setting( $key )` (ajustes globales), `mwm_uca_initials()`, `mwm_uca_read_time()`, `mwm_uca_cf7( $id, $class )`.
  - Consultas: `\MwmUcaEmprende\Queries::upcoming_activities( $n, $args )`, `next_activity()`, `calls()`, `startups()`, `related( $id, $type, $n )`.
- En los bloques de ficha (`uca-single`) el post actual es `get_the_ID()` (en el editor, ServerSideRender pasa `post_id`). Si no hay post del tipo esperado (p. ej. al previsualizar en una página), pintar el primer post publicado del CPT para que la vista previa no quede vacía.

### `style.css`

- Solo estilos del bloque, BEM: `.mwm-{slug}`, `.mwm-{slug}__elemento`, modificadores `.is-*`.
- **Siempre tokens** `var(--mwm-*)` (ver `themes/ucaemprende/assets/css/variables.css`); nada de hex sueltos salvo overlays puntuales.
- Reutiliza las primitivas de `themes/ucaemprende/assets/css/global.css`: `.mwm-container`, `.mwm-section` (+`.is-bg-alt`, `.is-bg-dark`, `.is-bg-brand`, `.is-pad-sm`), `.mwm-grid-bg` (cuadrícula de heros), `.mwm-section-head` (+`__text`, `__title`, `__lead`), `.mwm-eyebrow` (+`.is-primary`, `.is-inverse`), `.mwm-btn`, `.mwm-btn-group`, `.mwm-link-arrow`, `.mwm-badge` (+`--fecha`, `--activa`, `--ribbon`, `--accent`, `--success`), `.mwm-chip`, `.mwm-pill`, `.mwm-breadcrumb`, `.mwm-thumb`, `.mwm-avatar`, `.mwm-card`, `.mwm-icon-box`, `.mwm-empty`, `ul.mwm-check-list`, `.mwm-form` (CF7).
- Responsive con los breakpoints de `responsive.css` de la maqueta: `@media (max-width: 1080px)` (tablet) y `@media (max-width: 760px)` (móvil).
- Estructura: 1. wrapper · 2. elementos · 3. cards/items · 4. hover/focus · 5. responsive.

### `view.js` (solo si hay interactividad)

JS plano sin dependencias, en IIFE, que busca `[data-mwm-{slug}]`. Accesible (aria-expanded, teclado).

## Verificación

- `php -l blocks/{slug}/render.php`
- WP-CLI de Local (script `wp` del scratchpad de la sesión, o el shell de Local): `wp eval 'echo render_block( parse_blocks( "<!-- wp:mwm/{slug} /-->" )[0] );'`
- Captura: `node shot.js <url> <out.png> [ancho]` (playwright-core en el scratchpad).

## Inventario de bloques (44)

| Categoría | Bloques |
|---|---|
| Cabecera y pie | `site-header`, `site-footer` |
| Secciones | `hero-home`, `advice-band`, `hero-interior` (simple/buscador/legal), `hero-split`, `section-header`, `stats`, `feature-grid` (joined/cards/plain/includes), `text-media`, `promo-card`, `cta-band` (azul/oscuro/alt/oscuro-imagen), `pricing-plans`, `gallery-grid`, `milestones`, `team-grid`, `contact-block`, `location-card`, `faq`, `newsletter-band`, `legal-doc` |
| Listados | `activities-upcoming`, `activities-explorer`, `calls-open`, `programs-list`, `stories`, `startups-grid`, `impact`, `news-latest`, `blog-featured`, `blog-grid`, `related` |
| Fichas | `activity-hero`, `activity-signup`, `program-hero`, `program-sidebar`, `single-layout`, `body-section`, `check-list`, `time-list`, `person-card`, `pill-list`, `article-header`, `post-tags-share` |

Páginas de ejemplo: `wp mwm-uca seed all` (composición en `cli/seed-pages-data.php`).

## Integraciones

- **Boletín**: plugin Newsletter (thenewsletterplugin). El bloque `mwm/newsletter-band` pinta un formulario propio que envía a `/?na=s` (sin JS) o `/?na=ajaxsub` (JS), con `nfid=mwm-uca`; `includes/class-newsletter.php` valida en servidor el email, la casilla de privacidad (`ny`) y un campo trampa.
- **Cookies**: banner propio (`includes/class-cookies.php`, `assets/cookies.js`). Cookie `mwm_uca_consent`; cualquier `[data-mwm-cookies-open]` reabre el panel; scripts no necesarios vía filtro `mwm_uca_consent_scripts`.
- **Impacto**: las cifras se editan solo en Ajustes → UCA Emprende → Impacto (`mwm_uca_impact()`).
