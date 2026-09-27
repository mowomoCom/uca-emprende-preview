<?php
/**
 * Hero de inicio (HeroEditorial.jsx + HeroAnimationCompact.jsx).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_eyebrow   = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title     = (string) ( $attributes['title'] ?? '' );
$mwm_lead      = (string) ( $attributes['lead'] ?? '' );
$mwm_pillars   = array_values( array_filter( array_map( 'strval', (array) ( $attributes['pillars'] ?? array() ) ), 'strlen' ) );
$mwm_show_diag = ! empty( $attributes['showDiagram'] ) && $mwm_pillars;
$mwm_stats     = array_filter(
	(array) ( $attributes['stats'] ?? array() ),
	function ( $s ) {
		return is_array( $s ) && '' !== trim( (string) ( $s['value'] ?? '' ) );
	}
);
$mwm_next      = ! empty( $attributes['showToday'] ) ? \MwmUcaEmprende\Queries::next_activity() : array();

$mwm_buttons = mwm_uca_button( (string) ( $attributes['primaryLabel'] ?? '' ), mwm_uca_url( $attributes['primaryUrl'] ?? '' ), 'primary', 'lg', array( 'iconRight' => 'arrowRight' ) )
	. mwm_uca_button( (string) ( $attributes['secondaryLabel'] ?? '' ), mwm_uca_url( $attributes['secondaryUrl'] ?? '' ), 'ghost', 'lg', array( 'icon' => 'mapPin' ) );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-hero-home mwm-grid-bg alignfull' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( '' !== $mwm_eyebrow ) : ?>
			<p class="mwm-eyebrow is-primary mwm-hero-home__eyebrow"><?php echo esc_html( $mwm_eyebrow ); ?></p>
		<?php endif; ?>

		<div class="mwm-hero-home__grid<?php echo ( $mwm_show_diag || $mwm_next ) ? '' : ' is-single'; ?>">
			<div class="mwm-hero-home__main">
				<h1 class="mwm-hero-home__title"><?php echo mwm_uca_title( $mwm_title, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>

				<?php if ( '' !== trim( $mwm_lead ) ) : ?>
					<div class="mwm-hero-home__lead">
						<span class="mwm-hero-home__lead-bar" aria-hidden="true"></span>
						<p><?php echo mwm_uca_kses( $mwm_lead ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $mwm_buttons ) : ?>
					<div class="mwm-btn-group mwm-hero-home__ctas"><?php echo $mwm_buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>

			<?php if ( $mwm_show_diag || $mwm_next ) : ?>
				<div class="mwm-hero-home__aside">
					<?php
					if ( $mwm_show_diag ) :
						// Misma geometría que HeroAnimationCompact.jsx (viewBox 500×500).
						$mwm_c      = 250;
						$mwm_r_chip = 190;
						$mwm_r_core = 74;
						$mwm_r_ring = 150;
						$mwm_n      = count( $mwm_pillars );
						$mwm_step   = 360 / max( 1, $mwm_n );
						$mwm_grad   = wp_unique_id( 'mwm-hero-nucleus-' );
						$mwm_lines  = '';
						$mwm_chips  = '';
						foreach ( $mwm_pillars as $mwm_i => $mwm_label ) {
							$mwm_rad = deg2rad( -90 + $mwm_i * $mwm_step );
							$mwm_cos = cos( $mwm_rad );
							$mwm_sin = sin( $mwm_rad );
							$mwm_cx  = $mwm_c + $mwm_r_chip * $mwm_cos;
							$mwm_cy  = $mwm_c + $mwm_r_chip * $mwm_sin;
							$mwm_w   = mb_strlen( $mwm_label ) * 7.2 + 24;
							$mwm_x1  = $mwm_c + ( $mwm_r_core + 12 ) * $mwm_cos;
							$mwm_y1  = $mwm_c + ( $mwm_r_core + 12 ) * $mwm_sin;
							$mwm_x2  = $mwm_c + ( $mwm_r_chip - 26 ) * $mwm_cos;
							$mwm_y2  = $mwm_c + ( $mwm_r_chip - 26 ) * $mwm_sin;

							$mwm_lines .= sprintf(
								'<line x1="%.2f" y1="%.2f" x2="%.2f" y2="%.2f" stroke="rgba(0,88,119,0.28)" stroke-width="1.25"/><circle cx="%3$.2f" cy="%4$.2f" r="3.5" fill="#E87B00"/>',
								$mwm_x1,
								$mwm_y1,
								$mwm_x2,
								$mwm_y2
							);
							$mwm_chips .= sprintf(
								'<rect x="%.2f" y="%.2f" width="%.2f" height="28" rx="14" fill="#fff" stroke="rgba(0,88,119,0.18)"/><text x="%.2f" y="%.2f" fill="#005877">%s</text>',
								$mwm_cx - $mwm_w / 2,
								$mwm_cy - 14,
								$mwm_w,
								$mwm_cx,
								$mwm_cy + 4,
								esc_html( $mwm_label )
							);
						}
						?>
						<div class="mwm-hero-home__visual" role="img" aria-label="<?php echo esc_attr( __( 'Ecosistema UCA Emprende', 'ucaemprende' ) . ': ' . implode( ', ', $mwm_pillars ) ); ?>">
							<svg viewBox="0 0 500 500" aria-hidden="true" focusable="false">
								<defs>
									<radialGradient id="<?php echo esc_attr( $mwm_grad ); ?>" cx="35%" cy="30%" r="70%">
										<stop offset="0%" stop-color="#1b78a0"/>
										<stop offset="100%" stop-color="#003d55"/>
									</radialGradient>
								</defs>
								<circle cx="250" cy="250" r="<?php echo (int) $mwm_r_ring; ?>" fill="none" stroke="rgba(0,88,119,0.12)" stroke-width="1" stroke-dasharray="3 6"/>
								<?php echo $mwm_lines; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<circle cx="250" cy="250" r="<?php echo (int) $mwm_r_core; ?>" fill="url(#<?php echo esc_attr( $mwm_grad ); ?>)"/>
								<circle cx="250" cy="250" r="<?php echo (int) $mwm_r_core; ?>" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="2"/>
								<g font-family="Lato, sans-serif" font-weight="700" font-size="11" letter-spacing="0.08em" text-anchor="middle">
									<?php echo $mwm_chips; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</g>
							</svg>
							<img class="mwm-hero-home__visual-logo" src="<?php echo esc_url( mwm_uca_theme_asset( 'img/logo-uca-emprende.png' ) ); ?>" alt="" width="144" height="84" loading="lazy" decoding="async">
						</div>
					<?php endif; ?>

					<?php if ( $mwm_next ) : ?>
						<div class="mwm-hero-home__today">
							<div class="mwm-hero-home__today-date" aria-hidden="true">
								<span class="mwm-hero-home__today-day"><?php echo esc_html( $mwm_next['date']['day'] ); ?></span>
								<span class="mwm-hero-home__today-month"><?php echo esc_html( mb_strtoupper( $mwm_next['date']['month_short'] ) ); ?></span>
							</div>
							<div class="mwm-hero-home__today-body">
								<p class="mwm-hero-home__today-label">
									<span class="mwm-hero-home__today-dot" aria-hidden="true"></span>
									<?php
									echo esc_html( (string) ( $attributes['todayLabel'] ?? '' ) );
									if ( '' !== $mwm_next['time'] ) {
										echo ' · ' . esc_html( $mwm_next['time'] );
									}
									?>
									<span class="mwm-sr-only"> · <?php echo esc_html( (int) $mwm_next['date']['day'] . ' ' . $mwm_next['date']['month'] ); ?></span>
								</p>
								<p class="mwm-hero-home__today-title"><?php echo esc_html( $mwm_next['title'] ); ?></p>
							</div>
							<a class="mwm-hero-home__today-link" href="<?php echo esc_url( $mwm_next['url'] ); ?>">
								<?php echo esc_html( (string) ( $attributes['todayCta'] ?? '' ) ); ?>
								<span class="mwm-sr-only">: <?php echo esc_html( $mwm_next['title'] ); ?></span>
							</a>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $mwm_stats ) : ?>
			<div class="mwm-hero-home__ticker">
				<div class="mwm-hero-home__stats">
					<?php foreach ( $mwm_stats as $mwm_stat ) : ?>
						<div class="mwm-hero-home__stat">
							<p class="mwm-hero-home__stat-value">
								<span><?php echo esc_html( (string) $mwm_stat['value'] ); ?></span>
								<?php if ( ! empty( $mwm_stat['suffix'] ) ) : ?>
									<span class="mwm-hero-home__stat-suffix"><?php echo esc_html( (string) $mwm_stat['suffix'] ); ?></span>
								<?php endif; ?>
							</p>
							<p class="mwm-hero-home__stat-label"><?php echo esc_html( (string) ( $mwm_stat['label'] ?? '' ) ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
