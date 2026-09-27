<?php
/**
 * Ficha de programa · tarjeta de convocatoria (ProgramaPage.jsx :149-179).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_id = mwm_uca_context_post( 'programa', $block ?? null );
if ( ! $mwm_id ) {
	return;
}

$mwm_estado = (string) mwm_uca_meta( $mwm_id, 'estado' );
$mwm_states = array(
	'abierta'      => __( 'Convocatoria abierta', 'ucaemprende' ),
	'proximamente' => __( 'Convocatoria próximamente', 'ucaemprende' ),
	'cerrada'      => __( 'Convocatoria cerrada', 'ucaemprende' ),
);

$mwm_rows = array(
	array( 'clock', __( 'Duración', 'ucaemprende' ), (string) mwm_uca_meta( $mwm_id, 'duracion' ) ),
	array( 'briefcase', __( 'Dedicación', 'ucaemprende' ), (string) mwm_uca_meta( $mwm_id, 'dedicacion' ) ),
	array( 'calendar', __( 'Inicio', 'ucaemprende' ), (string) mwm_uca_meta( $mwm_id, 'inicio' ) ),
	array( 'calendar', __( 'Cierre inscripción', 'ucaemprende' ), mwm_uca_date_short( (string) mwm_uca_meta( $mwm_id, 'cierre' ) ) ),
	array( 'users', __( 'Plazas', 'ucaemprende' ), (string) mwm_uca_meta( $mwm_id, 'plazas' ) ),
	array( 'home', __( 'Formato', 'ucaemprende' ), (string) mwm_uca_meta( $mwm_id, 'formato' ) ),
);
$mwm_rows = array_filter(
	$mwm_rows,
	function ( $r ) {
		return '' !== $r[2];
	}
);

$mwm_solicitud = (string) mwm_uca_meta( $mwm_id, 'solicitud_url' );
$mwm_cta_url   = '' !== $mwm_solicitud ? mwm_uca_url( $mwm_solicitud ) : mwm_uca_page_url( 'contacto' );

$mwm_bases     = mwm_uca_meta( $mwm_id, 'bases_pdf' );
$mwm_bases_url = '';
if ( is_array( $mwm_bases ) ) {
	$mwm_bases_url = ! empty( $mwm_bases['id'] ) ? (string) wp_get_attachment_url( (int) $mwm_bases['id'] ) : '';
	if ( '' === $mwm_bases_url && ! empty( $mwm_bases['url'] ) ) {
		$mwm_bases_url = (string) $mwm_bases['url'];
	}
}
$mwm_note = (string) mwm_uca_meta( $mwm_id, 'nota' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-program-sidebar is-' . sanitize_html_class( $mwm_estado ) ) );
?>
<div <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<?php if ( isset( $mwm_states[ $mwm_estado ] ) ) : ?>
		<span class="mwm-program-sidebar__status"><?php echo esc_html( $mwm_states[ $mwm_estado ] ); ?></span>
	<?php endif; ?>

	<?php if ( $mwm_rows ) : ?>
		<dl class="mwm-program-sidebar__rows">
			<?php foreach ( $mwm_rows as $mwm_r ) : ?>
				<div class="mwm-program-sidebar__row">
					<dt class="mwm-program-sidebar__row-key"><?php echo mwm_uca_icon( $mwm_r[0], 18, 2, 'mwm-program-sidebar__row-icon' ); // phpcs:ignore ?><?php echo esc_html( $mwm_r[1] ); ?></dt>
					<dd class="mwm-program-sidebar__row-value"><?php echo esc_html( $mwm_r[2] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>

	<?php echo mwm_uca_button( (string) $attributes['ctaLabel'], $mwm_cta_url, 'primary', 'lg', array( 'iconRight' => 'arrowRight', 'class' => 'mwm-btn--block' ) ); // phpcs:ignore ?>

	<?php if ( '' !== $mwm_bases_url && ! empty( $attributes['basesLabel'] ) ) : ?>
		<a class="mwm-program-sidebar__bases" href="<?php echo esc_url( $mwm_bases_url ); ?>" target="_blank" rel="noopener" download>
			<?php echo mwm_uca_icon( 'book', 16 ); // phpcs:ignore ?>
			<span><?php echo esc_html( $attributes['basesLabel'] ); ?></span>
		</a>
	<?php endif; ?>

	<?php if ( '' !== $mwm_note ) : ?>
		<p class="mwm-program-sidebar__note"><?php echo esc_html( $mwm_note ); ?></p>
	<?php endif; ?>
</div>
