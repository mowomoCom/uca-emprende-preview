<?php
/**
 * Ficha · etiquetas y compartir (ArticuloPage.jsx :99-113, ActividadDetalle.jsx :170-174).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_id = (int) ( ( isset( $block ) && $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? $block->context['postId'] : get_the_ID() );
if ( ! $mwm_id || ! in_array( get_post_type( $mwm_id ), array( 'post', 'actividad', 'programa' ), true ) ) {
	$mwm_first = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) );
	$mwm_id    = $mwm_first ? (int) $mwm_first[0] : 0;
}
if ( ! $mwm_id ) {
	return;
}

$mwm_tags  = get_the_terms( $mwm_id, 'post_tag' );
$mwm_tags  = ( $mwm_tags && ! is_wp_error( $mwm_tags ) ) ? $mwm_tags : array();
$mwm_share = ! empty( $attributes['share'] );
$mwm_link  = 'post' === get_post_type( $mwm_id );

if ( ! $mwm_tags && ! $mwm_share ) {
	return;
}

$mwm_url     = (string) get_permalink( $mwm_id );
$mwm_title   = wp_strip_all_tags( get_the_title( $mwm_id ) );
$mwm_enc_url = rawurlencode( $mwm_url );
$mwm_nets    = array(
	'twitter'  => array( 'X (Twitter)', 'https://twitter.com/intent/tweet?url=' . $mwm_enc_url . '&text=' . rawurlencode( $mwm_title ) ),
	'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $mwm_enc_url ),
	'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $mwm_enc_url ),
);

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-post-tags-share' . ( $mwm_share ? ' has-share' : ' is-tags-only' ) ) );
?>
<div <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<?php if ( $mwm_tags ) : ?>
		<ul class="mwm-post-tags-share__tags" aria-label="<?php esc_attr_e( 'Etiquetas', 'ucaemprende' ); ?>">
			<?php foreach ( $mwm_tags as $mwm_tag ) : ?>
				<li>
					<?php if ( $mwm_link ) : ?>
						<a class="mwm-post-tags-share__tag" href="<?php echo esc_url( get_term_link( $mwm_tag ) ); ?>">#<?php echo esc_html( $mwm_tag->name ); ?></a>
					<?php else : ?>
						<span class="mwm-post-tags-share__tag">#<?php echo esc_html( $mwm_tag->name ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $mwm_share ) : ?>
		<div class="mwm-post-tags-share__share">
			<?php if ( ! empty( $attributes['shareLabel'] ) ) : ?>
				<span class="mwm-post-tags-share__label"><?php echo esc_html( $attributes['shareLabel'] ); ?></span>
			<?php endif; ?>
			<?php foreach ( $mwm_nets as $mwm_key => $mwm_net ) : ?>
				<a class="mwm-post-tags-share__btn" href="<?php echo esc_url( $mwm_net[1] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: red social */ __( 'Compartir en %s', 'ucaemprende' ), $mwm_net[0] ) ); ?>">
					<?php echo mwm_uca_icon( $mwm_key, 16 ); // phpcs:ignore ?>
				</a>
			<?php endforeach; ?>
			<button type="button" class="mwm-post-tags-share__btn is-native" hidden data-mwm-post-tags-share data-url="<?php echo esc_url( $mwm_url ); ?>" data-title="<?php echo esc_attr( $mwm_title ); ?>" aria-label="<?php esc_attr_e( 'Compartir con otras aplicaciones', 'ucaemprende' ); ?>">
				<?php echo mwm_uca_icon( 'share', 16 ); // phpcs:ignore ?>
			</button>
		</div>
	<?php endif; ?>
</div>
