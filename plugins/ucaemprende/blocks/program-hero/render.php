<?php
/**
 * Ficha de programa · cabecera (ProgramaPage.jsx :50-86).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_program_hero_post' ) ) {
	function mwm_uca_program_hero_post( $block = null ): int {
		$id = ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? (int) $block->context['postId'] : (int) get_the_ID();
		if ( $id && 'programa' === get_post_type( $id ) ) {
			return $id;
		}
		$args  = array( 'post_type' => 'programa', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' );
		$key   = 'lead';
		$first = $key ? get_posts( $args + array( 'meta_query' => array( array( 'key' => $key, 'value' => array( '', 'a:0:{}' ), 'compare' => 'NOT IN' ) ) ) ) : array();
		if ( ! $first ) {
			$first = get_posts( $args );
		}
		return $first ? (int) $first[0] : 0;
	}
}

$mwm_id = mwm_uca_program_hero_post( $block ?? null );
if ( ! $mwm_id ) {
	return;
}

$mwm_title  = get_the_title( $mwm_id );
$mwm_tag    = (string) mwm_uca_meta( $mwm_id, 'tag' );
$mwm_lead   = (string) mwm_uca_meta( $mwm_id, 'lead' );
$mwm_estado = (string) mwm_uca_meta( $mwm_id, 'estado' );
$mwm_states = array(
	'abierta'      => __( 'Convocatoria abierta', 'ucaemprende' ),
	'proximamente' => __( 'Convocatoria próximamente', 'ucaemprende' ),
	'cerrada'      => __( 'Convocatoria cerrada', 'ucaemprende' ),
);
if ( '' === $mwm_lead && has_excerpt( $mwm_id ) ) {
	$mwm_lead = get_the_excerpt( $mwm_id );
}

$mwm_meta = array();
foreach ( array( 'duracion' => 'clock', 'formato' => 'home', 'plazas' => 'users' ) as $mwm_key => $mwm_icon ) {
	$mwm_v = (string) mwm_uca_meta( $mwm_id, $mwm_key );
	if ( '' !== $mwm_v ) {
		$mwm_meta[] = array( $mwm_icon, $mwm_v );
	}
}
$mwm_thumb = (int) get_post_thumbnail_id( $mwm_id );
$mwm_icono = (string) mwm_uca_meta( $mwm_id, 'icono' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-program-hero mwm-grid-bg alignfull' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<div class="mwm-container">
		<?php
		if ( ! empty( $attributes['showBreadcrumb'] ) ) {
			echo mwm_uca_breadcrumb( array( array( __( 'Programas', 'ucaemprende' ), mwm_uca_page_url( 'programas' ) ) ), $mwm_title ); // phpcs:ignore
		}
		?>
		<div class="mwm-program-hero__grid">
			<div class="mwm-program-hero__text">
				<?php if ( $mwm_tag || ( ! empty( $attributes['showStatus'] ) && isset( $mwm_states[ $mwm_estado ] ) ) ) : ?>
					<div class="mwm-program-hero__badges">
						<?php if ( $mwm_tag ) : ?>
							<span class="mwm-program-hero__tag"><?php echo esc_html( $mwm_tag ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $attributes['showStatus'] ) && isset( $mwm_states[ $mwm_estado ] ) ) : ?>
							<span class="mwm-badge mwm-badge--fecha mwm-program-hero__status is-<?php echo esc_attr( $mwm_estado ); ?>"><?php echo esc_html( $mwm_states[ $mwm_estado ] ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<h1 class="mwm-program-hero__title"><?php echo esc_html( $mwm_title ); ?></h1>
				<?php if ( $mwm_lead ) : ?>
					<p class="mwm-program-hero__lead"><?php echo esc_html( $mwm_lead ); ?></p>
				<?php endif; ?>
				<?php if ( $mwm_meta ) : ?>
					<ul class="mwm-program-hero__meta">
						<?php foreach ( $mwm_meta as $mwm_m ) : ?>
							<li class="mwm-program-hero__meta-item"><?php echo mwm_uca_icon( $mwm_m[0], 18 ); // phpcs:ignore ?><span><?php echo esc_html( $mwm_m[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<div class="mwm-program-hero__frame<?php echo $mwm_thumb ? '' : ' is-empty'; ?>">
				<?php
				if ( $mwm_thumb ) {
					echo wp_get_attachment_image( $mwm_thumb, 'large', false, array( 'alt' => $mwm_title, 'loading' => 'eager', 'fetchpriority' => 'high' ) );
				} else {
					echo '<span class="mwm-program-hero__fallback">' . mwm_uca_icon( $mwm_icono ? $mwm_icono : 'graduationCap', 96, 1.5 ) . '</span>'; // phpcs:ignore
				}
				?>
			</div>
		</div>
	</div>
</section>
