<?php
/**
 * Ficha · cuerpo en dos columnas (ActividadDetalle.jsx :119-225, ProgramaPage.jsx :89-182).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var string   $content
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_aside_map = array(
	'activity' => 'mwm/activity-signup',
	'program'  => 'mwm/program-sidebar',
);
$mwm_aside_key = (string) ( $attributes['aside'] ?? 'activity' );
$mwm_aside     = '';
if ( isset( $mwm_aside_map[ $mwm_aside_key ] ) ) {
	$mwm_aside = render_block(
		array(
			'blockName'    => $mwm_aside_map[ $mwm_aside_key ],
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	);
}
$mwm_has_aside = '' !== trim( $mwm_aside );

$mwm_classes = 'mwm-single-layout alignfull' . ( $mwm_has_aside ? ' has-aside is-aside-' . sanitize_html_class( $mwm_aside_key ) : ' no-aside' ) . ( ! empty( $attributes['sticky'] ) ? ' is-sticky' : '' );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_classes ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<div class="mwm-container">
		<div class="mwm-single-layout__grid">
			<div class="mwm-single-layout__main">
				<?php echo $content; // phpcs:ignore -- HTML de los bloques interiores. ?>
			</div>
			<?php if ( $mwm_has_aside ) : ?>
				<aside class="mwm-single-layout__aside">
					<?php echo $mwm_aside; // phpcs:ignore ?>
				</aside>
			<?php endif; ?>
		</div>
	</div>
</section>
