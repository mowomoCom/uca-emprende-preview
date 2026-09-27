<?php
/**
 * Ubicación: foto + tarjeta superpuesta (ContactoPage.jsx → MAPA / UBICACIÓN).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a       = $attributes;
$mwm_address = '' !== trim( (string) ( $mwm_a['address'] ?? '' ) ) ? $mwm_a['address'] : (string) mwm_uca_setting( 'direccion' );
$mwm_hours   = '' !== trim( (string) ( $mwm_a['hours'] ?? '' ) ) ? $mwm_a['hours'] : (string) mwm_uca_setting( 'horario' );
$mwm_link    = '' !== trim( (string) ( $mwm_a['linkUrl'] ?? '' ) ) ? mwm_uca_url( $mwm_a['linkUrl'] ) : (string) mwm_uca_setting( 'mapa_url' );
$mwm_class   = 'mwm-location-card alignfull' . ( ! empty( $mwm_a['padTop'] ) ? ' has-pad-top' : '' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-location-card__frame">
			<?php
			echo mwm_uca_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				$mwm_a['image'] ?? null,
				'full',
				array(
					'class' => 'mwm-location-card__img',
					'alt'   => (string) ( $mwm_a['imageAlt'] ?? '' ),
				),
				mwm_uca_theme_asset( 'img/defaults/olivillo-fachada.jpg' )
			);
			?>
			<div class="mwm-location-card__card">
				<?php if ( ! empty( $mwm_a['label'] ) ) : ?>
					<p class="mwm-location-card__label"><?php echo mwm_uca_icon( 'mapPin', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $mwm_a['label'] ); ?></span></p>
				<?php endif; ?>
				<address class="mwm-location-card__address">
					<span class="mwm-location-card__street"><?php echo esc_html( $mwm_address ); ?></span>
					<?php if ( ! empty( $mwm_a['sub'] ) ) : ?>
						<span class="mwm-location-card__sub"><?php echo esc_html( $mwm_a['sub'] ); ?></span>
					<?php endif; ?>
				</address>
				<?php if ( ! empty( $mwm_a['showHours'] ) && '' !== trim( $mwm_hours ) ) : ?>
					<p class="mwm-location-card__hours"><?php echo mwm_uca_icon( 'clock', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $mwm_hours ); ?></span></p>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['showLink'] ) && ! empty( $mwm_a['linkLabel'] ) && $mwm_link ) : ?>
					<a class="mwm-link-arrow mwm-location-card__link" href="<?php echo esc_url( $mwm_link ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $mwm_a['linkLabel'] ); ?><?php echo mwm_uca_icon( 'arrowRight', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="mwm-sr-only"><?php esc_html_e( '(se abre en una pestaña nueva)', 'ucaemprende' ); ?></span></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
