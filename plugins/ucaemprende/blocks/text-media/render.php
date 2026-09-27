<?php
/**
 * Texto + foto con cifras (SobrePage.jsx → MISIÓN + CIFRAS).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_text_media_paragraphs' ) ) {
	/**
	 * Richtext → párrafos: una línea en blanco (dos <br> o dos saltos) separa párrafos.
	 */
	function mwm_uca_text_media_paragraphs( string $html ): array {
		$html  = str_replace( array( "\r\n", "\r" ), "\n", $html );
		$html  = preg_replace( '#<br\s*/?>\s*<br\s*/?>|\n\s*\n#i', "\x1e", $html );
		$parts = array_filter( array_map( 'trim', explode( "\x1e", (string) $html ) ), 'strlen' );
		return array_map( 'mwm_uca_kses', $parts );
	}
}

$mwm_a     = $attributes;
$mwm_stats = ! empty( $mwm_a['showStats'] ) ? array_filter(
	(array) ( $mwm_a['stats'] ?? array() ),
	static function ( $s ) {
		return is_array( $s ) && ( '' !== (string) ( $s['value'] ?? '' ) || '' !== (string) ( $s['label'] ?? '' ) );
	}
) : array();

$mwm_class  = 'mwm-text-media mwm-section alignfull';
$mwm_class .= 'white' === ( $mwm_a['background'] ?? 'alt' ) ? '' : ' is-bg-alt';
$mwm_class .= 'left' === ( $mwm_a['imagePosition'] ?? 'right' ) ? ' is-image-left' : '';
$mwm_class .= $mwm_stats ? ' has-stats' : '';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-text-media__grid">
			<div class="mwm-text-media__text">
				<?php if ( ! empty( $mwm_a['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $mwm_a['title'] ) ) : ?>
					<h2 class="mwm-text-media__title"><?php echo mwm_uca_title( (string) $mwm_a['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php foreach ( mwm_uca_text_media_paragraphs( (string) ( $mwm_a['body'] ?? '' ) ) as $mwm_p ) : ?>
					<p class="mwm-text-media__p"><?php echo $mwm_p; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endforeach; ?>
			</div>
			<div class="mwm-text-media__media">
				<?php
				echo mwm_uca_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					$mwm_a['image'] ?? null,
					'large',
					array(
						'class' => 'mwm-text-media__img',
						'alt'   => (string) ( $mwm_a['imageAlt'] ?? '' ),
					),
					mwm_uca_theme_asset( 'img/defaults/olivillo.jpg' )
				);
				?>
			</div>
		</div>

		<?php if ( $mwm_stats ) : ?>
			<ul class="mwm-text-media__stats">
				<?php foreach ( $mwm_stats as $mwm_s ) : ?>
					<li class="mwm-text-media__stat">
						<p class="mwm-text-media__stat-value"><?php echo esc_html( (string) ( $mwm_s['value'] ?? '' ) ); ?><?php if ( ! empty( $mwm_s['suffix'] ) ) : ?><span><?php echo esc_html( $mwm_s['suffix'] ); ?></span><?php endif; ?></p>
						<?php if ( ! empty( $mwm_s['label'] ) ) : ?>
							<p class="mwm-text-media__stat-label"><?php echo esc_html( $mwm_s['label'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
