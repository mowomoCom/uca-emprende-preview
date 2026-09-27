<?php
/**
 * Ficha de actividad · cabecera (ActividadDetalle.jsx :59-116).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_activity_hero_post' ) ) {
	/**
	 * Actividad a pintar: la actual o, fuera de contexto (editor de una página), la última publicada.
	 */
	function mwm_uca_activity_hero_post( $block = null ): int {
		$id = ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? (int) $block->context['postId'] : (int) get_the_ID();
		if ( $id && 'actividad' === get_post_type( $id ) ) {
			return $id;
		}
		$args  = array( 'post_type' => 'actividad', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' );
		$key   = 'lead';
		$first = $key ? get_posts( $args + array( 'meta_query' => array( array( 'key' => $key, 'value' => array( '', 'a:0:{}' ), 'compare' => 'NOT IN' ) ) ) ) : array();
		if ( ! $first ) {
			$first = get_posts( $args );
		}
		return $first ? (int) $first[0] : 0;
	}
}

$mwm_id = mwm_uca_activity_hero_post( $block ?? null );
if ( ! $mwm_id ) {
	return;
}
$mwm_a = mwm_uca_activity( $mwm_id );
$mwm_d = $mwm_a['date'];

// Datos: "Martes, 6 de octubre" · "17:00 · 3 h" · lugar.
$mwm_meta = array();
if ( $mwm_d['ts'] ) {
	$mwm_meta[] = array( 'calendar', mb_strtoupper( mb_substr( $mwm_d['dow_long'], 0, 1 ) ) . mb_substr( $mwm_d['dow_long'], 1 ) . ', ' . (int) $mwm_d['day'] . ' de ' . $mwm_d['month'] );
}
$mwm_time = implode( ' · ', array_filter( array( $mwm_a['time'], $mwm_a['duration'] ) ) );
if ( '' === $mwm_a['duration'] && $mwm_a['time'] && $mwm_a['time_end'] ) {
	$mwm_time = $mwm_a['time'] . ' – ' . $mwm_a['time_end'];
}
if ( '' !== $mwm_time ) {
	$mwm_meta[] = array( 'clock', $mwm_time );
}
if ( '' !== $mwm_a['location'] ) {
	$mwm_meta[] = array( 'mapPin', $mwm_a['location'] );
}

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-activity-hero mwm-grid-bg alignfull' . ( $mwm_a['featured'] ? ' is-featured' : '' ) ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<div class="mwm-container">
		<?php
		if ( ! empty( $attributes['showBreadcrumb'] ) ) {
			echo mwm_uca_breadcrumb( array( array( __( 'Actividades', 'ucaemprende' ), mwm_uca_page_url( 'actividades' ) ) ), $mwm_a['title'] ); // phpcs:ignore
		}
		?>
		<div class="mwm-activity-hero__grid">
			<div class="mwm-activity-hero__text">
				<div class="mwm-activity-hero__badges">
					<?php if ( $mwm_a['category'] ) : ?>
						<span class="mwm-badge"><?php echo esc_html( $mwm_a['category'] ); ?></span>
					<?php endif; ?>
					<?php if ( $mwm_a['featured'] && ! empty( $attributes['featuredLabel'] ) ) : ?>
						<span class="mwm-badge mwm-badge--ribbon"><?php echo esc_html( $attributes['featuredLabel'] ); ?></span>
					<?php endif; ?>
					<?php if ( $mwm_a['price'] ) : ?>
						<span class="mwm-activity-hero__price"><?php echo esc_html( $mwm_a['price'] ); ?></span>
					<?php endif; ?>
				</div>
				<h1 class="mwm-activity-hero__title"><?php echo esc_html( $mwm_a['title'] ); ?></h1>
				<?php if ( $mwm_a['lead'] ) : ?>
					<p class="mwm-activity-hero__lead"><?php echo esc_html( $mwm_a['lead'] ); ?></p>
				<?php endif; ?>
				<?php if ( $mwm_meta ) : ?>
					<ul class="mwm-activity-hero__meta">
						<?php foreach ( $mwm_meta as $mwm_m ) : ?>
							<li class="mwm-activity-hero__meta-item"><?php echo mwm_uca_icon( $mwm_m[0], 18 ); // phpcs:ignore ?><span><?php echo esc_html( $mwm_m[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<div class="mwm-activity-hero__media">
				<div class="mwm-activity-hero__frame<?php echo $mwm_a['image_id'] ? '' : ' is-empty'; ?>">
					<?php
					if ( $mwm_a['image_id'] ) {
						echo wp_get_attachment_image( $mwm_a['image_id'], 'large', false, array( 'class' => 'mwm-activity-hero__img', 'alt' => $mwm_a['title'], 'loading' => 'eager', 'fetchpriority' => 'high' ) );
					} else {
						echo '<span class="mwm-activity-hero__fallback">' . mwm_uca_icon( mwm_uca_activity_icon( $mwm_a['category'] ), 96, 1.5 ) . '</span>'; // phpcs:ignore
					}
					?>
					<?php if ( $mwm_d['ts'] ) : ?>
						<div class="mwm-activity-hero__date" aria-hidden="true">
							<span class="mwm-activity-hero__date-day"><?php echo esc_html( $mwm_d['day'] ); ?></span>
							<span class="mwm-activity-hero__date-month"><?php echo esc_html( $mwm_d['month_short'] ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
