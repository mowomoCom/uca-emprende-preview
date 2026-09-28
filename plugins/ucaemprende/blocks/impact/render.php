<?php
/**
 * Impacto UCAEmprende + proyectos apoyados (sustituye a «Casos de éxito» en la home).
 *
 * Las cifras NO son attributes: salen de Ajustes → UCA Emprende → Impacto (mwm_uca_impact()),
 * para actualizarlas en un solo sitio. Los proyectos, de Queries::home_projects( 3 ).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once MWM_UCA_BLOCKS_DIR . 'stories/card.php';

$mwm_impact   = mwm_uca_impact();
$mwm_items    = (array) ( $mwm_impact['items'] ?? array() );
$mwm_note     = (string) ( $mwm_impact['note'] ?? '' );
$mwm_projects = \MwmUcaEmprende\Queries::home_projects( 3 );

$mwm_eyebrow  = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title    = (string) ( $attributes['title'] ?? '' );
$mwm_lead     = (string) ( $attributes['lead'] ?? '' );
$mwm_ptitle   = (string) ( $attributes['projectsTitle'] ?? '' );
$mwm_ptext    = (string) ( $attributes['projectsText'] ?? '' );
$mwm_button   = mwm_uca_button( (string) ( $attributes['buttonLabel'] ?? '' ), mwm_uca_url( $attributes['buttonUrl'] ?? '' ), 'outline', 'md', array( 'iconRight' => 'arrowRight' ) );
$mwm_is_edit  = mwm_uca_is_editor_preview();

$mwm_bg      = 'white' === ( $attributes['background'] ?? 'alt' ) ? '' : ' is-bg-alt';
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-impact mwm-section alignfull' . $mwm_bg ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-impact__top">
			<header class="mwm-impact__head">
				<?php if ( '' !== $mwm_eyebrow ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $mwm_title ) : ?>
					<h2 class="mwm-section-head__title mwm-impact__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $mwm_lead ) : ?>
					<p class="mwm-section-head__lead"><?php echo esc_html( $mwm_lead ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( $mwm_items ) : ?>
				<div class="mwm-impact__figures">
					<ul class="mwm-impact__stats" role="list">
						<?php foreach ( $mwm_items as $mwm_item ) : ?>
							<li class="mwm-impact__stat">
								<?php if ( '' !== (string) $mwm_item['value'] ) : ?>
									<span class="mwm-impact__value"><?php echo esc_html( (string) $mwm_item['value'] ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== (string) $mwm_item['label'] ) : ?>
									<span class="mwm-impact__label"><?php echo esc_html( (string) $mwm_item['label'] ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php if ( '' !== $mwm_note ) : ?>
						<p class="mwm-impact__note"><?php echo esc_html( $mwm_note ); ?></p>
					<?php endif; ?>
					<?php if ( $mwm_is_edit ) : ?>
						<p class="mwm-impact__edit-note"><?php esc_html_e( 'Estas cifras y la nota se editan en Ajustes → UCA Emprende → Impacto (son las mismas en toda la web).', 'ucaemprende' ); ?></p>
					<?php endif; ?>
				</div>
			<?php elseif ( $mwm_is_edit ) : ?>
				<p class="mwm-impact__edit-note"><?php esc_html_e( 'No hay cifras de impacto: rellénalas en Ajustes → UCA Emprende → Impacto.', 'ucaemprende' ); ?></p>
			<?php endif; ?>
		</div>

		<div class="mwm-impact__projects">
			<div class="mwm-impact__projects-head">
				<div class="mwm-impact__projects-text">
					<?php if ( '' !== $mwm_ptitle ) : ?>
						<p class="mwm-impact__highlight"><?php echo esc_html( $mwm_ptitle ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $mwm_ptext ) : ?>
						<p class="mwm-impact__projects-lead"><?php echo esc_html( $mwm_ptext ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $mwm_projects ) : ?>
				<div class="mwm-stories__grid mwm-impact__grid">
					<?php
					foreach ( $mwm_projects as $mwm_p ) {
						echo mwm_uca_stories_card( $mwm_p, 'h3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			<?php else : ?>
				<div class="mwm-empty">
					<p class="mwm-empty__title"><?php esc_html_e( 'Pronto contaremos aquí sus proyectos', 'ucaemprende' ); ?></p>
					<p><?php esc_html_e( 'Aún no hay proyectos apoyados publicados.', 'ucaemprende' ); ?></p>
				</div>
			<?php endif; ?>
			<?php if ( $mwm_button ) : ?>
				<div class="mwm-impact__cta"><?php echo $mwm_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
