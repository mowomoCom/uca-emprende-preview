<?php
/**
 * Ajustes del front: sección activa del menú en fichas/archivos, SEO básico y limpieza de <head>.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Front {

	public function init(): void {
		add_filter( 'nav_menu_css_class', array( $this, 'current_section_class' ), 10, 2 );
		add_filter( 'nav_menu_link_attributes', array( $this, 'current_section_aria' ), 10, 2 );
		add_action( 'wp_head', array( $this, 'meta_tags' ), 2 );
		add_action( 'init', array( $this, 'disable_emojis' ) );
	}

	/**
	 * Slug de la página de sección que corresponde a la vista actual (o '').
	 */
	private function section_slug(): string {
		if ( is_singular( 'actividad' ) || is_tax( 'tipo-actividad' ) ) {
			return 'actividades';
		}
		if ( is_singular( 'programa' ) ) {
			return 'programas';
		}
		if ( is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) {
			return 'blog';
		}
		return '';
	}

	/**
	 * ¿El ítem de menú apunta a la página de la sección actual?
	 *
	 * @param \WP_Post $item Ítem de menú.
	 */
	private function is_section_item( $item ): bool {
		$slug = $this->section_slug();
		if ( '' === $slug || 'page' !== ( $item->object ?? '' ) ) {
			return false;
		}
		$page = get_post( (int) $item->object_id );
		return $page && $slug === $page->post_name;
	}

	public function current_section_class( array $classes, $item ): array {
		if ( $this->is_section_item( $item ) ) {
			$classes[] = 'current-menu-item';
		}
		return $classes;
	}

	public function current_section_aria( array $atts, $item ): array {
		if ( $this->is_section_item( $item ) ) {
			$atts['aria-current'] = 'page';
		}
		return $atts;
	}

	/**
	 * Meta description, Open Graph y canonical de archivos (WordPress solo pone canonical en singulares).
	 * Si hay un plugin SEO activo (Yoast, Rank Math, SEOPress, AIOSEO) no se imprime nada.
	 */
	public function meta_tags(): void {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
			return;
		}

		$title = wp_get_document_title();
		$desc  = '';
		$image = '';
		$url   = '';

		if ( is_singular() ) {
			$id    = get_queried_object_id();
			$desc  = (string) get_post_meta( $id, 'lead', true );
			$desc  = '' !== $desc ? $desc : ( has_excerpt( $id ) ? get_the_excerpt( $id ) : '' );
			$image = (string) get_the_post_thumbnail_url( $id, 'large' );
			$url   = (string) get_permalink( $id );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$desc = wp_strip_all_tags( term_description() );
			$url  = (string) get_term_link( get_queried_object() );
		} elseif ( is_search() ) {
			$url = '';
		}

		if ( '' === $desc ) {
			$desc = (string) get_bloginfo( 'description' );
		}
		if ( '' === $image ) {
			$image = mwm_uca_theme_asset( 'img/defaults/olivillo.jpg' );
		}
		$desc = wp_trim_words( wp_strip_all_tags( $desc ), 32, '…' );

		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		// Canonical en archivos de taxonomía (en singulares ya lo pone WordPress con rel_canonical()).
		if ( ( is_category() || is_tag() || is_tax() ) && $url && ! is_wp_error( $url ) ) {
			$paged = (int) get_query_var( 'paged' );
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $paged > 1 ? get_pagenum_link( $paged ) : $url ) );
		}
		if ( is_search() ) {
			echo '<meta name="robots" content="noindex, follow">' . "\n";
		}

		$og = array(
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:locale'      => 'es_ES',
			'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $url && ! is_wp_error( $url ) ? $url : home_url( add_query_arg( array() ) ),
			'og:image'       => $image,
			'twitter:card'   => 'summary_large_image',
		);
		foreach ( $og as $property => $content ) {
			if ( '' === (string) $content ) {
				continue;
			}
			$attr = 0 === strpos( $property, 'twitter:' ) ? 'name' : 'property';
			printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $attr ), esc_attr( $property ), esc_attr( (string) $content ) );
		}
	}

	/**
	 * Sin script/estilos de emojis de WordPress (peso extra en todas las páginas).
	 */
	public function disable_emojis(): void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
}
