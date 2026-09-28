<?php
/**
 * Seed de páginas compuestas con bloques + menús + ajustes de lectura.
 *
 * Los slugs son los de producción (emprende.uca.es): el cliente pide conservar sus URLs.
 * Las páginas que solo existen en producción se crean aquí como marcadores para que ningún enlace
 * dé 404 en local; si ya existen, el seed no las toca nunca (ni con --update).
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
 * Renombra slugs de la primera versión a los de producción (solo si el nuevo aún no existe).
 */
function mwm_uca_seed_rename_slugs(): void {
	$map = array(
		'coworking' => 'olivillo',
		'startups'  => 'alojados-uca-emprende',
		'sobre'     => 'ucaemprende',
		'cookies'   => 'politica-de-cookies',
	);
	// Redirecciones 301 de los slugs antiguos (las atiende Front::redirect_old_slugs).
	$redirects = (array) get_option( 'mwm_uca_slug_redirects', array() );
	foreach ( $map as $old => $new ) {
		$redirects[ $old ] = $new;
		$old_page = get_page_by_path( $old );
		if ( $old_page && ! get_page_by_path( $new ) ) {
			wp_update_post(
				array(
					'ID'        => $old_page->ID,
					'post_name' => $new,
				)
			);
			WP_CLI::log( "Slug renombrado: /$old/ → /$new/" );
		}
	}
	update_option( 'mwm_uca_slug_redirects', $redirects, false );
}

/**
 * Crea (o recrea con --update) los ítems de un menú. Cada ítem: [ 'page' => slug ] o
 * [ 'url' => …, 'title' => … ], con 'title' opcional para páginas y 'children' opcional.
 *
 * @param int   $menu_id Menú.
 * @param array $items   Ítems.
 * @param int   $parent  ID del ítem padre.
 */
