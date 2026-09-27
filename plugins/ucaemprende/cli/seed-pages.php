<?php
/**
 * Seed de páginas compuestas con bloques + menús + ajustes de lectura.
 *
 * Los `default` de cada bloque contienen el contenido de la maqueta, así que la mayoría de
 * secciones se insertan sin attributes; solo se indican las variantes y lo que cambia.
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Marcado de un bloque dinámico mwm/* (autocerrado) con attributes opcionales.
 */
function mwm_uca_seed_block( string $slug, array $attrs = array() ): string {
	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '';
	return '<!-- wp:mwm/' . $slug . $json . " /-->\n\n";
}

/**
 * Crea páginas, menús y ajustes de portada.
 *
 * @param Mwm_Uca_Seed_Command $seed Comando (para upsert()/media()).
 */
function mwm_uca_seed_pages( $seed ): void {
	$pages = require __DIR__ . '/seed-pages-data.php';

	/**
	 * Permite ajustar el marcado de cada página cuando los bloques definan sus presets.
	 */
	$pages = apply_filters( 'mwm_uca_seed_pages', $pages, $seed );

	$ids = array();
	$i   = 0;
	foreach ( $pages as $slug => $p ) {
		$ids[ $slug ] = $seed->upsert(
			'page',
			$slug,
			array(
				'post_title'   => $p['title'],
				'post_content' => $p['content'],
				'menu_order'   => $i++,
				'post_excerpt' => $p['excerpt'] ?? '',
			),
			array( '_wp_page_template' => $p['template'] ?? '' )
		);
	}

	// Legales: plantilla "legal" + contenido nativo (h2, párrafos, tabla).
	$legal_file = __DIR__ . '/seed-legal.php';
	if ( file_exists( $legal_file ) ) {
		$legal = require $legal_file;
		foreach ( $legal as $slug => $doc ) {
			$ids[ $slug ] = $seed->upsert(
				'page',
				$slug,
				array(
					'post_title'   => $doc['title'],
					'post_excerpt' => $doc['lead'],
					'post_content' => $doc['content'],
					'menu_order'   => $i++,
				),
				array( '_wp_page_template' => 'legal' )
			);
		}
	}

	// Portada estática (solo si el sitio aún muestra las últimas entradas, o con --update).
	if ( $seed->update || 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['inicio'] );
		update_option( 'page_for_posts', 0 );
	}

	// Menús.
	$menus = array(
		'principal'    => array( 'Menú principal', array( 'inicio', 'sobre', 'actividades', 'coworking', 'programas', 'blog', 'contacto' ) ),
		'footer-legal' => array( 'Pie · legales', array( 'aviso-legal', 'privacidad', 'cookies', 'accesibilidad' ) ),
	);
	// Etiquetas cortas de menú (maqueta), distintas del título de la página.
	$labels = array(
		'inicio'        => 'Inicio',
		'coworking'     => 'Coworking',
		'privacidad'    => 'Privacidad',
		'cookies'       => 'Cookies',
		'accesibilidad' => 'Accesibilidad',
	);
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $location => $m ) {
		$menu = wp_get_nav_menu_object( $m[0] );
		$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $m[0] );
		$items   = wp_get_nav_menu_items( $menu_id ) ?: array();
		if ( $items && ! $seed->update ) {
			$locations[ $location ] = $locations[ $location ] ?? $menu_id;
			continue; // Menú ya creado (posiblemente editado): no se toca sin --update.
		}
		foreach ( $items as $item ) {
			wp_delete_post( $item->ID, true );
		}
		foreach ( $m[1] as $pos => $slug ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $labels[ $slug ] ?? get_the_title( $ids[ $slug ] ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $ids[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $pos + 1,
				)
			);
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	WP_CLI::log( 'Páginas: ' . implode( ', ', array_keys( $ids ) ) );
}
