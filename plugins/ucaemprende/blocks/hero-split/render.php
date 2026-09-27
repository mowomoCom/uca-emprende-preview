<?php
/**
 * Hero dividido con foto (CoworkingPage.jsx → HERO).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a     = $attributes;
$mwm_left  = 'left' === ( $mwm_a['imagePosition'] ?? 'right' );
$mwm_pill  = '' !== trim( (string) ( $mwm_a['pillText'] ?? '' ) ) ? $mwm_a['pillText'] : (string) mwm_uca_setting( 'direccion' );
$mwm_img   = mwm_uca_image(
	$mwm_a['image'] ?? null,
	'large',
	array(
		'class'         => 'mwm-hero-split__img',
		'alt'           => (string) ( $mwm_a['imageAlt'] ?? '' ),
		'loading'       => 'eager',
		'fetchpriority' => 'high',
	),
	mwm_uca_theme_asset( 'img/defaults/olivillo.jpg' )
);
$mwm_class = 'mwm-hero-split mwm-grid-bg alignfull' . ( $mwm_left ? ' is-image-left' : '' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php
		if ( ! empty( $mwm_a['showBreadcrumb'] ) ) {
			echo mwm_uca_breadcrumb( array(), (string) ( $mwm_a['breadcrumbLabel'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
		<div class="mwm-hero-split__grid">
			<div class="mwm-hero-split__text">
				<?php if ( ! empty( $mwm_a['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<h1 class="mwm-hero-split__title"><?php echo mwm_uca_title( (string) $mwm_a['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
				<?php if ( ! empty( $mwm_a['lead'] ) ) : ?>
					<p class="mwm-hero-split__lead"><?php echo mwm_uca_kses( (string) $mwm_a['lead'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
				<?php
				$mwm_btns = mwm_uca_button( (string) $mwm_a['cta1Label'], mwm_uca_url( $mwm_a['cta1Url'] ?? '' ), 'primary', 'lg', array( 'iconRight' => 'arrowRight' ) )
					. mwm_uca_button( (string) $mwm_a['cta2Label'], mwm_uca_url( $mwm_a['cta2Url'] ?? '' ), 'outline', 'lg', array( 'icon' => 'calendar' ) );
				if ( $mwm_btns ) :
					?>
					<div class="mwm-btn-group"><?php echo $mwm_btns; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>

			<div class="mwm-hero-split__media">
				<?php echo $mwm_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( ! empty( $mwm_a['showStat'] ) && '' !== (string) $mwm_a['statValue'] ) : ?>
					<span class="mwm-hero-split__shade" aria-hidden="true"></span>
					<div class="mwm-hero-split__stat">
						<p class="mwm-hero-split__stat-value"><?php echo esc_html( $mwm_a['statValue'] ); ?><?php if ( ! empty( $mwm_a['statSuffix'] ) ) : ?><span><?php echo esc_html( $mwm_a['statSuffix'] ); ?></span><?php endif; ?></p>
						<?php if ( ! empty( $mwm_a['statLabel'] ) ) : ?>
							<p class="mwm-hero-split__stat-label"><?php echo esc_html( $mwm_a['statLabel'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['showPill'] ) && '' !== trim( $mwm_pill ) ) : ?>
					<p class="mwm-hero-split__pill"><?php echo mwm_uca_icon( 'mapPin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $mwm_pill ); ?></span></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