function mwm_uca_seed_menu_items( int $menu_id, array $items, int $parent = 0 ): void {
	static $position = 0; // Orden global (padres e hijos intercalados en orden de lectura).
	if ( 0 === $parent ) {
		$position = 0;
	}
	foreach ( $items as $it ) {
		$args = array(
			'menu-item-status'    => 'publish',
			'menu-item-position'  => ++$position,
			'menu-item-parent-id' => $parent,
		);
		if ( ! empty( $it['page'] ) ) {
			$page = get_page_by_path( $it['page'] );
			if ( ! $page ) {
				WP_CLI::warning( 'Menú: no existe la página /' . $it['page'] . '/' );
				continue;
			}
			$args += array(
				'menu-item-title'     => $it['title'] ?? get_the_title( $page ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page->ID,
				'menu-item-type'      => 'post_type',
			);
		} else {
			$args += array(
				'menu-item-title' => $it['title'],
				'menu-item-url'   => $it['url'],
				'menu-item-type'  => 'custom',
			);
		}
		$item_id = wp_update_nav_menu_item( $menu_id, 0, $args );
		if ( ! is_wp_error( $item_id ) && ! empty( $it['children'] ) ) {
			mwm_uca_seed_menu_items( $menu_id, $it['children'], (int) $item_id );
		}
	}
}

/**
 * Crea páginas, menús y ajustes de portada.
 *
 * @param Mwm_Uca_Seed_Command $seed Comando (para upsert()/media()).
 */
function mwm_uca_seed_pages( $seed ): void {
	mwm_uca_seed_rename_slugs();

	$pages = require __DIR__ . '/seed-pages-data.php';

	/**
	 * Permite ajustar el marcado de cada página.
	 */
	$pages = apply_filters( 'mwm_uca_seed_pages', $pages, $seed );

	$ids = array();
	$i   = 0;
	foreach ( $pages as $slug => $p ) {
		// Marcadores de páginas que existen en producción: solo se crean si faltan.
		$existing = ! empty( $p['placeholder'] ) ? get_page_by_path( $slug ) : null;
		if ( $existing ) {
			$ids[ $slug ] = (int) $existing->ID;
			continue;
		}
		$ids[ $slug ] = $seed->upsert(
			'page',
			$slug,
			array(
				'post_title'   => $p['title'],
				'post_content' => $p['content'],
				'menu_order'   => $i++,
				'post_excerpt' => $p['excerpt'] ?? '',
				'post_status'  => $p['status'] ?? 'publish',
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

	// Privacidad y accesibilidad pasan a enlaces institucionales de uca.es: las páginas de ejemplo del
	// desarrollo, a borrador. Solo en local: en staging/producción pueden ser páginas reales.
	foreach ( 'local' === wp_get_environment_type() ? array( 'privacidad', 'accesibilidad' ) : array() as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'draft' ) );
			WP_CLI::log( "Página /$slug/ a borrador (el pie enlaza a uca.es)." );
		}
	}
	if ( 'local' === wp_get_environment_type() && ! empty( $ids['politica-de-cookies'] ) ) {
		update_option( 'wp_page_for_privacy_policy', 0 );
	}

	// Portada estática (solo si el sitio aún muestra las últimas entradas, o con --update).
	if ( $seed->update || 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['inicio'] );
		update_option( 'page_for_posts', 0 );
	}

	// Menús (estructura del documento del cliente).
	$menus = array(
		'principal'    => array(
			'Menú principal',
			array(
				array( 'page' => 'actividades', 'title' => 'Actividades' ),
				array( 'page' => 'asesoramiento', 'title' => 'Asesoramiento' ),
				array(
					'page'     => 'espacios-para-emprender',
					'title'    => 'Espacios para emprender',
					'children' => array(
						array( 'page' => 'olivillo', 'title' => 'Coworking UCA — El Olivillo' ),
						array( 'page' => 'despachos-de-incubacion-de-empresas-en-el-edificio-el-olivillo', 'title' => 'Incubación de empresas' ),
						array( 'page' => 'solicitud-espacios', 'title' => 'Solicitar un espacio' ),
						array( 'page' => 'alojados-uca-emprende', 'title' => 'Iniciativas alojadas' ),
					),
				),
				array( 'page' => 'blog', 'title' => 'Noticias' ),
				array(
					'page'     => 'ucaemprende',
					'title'    => 'UCAEmprende',
					'children' => array(
						array( 'page' => 'apoyo', 'title' => 'Qué hacemos' ),
						array( 'page' => 'equipo', 'title' => 'Equipo' ),
						array( 'page' => 'alojados-uca-emprende', 'title' => 'Proyectos apoyados' ),
						array( 'page' => 'memoria-actividades-ucaemprende', 'title' => 'Impacto y memorias' ),
						array( 'page' => 'contacto', 'title' => 'Contacto' ),
					),
				),
			),
		),
		'footer-1'     => array(
			'Pie · Servicios',
			array(
				array( 'page' => 'actividades', 'title' => 'Actividades' ),
				array( 'page' => 'asesoramiento', 'title' => 'Asesoramiento' ),
				array( 'page' => 'espacios-para-emprender', 'title' => 'Espacios para emprender' ),
				array( 'url' => '/asesoramiento/#pide-cita', 'title' => 'Pide cita' ),
			),
		),
		'footer-2'     => array(
			'Pie · UCAEmprende',
			array(
				array( 'page' => 'apoyo', 'title' => 'Qué hacemos' ),
				array( 'page' => 'equipo', 'title' => 'Equipo' ),
				array( 'page' => 'alojados-uca-emprende', 'title' => 'Proyectos apoyados' ),
				array( 'page' => 'memoria-actividades-ucaemprende', 'title' => 'Impacto y memorias' ),
				array( 'page' => 'blog', 'title' => 'Noticias' ),
				array( 'page' => 'contacto', 'title' => 'Contacto' ),
			),
		),
		'footer-legal' => array(
			'Pie · legales',
			array(
				array( 'page' => 'aviso-legal', 'title' => 'Aviso legal' ),
				array( 'url' => 'https://www.uca.es/politica-de-privacidad/', 'title' => 'Política de privacidad' ),
				array( 'page' => 'politica-de-cookies', 'title' => 'Política de cookies' ),
				array( 'url' => 'https://www.uca.es/accesibilidad/', 'title' => 'Accesibilidad' ),
			),
		),
	);

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $location => $m ) {
		$menu    = wp_get_nav_menu_object( $m[0] );
		$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $m[0] );
		$items   = wp_get_nav_menu_items( $menu_id ) ?: array();
		if ( $items && ! $seed->update ) {
			$locations[ $location ] = $locations[ $location ] ?? $menu_id;
			continue; // Menú ya creado (posiblemente editado): no se toca sin --update.
		}
		foreach ( $items as $item ) {
			wp_delete_post( $item->ID, true );
		}
		mwm_uca_seed_menu_items( (int) $menu_id, $m[1] );
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	WP_CLI::log( 'Páginas: ' . implode( ', ', array_keys( $ids ) ) );
}
