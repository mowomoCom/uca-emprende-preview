<?php
/**
 * Tarjeta de startup (StoryCard). La usan mwm/stories y mwm/startups-grid; view.js de stories replica la estructura.
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_stories_card' ) ) {
	/**
	 * Tarjeta de startup. La misma estructura la replica view.js.
	 *
	 * @param array $s Startup normalizada (Queries::startups()).
	 */
	function mwm_uca_stories_card( array $s, string $heading = 'h3' ): string {
		$heading = in_array( $heading, array( 'h2', 'h3' ), true ) ? $heading : 'h3';
		$tone   = 'accent' === ( $s['tone'] ?? '' ) ? 'accent' : 'primary';
		$avatar = ! empty( $s['logo'] )
			? '<img src="' . esc_url( $s['logo'] ) . '" alt="" loading="lazy" decoding="async">'
			: esc_html( mwm_uca_initials( (string) $s['company'] ) );
		$name   = esc_html( (string) $s['company'] );
		if ( ! empty( $s['web'] ) ) {
			$name = '<a class="mwm-stories__link" href="' . esc_url( $s['web'] ) . '" target="_blank" rel="noopener">' . $name . '</a>';
		}

		ob_start();
		?>
		<article class="mwm-stories__card is-<?php echo esc_attr( $tone ); ?>" data-sector="<?php echo esc_attr( (string) ( $s['sector_slug'] ?? '' ) ); ?>">
			<div class="mwm-stories__id">
				<span class="mwm-stories__avatar" aria-hidden="true"><?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="mwm-stories__id-text">
					<<?php echo $heading; // phpcs:ignore ?> class="mwm-stories__company"><?php echo $name; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></<?php echo $heading; // phpcs:ignore ?>>
					<?php if ( '' !== (string) $s['sector'] ) : ?>
						<p class="mwm-stories__sector"><?php echo esc_html( (string) $s['sector'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( '' !== (string) $s['quote'] ) : ?>
				<blockquote class="mwm-stories__quote">“<?php echo esc_html( (string) $s['quote'] ); ?>”</blockquote>
			<?php endif; ?>
			<div class="mwm-stories__foot">
				<div>
					<p class="mwm-stories__metric"><?php echo esc_html( (string) $s['metric'] ); ?></p>
					<p class="mwm-stories__metric-label"><?php echo esc_html( (string) $s['metric_label'] ); ?></p>
				</div>
				<div class="mwm-stories__people">
					<p class="mwm-stories__founder"><?php echo esc_html( (string) $s['founder'] ); ?></p>
					<p class="mwm-stories__year"><?php echo esc_html( (string) $s['year'] ); ?></p>
				</div>
			</div>
		</article>
		<?php
		return (string) ob_get_clean();
	}
}
