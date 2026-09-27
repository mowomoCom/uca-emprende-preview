<?php
/**
 * Tarjeta de artículo (Cards.jsx → BlogCard), reutilizable por otros bloques:
 *   require_once MWM_UCA_BLOCKS_DIR . 'blog-grid/card.php';
 *   echo mwm_uca_blog_card( $post );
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

if ( ! function_exists( 'mwm_uca_blog_card' ) ) {
	/**
	 * HTML de una tarjeta de artículo.
	 *
	 * @param WP_Post $post Artículo.
	 * @param array   $opts heading (h2|h3|h4), readLabel.
	 */
	function mwm_uca_blog_card( WP_Post $post, array $opts = array() ): string {
		if ( wp_style_is( 'mwm-blog-grid-style', 'registered' ) ) {
			wp_enqueue_style( 'mwm-blog-grid-style' );
		}

		$heading = (string) ( $opts['heading'] ?? 'h3' );
		$heading = in_array( $heading, array( 'h2', 'h3', 'h4' ), true ) ? $heading : 'h3';
		$read    = (string) ( $opts['readLabel'] ?? __( 'Leer', 'ucaemprende' ) );
		$url     = get_permalink( $post );
		$title   = get_the_title( $post );
		$cat     = mwm_uca_blog_card_category( $post );
		$date    = get_the_date( 'Y-m-d', $post );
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
		<article class="mwm-blog-card">
			<div class="mwm-blog-card__media<?php echo $media ? '' : ' is-empty'; ?>" aria-hidden="true">
				<?php echo $media; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="mwm-blog-card__body">
				<?php if ( $cat ) : ?>
					<p class="mwm-eyebrow mwm-blog-card__cat"><?php echo esc_html( $cat->name ); ?></p>
				<?php endif; ?>
				<<?php echo $heading; // phpcs:ignore ?> class="mwm-blog-card__title">
					<a class="mwm-blog-card__link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
				</<?php echo $heading; // phpcs:ignore ?>>
				<p class="mwm-blog-card__excerpt"><?php echo esc_html( mwm_uca_blog_card_excerpt( $post ) ); ?></p>
				<div class="mwm-blog-card__foot">
					<time class="mwm-blog-card__date" datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( mwm_uca_date_short( $date ) ); ?></time>
					<span class="mwm-blog-card__more" aria-hidden="true"><?php echo esc_html( $read ); ?> →</span>
				</div>
			</div>
		</article>
		<?php
		return (string) ob_get_clean();
	}
}
