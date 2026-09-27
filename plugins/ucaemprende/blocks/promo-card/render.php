<?php
/**
 * Tarjeta promocional partida (ServicesAndOlivillo.jsx → OlivilloHero): Coworking UCA – El Olivillo.
 * Un único CTA; la cifra sobre la foto solo se pinta si se activa «Mostrar cifra».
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
	array(
		'class' => 'mwm-promo-card__img',
		'sizes' => '(max-width: 760px) 100vw, 640px',
	),
	mwm_uca_theme_asset( 'img/defaults/olivillo.jpg' )
);

$mwm_location = (string) ( $attributes['location'] ?? '' );
$mwm_show_fig = ! empty( $attributes['showFigure'] );
$mwm_figure   = $mwm_show_fig ? (string) ( $attributes['figure'] ?? '' ) : '';
$mwm_suffix   = (string) ( $attributes['figureSuffix'] ?? '' );
$mwm_flabel   = $mwm_show_fig ? (string) ( $attributes['figureLabel'] ?? '' ) : '';
$mwm_eyebrow  = (string) ( $attributes['eyebrow'] ?? '' );
// El guion de «Coworking UCA – El Olivillo» no debe quedarse solo al principio de línea.
$mwm_title    = preg_replace( '/ ([–—-]) /u', "\u{00A0}$1 ", (string) ( $attributes['title'] ?? '' ) );
$mwm_text     = (string) ( $attributes['text'] ?? '' );
$mwm_features = array_filter(
	(array) ( $attributes['features'] ?? array() ),
	static function ( $f ) {
		return is_array( $f ) && '' !== trim( (string) ( $f['text'] ?? '' ) );
	}
);
$mwm_button   = mwm_uca_button( (string) ( $attributes['buttonLabel'] ?? '' ), mwm_uca_url( $attributes['buttonUrl'] ?? '' ), 'secondary', 'lg', array( 'iconRight' => 'arrowRight' ) );

$mwm_classes  = 'mwm-promo-card mwm-section alignfull';
$mwm_classes .= 'alt' === ( $attributes['background'] ?? 'white' ) ? ' is-bg-alt' : '';
$mwm_classes .= ( isset( $attributes['padTop'] ) && ! $attributes['padTop'] ) ? ' is-pad-top-0' : '';
$mwm_classes .= ! empty( $attributes['reverse'] ) ? ' is-reverse' : '';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_classes ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-promo-card__card">
			<div class="mwm-promo-card__media<?php echo ( '' !== $mwm_figure || '' !== $mwm_flabel ) ? ' has-figure' : ''; ?>">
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

				<?php if ( $mwm_features ) : ?>
					<ul class="mwm-promo-card__features" role="list">
						<?php foreach ( $mwm_features as $mwm_feature ) : ?>
							<li class="mwm-promo-card__feature">
								<span class="mwm-promo-card__feature-icon" aria-hidden="true"><?php echo mwm_uca_icon( (string) ( $mwm_feature['icon'] ?? 'check' ), 16, 2 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span><?php echo esc_html( (string) $mwm_feature['text'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( '' !== $mwm_button ) : ?>
					<div class="mwm-promo-card__cta"><?php echo $mwm_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
