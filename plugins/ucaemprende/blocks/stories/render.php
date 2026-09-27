<?php
/**
 * Casos de éxito (StoriesAndNewsletter.jsx → SuccessStories + StoryCard).
 *
 * SSR pinta las N primeras (Queries::startups() ya viene barajado) y view.js vuelve a barajar
 * el pool completo en el navegador para que la caché de página no congele siempre las mismas.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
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
	function mwm_uca_stories_card( array $s ): string {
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
		<article class="mwm-stories__card is-<?php echo esc_attr( $tone ); ?>">
			<div class="mwm-stories__id">
				<span class="mwm-stories__avatar" aria-hidden="true"><?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="mwm-stories__id-text">
					<h3 class="mwm-stories__company"><?php echo $name; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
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

$mwm_count = max( 1, (int) ( $attributes['count'] ?? 3 ) );
$mwm_pool  = \MwmUcaEmprende\Queries::startups();
$mwm_shown = array_slice( $mwm_pool, 0, $mwm_count );

$mwm_eyebrow = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title   = (string) ( $attributes['title'] ?? '' );
$mwm_lead    = (string) ( $attributes['lead'] ?? '' );
$mwm_button  = mwm_uca_button( (string) ( $attributes['buttonLabel'] ?? '' ), mwm_uca_url( $attributes['buttonUrl'] ?? '' ), 'outline', 'md', array( 'iconRight' => 'arrowRight' ) );
$mwm_bg      = 'alt' === ( $attributes['background'] ?? 'white' ) ? ' is-bg-alt' : '';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-stories mwm-section alignfull' . $mwm_bg ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-mwm-stories data-count="<?php echo (int) $mwm_count; ?>">
	<div class="mwm-container">
		<header class="mwm-section-head mwm-stories__head">
			<div class="mwm-section-head__text">
				<?php if ( '' !== $mwm_eyebrow ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $mwm_title ) : ?>
					<h2 class="mwm-section-head__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $mwm_lead ) : ?>
					<p class="mwm-section-head__lead"><?php echo esc_html( $mwm_lead ); ?></p>
				<?php endif; ?>
			</div>
			<?php echo $mwm_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</header>

		<?php if ( $mwm_shown ) : ?>
			<div class="mwm-stories__grid" data-mwm-stories-grid>
				<?php
				foreach ( $mwm_shown as $mwm_s ) {
					echo mwm_uca_stories_card( $mwm_s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
			<?php if ( count( $mwm_pool ) > $mwm_count ) : ?>
				<script type="application/json" data-mwm-stories-pool><?php echo wp_json_encode( $mwm_pool, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?></script>
			<?php endif; ?>
		<?php else : ?>
			<div class="mwm-empty">
				<p class="mwm-empty__title"><?php esc_html_e( 'Pronto contaremos aquí sus historias', 'ucaemprende' ); ?></p>
				<p><?php esc_html_e( 'Aún no hay startups publicadas.', 'ucaemprende' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
