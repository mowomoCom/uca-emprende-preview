<?php
/**
 * Documento legal con índice (LegalPages.jsx → CUERPO).
 *
 * El índice se genera a partir de los <h2> del contenido interno ya renderizado
 * ($content, normalmente core/post-content); a cada H2 sin id se le asigna uno.
 *
 * @package MwmUcaEmprende
 *
 * @var array  $attributes
 * @var string $content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_legal_doc_toc' ) ) {
	/**
	 * Añade id a los <h2> y devuelve el HTML modificado y la lista del índice.
	 *
	 * @return array{0:string,1:array<int,array{id:string,label:string}>}
	 */
	function mwm_uca_legal_doc_toc( string $html ): array {
		$toc  = array();
		$used = array();

		$html = preg_replace_callback(
			'#<h2(\s[^>]*)?>(.*?)</h2>#is',
			static function ( $m ) use ( &$toc, &$used ) {
				$attrs = isset( $m[1] ) ? (string) $m[1] : '';
				$label = trim( wp_strip_all_tags( $m[2] ) );
				if ( '' === $label ) {
					return $m[0];
				}
				if ( preg_match( '/\sid\s*=\s*(["\'])(.*?)\1/i', $attrs, $idm ) && '' !== $idm[2] ) {
					$id = $idm[2];
				} else {
					$base = sanitize_title( $label );
					$base = '' !== $base ? $base : 'seccion';
					$id   = $base;
					$n    = 2;
					while ( isset( $used[ $id ] ) ) {
						$id = $base . '-' . $n++;
					}
					$attrs .= ' id="' . esc_attr( $id ) . '"';
				}
				$used[ $id ] = true;
				$toc[]       = array(
					'id'    => $id,
					'label' => $label,
				);
				return '<h2' . $attrs . '>' . $m[2] . '</h2>';
			},
			$html
		);

		return array( (string) $html, $toc );
	}
}

$mwm_a = $attributes;
list( $mwm_html, $mwm_toc ) = mwm_uca_legal_doc_toc( (string) $content );
$mwm_show_index = ! empty( $mwm_a['showIndex'] ) && $mwm_toc;
$mwm_class      = 'mwm-legal-doc alignfull' . ( $mwm_show_index ? '' : ' has-no-index' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-legal-doc__grid">
			<?php if ( $mwm_show_index ) : ?>
				<nav class="mwm-legal-doc__index" aria-label="<?php echo esc_attr( $mwm_a['indexLabel'] ? $mwm_a['indexLabel'] : __( 'Índice', 'ucaemprende' ) ); ?>">
					<?php if ( ! empty( $mwm_a['indexLabel'] ) ) : ?>
						<p class="mwm-legal-doc__index-title"><?php echo esc_html( $mwm_a['indexLabel'] ); ?></p>
					<?php endif; ?>
					<ul class="mwm-legal-doc__index-list">
						<?php foreach ( $mwm_toc as $mwm_item ) : ?>
							<li><a href="#<?php echo esc_attr( $mwm_item['id'] ); ?>"><?php echo esc_html( $mwm_item['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<div class="mwm-legal-doc__doc">
				<?php echo $mwm_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( ! empty( $mwm_a['showCta'] ) && ! empty( $mwm_a['ctaLabel'] ) ) : ?>
					<div class="mwm-legal-doc__cta">
						<?php echo mwm_uca_button( (string) $mwm_a['ctaLabel'], mwm_uca_url( $mwm_a['ctaUrl'] ?? '' ), 'outline', 'md', array( 'iconRight' => 'arrowRight' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
