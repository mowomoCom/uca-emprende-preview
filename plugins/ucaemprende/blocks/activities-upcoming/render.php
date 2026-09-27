<?php
/**
 * Próximas actividades (FlagshipAndActivities.jsx → ActivitiesTimeline + TimelineRow).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_count = in_array( (string) ( $attributes['count'] ?? '4' ), array( '4', '6' ), true ) ? (int) $attributes['count'] : 4;
$mwm_items = \MwmUcaEmprende\Queries::upcoming_activities( $mwm_count );

$mwm_eyebrow = trim( (string) ( $attributes['eyebrow'] ?? '' ) );
if ( '' === $mwm_eyebrow ) {
	$mwm_eyebrow = sprintf(
		/* translators: 1: mes, 2: año */
		__( 'Agenda · %1$s %2$s', 'ucaemprende' ),
		// Mes de la primera actividad listada (si no hay, el actual).
		$mwm_items ? $mwm_items[0]['date']['month'] : mwm_uca_month( (int) current_time( 'n' ) ),
		$mwm_items ? $mwm_items[0]['date']['year'] : current_time( 'Y' )
	);
}
$mwm_title  = (string) ( $attributes['title'] ?? '' );
$mwm_lead   = (string) ( $attributes['lead'] ?? '' );
$mwm_cta    = (string) ( $attributes['ctaLabel'] ?? '' );
$mwm_button = mwm_uca_button( (string) ( $attributes['buttonLabel'] ?? '' ), mwm_uca_url( $attributes['buttonUrl'] ?? '' ), 'outline', 'md', array( 'iconRight' => 'arrowRight' ) );
$mwm_bg     = 'white' === ( $attributes['background'] ?? 'alt' ) ? '' : ' is-bg-alt';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-activities-upcoming mwm-section alignfull' . $mwm_bg ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<header class="mwm-section-head">
			<div class="mwm-section-head__text">
				<p class="mwm-eyebrow"><?php echo esc_html( $mwm_eyebrow ); ?></p>
				<?php if ( '' !== $mwm_title ) : ?>
					<h2 class="mwm-section-head__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $mwm_lead ) : ?>
					<p class="mwm-section-head__lead"><?php echo esc_html( $mwm_lead ); ?></p>
				<?php endif; ?>
			</div>
			<?php echo $mwm_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</header>

		<?php if ( $mwm_items ) : ?>
			<ul class="mwm-activities-upcoming__list">
				<?php foreach ( $mwm_items as $mwm_a ) : ?>
					<?php
					$mwm_meta = implode( ' · ', array_filter( array( $mwm_a['location'], $mwm_a['duration'] ), 'strlen' ) );
					$mwm_when = trim( mb_strtoupper( $mwm_a['date']['month_short'] ) . ( '' !== $mwm_a['time'] ? ' · ' . $mwm_a['time'] : '' ) );
					?>
					<li class="mwm-activities-upcoming__row<?php echo $mwm_a['featured'] ? ' is-featured' : ''; ?>">
						<?php echo mwm_uca_activity_thumb( $mwm_a, 104, 'mwm-activities-upcoming__thumb' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

						<div class="mwm-activities-upcoming__date">
							<span class="mwm-activities-upcoming__dow"><?php echo esc_html( $mwm_a['date']['dow'] ); ?></span>
							<span class="mwm-activities-upcoming__day"><?php echo esc_html( $mwm_a['date']['day'] ); ?></span>
							<span class="mwm-activities-upcoming__when"><?php echo esc_html( $mwm_when ); ?></span>
						</div>

						<div class="mwm-activities-upcoming__body">
							<div class="mwm-activities-upcoming__tags">
								<?php if ( '' !== $mwm_a['category'] ) : ?>
									<span class="mwm-badge"><?php echo esc_html( $mwm_a['category'] ); ?></span>
								<?php endif; ?>
								<?php if ( $mwm_a['featured'] ) : ?>
									<span class="mwm-badge mwm-badge--ribbon"><?php esc_html_e( '★ Destacada', 'ucaemprende' ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $mwm_meta ) : ?>
									<span class="mwm-activities-upcoming__meta"><?php echo mwm_uca_icon( 'mapPin', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $mwm_meta ); ?></span>
								<?php endif; ?>
							</div>
							<h3 class="mwm-activities-upcoming__title">
								<a class="mwm-activities-upcoming__link" href="<?php echo esc_url( $mwm_a['url'] ); ?>"><?php echo esc_html( $mwm_a['title'] ); ?></a>
							</h3>
							<?php if ( '' !== $mwm_a['excerpt'] ) : ?>
								<p class="mwm-activities-upcoming__desc"><?php echo esc_html( wp_strip_all_tags( $mwm_a['excerpt'] ) ); ?></p>
							<?php endif; ?>
						</div>

						<div class="mwm-activities-upcoming__side">
							<?php if ( '' !== $mwm_a['seats'] ) : ?>
								<span class="mwm-activities-upcoming__seats"><?php echo esc_html( $mwm_a['seats'] ); ?></span>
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
	</div>
</section>
