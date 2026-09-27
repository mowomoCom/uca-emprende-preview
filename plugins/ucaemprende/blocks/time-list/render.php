<?php
/**
 * Ficha · programa / itinerario (ActividadDetalle.jsx :143-155, ProgramaPage.jsx :122-134).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_time_list_post' ) ) {
	function mwm_uca_time_list_post( string $post_type, $block = null, string $meta_key = '' ): int {
		$id = ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? (int) $block->context['postId'] : (int) get_the_ID();
		if ( $id && $post_type === get_post_type( $id ) ) {
			return $id;
		}
		$args  = array( 'post_type' => $post_type, 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' );
		$key   = $meta_key;
		$first = $key ? get_posts( $args + array( 'meta_query' => array( array( 'key' => $key, 'value' => array( '', 'a:0:{}' ), 'compare' => 'NOT IN' ) ) ) ) : array();
		if ( ! $first ) {
			$first = get_posts( $args );
		}
		return $first ? (int) $first[0] : 0;
	}
}

$mwm_source  = (string) ( $attributes['source'] ?? 'agenda' );
$mwm_sources = array(
	'agenda' => array( 'actividad', 'hora' ),
	'fases'  => array( 'programa', 'fase' ),
);

if ( isset( $mwm_sources[ $mwm_source ] ) ) {
	$mwm_id      = mwm_uca_time_list_post( $mwm_sources[ $mwm_source ][0], $block ?? null, $mwm_source );
	$mwm_items   = $mwm_id ? mwm_uca_meta( $mwm_id, $mwm_source ) : array();
	$mwm_variant = $mwm_sources[ $mwm_source ][1];
} else {
	$mwm_items   = $attributes['items'] ?? array();
	$mwm_variant = 'fase' === ( $attributes['variant'] ?? '' ) ? 'fase' : 'hora';
}
$mwm_items = array_values(
	array_filter(
		(array) $mwm_items,
		function ( $it ) {
			return is_array( $it ) && ( ! empty( $it['titulo'] ) || ! empty( $it['etiqueta'] ) );
		}
	)
);

if ( ! $mwm_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="mwm-empty">' . esc_html__( 'Sin elementos: rellena la agenda o las fases de la ficha o elige «Lista propia».', 'ucaemprende' ) . '</p>';
	}
	return;
}

$mwm_title   = trim( (string) ( $attributes['title'] ?? '' ) );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-time-list mwm-body-block is-' . $mwm_variant ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<?php if ( '' !== $mwm_title ) : ?>
		<h2 class="mwm-body-section__title"><?php echo esc_html( $mwm_title ); ?></h2>
	<?php endif; ?>
	<ol class="mwm-time-list__items">
		<?php foreach ( $mwm_items as $mwm_it ) : ?>
			<li class="mwm-time-list__item">
				<div class="mwm-time-list__label"><?php echo esc_html( (string) ( $mwm_it['etiqueta'] ?? '' ) ); ?></div>
				<div class="mwm-time-list__body">
					<?php if ( ! empty( $mwm_it['titulo'] ) ) : ?>
						<h3 class="mwm-time-list__title"><?php echo esc_html( $mwm_it['titulo'] ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $mwm_it['desc'] ) ) : ?>
						<p class="mwm-time-list__desc"><?php echo esc_html( $mwm_it['desc'] ); ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
