<?php
/**
 * Ficha · personas en píldoras (ProgramaPage.jsx :136-145).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'mentores' === ( $attributes['source'] ?? 'mentores' ) ) {
	$mwm_id    = mwm_uca_context_post( 'programa', $block ?? null, 'mentores' );
	$mwm_items = $mwm_id ? mwm_uca_meta( $mwm_id, 'mentores' ) : array();
} else {
	$mwm_items = $attributes['items'] ?? array();
}
$mwm_items = array_values( array_filter( array_map( 'trim', array_map( 'strval', (array) $mwm_items ) ), 'strlen' ) );

if ( ! $mwm_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="mwm-empty">' . esc_html__( 'Sin elementos: rellena los mentores del programa o elige «Lista propia».', 'ucaemprende' ) . '</p>';
	}
	return;
}

$mwm_title   = trim( (string) ( $attributes['title'] ?? '' ) );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-pill-list mwm-body-block' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<?php if ( '' !== $mwm_title ) : ?>
		<h2 class="mwm-body-section__title"><?php echo esc_html( $mwm_title ); ?></h2>
	<?php endif; ?>
	<ul class="mwm-pill-list__items">
		<?php
		foreach ( $mwm_items as $mwm_item ) :
			$mwm_name = trim( (string) preg_split( '/\s*[·|]\s*/u', $mwm_item )[0] );
			?>
			<li class="mwm-pill-list__item">
				<span class="mwm-pill-list__avatar" aria-hidden="true"><?php echo esc_html( mwm_uca_initials( $mwm_name ) ); ?></span>
				<span><?php echo esc_html( $mwm_item ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
