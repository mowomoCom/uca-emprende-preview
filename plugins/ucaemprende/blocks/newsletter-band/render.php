<?php
/**
 * Banda de boletín (StoriesAndNewsletter.jsx → NewsletterBand).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_form_id = ! empty( $attributes['formId'] ) ? $attributes['formId'] : mwm_uca_setting( 'newsletter_form' );
$mwm_cf7     = mwm_uca_cf7( $mwm_form_id, 'mwm-form mwm-form--inverse mwm-newsletter-band__form', __( 'Suscripción al boletín', 'ucaemprende' ) );
if ( '' === $mwm_cf7 && ! empty( $attributes['formId'] ) ) {
	// ID del bloque inexistente: se usa el boletín global de Ajustes.
	$mwm_cf7 = mwm_uca_cf7( mwm_uca_setting( 'newsletter_form' ), 'mwm-form mwm-form--inverse mwm-newsletter-band__form', __( 'Suscripción al boletín', 'ucaemprende' ) );
}
$mwm_label   = (string) ( $attributes['formLabel'] ?? '' );
$mwm_uid     = wp_unique_id( 'mwm-nl-' );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-newsletter-band mwm-section is-bg-brand alignfull' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-newsletter-band__grid">
			<div class="mwm-newsletter-band__text">
				<?php if ( ! empty( $attributes['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow"><?php echo esc_html( $attributes['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['title'] ) ) : ?>
					<h2 class="mwm-newsletter-band__title"><?php echo mwm_uca_title( (string) $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['text'] ) ) : ?>
					<p class="mwm-newsletter-band__lead"><?php echo esc_html( $attributes['text'] ); ?></p>
				<?php endif; ?>
			</div>

			<div class="mwm-newsletter-band__action">
				<?php if ( $mwm_cf7 ) : ?>
					<?php if ( '' !== $mwm_label ) : ?>
						<p class="mwm-newsletter-band__label" aria-hidden="true"><?php echo esc_html( $mwm_label ); ?></p>
					<?php endif; ?>
					<?php echo $mwm_cf7; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php elseif ( ! mwm_uca_is_editor_preview() ) : ?>
					<?php echo mwm_uca_form_unavailable( 'is-inverse' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<form class="mwm-form mwm-form--inverse mwm-newsletter-band__form" action="#" method="post" onsubmit="return false;">
						<label class="mwm-newsletter-band__label" for="<?php echo esc_attr( $mwm_uid ); ?>"><?php echo esc_html( $mwm_label ? $mwm_label : __( 'Tu email', 'ucaemprende' ) ); ?></label>
						<div class="mwm-form__inline">
							<input type="email" id="<?php echo esc_attr( $mwm_uid ); ?>" name="email" required autocomplete="email" placeholder="tu.nombre@uca.es">
							<button type="submit" class="mwm-btn mwm-btn--primary mwm-btn--lg"><?php echo esc_html( (string) ( $attributes['buttonLabel'] ?? 'Suscribirme' ) ); ?></button>
						</div>
						<p class="mwm-form__legal">
							<label>
								<input type="checkbox" name="privacidad" required>
								<span>
									<?php
									printf(
										/* translators: %s: enlace a la política de privacidad */
										esc_html__( 'He leído la %s y acepto el tratamiento de mis datos.', 'ucaemprende' ),
										'<a href="' . esc_url( mwm_uca_page_url( 'privacidad' ) ) . '">' . esc_html__( 'política de privacidad', 'ucaemprende' ) . '</a>'
									);
									?>
								</span>
							</label>
						</p>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
