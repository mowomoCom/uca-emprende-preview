<?php
/**
 * Ficha · lista con viñetas (ActividadDetalle.jsx :130-141, ProgramaPage.jsx :97-106).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_check_list_post' ) ) {
	/**
	 * Post del que leer el metacampo: el actual si es del CPT esperado; si no, el último publicado.
	 */
	function mwm_uca_check_list_post( string $post_type, $block = null, string $meta_key = '' ): int {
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

$mwm_source  = (string) ( $attributes['source'] ?? 'aprendizajes' );
$mwm_sources = array(
	'aprendizajes' => 'actividad',
	'dirigido'     => 'programa',
);

if ( isset( $mwm_sources[ $mwm_source ] ) ) {
	$mwm_id    = mwm_uca_check_list_post( $mwm_sources[ $mwm_source ], $block ?? null, $mwm_source );
	$mwm_items = $mwm_id ? mwm_uca_meta( $mwm_id, $mwm_source ) : array();
} else {
	$mwm_items = $attributes['items'] ?? array();
}
$mwm_items = array_values( array_filter( array_map( 'trim', array_map( 'strval', (array) $mwm_items ) ), 'strlen' ) );

if ( ! $mwm_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="mwm-empty">' . esc_html__( 'Sin elementos: rellena el metacampo de la ficha o elige «Lista propia».', 'ucaemprende' ) . '</p>';
	}
	return;
}

$mwm_title   = trim( (string) ( $attributes['title'] ?? '' ) );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-check-list mwm-body-block' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<?php if ( '' !== $mwm_title ) : ?>
		<h2 class="mwm-body-section__title"><?php echo esc_html( $mwm_title ); ?></h2>
	<?php endif; ?>
	<ul class="mwm-check-list__items">
		<?php foreach ( $mwm_items as $mwm_item ) : ?>
			<li class="mwm-check-list__item">
				<span class="mwm-check-list__bullet" aria-hidden="true"><?php echo mwm_uca_icon( 'chevronRight', 16 ); // phpcs:ignore ?></span>
				<span class="mwm-check-list__text"><?php echo esc_html( $mwm_item ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
