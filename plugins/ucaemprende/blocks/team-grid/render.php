<?php
/**
 * Equipo (SobrePage.jsx → EQUIPO). El pie enlaza a /sobre/#equipo: ancla por defecto "equipo".
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a       = $attributes;
$mwm_members = array_filter( (array) ( $mwm_a['members'] ?? array() ), 'is_array' );
$mwm_anchor  = sanitize_title( (string) ( $mwm_a['anchor'] ?? '' ) );
$mwm_class   = 'mwm-team-grid mwm-section alignfull' . ( 'alt' === ( $mwm_a['background'] ?? 'white' ) ? ' is-bg-alt' : '' );

$mwm_wrapper = get_block_wrapper_attributes(
	array_filter(
		array(
			'class' => $mwm_class,
			'id'    => $mwm_anchor ? $mwm_anchor : 'equipo',
		)
	)
);
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-team-grid__head">
			<div class="mwm-team-grid__head-text">
				<?php if ( ! empty( $mwm_a['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['title'] ) ) : ?>
					<h2 class="mwm-team-grid__title"><?php echo mwm_uca_title( (string) $mwm_a['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $mwm_a['note'] ) ) : ?>
				<p class="mwm-team-grid__note"><?php echo mwm_uca_kses( (string) $mwm_a['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $mwm_members ) : ?>
			<ul class="mwm-team-grid__grid">
				<?php
				foreach ( $mwm_members as $mwm_m ) :
					$mwm_photo = mwm_uca_image( $mwm_m['photo'] ?? null, 'mwm-square', array( 'class' => 'mwm-team-grid__img', 'alt' => (string) ( $mwm_m['name'] ?? '' ) ) );
					?>
					<li class="mwm-team-grid__card">
						<div class="mwm-team-grid__photo">
							<?php echo $mwm_photo ? $mwm_photo : mwm_uca_icon( 'users', 44, 1.5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<div class="mwm-team-grid__body">
							<h3 class="mwm-team-grid__name"><?php echo esc_html( (string) ( $mwm_m['name'] ?? '' ) ); ?></h3>
							<?php if ( ! empty( $mwm_m['role'] ) ) : ?>
								<p class="mwm-team-grid__role"><?php echo esc_html( $mwm_m['role'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
