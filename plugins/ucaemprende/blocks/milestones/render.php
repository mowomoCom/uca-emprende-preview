<?php
/**
 * Hitos (SobrePage.jsx → HITOS).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a     = $attributes;
$mwm_items = array_filter( (array) ( $mwm_a['items'] ?? array() ), 'is_array' );
$mwm_class = 'mwm-milestones mwm-section alignfull' . ( 'white' === ( $mwm_a['background'] ?? 'alt' ) ? '' : ' is-bg-alt' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( ! empty( $mwm_a['eyebrow'] ) || ! empty( $mwm_a['title'] ) ) : ?>
			<div class="mwm-milestones__head">
				<?php if ( ! empty( $mwm_a['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['title'] ) ) : ?>
					<h2 class="mwm-milestones__title"><?php echo mwm_uca_title( (string) $mwm_a['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['lead'] ) ) : ?>
					<p class="mwm-milestones__lead"><?php echo mwm_uca_kses( (string) $mwm_a['lead'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $mwm_items ) : ?>
			<ol class="mwm-milestones__grid">
				<?php foreach ( $mwm_items as $mwm_it ) : ?>
					<li class="mwm-milestones__card">
						<?php if ( ! empty( $mwm_it['year'] ) ) : ?>
							<p class="mwm-milestones__year"><?php echo esc_html( $mwm_it['year'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $mwm_it['title'] ) ) : ?>
							<h3 class="mwm-milestones__card-title"><?php echo esc_html( $mwm_it['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $mwm_it['desc'] ) ) : ?>
							<p class="mwm-milestones__desc"><?php echo esc_html( $mwm_it['desc'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>
