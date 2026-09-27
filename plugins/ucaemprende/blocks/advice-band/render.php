<?php
/**
 * Asesoramiento: banda a ancho completo (tinte azul) con texto + CTA y tres pasos o una foto.
 * Diseño distinto a propósito de la tarjeta de El Olivillo (mwm/promo-card), que va justo después en la home.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_eyebrow = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title   = (string) ( $attributes['title'] ?? '' );
$mwm_text    = (string) ( $attributes['text'] ?? '' );
$mwm_button  = mwm_uca_button( (string) ( $attributes['buttonLabel'] ?? '' ), mwm_uca_url( $attributes['buttonUrl'] ?? '' ), 'primary', 'lg', array( 'iconRight' => 'arrowRight' ) );

$mwm_image = is_array( $attributes['image'] ?? null ) ? $attributes['image'] : array();
$mwm_img   = ( ! empty( $mwm_image['id'] ) || ! empty( $mwm_image['url'] ) )
	? mwm_uca_image( $mwm_image, 'large', array( 'class' => 'mwm-advice-band__img', 'sizes' => '(max-width: 760px) 100vw, 560px' ) )
	: '';

$mwm_steps = array_values(
	array_filter(
		(array) ( $attributes['steps'] ?? array() ),
		static function ( $s ) {
			return is_array( $s ) && ( '' !== trim( (string) ( $s['title'] ?? '' ) ) || '' !== trim( (string) ( $s['text'] ?? '' ) ) );
		}
	)
);

$mwm_classes = 'mwm-advice-band mwm-section alignfull' . ( $mwm_img ? ' has-image' : '' ) . ( ( $mwm_img || $mwm_steps ) ? '' : ' is-text-only' );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_classes ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container mwm-advice-band__inner">
		<div class="mwm-advice-band__text">
			<?php if ( '' !== $mwm_eyebrow ) : ?>
				<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $mwm_title ) : ?>
				<h2 class="mwm-advice-band__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php endif; ?>
			<?php if ( '' !== trim( $mwm_text ) ) : ?>
				<p class="mwm-advice-band__lead"><?php echo mwm_uca_kses( $mwm_text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
			<?php if ( '' !== $mwm_button ) : ?>
				<div class="mwm-advice-band__cta"><?php echo $mwm_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>

		<?php if ( $mwm_img ) : ?>
			<figure class="mwm-advice-band__media">
				<?php echo $mwm_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</figure>
		<?php elseif ( $mwm_steps ) : ?>
			<ol class="mwm-advice-band__steps" role="list">
				<?php foreach ( $mwm_steps as $mwm_i => $mwm_step ) : ?>
					<li class="mwm-advice-band__step">
						<span class="mwm-advice-band__icon" aria-hidden="true">
							<?php echo mwm_uca_icon( (string) ( $mwm_step['icon'] ?? 'check' ), 22, 1.75 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<div class="mwm-advice-band__step-body">
							<p class="mwm-advice-band__step-title"><span class="mwm-advice-band__step-num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $mwm_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span> <?php echo esc_html( (string) ( $mwm_step['title'] ?? '' ) ); ?></p>
							<?php if ( '' !== trim( (string) ( $mwm_step['text'] ?? '' ) ) ) : ?>
								<p class="mwm-advice-band__step-text"><?php echo esc_html( (string) $mwm_step['text'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>
