<?php
/**
 * Sección con cabecera estándar (.mwm-section-head) + bloques internos.
 *
 * @package MwmUcaEmprende
 *
 * @var array  $attributes
 * @var string $content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a      = $attributes;
$mwm_center = 'center' === ( $mwm_a['alignment'] ?? 'left' );
$mwm_pad    = in_array( $mwm_a['padding'] ?? 'md', array( 'lg', 'md', 'sm', 'none' ), true ) ? $mwm_a['padding'] : 'md';
$mwm_inner  = trim( (string) $content );
$mwm_cta    = mwm_uca_button( (string) ( $mwm_a['ctaLabel'] ?? '' ), mwm_uca_url( $mwm_a['ctaUrl'] ?? '' ), (string) ( $mwm_a['ctaVariant'] ?? 'outline' ), 'md', array( 'iconRight' => 'arrowRight' ) );

$mwm_class  = 'mwm-section-header mwm-section alignfull is-pad-' . $mwm_pad;
$mwm_class .= 'alt' === ( $mwm_a['background'] ?? 'white' ) ? ' is-bg-alt' : '';
$mwm_class .= '' === $mwm_inner ? ' is-empty' : '';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-section-head<?php echo $mwm_center ? ' is-center' : ''; ?>">
			<div class="mwm-section-head__text">
				<?php if ( ! empty( $mwm_a['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow<?php echo 'accent' === ( $mwm_a['eyebrowTone'] ?? 'primary' ) ? '' : ' is-primary'; ?>"><?php echo esc_html( $mwm_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['title'] ) ) : ?>
					<h2 class="mwm-section-head__title<?php echo '44' === (string) ( $mwm_a['titleSize'] ?? '44' ) ? ' is-sm' : ''; ?>"><?php echo mwm_uca_title( (string) $mwm_a['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['lead'] ) ) : ?>
					<p class="mwm-section-head__lead"><?php echo mwm_uca_kses( (string) $mwm_a['lead'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $mwm_cta ) : ?>
				<div class="mwm-section-header__cta"><?php echo $mwm_cta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $mwm_inner ) : ?>
			<div class="mwm-section-header__body">
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</section>
