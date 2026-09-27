<?php
/**
 * Banda de llamada a la acción.
 *
 * azul          → ProgramasPage.jsx :110-127 (tarjeta azul redondeada dentro del contenedor)
 * oscuro        → SobrePage.jsx :167-184
 * alt           → ActividadesPageNueva.jsx :247-266 (Propón una actividad, 2 columnas)
 * oscuro-imagen → CoworkingPage.jsx :167-199 (datos con icono + imagen de fachada)
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_variant = in_array( $attributes['variant'] ?? 'azul', array( 'azul', 'oscuro', 'alt', 'oscuro-imagen' ), true ) ? $attributes['variant'] : 'azul';
$mwm_dark    = 'alt' !== $mwm_variant;

$mwm_btns = '';
foreach ( array( 1, 2 ) as $mwm_i ) {
	$mwm_btns .= mwm_uca_button(
		(string) ( $attributes[ 'cta' . $mwm_i . 'Label' ] ?? '' ),
		mwm_uca_url( $attributes[ 'cta' . $mwm_i . 'Url' ] ?? '' ),
		(string) ( $attributes[ 'cta' . $mwm_i . 'Variant' ] ?? 'primary' ),
		'lg',
		1 === $mwm_i && ! empty( $attributes['cta1Arrow'] ) ? array( 'iconRight' => 'arrowRight' ) : array()
	);
}

$mwm_eyebrow = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title   = (string) ( $attributes['title'] ?? '' );
$mwm_text    = (string) ( $attributes['text'] ?? '' );

$mwm_section_class = array(
	'azul'          => '',
	'oscuro'        => ' is-bg-dark',
	'alt'           => ' is-bg-alt',
	'oscuro-imagen' => ' is-bg-dark',
)[ $mwm_variant ];

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-cta-band mwm-section alignfull is-' . $mwm_variant . $mwm_section_class ) );

ob_start();
?>
<?php if ( '' !== $mwm_eyebrow ) : ?>
	<span class="mwm-eyebrow mwm-cta-band__eyebrow<?php echo 'alt' === $mwm_variant ? ' is-primary' : ''; ?>"><?php echo esc_html( $mwm_eyebrow ); ?></span>
<?php endif; ?>
<?php if ( '' !== $mwm_title ) : ?>
	<h2 class="mwm-cta-band__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
<?php endif; ?>
<?php if ( '' !== trim( wp_strip_all_tags( $mwm_text ) ) ) : ?>
	<p class="mwm-cta-band__text"><?php echo mwm_uca_kses( $mwm_text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
<?php endif; ?>
<?php
$mwm_copy = ob_get_clean();
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( 'oscuro-imagen' === $mwm_variant ) : ?>
			<div class="mwm-cta-band__inner">
				<div class="mwm-cta-band__copy">
					<?php echo $mwm_copy; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php
					$mwm_rows = array_filter(
						(array) ( $attributes['rows'] ?? array() ),
						function ( $r ) {
							return is_array( $r ) && '' !== trim( (string) ( $r['value'] ?? '' ) );
						}
					);
					?>
					<?php if ( $mwm_rows ) : ?>
						<ul class="mwm-cta-band__rows">
							<?php foreach ( $mwm_rows as $mwm_row ) : ?>
								<li class="mwm-cta-band__row">
									<span class="mwm-cta-band__row-icon"><?php echo mwm_uca_icon( (string) ( $mwm_row['icon'] ?? 'check' ), 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php if ( '' !== trim( (string) ( $mwm_row['label'] ?? '' ) ) ) : ?>
										<span class="mwm-sr-only"><?php echo esc_html( $mwm_row['label'] . ':' ); ?></span>
									<?php endif; ?>
									<span><?php echo esc_html( $mwm_row['value'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( $mwm_btns ) : ?>
						<div class="mwm-btn-group mwm-cta-band__ctas"><?php echo $mwm_btns; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</div>
				<div class="mwm-cta-band__media">
					<?php
					echo mwm_uca_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$attributes['image'] ?? array(),
						'large',
						array( 'class' => 'mwm-cta-band__img', 'alt' => __( 'Fachada del edificio El Olivillo', 'ucaemprende' ) ),
						mwm_uca_theme_asset( 'img/defaults/olivillo-fachada.jpg' )
					);
					?>
				</div>
			</div>
		<?php else : ?>
			<div class="mwm-cta-band__inner">
				<div class="mwm-cta-band__copy"><?php echo $mwm_copy; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $mwm_btns ) : ?>
					<div class="mwm-btn-group mwm-cta-band__ctas"><?php echo $mwm_btns; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
