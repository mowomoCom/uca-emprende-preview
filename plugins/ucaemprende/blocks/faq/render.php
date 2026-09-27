<?php
/**
 * Preguntas frecuentes (ContactoPage.jsx → FAQ).
 *
 * Acordeón con <details name="…"> (exclusivo nativo: se abre una a la vez); view.js
 * replica la exclusividad en navegadores sin soporte del atributo name.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a     = $attributes;
$mwm_items = array_values(
	array_filter(
		(array) ( $mwm_a['items'] ?? array() ),
		static function ( $it ) {
			return is_array( $it ) && '' !== trim( (string) ( $it['q'] ?? '' ) );
		}
	)
);
$mwm_group = wp_unique_id( 'mwm-faq-' );
$mwm_class = 'mwm-faq mwm-section alignfull' . ( 'white' === ( $mwm_a['background'] ?? 'alt' ) ? '' : ' is-bg-alt' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-mwm-faq>
	<div class="mwm-container">
		<div class="mwm-faq__grid">
			<div class="mwm-faq__intro">
				<?php if ( ! empty( $mwm_a['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['title'] ) ) : ?>
					<h2 class="mwm-faq__title"><?php echo mwm_uca_title( (string) $mwm_a['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['text'] ) ) : ?>
					<p class="mwm-faq__text"><?php echo mwm_uca_kses( (string) $mwm_a['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div>

			<?php if ( $mwm_items ) : ?>
				<div class="mwm-faq__list">
					<?php foreach ( $mwm_items as $mwm_i => $mwm_it ) : ?>
						<details class="mwm-faq__item" name="<?php echo esc_attr( $mwm_group ); ?>"<?php echo ( 0 === $mwm_i && ! empty( $mwm_a['firstOpen'] ) ) ? ' open' : ''; ?>>
							<summary class="mwm-faq__q">
								<span><?php echo esc_html( $mwm_it['q'] ); ?></span>
								<?php echo mwm_uca_icon( 'chevronDown', 20, 2, 'mwm-faq__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</summary>
							<div class="mwm-faq__a"><?php echo wpautop( mwm_uca_kses( (string) ( $mwm_it['a'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						</details>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
	if ( $mwm_items && ! empty( $mwm_a['schema'] ) ) {
		$mwm_ld = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map(
				static function ( $it ) {
					return array(
						'@type'          => 'Question',
						'name'           => wp_strip_all_tags( (string) $it['q'] ),
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => trim( wp_strip_all_tags( str_ireplace( array( '<br>', '<br/>', '<br />' ), ' ', (string) ( $it['a'] ?? '' ) ) ) ),
						),
					);
				},
				$mwm_items
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $mwm_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	?>
</section>
