<?php
/**
 * Tarjeta de artículo (Cards.jsx → BlogCard), reutilizable por otros bloques:
 *   require_once MWM_UCA_BLOCKS_DIR . 'blog-grid/card.php';
 *   echo mwm_uca_blog_card( $post, array( 'heading' => 'h3', 'ratio' => 'square' ) );
 *
 * Acepta cualquier tipo de contenido (la búsqueda la usa): los que no son artículos llevan
 * etiqueta de tipo («Actividad · 6 oct», «Programa», «Página») en lugar de la categoría.
 *
 * Los estilos viven en blocks/blog-grid/style.css (handle «mwm-blog-grid-style»), que se
 * encola al llamar a la función. En el editor, añade ese handle al "style" del block.json
 * del bloque que la reutilice: "style": [ "file:./style.css", "mwm-blog-grid-style" ].
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_blog_card_category' ) ) {
	/**
	 * Categoría principal de un post (la primera que no sea la de por defecto).
	 */
	function mwm_uca_blog_card_category( WP_Post $post ): ?WP_Term {
		$cats = get_the_category( $post->ID );
		if ( ! $cats ) {
			return null;
		}
		$default = (int) get_option( 'default_category' );
		foreach ( $cats as $cat ) {
			if ( (int) $cat->term_id !== $default ) {
				return $cat;
			}
		}
		return $cats[0];
	}
}

if ( ! function_exists( 'mwm_uca_blog_card_excerpt' ) ) {
	/**
	 * Entradilla del artículo: meta «lead» o extracto.
	 */
	function mwm_uca_blog_card_excerpt( WP_Post $post, int $words = 28 ): string {
		$lead = (string) get_post_meta( $post->ID, 'lead', true );
		if ( '' === $lead ) {
			$lead = has_excerpt( $post ) ? (string) $post->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) ), $words, '…' );
		}
		return $lead;
	}
}

if ( ! function_exists( 'mwm_uca_blog_card_type' ) ) {
	/**
	 * Etiqueta de tipo para las tarjetas que no son artículos (búsqueda):
	 * «Actividad · 6 oct» (fecha del evento), «Programa», «Página» o el nombre del tipo.
	 */
	function mwm_uca_blog_card_type( WP_Post $post ): string {
		switch ( $post->post_type ) {
			case 'post':
				return '';
			case 'actividad':
				$a     = function_exists( 'mwm_uca_activity' ) ? mwm_uca_activity( $post ) : array();
				$d     = $a['date'] ?? array();
				$label = __( 'Actividad', 'ucaemprende' );
				return ! empty( $d['ts'] ) ? $label . ' · ' . (int) $d['day'] . ' ' . $d['month_short'] : $label;
			case 'programa':
				return __( 'Programa', 'ucaemprende' );
			case 'page':
				return __( 'Página', 'ucaemprende' );
		}
		$obj = get_post_type_object( $post->post_type );
		return $obj ? (string) $obj->labels->singular_name : '';
	}
}

if ( ! function_exists( 'mwm_uca_blog_card' ) ) {
	/**
	 * HTML de una tarjeta de artículo (o de cualquier tipo de contenido, p. ej. en la búsqueda).
	 *
	 * @param WP_Post $post Entrada de cualquier tipo.
	 * @param array   $opts heading (h2|h3|h4), readLabel (solo artículos), ratio (landscape|square),
	 *                    excerpt (bool, por defecto true).
	 */
	function mwm_uca_blog_card( WP_Post $post, array $opts = array() ): string {
		if ( wp_style_is( 'mwm-blog-grid-style', 'registered' ) ) {
			wp_enqueue_style( 'mwm-blog-grid-style' );
		}

		$heading = (string) ( $opts['heading'] ?? 'h3' );
		$heading = in_array( $heading, array( 'h2', 'h3', 'h4' ), true ) ? $heading : 'h3';
		$ratio   = 'square' === ( $opts['ratio'] ?? '' ) ? 'square' : 'landscape';
		$is_post = 'post' === $post->post_type;
		$type    = mwm_uca_blog_card_type( $post );
		$reads   = array(
			'actividad' => __( 'Ver actividad', 'ucaemprende' ),
			'programa'  => __( 'Ver programa', 'ucaemprende' ),
		);
		$read    = $is_post
			? (string) ( $opts['readLabel'] ?? __( 'Leer', 'ucaemprende' ) )
			: ( $reads[ $post->post_type ] ?? __( 'Ver', 'ucaemprende' ) );
		$url     = get_permalink( $post );
		$title   = get_the_title( $post );
		$cat     = $is_post ? mwm_uca_blog_card_category( $post ) : null;
		$excerpt = ( $opts['excerpt'] ?? true ) ? trim( mwm_uca_blog_card_excerpt( $post ) ) : '';
		$thumb   = get_post_thumbnail_id( $post );
		$media   = $thumb
			? wp_get_attachment_image(
				$thumb,
				'medium_large',
				false,
				array(
					'class'    => 'mwm-blog-card__img',
					'alt'      => '',
					'loading'  => 'lazy',
					'decoding' => 'async',
					'sizes'    => '(max-width: 760px) 100vw, (max-width: 1080px) 50vw, 400px',
				)
			)
			: '';

		ob_start();
		?>
		<article class="mwm-blog-card is-<?php echo esc_attr( $ratio ); ?> is-type-<?php echo esc_attr( sanitize_html_class( $post->post_type ) ); ?>">
			<div class="mwm-blog-card__media<?php echo $media ? '' : ' is-empty'; ?>" aria-hidden="true">
				<?php echo $media; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="mwm-blog-card__body">
				<?php if ( '' !== $type ) : ?>
					<p class="mwm-eyebrow mwm-blog-card__type"><?php echo esc_html( $type ); ?></p>
				<?php elseif ( $cat ) : ?>
					<p class="mwm-eyebrow mwm-blog-card__cat"><?php echo esc_html( $cat->name ); ?></p>
				<?php endif; ?>
				<<?php echo $heading; // phpcs:ignore ?> class="mwm-blog-card__title">
					<a class="mwm-blog-card__link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
				</<?php echo $heading; // phpcs:ignore ?>>
				<?php if ( '' !== $excerpt ) : ?>
					<p class="mwm-blog-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
				<?php endif; ?>
				<div class="mwm-blog-card__foot">
					<?php if ( $is_post ) : ?>
						<time class="mwm-blog-card__date" datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( mwm_uca_date_short( get_the_date( 'Y-m-d', $post ) ) ); ?></time>
					<?php else : ?>
						<span></span>
					<?php endif; ?>
					<span class="mwm-blog-card__more" aria-hidden="true"><?php echo esc_html( $read ); ?> →</span>
				</div>
			</div>
		</article>
		<?php
		return (string) ob_get_clean();
	}
}
