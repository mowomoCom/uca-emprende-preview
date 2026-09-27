<?php
/**
 * Galería en rejilla (CoworkingPage.jsx → GALERÍA).
 *
 * Cada foto ocupa N columnas × M filas de una rejilla de 4 columnas y filas de 220px.
 * `fallback` (atributo técnico) es la foto de la maqueta que se usa mientras no se elige una.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a     = $attributes;
$mwm_items = array();
foreach ( (array) ( $mwm_a['items'] ?? array() ) as $mwm_it ) {
	if ( ! is_array( $mwm_it ) ) {
		continue;
	}
	$mwm_fallback = ! empty( $mwm_it['fallback'] ) ? mwm_uca_theme_asset( (string) $mwm_it['fallback'] ) : '';
	$mwm_html     = mwm_uca_image(
		$mwm_it['image'] ?? null,
		'large',
		array(
			'class' => 'mwm-gallery-grid__img',
			'alt'   => (string) ( $mwm_it['alt'] ?? '' ),
		),
		$mwm_fallback
	);
	if ( '' === $mwm_html ) {
		continue;
	}
	$mwm_span = preg_match( '/^([1-4])x([12])$/', (string) ( $mwm_it['span'] ?? '' ), $mwm_m ) ? $mwm_m : array( '', '1', '1' );

	$mwm_items[] = array(
		'html' => $mwm_html,
		'cols' => (int) $mwm_span[1],
		'rows' => (int) $mwm_span[2],
	);
}

$mwm_class   = 'mwm-gallery-grid mwm-section alignfull' . ( 'alt' === ( $mwm_a['background'] ?? 'white' ) ? ' is-bg-alt' : '' );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( ! empty( $mwm_a['eyebrow'] ) || ! empty( $mwm_a['title'] ) ) : ?>
			<div class="mwm-gallery-grid__head">
				<?php if ( ! empty( $mwm_a['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['title'] ) ) : ?>
					<h2 class="mwm-gallery-grid__title"><?php echo mwm_uca_title( (string) $mwm_a['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $mwm_items ) : ?>
			<ul class="mwm-gallery-grid__grid">
				<?php foreach ( $mwm_items as $mwm_it ) : ?>
					<li class="mwm-gallery-grid__item" style="--mwm-cols:<?php echo (int) $mwm_it['cols']; ?>;--mwm-rows:<?php echo (int) $mwm_it['rows']; ?>">
						<?php echo $mwm_it['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
