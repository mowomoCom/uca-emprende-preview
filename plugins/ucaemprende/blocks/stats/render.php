<?php
/**
 * Cifras (HeroEditorial.jsx → StatInline · CoworkingPage.jsx → CIFRAS · Cards.jsx → StatBlock).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_items = array_filter(
	(array) ( $attributes['items'] ?? array() ),
	function ( $s ) {
		return is_array( $s ) && '' !== trim( (string) ( $s['value'] ?? '' ) );
	}
);
if ( ! $mwm_items ) {
	return;
}

$mwm_variant = 'centrado' === ( $attributes['variant'] ?? 'inline' ) ? 'centrado' : 'inline';
$mwm_cols    = in_array( (string) ( $attributes['columns'] ?? '4' ), array( '2', '3', '4' ), true ) ? (string) $attributes['columns'] : '4';

$mwm_classes  = 'mwm-stats alignfull is-' . $mwm_variant;
$mwm_classes .= 'alt' === ( $attributes['background'] ?? 'white' ) ? ' is-bg-alt' : '';
$mwm_classes .= 'normal' === ( $attributes['spacing'] ?? 'compact' ) ? ' is-spacing-normal' : '';
$mwm_classes .= ! empty( $attributes['borderTop'] ) ? ' has-border-top' : '';
$mwm_classes .= ! empty( $attributes['borderBottom'] ) ? ' has-border-bottom' : '';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_classes ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-stats__grid is-cols-<?php echo esc_attr( $mwm_cols ); ?>" style="--mwm-stats-cols:<?php echo esc_attr( $mwm_cols ); ?>">
			<?php foreach ( $mwm_items as $mwm_s ) : ?>
				<div class="mwm-stats__item">
					<p class="mwm-stats__value">
						<span><?php echo esc_html( (string) $mwm_s['value'] ); ?></span><?php if ( ! empty( $mwm_s['suffix'] ) ) : ?><span class="mwm-stats__suffix"><?php echo esc_html( (string) $mwm_s['suffix'] ); ?></span><?php endif; ?>
					</p>
					<?php if ( ! empty( $mwm_s['label'] ) ) : ?>
						<p class="mwm-stats__label"><?php echo esc_html( (string) $mwm_s['label'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
