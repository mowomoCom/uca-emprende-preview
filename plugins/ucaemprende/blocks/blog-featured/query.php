<?php
/**
 * Artículo destacado del blog: el último con meta «destacado»; si no hay, el más reciente.
 * Compartido por mwm/blog-featured y mwm/blog-grid (excludeFeatured).
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_blog_featured_post' ) ) {
	function mwm_uca_blog_featured_post(): ?WP_Post {
		static $cache = false;
		if ( false !== $cache ) {
			return $cache;
		}
		$base  = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		);
		$posts = get_posts(
			$base + array(
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => 'destacado',
						'value'   => array( '1', 'true' ),
						'compare' => 'IN',
					),
				),
			)
		);
		if ( ! $posts ) {
			$posts = get_posts( $base );
		}
		$cache = $posts ? $posts[0] : null;
		return $cache;
	}
}
