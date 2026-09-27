<?php
/**
 * Convocatorias abiertas (ActividadesPageNueva.jsx :156-166 + CallCard :272-301).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_count = max( 1, (int) ( $attributes['count'] ?? 3 ) );
$mwm_calls = \MwmUcaEmprende\Queries::calls( $mwm_count, ! empty( $attributes['includeClosed'] ) );

if ( ! $mwm_calls ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<div class="mwm-empty">' . esc_html__( 'No hay convocatorias publicadas. Créalas en Convocatorias → Añadir.', 'ucaemprende' ) . '</div>';
	}
	return;
}

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-calls-open alignfull' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( ! empty( $attributes['showHead'] ) && ( '' !== ( $attributes['eyebrow'] ?? '' ) || '' !== ( $attributes['note'] ?? '' ) ) ) : ?>
			<div class="mwm-calls-open__head">
				<?php if ( '' !== ( $attributes['eyebrow'] ?? '' ) ) : ?>
					<h2 class="mwm-eyebrow mwm-calls-open__eyebrow"><?php echo esc_html( $attributes['eyebrow'] ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== ( $attributes['note'] ?? '' ) ) : ?>
					<span class="mwm-calls-open__note"><?php echo esc_html( $attributes['note'] ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="mwm-calls-open__grid">
			<?php foreach ( $mwm_calls as $mwm_c ) : ?>
				<?php
				$mwm_closed = empty( $mwm_c['open'] );
				$mwm_tone   = in_array( $mwm_c['tone'], array( 'primary', 'accent', 'muted' ), true ) ? $mwm_c['tone'] : 'primary';
				$mwm_label  = $mwm_closed
					? (string) ( $attributes['ctaClosed'] ?? '' )
					: ( '' !== $mwm_c['cta_text'] ? $mwm_c['cta_text'] : (string) ( $attributes['ctaOpen'] ?? '' ) );
				$mwm_href   = $mwm_closed && '' !== $mwm_c['bases_url'] ? $mwm_c['bases_url'] : ( '' !== $mwm_c['cta_url'] ? $mwm_c['cta_url'] : $mwm_c['bases_url'] );
				?>
				<article class="mwm-calls-open__card is-tone-<?php echo esc_attr( $mwm_tone ); ?><?php echo $mwm_closed ? ' is-closed' : ''; ?>">
					<div class="mwm-calls-open__top">
						<span class="mwm-calls-open__tag"><?php echo esc_html( $mwm_closed ? __( 'Cerrada', 'ucaemprende' ) : $mwm_c['tag'] ); ?></span>
						<?php if ( ! $mwm_closed && ! empty( $mwm_c['has_deadline'] ) ) : ?>
							<div class="mwm-calls-open__days">
								<span class="mwm-calls-open__days-n"><?php echo (int) $mwm_c['days']; ?></span>
								<span class="mwm-calls-open__days-l"><?php echo esc_html( _n( 'día', 'días', (int) $mwm_c['days'], 'ucaemprende' ) ); ?></span>
							</div>
						<?php endif; ?>
					</div>
					<h3 class="mwm-calls-open__title"><?php echo esc_html( $mwm_c['title'] ); ?></h3>
					<?php if ( '' !== $mwm_c['desc'] ) : ?>
						<p class="mwm-calls-open__desc"><?php echo esc_html( $mwm_c['desc'] ); ?></p>
					<?php endif; ?>
					<div class="mwm-calls-open__foot">
						<span class="mwm-calls-open__deadline">
							<?php
							/* translators: %s: fecha de cierre. */
							echo esc_html( ! empty( $mwm_c['has_deadline'] ) ? sprintf( __( 'Cierra · %s', 'ucaemprende' ), $mwm_c['deadline'] ) : __( 'Plazo abierto', 'ucaemprende' ) );
							?>
						</span>
						<?php if ( '' !== $mwm_label ) : ?>
							<a class="mwm-calls-open__cta" href="<?php echo esc_url( mwm_uca_url( $mwm_href ) ); ?>">
								<?php echo esc_html( $mwm_label ); ?>
								<span class="mwm-sr-only"><?php echo esc_html( ': ' . $mwm_c['title'] ); ?></span>
								<?php echo mwm_uca_icon( 'arrowRight', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
