<?php
/**
 * Tarjeta de proyecto apoyado (StoryCard). La usan mwm/stories, mwm/startups-grid y mwm/impact;
 * view.js de stories replica la estructura clásica (cita/métrica).
 *
 * Dos formatos según los datos del proyecto:
 *  - Proyecto apoyado: nombre (H3), título de apoyo y descripción (metacampos subtitulo/descripcion).
 *  - Caso de éxito (compatibilidad): cita y pie con métrica, fundadores y generación.
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_stories_card' ) ) {
	/**
	 * Tarjeta de proyecto.
	 *
	 * @param array  $s       Proyecto normalizado (Queries::startups()).
	 * @param string $heading Nivel del nombre (h2|h3).
	 */
	function mwm_uca_stories_card( array $s, string $heading = 'h3' ): string {
		$heading  = in_array( $heading, array( 'h2', 'h3' ), true ) ? $heading : 'h3';
		$tone     = 'accent' === ( $s['tone'] ?? '' ) ? 'accent' : 'primary';
		$company  = (string) ( $s['company'] ?? '' );
		$subtitle = trim( (string) ( $s['subtitle'] ?? '' ) );
		$desc     = trim( (string) ( $s['description'] ?? '' ) );
		$quote    = trim( (string) ( $s['quote'] ?? '' ) );
		$metric   = (string) ( $s['metric'] ?? '' );
		$mlabel   = (string) ( $s['metric_label'] ?? '' );
		$founder  = (string) ( $s['founder'] ?? '' );
		$year     = (string) ( $s['year'] ?? '' );
		$sector   = (string) ( $s['sector'] ?? '' );
		$project  = '' !== $subtitle || '' !== $desc;
		$has_foot = '' !== $metric || '' !== $mlabel || '' !== $founder || '' !== $year;

		$avatar = ! empty( $s['logo'] )
			? '<img src="' . esc_url( $s['logo'] ) . '" alt="" loading="lazy" decoding="async">'
			: esc_html( mwm_uca_initials( $company ) );
		$name   = esc_html( $company );
		if ( ! empty( $s['web'] ) ) {
			$name = '<a class="mwm-stories__link" href="' . esc_url( $s['web'] ) . '" target="_blank" rel="noopener">' . $name . '<span class="mwm-sr-only"> ' . esc_html__( '(se abre en una pestaña nueva)', 'ucaemprende' ) . '</span></a>';
		}

		ob_start();
		?>
		<article class="mwm-stories__card is-<?php echo esc_attr( $tone ); ?><?php echo $project ? ' is-project' : ''; ?>" data-sector="<?php echo esc_attr( (string) ( $s['sector_slug'] ?? '' ) ); ?>">
			<div class="mwm-stories__id">
				<span class="mwm-stories__avatar<?php echo ! empty( $s['logo'] ) ? ' has-logo' : ''; ?>" aria-hidden="true"><?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="mwm-stories__id-text">
					<<?php echo $heading; // phpcs:ignore ?> class="mwm-stories__company"><?php echo $name; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></<?php echo $heading; // phpcs:ignore ?>>
					<?php if ( '' !== $sector ) : ?>
						<p class="mwm-stories__sector"><?php echo esc_html( $sector ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $project ) : ?>
				<div class="mwm-stories__body">
					<?php if ( '' !== $subtitle ) : ?>
						<p class="mwm-stories__subtitle"><?php echo esc_html( $subtitle ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $desc ) : ?>
						<p class="mwm-stories__desc"><?php echo esc_html( $desc ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $quote ) : ?>
				<blockquote class="mwm-stories__quote">“<?php echo esc_html( $quote ); ?>”</blockquote>
			<?php endif; ?>

			<?php if ( $has_foot ) : ?>
				<div class="mwm-stories__foot">
					<div>
						<?php if ( '' !== $metric ) : ?>
							<p class="mwm-stories__metric"><?php echo esc_html( $metric ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $mlabel ) : ?>
							<p class="mwm-stories__metric-label"><?php echo esc_html( $mlabel ); ?></p>
						<?php endif; ?>
					</div>
					<div class="mwm-stories__people">
						<?php if ( '' !== $founder ) : ?>
							<p class="mwm-stories__founder"><?php echo esc_html( $founder ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $year ) : ?>
							<p class="mwm-stories__year"><?php echo esc_html( $year ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</article>
		<?php
		return (string) ob_get_clean();
	}
}
