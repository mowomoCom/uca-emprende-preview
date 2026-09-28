<?php
/**
 * Casos de éxito (StoriesAndNewsletter.jsx → SuccessStories + StoryCard).
 *
 * Pinta N proyectos en orden aleatorio (Queries::startups() con orderby rand). Sin barajado en
 * cliente: la tarjeta (card.php) tiene varios formatos y se pinta solo en el servidor.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once MWM_UCA_BLOCKS_DIR . 'stories/card.php';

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
		<?php else : ?>
			<div class="mwm-empty">
				<p class="mwm-empty__title"><?php esc_html_e( 'Pronto contaremos aquí sus historias', 'ucaemprende' ); ?></p>
				<p><?php esc_html_e( 'Aún no hay startups publicadas.', 'ucaemprende' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
