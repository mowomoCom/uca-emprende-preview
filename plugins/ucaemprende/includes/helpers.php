<?php
/**
 * Helpers compartidos por los render.php de los bloques.
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trazados SVG de los iconos (estilo Lucide, trazo 2px, currentColor).
 * Espejo de uca-emprende-preview/src/Primitives.jsx.
 */
function mwm_uca_icon_paths(): array {
	return array(
		'search'        => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
		'menu'          => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
		'x'             => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'chevronDown'   => '<polyline points="6 9 12 15 18 9"/>',
		'chevronLeft'   => '<polyline points="15 18 9 12 15 6"/>',
		'chevronRight'  => '<polyline points="9 18 15 12 9 6"/>',
		'arrowRight'    => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		'arrowLeft'     => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
		'calendar'      => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
		'mapPin'        => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
		'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'users'         => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'book'          => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
		'home'          => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
		'briefcase'     => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
		'lightbulb'     => '<path d="M9 18h6"/><path d="M10 22h4"/><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8a6 6 0 0 0-12 0c0 1.5.5 3 1.5 3.5.76.76 1.23 1.52 1.41 2.5"/>',
		'award'         => '<circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>',
		'euro'          => '<path d="M4 10h12"/><path d="M4 14h9"/><path d="M19 6a7.7 7.7 0 0 0-5.2-2A7.9 7.9 0 0 0 6 12c0 4.4 3.5 8 7.8 8 2 0 3.8-.8 5.2-2"/>',
		'graduationCap' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
		'send'          => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
		'filter'        => '<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>',
		'sparkles'      => '<path d="M12 3l2 5 5 2-5 2-2 5-2-5-5-2 5-2z"/><path d="M19 14l1 3 3 1-3 1-1 3-1-3-3-1 3-1z"/>',
		'target'        => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
		'facebook'      => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'twitter'       => '<path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>',
		'linkedin'      => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
		'instagram'     => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
		'youtube'       => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>',
		'play'          => '<polygon points="5 3 19 12 5 21 5 3"/>',
		'star'          => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
		'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'          => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
		'check'         => '<polyline points="20 6 9 17 4 12"/>',
		'share'         => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>',
		'download'      => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
		'wifi'          => '<path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>',
		'coffee'        => '<path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>',
		'monitor'       => '<rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
		'lock'          => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'heart'         => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
		'globe'         => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
		'trendingUp'    => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
		'externalLink'  => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
	);
}

/**
 * Devuelve el SVG de un icono.
 *
 * @param string $name  Nombre del icono.
 * @param int    $size  Tamaño en px.
 * @param float  $stroke Grosor de trazo.
 * @param string $class Clase extra.
 */
