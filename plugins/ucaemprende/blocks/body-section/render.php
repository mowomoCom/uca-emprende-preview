<?php
/**
 * Ficha · bloque de contenido (BodyBlock de ActividadDetalle.jsx / PgBlock de ProgramaPage.jsx).
 *
 * @package MwmUcaEmprende
 *
 * @var array  $attributes
 * @var string $content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_title   = trim( (string) ( $attributes['title'] ?? '' ) );
$mwm_body    = trim( (string) $content );
$mwm_is_edit = defined( 'REST_REQUEST' ) && REST_REQUEST;

// En front, si no hay contenido interior, no se pinta el título suelto.
if ( '' === trim( wp_strip_all_tags( $mwm_body, true ) ) && false === strpos( $mwm_body, '<img' ) && ! $mwm_is_edit ) {
	return;
}

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-body-section' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<?php if ( '' !== $mwm_title ) : ?>
		<h2 class="mwm-body-section__title"><?php echo esc_html( $mwm_title ); ?></h2>
	<?php endif; ?>
	<div class="mwm-body-section__content">
		<?php echo $mwm_body; // phpcs:ignore -- HTML de los bloques interiores. ?>
	</div>
</section>
