<?php
/**
 * Ficha de actividad · tarjeta de inscripción (ActividadDetalle.jsx :178-222).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_id = mwm_uca_context_post( 'actividad', $block ?? null );
if ( ! $mwm_id ) {
	return;
}
$mwm_a = mwm_uca_activity( $mwm_id );
$mwm_d = $mwm_a['date'];

$mwm_rows = array();
if ( $mwm_d['ts'] ) {
	$mwm_dow    = mb_strtoupper( mb_substr( $mwm_d['dow_long'], 0, 1 ) ) . mb_substr( $mwm_d['dow_long'], 1 );
	$mwm_rows[] = array( 'calendar', __( 'Fecha', 'ucaemprende' ), $mwm_dow . ' ' . (int) $mwm_d['day'] . ' · ' . $mwm_d['month'] . ' ' . $mwm_d['year'] );
}
$mwm_time = $mwm_a['time'];
if ( $mwm_a['time'] && $mwm_a['time_end'] && '' === $mwm_a['duration'] ) {
	$mwm_time .= ' – ' . $mwm_a['time_end'];
} elseif ( $mwm_a['duration'] ) {
	$mwm_time = implode( ' · ', array_filter( array( $mwm_a['time'], $mwm_a['duration'] ) ) );
}
if ( '' !== $mwm_time ) {
	$mwm_rows[] = array( 'clock', __( 'Horario', 'ucaemprende' ), $mwm_time );
}
if ( '' !== $mwm_a['location'] ) {
	$mwm_rows[] = array( 'mapPin', __( 'Lugar', 'ucaemprende' ), $mwm_a['location'] );
}
if ( '' !== $mwm_a['modality'] ) {
	$mwm_rows[] = array( 'users', __( 'Modalidad', 'ucaemprende' ), $mwm_a['modality'] );
}
$mwm_status     = (string) ( $mwm_a['status'] ?? 'abierta' );
$mwm_state_icon = array(
	'sin-inscripcion' => 'check',
	'completa'        => 'users',
	'cerrada'         => 'lock',
);
$mwm_state_icon = $mwm_state_icon[ $mwm_status ] ?? 'lock';

// Sin cupo: el texto de plazas ("Entrada libre") va como una fila más (salvo que repita el estado).
if ( $mwm_a['seats_total'] <= 0 && '' !== $mwm_a['seats'] && ( 'abierta' === $mwm_status || $mwm_a['seats'] !== $mwm_a['status_label'] ) ) {
	$mwm_rows[] = array( 'users', __( 'Plazas', 'ucaemprende' ), $mwm_a['seats'] );
}

$mwm_total = (int) $mwm_a['seats_total'];
$mwm_taken = min( (int) $mwm_a['seats_taken'], max( 0, $mwm_total ) );
$mwm_pct   = $mwm_total > 0 ? (int) round( $mwm_taken / $mwm_total * 100 ) : 0;
$mwm_left  = max( 0, $mwm_total - $mwm_taken );

$mwm_cta_url = '' !== $mwm_a['signup_url'] ? mwm_uca_url( $mwm_a['signup_url'] ) : mwm_uca_page_url( 'contacto' );
$mwm_note    = (string) mwm_uca_meta( $mwm_id, 'inscripcion_nota' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-activity-signup' ) );
?>
<div <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<?php if ( '' !== $mwm_a['price'] ) : ?>
		<div class="mwm-activity-signup__price">
			<span class="mwm-activity-signup__price-value"><?php echo esc_html( $mwm_a['price'] ); ?></span>
			<?php if ( $mwm_total > 0 && ! empty( $attributes['priceNote'] ) ) : ?>
				<span class="mwm-activity-signup__price-note"><?php echo esc_html( $attributes['priceNote'] ); ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $mwm_rows ) : ?>
		<dl class="mwm-activity-signup__rows">
			<?php foreach ( $mwm_rows as $mwm_r ) : ?>
				<div class="mwm-activity-signup__row">
					<dt class="mwm-activity-signup__row-key"><?php echo mwm_uca_icon( $mwm_r[0], 18, 2, 'mwm-activity-signup__row-icon' ); // phpcs:ignore ?><?php echo esc_html( $mwm_r[1] ); ?></dt>
					<dd class="mwm-activity-signup__row-value"><?php echo esc_html( $mwm_r[2] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>

	<?php if ( $mwm_total > 0 ) : ?>
		<div class="mwm-activity-signup__seats">
			<div class="mwm-activity-signup__seats-head">
				<span><?php esc_html_e( 'Plazas ocupadas', 'ucaemprende' ); ?></span>
				<span class="mwm-activity-signup__seats-count"><?php echo esc_html( $mwm_taken . ' / ' . $mwm_total ); ?></span>
			</div>
			<div class="mwm-activity-signup__bar" role="progressbar" aria-valuemin="0" aria-valuemax="<?php echo esc_attr( $mwm_total ); ?>" aria-valuenow="<?php echo esc_attr( $mwm_taken ); ?>" aria-label="<?php esc_attr_e( 'Plazas ocupadas', 'ucaemprende' ); ?>">
				<span class="mwm-activity-signup__bar-fill" style="width:<?php echo esc_attr( $mwm_pct ); ?>%"></span>
			</div>
			<div class="mwm-activity-signup__seats-left">
				<?php
				echo esc_html(
					$mwm_left > 0
						/* translators: %d: plazas libres */
						? sprintf( _n( 'Queda %d plaza', 'Quedan %d plazas', $mwm_left, 'ucaemprende' ), $mwm_left )
						: __( 'Plazas agotadas', 'ucaemprende' )
				);
				?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( 'abierta' === $mwm_status ) : ?>
		<?php echo mwm_uca_button( (string) $attributes['ctaLabel'], $mwm_cta_url, 'primary', 'lg', array( 'iconRight' => 'arrowRight', 'class' => 'mwm-btn--block' ) ); // phpcs:ignore ?>
	<?php else : ?>
		<?php // Sin inscripción posible: estado como texto, no clicable. ?>
		<p class="mwm-activity-signup__state is-<?php echo esc_attr( $mwm_status ); ?>">
			<?php echo mwm_uca_icon( $mwm_state_icon, 18 ); // phpcs:ignore ?>
			<span><?php echo esc_html( $mwm_a['status_label'] ); ?></span>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $attributes['showShare'] ) && ! empty( $attributes['shareLabel'] ) ) : ?>
		<button type="button" class="mwm-activity-signup__share" data-mwm-activity-signup-share data-url="<?php echo esc_url( get_permalink( $mwm_id ) ); ?>" data-title="<?php echo esc_attr( $mwm_a['title'] ); ?>" data-copied="<?php echo esc_attr( $attributes['copiedLabel'] ); ?>">
			<?php echo mwm_uca_icon( 'send', 16 ); // phpcs:ignore ?>
			<span aria-live="polite"><?php echo esc_html( $attributes['shareLabel'] ); ?></span>
		</button>
	<?php endif; ?>

	<?php if ( '' !== $mwm_note && 'abierta' === $mwm_status ) : ?>
		<p class="mwm-activity-signup__note"><?php echo esc_html( $mwm_note ); ?></p>
	<?php endif; ?>
</div>