function mwm_uca_icon( string $name, int $size = 20, float $stroke = 2, string $class = '' ): string {
	$paths = mwm_uca_icon_paths();
	if ( empty( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="mwm-icon%5$s" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="%2$s" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		$size,
		esc_attr( (string) $stroke ),
		$paths[ $name ],
		'',
		$class ? ' ' . esc_attr( $class ) : ''
	);
}

/**
 * Opciones de icono para los controles select del editor.
 */
function mwm_uca_icon_options(): array {
	$labels = array(
		'lightbulb'     => 'Bombilla',
		'graduationCap' => 'Birrete',
		'target'        => 'Diana',
		'euro'          => 'Euro',
		'award'         => 'Medalla',
		'sparkles'      => 'Destellos',
		'users'         => 'Personas',
		'home'          => 'Casa',
		'briefcase'     => 'Maletín',
		'book'          => 'Libro',
		'calendar'      => 'Calendario',
		'clock'         => 'Reloj',
		'mapPin'        => 'Ubicación',
		'play'          => 'Play',
		'star'          => 'Estrella',
		'send'          => 'Enviar',
		'phone'         => 'Teléfono',
		'mail'          => 'Email',
		'wifi'          => 'Wifi',
		'coffee'        => 'Café',
		'monitor'       => 'Pantalla',
		'lock'          => 'Candado',
		'heart'         => 'Corazón',
		'globe'         => 'Mundo',
		'trendingUp'    => 'Crecimiento',
		'check'         => 'Check',
	);
	$out = array();
	foreach ( $labels as $value => $label ) {
		$out[] = array( 'value' => $value, 'label' => $label );
	}
	return $out;
}

/**
 * Convierte la sintaxis de destacado de títulos a HTML seguro.
 *
 *  *palabra*   → <em class="mwm-hl-italic">  (cursiva light)
 *  ==palabra== → <mark class="mwm-hl-accent"> (naranja; con subrayado ondulado si $underline)
 *  salto de línea → <br>
 *
 * @param string $text      Texto plano del atributo.
 * @param bool   $underline Añade el subrayado SVG ondulado al destacado naranja (hero de la home).
 */
function mwm_uca_title( string $text, bool $underline = false ): string {
	$html = esc_html( $text );

	$html = preg_replace_callback(
		'/==(.+?)==/u',
		function ( $m ) use ( $underline ) {
			$svg = $underline
				? '<svg class="mwm-hl-accent__line" viewBox="0 0 420 22" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M4 14 C 90 4, 180 18, 260 10 S 400 16, 416 8" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round"/></svg>'
				: '';
			return '<mark class="mwm-hl-accent' . ( $underline ? ' has-line' : '' ) . '">' . $m[1] . $svg . '</mark>';
		},
		$html
	);
	$html = preg_replace( '/\*(.+?)\*/u', '<em class="mwm-hl-italic">$1</em>', $html );

	return nl2br( $html, false );
}

/**
 * HTML permitido en campos richtext (negrita, cursiva, enlaces, saltos).
 */
function mwm_uca_kses( string $html ): string {
	return wp_kses(
		$html,
		array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
			'a'      => array(
				'href'   => true,
				'target' => true,
				'rel'    => true,
			),
		)
	);
}

/**
 * Botón/enlace con el estilo del sistema (.mwm-btn).
 *
 * @param string $label   Texto.
 * @param string $url     Destino.
 * @param string $variant primary|secondary|outline|ghost|white.
 * @param string $size    sm|md|lg.
 * @param array  $opts    icon, iconRight, class, attrs (array).
 */
function mwm_uca_button( string $label, string $url, string $variant = 'primary', string $size = 'md', array $opts = array() ): string {
	if ( '' === trim( $label ) ) {
		return '';
	}
	$class = 'mwm-btn mwm-btn--' . sanitize_html_class( $variant ) . ' mwm-btn--' . sanitize_html_class( $size );
	if ( ! empty( $opts['class'] ) ) {
		$class .= ' ' . $opts['class'];
	}
	$attrs = '';
	foreach ( (array) ( $opts['attrs'] ?? array() ) as $k => $v ) {
		$attrs .= sprintf( ' %s="%s"', esc_attr( $k ), esc_attr( $v ) );
	}
	$icon_size = 'lg' === $size ? 18 : 16;
	return sprintf(
		'<a class="%s" href="%s"%s>%s<span>%s</span>%s</a>',
		esc_attr( $class ),
		esc_url( $url ? $url : '#' ),
		$attrs,
		! empty( $opts['icon'] ) ? mwm_uca_icon( $opts['icon'], $icon_size ) : '',
		esc_html( $label ),
		! empty( $opts['iconRight'] ) ? mwm_uca_icon( $opts['iconRight'], $icon_size ) : ''
	);
}

/**
 * <img> a partir de un valor de control media ({id,url,alt}) o un adjunto.
 *
 * @param mixed  $media    Array {id,url,alt} o ID de adjunto.
 * @param string $size     Tamaño registrado.
 * @param array  $attrs    Atributos extra (class, loading…).
 * @param string $fallback URL de respaldo si no hay imagen.
 */
