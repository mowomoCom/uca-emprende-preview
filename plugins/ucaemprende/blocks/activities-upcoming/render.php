<?php
/**
 * Próximas actividades de la home: tarjetas (3/2/1 columnas) con foto cuadrada.
 *
 * Orden y filtro en Queries::home_activities(): solo inscripción abierta o entrada libre,
 * las marcadas «Fijar en la home» primero y el resto por fecha. Si faltan, se completan con
 * las últimas celebradas (atributo showPast), marcadas con pastLabel.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_activities_upcoming_place' ) ) {
	/**
	 * «Lugar o modalidad»: el lugar y, si no es presencial, la modalidad (sin repetir «Online · Online»).
	 *
	 * @param array $a mwm_uca_activity().
	 */
	function mwm_uca_activities_upcoming_place( array $a ): string {
		$location = trim( (string) $a['location'] );
		$modality = trim( (string) $a['modality'] );
		if ( '' === $location ) {
			return $modality;
		}
		if ( '' !== $modality && 'Presencial' !== $modality && false === mb_stripos( $location, $modality ) ) {
			return $location . ' · ' . $modality;
		}
		return $location;
	}
}

$mwm_count = in_array( (string) ( $attributes['count'] ?? '6' ), array( '3', '6', '9' ), true ) ? (int) $attributes['count'] : 6;
$mwm_show_past  = ! array_key_exists( 'showPast', $attributes ) || ! empty( $attributes['showPast'] );
$mwm_past_label = trim( (string) ( $attributes['pastLabel'] ?? '' ) );
$mwm_past_label = '' !== $mwm_past_label ? $mwm_past_label : __( 'Finalizada', 'ucaemprende' );
$mwm_items      = \MwmUcaEmprende\Queries::home_activities( $mwm_count, $mwm_show_past );

