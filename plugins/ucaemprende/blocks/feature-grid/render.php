<?php
/**
 * Rejilla de características (icono + título + descripción).
 * ProgramasPage.jsx (itinerario), CoworkingPage.jsx (equipamiento), SobrePage.jsx (valores)
 * y ProgramaPage.jsx («Qué incluye»).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_feature_grid_program_id' ) ) {
	/**
	 * Programa del que leer «incluye»: el actual o, en su defecto, el primero publicado.
	 */
	function mwm_uca_feature_grid_program_id( $block ): int {
		$id = 0;
		if ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) {
			$id = (int) $block->context['postId'];
		}
		if ( ! $id ) {
			$id = (int) get_the_ID();
		}
		if ( $id && 'programa' === get_post_type( $id ) ) {
			return $id;
		}
		// Vista previa fuera de una ficha: el primer programa publicado que tenga «incluye».
		$ids = get_posts(
			array(
				'post_type'      => 'programa',
				'post_status'    => 'publish',
				'posts_per_page' => 20,
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		foreach ( $ids as $pid ) {
			if ( array_filter( (array) get_post_meta( (int) $pid, 'incluye', true ) ) ) {
				return (int) $pid;
			}
		}
		return $ids ? (int) $ids[0] : 0;
	}
}

$mwm_variants = array( 'joined', 'cards', 'plain', 'includes' );
$mwm_variant  = in_array( $attributes['variant'] ?? '', $mwm_variants, true ) ? $attributes['variant'] : 'joined';
$mwm_cols     = (int) ( $attributes['columns'] ?? 4 );
$mwm_cols     = in_array( $mwm_cols, array( 2, 3, 4 ), true ) ? $mwm_cols : 4;
$mwm_numbers  = ! empty( $attributes['showNumbers'] );

// Elementos: manuales o metacampo «incluye» del programa.
$mwm_items = array();
if ( 'incluye' === ( $attributes['source'] ?? 'manual' ) ) {
	$mwm_pid = mwm_uca_feature_grid_program_id( $block ?? null );
	$mwm_raw = $mwm_pid ? mwm_uca_meta( $mwm_pid, 'incluye' ) : array();
	foreach ( (array) $mwm_raw as $mwm_i => $mwm_it ) {
		$mwm_items[] = array(
			'icon'   => $mwm_it['icono'] ?? '',
			'number' => sprintf( '%02d', $mwm_i + 1 ),
			'title'  => $mwm_it['titulo'] ?? '',
			'desc'   => $mwm_it['desc'] ?? '',
		);
	}
} else {
	$mwm_items = (array) ( $attributes['items'] ?? array() );
}
$mwm_items = array_values(
	array_filter(
		$mwm_items,
		static function ( $it ) {
			return is_array( $it ) && ( ! empty( $it['title'] ) || ! empty( $it['desc'] ) );
		}
	)
);

// Tamaños del icono por variante (maqueta).
$mwm_icon_size = array(
	'joined'   => 22,
	'cards'    => 26,
	'plain'    => 28,
	'includes' => 22,
)[ $mwm_variant ];

$mwm_is_includes = 'includes' === $mwm_variant;
$mwm_title       = (string) ( $attributes['title'] ?? '' );
$mwm_eyebrow     = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_lead        = (string) ( $attributes['lead'] ?? '' );

if ( $mwm_is_includes && ! $mwm_items ) {
	return; // En la ficha, sin elementos no se pinta el bloque.
}

$mwm_classes = array( 'mwm-feature-grid', 'is-' . $mwm_variant );
if ( ! $mwm_is_includes ) {
	$mwm_classes[] = 'mwm-section';
	$mwm_classes[] = 'alt' === ( $attributes['background'] ?? 'white' ) ? 'is-bg-alt' : 'is-bg-white';
	if ( 'flush' === ( $attributes['spacing'] ?? 'default' ) ) {
		$mwm_classes[] = 'is-flush';
	}
}
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => implode( ' ', $mwm_classes ) ) );
$mwm_tag     = $mwm_is_includes ? 'div' : 'section';
// Sin título de sección los elementos cuelgan directamente del H1 de la página: h2 (orden de encabezados).
$mwm_h_tag   = '' === trim( (string) $mwm_title ) ? 'h2' : 'h3';
?>
<<?php echo $mwm_tag; // phpcs:ignore ?> <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! $mwm_is_includes ) : ?>
	<div class="mwm-container">
		<?php if ( '' !== $mwm_eyebrow || '' !== $mwm_title || '' !== $mwm_lead ) : ?>
			<header class="mwm-section-head mwm-feature-grid__head">
				<div class="mwm-section-head__text">
					<?php if ( '' !== $mwm_eyebrow ) : ?>
						<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $mwm_title ) : ?>
						<h2 class="mwm-section-head__title is-sm"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php endif; ?>
					<?php if ( '' !== $mwm_lead ) : ?>
						<p class="mwm-section-head__lead"><?php echo esc_html( $mwm_lead ); ?></p>
					<?php endif; ?>
				</div>
			</header>
		<?php endif; ?>
	<?php else : ?>
		<?php if ( '' !== $mwm_title ) : ?>
			<h2 class="mwm-feature-grid__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
		<?php endif; ?>
	<?php endif; ?>

		<?php if ( $mwm_items ) : ?>
			<ul class="mwm-feature-grid__grid" style="--mwm-fg-cols:<?php echo (int) $mwm_cols; ?>" role="list">
				<?php
				foreach ( $mwm_items as $mwm_it ) :
					// Con enlace: el título enlaza y el enlace se estira a toda la tarjeta (::after).
					$mwm_href = ( ! $mwm_is_includes && '' !== trim( (string) ( $mwm_it['url'] ?? '' ) ) ) ? mwm_uca_url( $mwm_it['url'] ) : '';
					?>
					<li class="mwm-feature-grid__item<?php echo $mwm_href ? ' has-link' : ''; ?>">
						<div class="mwm-feature-grid__top">
							<?php if ( ! empty( $mwm_it['icon'] ) ) : ?>
								<span class="mwm-feature-grid__icon" aria-hidden="true"><?php echo mwm_uca_icon( (string) $mwm_it['icon'], $mwm_icon_size, 1.75 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php endif; ?>
							<?php if ( $mwm_numbers && ! empty( $mwm_it['number'] ) && ! $mwm_is_includes ) : ?>
								<span class="mwm-feature-grid__number"><?php echo esc_html( $mwm_it['number'] ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $mwm_it['title'] ) ) : ?>
							<<?php echo $mwm_h_tag; // phpcs:ignore ?> class="mwm-feature-grid__item-title"><?php if ( $mwm_href ) : ?><a class="mwm-feature-grid__link" href="<?php echo esc_url( $mwm_href ); ?>"><?php echo esc_html( $mwm_it['title'] ); ?></a><?php else : ?><?php echo esc_html( $mwm_it['title'] ); ?><?php endif; ?></<?php echo $mwm_h_tag; // phpcs:ignore ?>>
						<?php endif; ?>
						<?php if ( ! empty( $mwm_it['desc'] ) ) : ?>
							<p class="mwm-feature-grid__desc"><?php echo esc_html( $mwm_it['desc'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

	<?php if ( ! $mwm_is_includes ) : ?>
	</div>
	<?php endif; ?>
</<?php echo $mwm_tag; // phpcs:ignore ?>>
