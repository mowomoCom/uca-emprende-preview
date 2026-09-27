<?php
/**
 * UCA Emprende — funciones del tema.
 *
 * @package UcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MWM_UCA_THEME_VERSION', '0.1.0' );

/**
 * Soportes del tema y menús.
 */
function mwm_uca_theme_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'principal'     => __( 'Menú principal', 'ucaemprende' ),
			'footer-1'      => __( 'Pie · columna 1 (Institucional)', 'ucaemprende' ),
			'footer-2'      => __( 'Pie · columna 2 (Universidad)', 'ucaemprende' ),
			'footer-legal'  => __( 'Pie · enlaces legales', 'ucaemprende' ),
		)
	);

	add_image_size( 'mwm-square', 640, 640, true );
	add_image_size( 'mwm-card', 800, 500, true );

	add_editor_style( array( 'assets/css/variables.css', 'assets/css/global.css' ) );
}
add_action( 'after_setup_theme', 'mwm_uca_theme_setup' );

/**
 * Estilos globales (tokens + base + CF7) en front y editor.
 */
function mwm_uca_theme_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	foreach ( array( 'variables', 'global', 'cf7' ) as $name ) {
		$deps = 'variables' === $name ? array() : array( 'mwm-uca-variables' );
		wp_enqueue_style( 'mwm-uca-' . $name, $uri . '/assets/css/' . $name . '.css', $deps, filemtime( $dir . '/assets/css/' . $name . '.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'mwm_uca_theme_assets' );

/**
 * Precarga de la variante más usada de Lato (Black para titulares, Regular para cuerpo).
 */
function mwm_uca_preload_fonts() {
	$uri = get_template_directory_uri() . '/assets/fonts/';
	foreach ( array( 'Lato-Regular.ttf', 'Lato-Black.ttf' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/ttf" crossorigin>' . "\n", esc_url( $uri . $f ) );
	}
}
add_action( 'wp_head', 'mwm_uca_preload_fonts', 1 );

/**
 * Favicon por defecto (logo UCA Emprende) si no hay icono del sitio.
 */
function mwm_uca_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_template_directory_uri() . '/assets/img/logo-uca-emprende.png' ) );
}
add_action( 'wp_head', 'mwm_uca_favicon' );

/**
 * Desactiva los patrones remotos de wordpress.org: el inserter muestra solo lo propio.
 */
add_filter( 'should_load_remote_block_patterns', '__return_false' );
