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
	 * Startups para "Casos de éxito". Se devuelven todas (hasta $pool) para barajar en cliente,
	 * así la caché de página no congela siempre las mismas tres.
	 */
	public static function startups( int $pool = 30, string $orderby = 'rand', array $tax_query = array() ): array {
		$posts = get_posts(
			array(
				'post_type'      => 'startup',
				'post_status'    => 'publish',
				'posts_per_page' => $pool,
				'no_found_rows'  => true,
				'orderby'        => $orderby,
				'order'          => 'date' === $orderby ? 'DESC' : 'ASC',
				'tax_query'      => $tax_query,
			)
		);
		$out = array();
		foreach ( $posts as $p ) {
			$terms = get_the_terms( $p->ID, 'sector' );
			$thumb = get_post_thumbnail_id( $p->ID );
			$out[] = array(
				'company'      => get_the_title( $p ),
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
