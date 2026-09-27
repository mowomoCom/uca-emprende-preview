<?php
/**
 * Tarifas / planes (CoworkingPage.jsx → TARIFAS + PlanCard).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a     = $attributes;
$mwm_plans = array_filter( (array) ( $mwm_a['plans'] ?? array() ), 'is_array' );
$mwm_class = 'mwm-pricing-plans mwm-section alignfull' . ( 'alt' === ( $mwm_a['background'] ?? 'white' ) ? ' is-bg-alt' : '' ) . ( 1 === count( $mwm_plans ) ? ' is-single' : '' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( ! empty( $mwm_a['eyebrow'] ) || ! empty( $mwm_a['title'] ) || ! empty( $mwm_a['lead'] ) ) : ?>
			<div class="mwm-pricing-plans__head">
				<?php if ( ! empty( $mwm_a['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['title'] ) ) : ?>
					<h2 class="mwm-pricing-plans__title"><?php echo mwm_uca_title( (string) $mwm_a['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['lead'] ) ) : ?>
					<p class="mwm-pricing-plans__lead"><?php echo mwm_uca_kses( (string) $mwm_a['lead'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $mwm_plans ) : ?>
			<div class="mwm-pricing-plans__grid">
				<?php
				foreach ( $mwm_plans as $mwm_p ) :
					$mwm_dark     = 'primary' === ( $mwm_p['tone'] ?? 'muted' );
					$mwm_features = array_filter( array_map( 'strval', (array) ( $mwm_p['features'] ?? array() ) ), 'strlen' );
					$mwm_cta      = (string) ( $mwm_p['ctaLabel'] ?? '' );
					?>
					<article class="mwm-pricing-plans__card<?php echo $mwm_dark ? ' is-primary' : ''; ?><?php echo ! empty( $mwm_p['featured'] ) ? ' is-featured' : ''; ?>">
						<?php if ( ! empty( $mwm_p['featured'] ) && ! empty( $mwm_a['featuredLabel'] ) ) : ?>
							<span class="mwm-pricing-plans__badge"><?php echo esc_html( $mwm_a['featuredLabel'] ); ?></span>
						<?php endif; ?>
						<div>
							<h3 class="mwm-pricing-plans__name"><?php echo esc_html( (string) ( $mwm_p['name'] ?? '' ) ); ?></h3>
							<p class="mwm-pricing-plans__price">
								<span class="mwm-pricing-plans__amount"><?php echo esc_html( (string) ( $mwm_p['price'] ?? '' ) ); ?></span>
								<?php if ( ! empty( $mwm_p['period'] ) ) : ?>
									<span class="mwm-pricing-plans__period"><?php echo esc_html( $mwm_p['period'] ); ?></span>
								<?php endif; ?>
							</p>
						</div>
						<?php if ( ! empty( $mwm_p['desc'] ) ) : ?>
							<p class="mwm-pricing-plans__desc"><?php echo esc_html( $mwm_p['desc'] ); ?></p>
						<?php endif; ?>
						<?php if ( $mwm_features ) : ?>
							<ul class="mwm-pricing-plans__features">
								<?php foreach ( $mwm_features as $mwm_f ) : ?>
									<li><?php echo mwm_uca_icon( 'chevronRight', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $mwm_f ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( '' !== trim( $mwm_cta ) ) : ?>
							<div class="mwm-pricing-plans__cta">
								<?php echo mwm_uca_button( $mwm_cta, mwm_uca_url( $mwm_p['ctaUrl'] ?? '' ), $mwm_dark ? 'white' : 'outline', 'md', array( 'iconRight' => 'arrowRight', 'class' => 'mwm-btn--block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
