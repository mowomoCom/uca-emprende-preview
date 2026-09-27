<?php
/**
 * Tarjeta promocional partida (ServicesAndOlivillo.jsx → OlivilloHero).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_image = is_array( $attributes['image'] ?? null ) ? $attributes['image'] : array();
if ( empty( $mwm_image['alt'] ) ) {
	$mwm_image['alt'] = __( 'Edificio El Olivillo, coworking UCA Emprende, casco histórico de Cádiz', 'ucaemprende' );
}
$mwm_img = mwm_uca_image(
	$mwm_image,
	'large',
	array( 'class' => 'mwm-promo-card__img' ),
	mwm_uca_theme_asset( 'img/defaults/olivillo.jpg' )
);

$mwm_location = (string) ( $attributes['location'] ?? '' );
$mwm_figure   = (string) ( $attributes['figure'] ?? '' );
$mwm_suffix   = (string) ( $attributes['figureSuffix'] ?? '' );
$mwm_flabel   = (string) ( $attributes['figureLabel'] ?? '' );
$mwm_eyebrow  = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title    = (string) ( $attributes['title'] ?? '' );
$mwm_text     = (string) ( $attributes['text'] ?? '' );
$mwm_facts    = array_filter(
	(array) ( $attributes['facts'] ?? array() ),
	function ( $f ) {
		return is_array( $f ) && ( '' !== (string) ( $f['label'] ?? '' ) || '' !== (string) ( $f['value'] ?? '' ) );
	}
);
$mwm_buttons  = mwm_uca_button( (string) ( $attributes['primaryLabel'] ?? '' ), mwm_uca_url( $attributes['primaryUrl'] ?? '' ), 'secondary', 'lg' )
	. mwm_uca_button( (string) ( $attributes['secondaryLabel'] ?? '' ), mwm_uca_url( $attributes['secondaryUrl'] ?? '' ), 'ghost', 'md', array( 'iconRight' => 'arrowRight' ) );

$mwm_classes = 'mwm-promo-card mwm-section alignfull';
$mwm_classes .= 'white' === ( $attributes['background'] ?? 'alt' ) ? '' : ' is-bg-alt';
$mwm_classes .= empty( $attributes['padTop'] ) ? ' is-pad-top-0' : '';
$mwm_classes .= ! empty( $attributes['reverse'] ) ? ' is-reverse' : '';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_classes ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-promo-card__card">
			<div class="mwm-promo-card__media">
				<?php echo $mwm_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="mwm-promo-card__shade" aria-hidden="true"></span>

				<?php if ( '' !== $mwm_location ) : ?>
					<span class="mwm-promo-card__pill"><?php echo mwm_uca_icon( 'mapPin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $mwm_location ); ?></span>
				<?php endif; ?>

				<?php if ( '' !== $mwm_figure || '' !== $mwm_flabel ) : ?>
					<div class="mwm-promo-card__figure">
						<?php if ( '' !== $mwm_figure ) : ?>
							<p class="mwm-promo-card__figure-value"><?php echo esc_html( $mwm_figure ); ?><?php if ( '' !== $mwm_suffix ) : ?><span><?php echo esc_html( $mwm_suffix ); ?></span><?php endif; ?></p>
						<?php endif; ?>
						<?php if ( '' !== $mwm_flabel ) : ?>
							<p class="mwm-promo-card__figure-label"><?php echo esc_html( $mwm_flabel ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="mwm-promo-card__content">
				<?php if ( '' !== $mwm_eyebrow ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $mwm_title ) : ?>
					<h2 class="mwm-promo-card__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( '' !== trim( $mwm_text ) ) : ?>
					<p class="mwm-promo-card__text"><?php echo mwm_uca_kses( $mwm_text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>

				<?php if ( $mwm_facts ) : ?>
					<dl class="mwm-promo-card__facts">
						<?php foreach ( $mwm_facts as $mwm_fact ) : ?>
							<div class="mwm-promo-card__fact">
								<dt><?php echo esc_html( (string) ( $mwm_fact['label'] ?? '' ) ); ?></dt>
								<dd><?php echo esc_html( (string) ( $mwm_fact['value'] ?? '' ) ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>

				<?php if ( '' !== $mwm_buttons ) : ?>
					<div class="mwm-btn-group"><?php echo $mwm_buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
