<?php
/**
 * Consultas reutilizadas por los bloques dinámicos y la REST.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Queries {

	/**
	 * Actividades futuras (hoy incluido), ordenadas por fecha y hora.
	 *
	 * @param int   $count Número máximo (-1 = todas).
	 * @param array $args  Argumentos extra de WP_Query (tax_query, date range…).
	 * @return array[] Lista de mwm_uca_activity().
	 */
	public static function upcoming_activities( int $count = 4, array $args = array() ): array {
		$from = $args['from'] ?? current_time( 'Y-m-d' );
		$to   = $args['to'] ?? '';
		unset( $args['from'], $args['to'] );

		$meta_query = array(
			'relation' => 'AND',
			'fecha'    => array(
				'key'     => 'fecha',
				'value'   => $from,
				'compare' => '>=',
				'type'    => 'DATE',
			),
		);
		if ( $to ) {
			$meta_query[] = array(
				'key'     => 'fecha',
				'value'   => $to,
				'compare' => '<=',
				'type'    => 'DATE',
			);
		}

		$query = new \WP_Query(
			array_merge(
				array(
					'post_type'           => 'actividad',
					'post_status'         => 'publish',
					'posts_per_page'      => $count,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
					'meta_query'          => $meta_query,
					'orderby'             => array( 'fecha' => 'ASC', 'date' => 'ASC' ),
				),
				$args
			)
		);

		update_post_thumbnail_cache( $query );
		$list = array_map( 'mwm_uca_activity', $query->posts );
		// Desempate por hora dentro del mismo día.
		usort(
			$list,
			function ( $a, $b ) {
				return strcmp( $a['date']['ymd'] . $a['time'], $b['date']['ymd'] . $b['time'] );
			}
		);
		return $list;
	}

	/**
	 * Actividades ya celebradas (antes de hoy), de la más reciente a la más antigua.
	 * Cada elemento lleva 'past' => true para que la plantilla las marque como finalizadas.
	 *
	 * @param int   $count Número máximo.
	 * @param array $args  Argumentos extra de WP_Query.
	 * @return array[] Lista de mwm_uca_activity().
	 */
	public static function past_activities( int $count = 6, array $args = array() ): array {
		$query = new \WP_Query(
			array_merge(
				array(
					'post_type'           => 'actividad',
					'post_status'         => 'publish',
					'posts_per_page'      => max( 1, $count ),
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
					'meta_query'          => array(
						'fecha' => array(
							'key'     => 'fecha',
							'value'   => current_time( 'Y-m-d' ),
							'compare' => '<',
							'type'    => 'DATE',
						),
					),
					'orderby'             => array( 'fecha' => 'DESC', 'date' => 'DESC' ),
				),
				$args
			)
		);

		update_post_thumbnail_cache( $query );
		return array_map(
			static function ( $post ) {
				return array_merge( mwm_uca_activity( $post ), array( 'past' => true ) );
			},
			$query->posts
		);
	}

	/**
	 * Actividades de la home: solo las que admiten participación (inscripción abierta o entrada libre),
	 * primero las fijadas («Fijar en la home») y después por fecha más próxima.
	 * Si no llegan a $count y $fill_past está activo, se completa con las últimas ya celebradas.
	 *
	 * @param int  $count     Número de tarjetas.
	 * @param bool $fill_past Completar con actividades pasadas.
	 */
	public static function home_activities( int $count = 6, bool $fill_past = true ): array {
		$count     = max( 1, $count );
		$available = static function ( $a ) {
			return ! empty( $a['available'] );
		};

		// 1. Fijadas: consulta propia, así una fijada lejana en el calendario no se queda fuera.
		$pinned_ids = get_posts(
			array(
				'post_type'      => 'actividad',
				'post_status'    => 'publish',
				'posts_per_page' => $count,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => 'fecha',
				'orderby'        => 'meta_value',
				'order'          => 'ASC',
				'meta_query'     => array(
					array(
						'key'     => 'fecha',
						'value'   => current_time( 'Y-m-d' ),
						'compare' => '>=',
						'type'    => 'DATE',
					),
					array(
						'key'   => 'destacar_home',
						'value' => '1',
					),
				),
			)
		);
		$pinned = array_values( array_filter( array_map( 'mwm_uca_activity', $pinned_ids ), $available ) );

		// 2. El resto por fecha, sin las ya fijadas; se pide margen por si alguna no admite inscripción.
		$rest = array();
		if ( count( $pinned ) < $count ) {
			$rest = self::upcoming_activities( ( $count - count( $pinned ) ) * 3 + 6, array( 'post__not_in' => $pinned_ids ? $pinned_ids : array( 0 ) ) );
			$rest = array_values( array_filter( $rest, $available ) );
		}
		$list = array_slice( array_merge( $pinned, $rest ), 0, $count );

		// 3. Huecos libres: las últimas actividades celebradas, para que la home no se quede casi vacía.
		if ( $fill_past && count( $list ) < $count ) {
			$list = array_merge( $list, self::past_activities( $count - count( $list ) ) );
		}
		return $list;
	}

	/**
	 * Proyectos apoyados para la home: los marcados «Mostrar en la home»; si no hay, los más recientes.
	 *
	 * @param int $count Número de proyectos.
	 */
	public static function home_projects( int $count = 3 ): array {
		// Orden: «Orden» del proyecto (atributos de página) y, a igualdad, el más reciente.
		$featured = self::startups(
			$count,
			'menu_order date',
			array(),
			array(
				array(
					'key'   => 'destacado_home',
					'value' => '1',
				),
			)
		);
		return $featured ? $featured : self::startups( $count, 'date' );
	}

	/**
	 * La actividad más próxima (TodayCard del hero).
	 */
	public static function next_activity(): array {
		$list = self::upcoming_activities( 1 );
		return $list ? $list[0] : array();
	}

	/**
	 * Convocatorias: primero las abiertas (orden manual y cierre más próximo), después las cerradas.
	 * Una convocatoria sin fecha de cierre se considera abierta ("plazo abierto").
	 */
	public static function calls( int $count = 3, bool $include_closed = true ): array {
		$posts = get_posts(
			array(
				'post_type'      => 'convocatoria',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
				'no_found_rows'  => true,
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			)
		);

		$out = array();
		foreach ( $posts as $p ) {
			$cierre = (string) mwm_uca_meta( $p->ID, 'cierre' );
			$days   = mwm_uca_days_until( $cierre );
			$open   = '' === $cierre || $days > 0;
			if ( ! $open && ! $include_closed ) {
				continue;
			}
			$out[] = array(
				'id'           => $p->ID,
				'title'        => get_the_title( $p ),
				'tag'          => (string) mwm_uca_meta( $p->ID, 'tag' ),
				'desc'         => (string) mwm_uca_meta( $p->ID, 'desc' ),
				'deadline'     => mwm_uca_date_short( $cierre ),
				'has_deadline' => '' !== $cierre,
				'days'         => $days,
				'open'         => $open,
				'tone'         => (string) mwm_uca_meta( $p->ID, 'tono' ),
				'cta_text'     => (string) mwm_uca_meta( $p->ID, 'cta_texto' ),
				'cta_url'      => (string) mwm_uca_meta( $p->ID, 'cta_url' ),
				'bases_url'    => (string) mwm_uca_meta( $p->ID, 'bases_url' ),
				'order'        => (int) $p->menu_order,
				'sort_date'    => '' === $cierre ? '9999-12-31' : $cierre,
			);
		}

		usort(
			$out,
			static function ( $a, $b ) {
				return array( ! $a['open'], $a['order'], $a['sort_date'] ) <=> array( ! $b['open'], $b['order'], $b['sort_date'] );
			}
		);
		return array_slice( $out, 0, max( 1, $count ) );
	}

	/**
	 * Proyectos apoyados (CPT startup). En «Casos de éxito» se devuelven todos (hasta $pool) para barajar
	 * en cliente, así la caché de página no congela siempre los mismos.
	 */
	public static function startups( int $pool = 30, string $orderby = 'rand', array $tax_query = array(), array $meta_query = array() ): array {
		$posts = get_posts(
			array(
				'post_type'      => 'startup',
				'post_status'    => 'publish',
				'posts_per_page' => $pool,
				'no_found_rows'  => true,
				'orderby'        => 'menu_order date' === $orderby ? array( 'menu_order' => 'ASC', 'date' => 'DESC' ) : $orderby,
				'order'          => 'date' === $orderby ? 'DESC' : 'ASC',
				'tax_query'      => $tax_query,
				'meta_query'     => $meta_query,
			)
		);
		$out = array();
		foreach ( $posts as $p ) {
			$terms = get_the_terms( $p->ID, 'sector' );
			$thumb = get_post_thumbnail_id( $p->ID );
			$out[] = array(
				'id'           => $p->ID,
				'company'      => get_the_title( $p ),
				'subtitle'     => (string) mwm_uca_meta( $p->ID, 'subtitulo' ),
				'description'  => (string) mwm_uca_meta( $p->ID, 'descripcion' ),
				'sector'       => implode( ' · ', array_filter( array( ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '', (string) mwm_uca_meta( $p->ID, 'subsector' ) ) ) ),
				'sector_name'  => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '',
				'sector_slug'  => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : '',
				'founder'      => (string) mwm_uca_meta( $p->ID, 'fundadores' ),
				'year'         => (string) mwm_uca_meta( $p->ID, 'generacion' ),
				'quote'        => (string) mwm_uca_meta( $p->ID, 'cita' ),
				'metric'       => (string) mwm_uca_meta( $p->ID, 'metrica' ),
				'metric_label' => (string) mwm_uca_meta( $p->ID, 'metrica_label' ),
				'tone'         => (string) mwm_uca_meta( $p->ID, 'tono' ),
				'logo'         => $thumb ? (string) wp_get_attachment_image_url( $thumb, 'thumbnail' ) : '',
				'web'          => (string) mwm_uca_meta( $p->ID, 'web' ),
			);
		}
		return $out;
	}

	/**
	 * Entradas relacionadas del mismo tipo (misma taxonomía si la hay).
	 */
	public static function related( int $post_id, string $post_type, int $count = 3 ): array {
		$tax_map = array(
			'actividad' => 'tipo-actividad',
			'programa'  => 'tipo-programa',
			'post'      => 'category',
		);
		$args    = array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => $count,
			'post__not_in'   => array( $post_id ),
			'no_found_rows'  => true,
		);

		if ( 'actividad' === $post_type ) {
			return self::upcoming_activities( $count, array( 'post__not_in' => array( $post_id ) ) );
		}

		$tax = $tax_map[ $post_type ] ?? '';
		if ( $tax && $post_id ) {
			$terms = wp_get_post_terms( $post_id, $tax, array( 'fields' => 'ids' ) );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$args['tax_query'] = array(
					array(
						'taxonomy' => $tax,
						'terms'    => $terms,
					),
				);
			}
		}
		$posts = get_posts( $args );

		// Si la taxonomía da pocos resultados, se completa con los más recientes.
		if ( count( $posts ) < $count && isset( $args['tax_query'] ) ) {
			unset( $args['tax_query'] );
			$args['post__not_in'] = array_merge( array( $post_id ), wp_list_pluck( $posts, 'ID' ) );
			$args['posts_per_page'] = $count - count( $posts );
			$posts = array_merge( $posts, get_posts( $args ) );
		}
		return $posts;
	}
}
