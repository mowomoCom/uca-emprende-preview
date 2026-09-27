<?php
/**
 * Ficha · tarjeta de persona (ActividadDetalle.jsx :157-168, ArticuloPage.jsx :116-125).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_person_card_post' ) ) {
	function mwm_uca_person_card_post( string $post_type, $block = null, string $meta_key = '' ): int {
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

$mwm_source = (string) ( $attributes['source'] ?? 'ponente' );
$mwm_name   = '';
$mwm_role   = '';
$mwm_bio    = '';
$mwm_photo  = null;

if ( 'ponente' === $mwm_source ) {
	$mwm_id = mwm_uca_person_card_post( 'actividad', $block ?? null, 'ponente_nombre' );
	if ( $mwm_id ) {
		$mwm_name  = (string) mwm_uca_meta( $mwm_id, 'ponente_nombre' );
		$mwm_role  = (string) mwm_uca_meta( $mwm_id, 'ponente_cargo' );
		$mwm_bio   = (string) mwm_uca_meta( $mwm_id, 'ponente_bio' );
		$mwm_photo = mwm_uca_meta( $mwm_id, 'ponente_foto' );
	}
} elseif ( 'author' === $mwm_source ) {
	$mwm_id  = (int) ( ( isset( $block ) && $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? $block->context['postId'] : get_the_ID() );
	$mwm_pt  = $mwm_id ? get_post_type( $mwm_id ) : '';
	if ( ! $mwm_id || ! in_array( $mwm_pt, array( 'post', 'actividad', 'programa' ), true ) ) {
		$mwm_id = mwm_uca_person_card_post( 'post', $block ?? null );
	}
	$mwm_uid = $mwm_id ? (int) get_post_field( 'post_author', $mwm_id ) : 0;
	if ( $mwm_uid ) {
		$mwm_name = (string) get_the_author_meta( 'display_name', $mwm_uid );
		$mwm_role = (string) get_user_meta( $mwm_uid, 'mwm_uca_cargo', true );
		$mwm_bio  = (string) get_the_author_meta( 'description', $mwm_uid );
	}
} else {
	$mwm_name  = (string) ( $attributes['name'] ?? '' );
	$mwm_role  = (string) ( $attributes['role'] ?? '' );
	$mwm_bio   = (string) ( $attributes['bio'] ?? '' );
	$mwm_photo = $attributes['photo'] ?? null;
}

$mwm_name = trim( $mwm_name );
if ( '' === $mwm_name ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="mwm-empty">' . esc_html__( 'Sin persona: rellena el ponente de la actividad o elige «Datos propios».', 'ucaemprende' ) . '</p>';
	}
	return;
}

$mwm_img     = $mwm_photo ? mwm_uca_image( $mwm_photo, 'thumbnail', array( 'alt' => $mwm_name ) ) : '';
$mwm_title   = trim( (string) ( $attributes['title'] ?? '' ) );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-person-card mwm-body-block is-' . sanitize_html_class( $mwm_source ) . ( '' === $mwm_title ? ' no-title' : '' ) ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<?php if ( '' !== $mwm_title ) : ?>
		<h2 class="mwm-body-section__title"><?php echo esc_html( $mwm_title ); ?></h2>
	<?php endif; ?>
	<div class="mwm-person-card__box">
		<span class="mwm-person-card__avatar"<?php echo $mwm_img ? '' : ' aria-hidden="true"'; ?>>
			<?php echo $mwm_img ? $mwm_img : esc_html( mwm_uca_initials( $mwm_name ) ); // phpcs:ignore ?>
		</span>
		<div class="mwm-person-card__text">
			<p class="mwm-person-card__name"><?php echo esc_html( $mwm_name ); ?></p>
			<?php if ( '' !== trim( $mwm_role ) ) : ?>
				<p class="mwm-person-card__role"><?php echo esc_html( $mwm_role ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== trim( $mwm_bio ) ) : ?>
				<p class="mwm-person-card__bio"><?php echo esc_html( $mwm_bio ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
