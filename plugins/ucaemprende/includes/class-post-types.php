<?php
/**
 * CPT, taxonomías y metacampos de UCA Emprende.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Post_Types {

	public function init(): void {
		add_action( 'init', array( $this, 'register' ) );
		add_action( 'init', array( $this, 'register_meta' ), 20 );
		add_action( 'pre_get_posts', array( $this, 'order_activities_archive' ) );
	}

	/**
	 * Registra CPT y taxonomías.
	 */
	public function register(): void {
		$common = array(
			'public'       => true,
			'show_in_rest' => true,
			'menu_position' => 21,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ),
		);

		register_post_type(
			'actividad',
			array_merge(
				$common,
				array(
					'labels'      => $this->labels( 'Actividad', 'Actividades', 'f' ),
					'menu_icon'   => 'dashicons-calendar-alt',
					'has_archive' => false,
					'rewrite'     => array( 'slug' => 'actividad', 'with_front' => false ),
					'taxonomies'  => array( 'post_tag' ),
				)
			)
		);

		register_post_type(
			'programa',
			array_merge(
				$common,
				array(
					'labels'      => $this->labels( 'Programa', 'Programas', 'm' ),
					'menu_icon'   => 'dashicons-welcome-learn-more',
					'has_archive' => false,
					'rewrite'     => array( 'slug' => 'programa', 'with_front' => false ),
					'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions', 'page-attributes' ),
				)
			)
		);

		register_post_type(
			'convocatoria',
			array_merge(
				$common,
				array(
					'labels'             => $this->labels( 'Convocatoria', 'Convocatorias', 'f' ),
					'menu_icon'          => 'dashicons-megaphone',
					'publicly_queryable' => false,
					'exclude_from_search' => true,
					'has_archive'        => false,
					'rewrite'            => false,
					// 'editor' activa el editor de bloques (y con él el panel de datos); el contenido no se usa: plantilla vacía bloqueada.
					'supports'           => array( 'title', 'editor', 'custom-fields', 'page-attributes' ),
					'template'           => array(),
					'template_lock'      => 'all',
				)
			)
		);

		register_post_type(
			'startup',
			array_merge(
				$common,
				array(
					'labels'             => $this->labels( 'Proyecto apoyado', 'Proyectos apoyados', 'm' ),
					'menu_icon'          => 'dashicons-lightbulb',
					'publicly_queryable' => false,
					'exclude_from_search' => true,
					'has_archive'        => false,
					'rewrite'            => false,
					'supports'           => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ),
					'template'           => array(),
					'template_lock'      => 'all',
				)
			)
		);

		register_taxonomy(
			'tipo-actividad',
			array( 'actividad' ),
			array(
				'labels'            => array(
					'name'          => __( 'Tipos de actividad', 'ucaemprende' ),
					'singular_name' => __( 'Tipo de actividad', 'ucaemprende' ),
				),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'actividades/tipo', 'with_front' => false ),
			)
		);

		register_taxonomy(
			'tipo-programa',
			array( 'programa' ),
			array(
				'labels'            => array(
					'name'          => __( 'Tipos de programa', 'ucaemprende' ),
					'singular_name' => __( 'Tipo de programa', 'ucaemprende' ),
				),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'public'            => false,
				'show_ui'           => true,
			)
		);

		register_taxonomy(
			'sector',
			array( 'startup' ),
			array(
				'labels'            => array(
					'name'          => __( 'Sectores', 'ucaemprende' ),
					'singular_name' => __( 'Sector', 'ucaemprende' ),
				),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'public'            => false,
				'show_ui'           => true,
			)
		);
	}

	/**
	 * Registra los metacampos del esquema (Meta_Schema::all()).
	 */
	public function register_meta(): void {
		foreach ( Meta_Schema::all() as $post_type => $group ) {
			foreach ( $group['fields'] as $key => $def ) {
				$schema = Meta_Schema::rest_schema( $def );
				$type   = $def['type'] ?? 'string';

				register_post_meta(
					$post_type,
					$key,
					array(
						'type'          => $type,
						'single'        => true,
						'default'       => Meta_Schema::default_value( $def ),
						'show_in_rest'  => array( 'schema' => $schema ),
						'auth_callback' => function () {
							return current_user_can( 'edit_posts' );
						},
					)
				);
			}
		}

		// Cargo del autor (caja de autor del artículo).
		register_meta(
			'user',
			'mwm_uca_cargo',
			array(
				'type'         => 'string',
				'single'       => true,
				'show_in_rest' => true,
			)
		);
	}

	/**
	 * El listado de la taxonomía de actividades se ordena por fecha del evento.
	 */
	public function order_activities_archive( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_tax( 'tipo-actividad' ) ) {
			return;
		}
		$query->set( 'meta_key', 'fecha' );
		$query->set( 'orderby', 'meta_value' );
		$query->set( 'order', 'ASC' );
	}

	/**
	 * Etiquetas en español para un CPT.
	 *
	 * @param string $singular Nombre singular.
	 * @param string $plural   Nombre plural.
	 * @param string $gender   'm' | 'f' para concordancia.
	 */
	private function labels( string $singular, string $plural, string $gender ): array {
		$new = 'f' === $gender ? 'Nueva' : 'Nuevo';
		$all = 'f' === $gender ? 'Todas las' : 'Todos los';
		return array(
			'name'               => $plural,
			'singular_name'      => $singular,
			'add_new'            => sprintf( '%s %s', 'Añadir', strtolower( $singular ) ),
			'add_new_item'       => sprintf( '%s %s', $new, strtolower( $singular ) ),
			'edit_item'          => sprintf( 'Editar %s', strtolower( $singular ) ),
			'new_item'           => sprintf( '%s %s', $new, strtolower( $singular ) ),
			'view_item'          => sprintf( 'Ver %s', strtolower( $singular ) ),
			'search_items'       => sprintf( 'Buscar %s', strtolower( $plural ) ),
			'not_found'          => sprintf( 'No hay %s', strtolower( $plural ) ),
			'all_items'          => sprintf( '%s %s', $all, strtolower( $plural ) ),
			'menu_name'          => $plural,
		);
	}
}