$mwm_eyebrow      = trim( (string) ( $attributes['eyebrow'] ?? '' ) );
$mwm_title        = (string) ( $attributes['title'] ?? '' );
$mwm_lead         = (string) ( $attributes['lead'] ?? '' );
$mwm_cta          = (string) ( $attributes['ctaLabel'] ?? '' );
$mwm_pinned_label = ! empty( $attributes['showPinnedBadge'] ) ? trim( (string) ( $attributes['pinnedLabel'] ?? '' ) ) : '';
$mwm_button       = mwm_uca_button( (string) ( $attributes['buttonLabel'] ?? '' ), mwm_uca_url( $attributes['buttonUrl'] ?? '' ), 'outline', 'lg', array( 'iconRight' => 'arrowRight' ) );
$mwm_bg           = 'white' === ( $attributes['background'] ?? 'alt' ) ? '' : ' is-bg-alt';
$mwm_this_year    = (string) current_time( 'Y' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-activities-upcoming mwm-section alignfull' . $mwm_bg ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<header class="mwm-section-head mwm-activities-upcoming__head">
			<div class="mwm-section-head__text">
				<?php if ( '' !== $mwm_eyebrow ) : ?>
					<p class="mwm-eyebrow"><?php echo esc_html( $mwm_eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $mwm_title ) : ?>
					<h2 class="mwm-section-head__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $mwm_lead ) : ?>
					<p class="mwm-section-head__lead"><?php echo esc_html( $mwm_lead ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( $mwm_items ) : ?>
			<ul class="mwm-activities-upcoming__grid">
				<?php foreach ( $mwm_items as $mwm_a ) : ?>
					<?php
					$mwm_d    = $mwm_a['date'];
					$mwm_date = '';
					if ( $mwm_d['ts'] ) {
						$mwm_date = mb_strtoupper( mb_substr( $mwm_d['dow_long'], 0, 1 ) ) . mb_substr( $mwm_d['dow_long'], 1 ) . ', ' . (int) $mwm_d['day'] . ' de ' . $mwm_d['month'];
						if ( $mwm_d['year'] !== $mwm_this_year ) {
							$mwm_date .= ' de ' . $mwm_d['year'];
						}
					}
					$mwm_time = $mwm_a['time'];
					if ( '' !== $mwm_time && '' !== $mwm_a['time_end'] ) {
						$mwm_time .= ' – ' . $mwm_a['time_end'];
					}
					$mwm_place  = mwm_uca_activities_upcoming_place( $mwm_a );
					$mwm_past   = ! empty( $mwm_a['past'] );
					// Mismo criterio que el listado de actividades: el distintivo marca las «destacadas» (metacampo),
					// no las fijadas en la home (fijar solo decide el orden).
					$mwm_pinned = ! $mwm_past && ! empty( $mwm_a['featured'] ) && '' !== $mwm_pinned_label;
					$mwm_facts  = array_filter(
						array(
							array( 'calendar', __( 'Fecha', 'ucaemprende' ), $mwm_date ),
							array( 'clock', __( 'Hora', 'ucaemprende' ), $mwm_time ),
							array( 'online' === mb_strtolower( $mwm_a['modality'] ) ? 'monitor' : 'mapPin', __( 'Lugar o modalidad', 'ucaemprende' ), $mwm_place ),
						),
						function ( $f ) {
							return '' !== $f[2];
						}
					);
					?>
					<li class="mwm-activities-upcoming__card<?php echo $mwm_pinned ? ' is-pinned' : ''; ?><?php echo $mwm_past ? ' is-past' : ''; ?>">
						<div class="mwm-activities-upcoming__media">
							<?php if ( $mwm_a['image_id'] ) : ?>
								<?php
								// Decorativa: el título enlazado va debajo.
								echo wp_get_attachment_image(
									$mwm_a['image_id'],
									'medium_large',
									false,
									array(
										'class'   => 'mwm-activities-upcoming__img',
										'alt'     => '',
										'loading' => 'lazy',
										'sizes'   => '(max-width: 760px) 100vw, (max-width: 1080px) 50vw, 420px',
									)
								);
								?>
							<?php else : ?>
								<span class="mwm-activities-upcoming__fallback" aria-hidden="true"><?php echo mwm_uca_icon( mwm_uca_activity_icon( $mwm_a['category'] ), 56, 1.5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php endif; ?>
							<?php if ( $mwm_pinned ) : ?>
								<span class="mwm-badge mwm-badge--ribbon mwm-activities-upcoming__pin"><?php echo esc_html( $mwm_pinned_label ); ?></span>
							<?php endif; ?>
						</div>

						<div class="mwm-activities-upcoming__body">
							<div class="mwm-activities-upcoming__tags">
								<?php if ( '' !== $mwm_a['category'] ) : ?>
									<span class="mwm-badge mwm-activities-upcoming__type"><span class="mwm-sr-only"><?php esc_html_e( 'Tipo de actividad:', 'ucaemprende' ); ?> </span><?php echo esc_html( $mwm_a['category'] ); ?></span>
								<?php endif; ?>
								<?php if ( $mwm_past ) : ?>
									<span class="mwm-badge mwm-activities-upcoming__status is-finalizada"><span class="mwm-sr-only"><?php esc_html_e( 'Estado:', 'ucaemprende' ); ?> </span><?php echo esc_html( $mwm_past_label ); ?></span>
								<?php else : ?>
									<span class="mwm-badge mwm-activities-upcoming__status is-<?php echo esc_attr( $mwm_a['status'] ); ?>"><span class="mwm-sr-only"><?php esc_html_e( 'Estado de inscripción:', 'ucaemprende' ); ?> </span><?php echo esc_html( $mwm_a['status_label'] ); ?></span>
								<?php endif; ?>
							</div>

							<h3 class="mwm-activities-upcoming__title">
								<a class="mwm-activities-upcoming__link" href="<?php echo esc_url( $mwm_a['url'] ); ?>"><?php echo esc_html( wp_strip_all_tags( html_entity_decode( $mwm_a['title'], ENT_QUOTES, 'UTF-8' ) ) ); ?></a>
							</h3>

							<?php if ( $mwm_facts ) : ?>
								<ul class="mwm-activities-upcoming__facts">
									<?php foreach ( $mwm_facts as $mwm_f ) : ?>
										<li class="mwm-activities-upcoming__fact">
											<?php echo mwm_uca_icon( $mwm_f[0], 16, 2, 'mwm-activities-upcoming__fact-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span class="mwm-sr-only"><?php echo esc_html( $mwm_f[1] ); ?>: </span><?php echo esc_html( $mwm_f[2] ); ?>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<?php if ( '' !== $mwm_cta ) : ?>
								<span class="mwm-activities-upcoming__cta" aria-hidden="true"><?php echo esc_html( $mwm_cta ); ?> <?php echo mwm_uca_icon( 'arrowRight', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<div class="mwm-empty">
				<?php echo mwm_uca_icon( 'calendar', 32, 1.75 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p class="mwm-empty__title"><?php echo esc_html( (string) ( $attributes['emptyTitle'] ?? '' ) ); ?></p>
				<p><?php echo esc_html( (string) ( $attributes['emptyText'] ?? '' ) ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $mwm_button ) : ?>
			<div class="mwm-activities-upcoming__footer"><?php echo $mwm_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>
	</div>
</section>
