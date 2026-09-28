<?php
/**
 * Hero de inicio: H1 + texto de apoyo + foto cuadrada (70/30 a favor del texto).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_title      = (string) ( $attributes['title'] ?? '' );
$mwm_lead       = (string) ( $attributes['lead'] ?? '' );
$mwm_show_image = ! empty( $attributes['showImage'] );
$mwm_img_html   = '';
if ( $mwm_show_image ) {
	$mwm_img_html = mwm_uca_image(
		is_array( $attributes['image'] ?? null ) ? $attributes['image'] : array(),
		'large',
		array(
			'class'         => 'mwm-hero-home__img',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'sizes'         => '(max-width: 760px) 100vw, 420px',
		)
	);
}

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-hero-home mwm-grid-bg alignfull' . ( $mwm_show_image ? '' : ' is-no-image' ) ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-hero-home__grid">
			<div class="mwm-hero-home__main">
				<h1 class="mwm-hero-home__title"><?php echo mwm_uca_title( $mwm_title, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>

				<?php if ( '' !== trim( $mwm_lead ) ) : ?>
					<div class="mwm-hero-home__lead">
						<span class="mwm-hero-home__lead-bar" aria-hidden="true"></span>
						<p><?php echo mwm_uca_kses( $mwm_lead ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $mwm_show_image ) : ?>
				<div class="mwm-hero-home__media">
					<?php if ( '' !== $mwm_img_html ) : ?>
						<?php echo $mwm_img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<div class="mwm-hero-home__placeholder" aria-hidden="true">
							<span class="mwm-hero-home__placeholder-icon"><svg viewBox="0 0 24 24" width="56" height="56" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></span>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