function mwm_uca_image( $media, string $size = 'large', array $attrs = array(), string $fallback = '' ): string {
	$id  = is_array( $media ) ? (int) ( $media['id'] ?? 0 ) : (int) $media;
	$alt = is_array( $media ) ? (string) ( $media['alt'] ?? '' ) : '';
	if ( isset( $attrs['alt'] ) && '' === $alt ) {
		$alt = (string) $attrs['alt'];
	}
	$attrs = array_merge( array( 'loading' => 'lazy', 'decoding' => 'async' ), $attrs );

	if ( $id && wp_attachment_is_image( $id ) ) {
		if ( '' !== $alt ) {
			$attrs['alt'] = $alt;
		}
		return wp_get_attachment_image( $id, $size, false, $attrs );
	}

	$url = is_array( $media ) ? (string) ( $media['url'] ?? '' ) : '';
	if ( '' === $url ) {
		$url = $fallback;
	}
	if ( '' === $url ) {
		return '';
	}
	$html = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"';
	unset( $attrs['alt'] );
	foreach ( $attrs as $k => $v ) {
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . '>';
}

/**
 * URL de un asset del tema (logos, imágenes por defecto).
 */
function mwm_uca_theme_asset( string $path ): string {
	return trailingslashit( get_template_directory_uri() ) . 'assets/' . ltrim( $path, '/' );
}

/**
 * Iniciales para los avatares sin foto.
 */
function mwm_uca_initials( string $name ): string {
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$out   = '';
	foreach ( array_slice( (array) $parts, 0, 2 ) as $p ) {
		$out .= mb_strtoupper( mb_substr( $p, 0, 1 ) );
	}
	return $out;
}

/**
 * Nombre de mes / día en español independiente del idioma del sitio.
 */
function mwm_uca_month( int $n, bool $short = false ): string {
	$months = array( 1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );
	$m      = $months[ $n ] ?? '';
	return $short ? mb_substr( $m, 0, 3 ) : $m;
}

function mwm_uca_weekday( int $n, bool $short = false ): string {
	// 1 = lunes … 7 = domingo (formato N de date()).
	$days = array( 1 => 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo' );
	$d    = $days[ $n ] ?? '';
	return $short ? mb_strtoupper( mb_substr( $d, 0, 3 ) ) : $d;
}

/**
 * Descompone una fecha Y-m-d en partes listas para pintar.
 */
function mwm_uca_date_parts( string $ymd ): array {
	$ts = $ymd ? strtotime( $ymd . ' 12:00:00' ) : false;
	if ( ! $ts ) {
		return array( 'day' => '', 'dow' => '', 'dow_long' => '', 'month' => '', 'month_short' => '', 'year' => '', 'ts' => 0, 'ymd' => '' );
	}
	return array(
		'day'         => gmdate( 'd', $ts ),
		'dow'         => mwm_uca_weekday( (int) gmdate( 'N', $ts ), true ),
		'dow_long'    => mwm_uca_weekday( (int) gmdate( 'N', $ts ) ),
		'month'       => mwm_uca_month( (int) gmdate( 'n', $ts ) ),
		'month_short' => mwm_uca_month( (int) gmdate( 'n', $ts ), true ),
		'year'        => gmdate( 'Y', $ts ),
		'ts'          => $ts,
		'ymd'         => $ymd,
	);
}

/**
 * Fecha legible corta: "30 jun 2026".
 */
function mwm_uca_date_short( string $ymd ): string {
	$p = mwm_uca_date_parts( $ymd );
	return $p['ts'] ? (int) $p['day'] . ' ' . $p['month_short'] . ' ' . $p['year'] : '';
}

/**
 * Días que faltan hasta una fecha (0 si ya pasó).
 */
function mwm_uca_days_until( string $ymd ): int {
	$ts = $ymd ? strtotime( $ymd . ' 23:59:59' ) : 0;
	if ( ! $ts ) {
		return 0;
	}
	$now = current_time( 'timestamp' );
	return max( 0, (int) ceil( ( $ts - $now ) / DAY_IN_SECONDS ) );
}

/**
 * Lee un metacampo con su default del esquema.
 */
function mwm_uca_meta( int $post_id, string $key ) {
	$value = get_post_meta( $post_id, $key, true );
	if ( '' === $value || null === $value ) {
		$type   = get_post_type( $post_id );
		$schema = \MwmUcaEmprende\Meta_Schema::all();
		$def    = $schema[ $type ]['fields'][ $key ] ?? array();
		return \MwmUcaEmprende\Meta_Schema::default_value( $def );
	}
	return $value;
}

/**
 * Datos normalizados de una actividad (usados por la agenda, el explorador, el single, la REST).
 */
function mwm_uca_activity( $post ): array {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$id    = $post->ID;
	$terms = get_the_terms( $id, 'tipo-actividad' );
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	$fecha = (string) mwm_uca_meta( $id, 'fecha' );
	$total = (int) mwm_uca_meta( $id, 'plazas_total' );
	$taken = (int) mwm_uca_meta( $id, 'plazas_ocupadas' );

	if ( $total > 0 ) {
		$seats = sprintf( '%d / %d plazas', $taken, $total );
	} else {
		$seats = (string) mwm_uca_meta( $id, 'plazas_texto' );
	}

	$thumb_id = get_post_thumbnail_id( $id );
	$status   = mwm_uca_activity_status( $id, $total, $taken );

	return array(
		'id'          => $id,
		'title'       => get_the_title( $id ),
		'url'         => get_permalink( $id ),
		'excerpt'     => has_excerpt( $id ) ? get_the_excerpt( $id ) : (string) mwm_uca_meta( $id, 'lead' ),
		'lead'        => (string) mwm_uca_meta( $id, 'lead' ),
		'date'        => mwm_uca_date_parts( $fecha ),
		'time'        => (string) mwm_uca_meta( $id, 'hora' ),
		'time_end'    => (string) mwm_uca_meta( $id, 'hora_fin' ),
		'duration'    => (string) mwm_uca_meta( $id, 'duracion' ),
		'location'    => (string) mwm_uca_meta( $id, 'lugar' ),
		'modality'    => (string) mwm_uca_meta( $id, 'modalidad' ),
		'price'       => (string) mwm_uca_meta( $id, 'precio' ),
		'seats'       => $seats,
		'seats_total' => $total,
		'seats_taken' => $taken,
		'featured'    => (bool) mwm_uca_meta( $id, 'destacada' ),
		'category'    => $cat ? $cat->name : '',
		'category_slug' => $cat ? $cat->slug : '',
		'image_id'    => $thumb_id ? (int) $thumb_id : 0,
		'image'       => $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'medium_large' ) : '',
		'signup_url'  => (string) mwm_uca_meta( $id, 'inscripcion_url' ),
		'status'      => $status,
		'status_label' => mwm_uca_activity_status_label( $status ),
		'available'   => in_array( $status, array( 'abierta', 'sin-inscripcion' ), true ),
		'pinned'      => (bool) mwm_uca_meta( $id, 'destacar_home' ),
	);
}

/**
 * Icono de respaldo por tipo de actividad (Primitives.jsx → ACTIVITY_ICONS).
 */
function mwm_uca_activity_icon( string $category ): string {
	$map = array(
		'Taller'     => 'lightbulb',
		'Webinar'    => 'play',
		'Evento'     => 'sparkles',
		'Networking' => 'users',
		'Mentoring'  => 'award',
		'Bootcamp'   => 'target',
		'Programa'   => 'graduationCap',
	);
	return $map[ $category ] ?? 'calendar';
}

/**
 * Miniatura cuadrada de actividad con respaldo por categoría.
 */
function mwm_uca_activity_thumb( array $a, int $size = 104, string $class = '' ): string {
	$classes = 'mwm-thumb' . ( ! empty( $a['featured'] ) ? ' is-featured' : '' ) . ( $class ? ' ' . $class : '' );
	$inner   = $a['image_id']
		? wp_get_attachment_image( $a['image_id'], 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ) /* Decorativa: el título enlazado va al lado. */
		: '<span class="mwm-thumb__icon">' . mwm_uca_icon( mwm_uca_activity_icon( $a['category'] ), (int) round( $size * 0.34 ), 1.75 ) . '</span>';
	return sprintf( '<div class="%s" style="--mwm-thumb-base:%dpx">%s</div>', esc_attr( $classes ), $size, $inner );
}

/**
 * Ajustes globales (Ajustes → UCA Emprende) con sus valores por defecto.
 */
function mwm_uca_setting( string $key, $fallback = '' ) {
	return \MwmUcaEmprende\Settings::get( $key, $fallback );
}

/**
 * Migas de pan para heros interiores y singles.
 *
 * @param array $extra Niveles intermedios [ [label, url], … ].
 * @param string $current Último nivel (sin enlace).
 */
function mwm_uca_breadcrumb( array $extra = array(), string $current = '' ): string {
	$items = array( array( __( 'Inicio', 'ucaemprende' ), home_url( '/' ) ) );
	foreach ( $extra as $e ) {
		$items[] = $e;
	}
	if ( '' === $current ) {
		$current = is_singular() || is_page() ? get_the_title() : wp_get_document_title();
	}
	$html = '<nav class="mwm-breadcrumb" aria-label="' . esc_attr__( 'Migas de pan', 'ucaemprende' ) . '"><ol>';
	foreach ( $items as $it ) {
		$html .= '<li><a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a><span class="mwm-breadcrumb__sep" aria-hidden="true">/</span></li>';
	}
	$html .= '<li aria-current="page">' . esc_html( $current ) . '</li></ol></nav>';
	return $html;
}

/**
 * URL de una página por su slug (con respaldo).
 */
function mwm_uca_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Tiempo de lectura estimado de un post (200 palabras/min).
 */
function mwm_uca_read_time( $post = null ): string {
	$post  = get_post( $post );
	$words = $post ? str_word_count( wp_strip_all_tags( (string) $post->post_content ) ) : 0;
	return sprintf( '%d min de lectura', max( 1, (int) ceil( $words / 200 ) ) );
}

/**
 * Normaliza URLs de los campos: "/pagina/" → URL absoluta del sitio; vacío → "#".
 */
function mwm_uca_url( $url ): string {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '#';
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Formulario de Contact Form 7 por ID/hash (vacío si CF7 no está activo o no hay ID).
 */
function mwm_uca_cf7( $form_id, string $html_class = '', string $title = '' ): string {
	$form_id = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $form_id );
	if ( '' === $form_id || ! shortcode_exists( 'contact-form-7' ) ) {
		return '';
	}
	// Solo si el formulario existe (por ID numérico o hash): si no, el bloque pinta su respaldo.
	if ( function_exists( 'wpcf7_contact_form' ) && ctype_digit( $form_id ) && ! wpcf7_contact_form( (int) $form_id ) ) {
		return '';
	}
	if ( function_exists( 'wpcf7_get_contact_form_by_hash' ) && ! ctype_digit( $form_id ) && ! wpcf7_get_contact_form_by_hash( $form_id ) ) {
		return '';
	}
	// html_title = nombre accesible del <form> (distinto por formulario: landmark-unique).
	return do_shortcode( sprintf( '[contact-form-7 id="%s" html_class="%s"%s]', esc_attr( $form_id ), esc_attr( $html_class ), $title ? ' html_title="' . esc_attr( $title ) . '"' : '' ) );
}

/**
 * ¿Se está pintando la vista previa del editor (ServerSideRender)?
 */
function mwm_uca_is_editor_preview(): bool {
	return defined( 'REST_REQUEST' ) && REST_REQUEST;
}

/**
 * Aviso cuando un formulario no está configurado (CF7 inactivo o ID inexistente).
 * En el front sustituye al formulario de ejemplo para que nadie envíe algo que se pierde.
 *
 * @param string $class Clases extra (p. ej. is-inverse sobre fondo oscuro).
 */
function mwm_uca_form_unavailable( string $class = '' ): string {
	$email = (string) mwm_uca_setting( 'email' );
	return sprintf(
		'<p class="mwm-form-unavailable %1$s">%2$s <a href="mailto:%3$s">%4$s</a></p>',
		esc_attr( $class ),
		esc_html__( 'El formulario no está disponible en este momento. Escríbenos a', 'ucaemprende' ),
		esc_attr( antispambot( $email ) ),
		esc_html( antispambot( $email ) )
	);
}

/**
 * Post del que leen los bloques de ficha (uca-single): el del contexto/loop si es del tipo esperado;
 * si no (p. ej. vista previa en el editor de una página), el último publicado de ese tipo que tenga
 * relleno $meta_key, o el último publicado sin más.
 *
 * @param string        $post_type Tipo esperado.
 * @param WP_Block|null $block     Bloque (para context.postId en plantillas).
 * @param string        $meta_key  Metacampo que debe tener contenido el post de respaldo.
 */
function mwm_uca_context_post( string $post_type, $block = null, string $meta_key = '' ): int {
	$id = ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? (int) $block->context['postId'] : (int) get_the_ID();
	if ( $id && $post_type === get_post_type( $id ) ) {
		return $id;
	}
	$args  = array(
		'post_type'   => $post_type,
		'post_status' => 'publish',
		'numberposts' => 1,
		'fields'      => 'ids',
	);
	$first = $meta_key ? get_posts(
		$args + array(
			'meta_query' => array(
				array(
					'key'     => $meta_key,
					'value'   => array( '', 'a:0:{}' ),
					'compare' => 'NOT IN',
				),
			),
		)
	) : array();
	if ( ! $first ) {
		$first = get_posts( $args );
	}
	return $first ? (int) $first[0] : 0;
}

/**
 * Indicadores de impacto (Ajustes → UCA Emprende → Impacto): única fuente para todas las cifras.
 *
 * @return array{items: array<int, array{value: string, label: string}>, note: string}
 */
function mwm_uca_impact(): array {
	$items = array();
	foreach ( array( 1, 2, 3 ) as $i ) {
		$value = trim( (string) mwm_uca_setting( 'impacto_' . $i . '_valor' ) );
		$label = trim( (string) mwm_uca_setting( 'impacto_' . $i . '_texto' ) );
		if ( '' !== $value || '' !== $label ) {
			$items[] = array(
				'value' => $value,
				'label' => $label,
			);
		}
	}
	return array(
		'items' => $items,
		'note'  => (string) mwm_uca_setting( 'impacto_nota' ),
	);
}

/**
 * Estado de inscripción de una actividad: el del metacampo, o «completa» si el cupo está lleno.
 *
 * @return string abierta | sin-inscripcion | completa | cerrada
 */
function mwm_uca_activity_status( int $id, int $total = 0, int $taken = 0 ): string {
	$raw = (string) get_post_meta( $id, 'inscripcion_estado', true );
	if ( '' === $raw ) {
		// Sin estado guardado (actividades migradas o antiguas): si no hay URL de inscripción ni cupo,
		// se trata como entrada libre en lugar de anunciar una inscripción que no existe.
		$raw = ( '' === (string) get_post_meta( $id, 'inscripcion_url', true ) && $total <= 0 ) ? 'sin-inscripcion' : 'abierta';
	}
	$status = $raw;
	if ( ! in_array( $status, array( 'abierta', 'sin-inscripcion', 'completa', 'cerrada' ), true ) ) {
		$status = 'abierta';
	}
	if ( 'abierta' === $status && $total > 0 && $taken >= $total ) {
		$status = 'completa';
	}
	return $status;
}

/**
 * Texto visible del estado de inscripción.
 */
function mwm_uca_activity_status_label( string $status ): string {
	$labels = array(
		'abierta'         => __( 'Inscripción abierta', 'ucaemprende' ),
		'sin-inscripcion' => __( 'Entrada libre', 'ucaemprende' ),
		'completa'        => __( 'Plazas completas', 'ucaemprende' ),
		'cerrada'         => __( 'Inscripción cerrada', 'ucaemprende' ),
	);
	return $labels[ $status ] ?? $labels['abierta'];
}
