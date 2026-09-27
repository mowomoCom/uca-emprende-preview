<?php
/**
 * Artículo destacado del blog (BlogPage.jsx → DESTACADO).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/query.php';
require_once MWM_UCA_BLOCKS_DIR . 'blog-grid/card.php';

$mwm_post = null;
if ( ! empty( $attributes['postId'] ) ) {
	$mwm_post = get_post( (int) $attributes['postId'] );
	if ( ! $mwm_post || 'post' !== $mwm_post->post_type || 'publish' !== $mwm_post->post_status ) {
		$mwm_post = null;
	}
}
if ( ! $mwm_post ) {
	$mwm_post = mwm_uca_blog_featured_post();
}
if ( ! $mwm_post ) {
	return;
}

$mwm_url     = get_permalink( $mwm_post );
$mwm_cat     = mwm_uca_blog_card_category( $mwm_post );
$mwm_thumb   = get_post_thumbnail_id( $mwm_post );
$mwm_ribbon  = (string) ( $attributes['ribbonLabel'] ?? '' );
$mwm_link    = (string) ( $attributes['linkLabel'] ?? '' );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-blog-featured alignfull' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php esc_attr_e( 'Artículo destacado', 'ucaemprende' ); ?>">
	<div class="mwm-container">
		<article class="mwm-blog-featured__card">
			<div class="mwm-blog-featured__media<?php echo $mwm_thumb ? '' : ' is-empty'; ?>" aria-hidden="true">
				<?php
				if ( $mwm_thumb ) {
					echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$mwm_thumb,
						'large',
						false,
						array(
							'class'         => 'mwm-blog-featured__img',
							'alt'           => '',
							'fetchpriority' => 'high',
							'loading'       => 'eager',
							'sizes'         => '(max-width: 760px) 100vw, 700px',
						)
					);
				}
				?>
			</div>
			<div class="mwm-blog-featured__body">
				<div class="mwm-blog-featured__tags">
					<?php if ( '' !== $mwm_ribbon ) : ?>
						<span class="mwm-badge mwm-badge--ribbon"><?php echo esc_html( $mwm_ribbon ); ?></span>
					<?php endif; ?>
					<?php if ( $mwm_cat ) : ?>
						<span class="mwm-eyebrow"><?php echo esc_html( $mwm_cat->name ); ?></span>
					<?php endif; ?>
				</div>
				<h2 class="mwm-blog-featured__title">
					<a class="mwm-blog-featured__link" href="<?php echo esc_url( $mwm_url ); ?>"><?php echo esc_html( get_the_title( $mwm_post ) ); ?></a>
				</h2>
				<p class="mwm-blog-featured__excerpt"><?php echo esc_html( mwm_uca_blog_card_excerpt( $mwm_post, 36 ) ); ?></p>
				<div class="mwm-blog-featured__foot">
					<span class="mwm-blog-featured__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c', $mwm_post ) ); ?>"><?php echo esc_html( mwm_uca_date_short( get_the_date( 'Y-m-d', $mwm_post ) ) ); ?></time>
						· <?php echo esc_html( mwm_uca_read_time( $mwm_post ) ); ?>
					</span>
					<?php if ( '' !== $mwm_link ) : ?>
						<span class="mwm-blog-featured__more" aria-hidden="true"><?php echo esc_html( $mwm_link ); ?> <?php echo mwm_uca_icon( 'arrowRight', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<?php endif; ?>
				</div>
			</div>
		</article>
	</div>
</section>
