<?php
/**
 * Noticias y oportunidades: las N noticias más recientes (tarjeta mwm_uca_blog_card, imagen cuadrada, H3).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once MWM_UCA_BLOCKS_DIR . 'blog-grid/card.php';

$mwm_count = in_array( (string) ( $attributes['count'] ?? '3' ), array( '3', '6' ), true ) ? (int) $attributes['count'] : 3;
$mwm_args  = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $mwm_count,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
$mwm_cat   = sanitize_title( (string) ( $attributes['category'] ?? '' ) );
if ( $mwm_cat && get_category_by_slug( $mwm_cat ) ) {
	$mwm_args['category_name'] = $mwm_cat;
}
$mwm_posts = get_posts( $mwm_args );

$mwm_eyebrow = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title   = (string) ( $attributes['title'] ?? '' );
$mwm_lead    = (string) ( $attributes['lead'] ?? '' );
$mwm_button  = mwm_uca_button( (string) ( $attributes['buttonLabel'] ?? '' ), mwm_uca_url( $attributes['buttonUrl'] ?? '' ), 'outline', 'md', array( 'iconRight' => 'arrowRight' ) );
$mwm_bg      = 'alt' === ( $attributes['background'] ?? 'white' ) ? ' is-bg-alt' : '';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-news-latest mwm-section alignfull' . $mwm_bg ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( $mwm_cat && ! get_category_by_slug( $mwm_cat ) && mwm_uca_is_editor_preview() ) : ?>
			<p class="mwm-empty"><?php echo esc_html( sprintf( /* translators: %s: slug */ __( "No existe la categoría «%s»: se muestran las noticias de todas las categorías.", "ucaemprende" ), $mwm_cat ) ); ?></p>
		<?php endif; ?>
		<header class="mwm-section-head mwm-news-latest__head">
			<div class="mwm-section-head__text">
				<?php if ( '' !== $mwm_eyebrow ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $mwm_title ) : ?>
					<h2 class="mwm-section-head__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $mwm_lead ) : ?>
					<p class="mwm-section-head__lead"><?php echo esc_html( $mwm_lead ); ?></p>
				<?php endif; ?>
			</div>
			<?php echo $mwm_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</header>

		<?php if ( $mwm_posts ) : ?>
			<ul class="mwm-news-latest__grid" role="list">
				<?php foreach ( $mwm_posts as $mwm_post ) : ?>
					<li>
						<?php
						echo mwm_uca_blog_card( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							$mwm_post,
							array(
								'heading' => 'h3',
								'ratio'   => 'square',
								'excerpt' => ! empty( $attributes['showExcerpt'] ),
							)
						);
						?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<div class="mwm-empty">
				<p class="mwm-empty__title"><?php esc_html_e( 'Aún no hay noticias publicadas', 'ucaemprende' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
