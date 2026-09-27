<?php
/**
 * Listado completo de proyectos apoyados con filtro por sector (página /alojados-uca-emprende/).
 * Filtro sin JS: ?sector=slug. view.js lo mejora filtrando en cliente sin recargar.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once MWM_UCA_BLOCKS_DIR . 'stories/card.php';

$mwm_orderby = in_array( $attributes['orderby'] ?? 'title', array( 'title', 'date', 'rand' ), true ) ? $attributes['orderby'] : 'title';
$mwm_all     = \MwmUcaEmprende\Queries::startups( -1, $mwm_orderby );
$mwm_current = ! empty( $attributes['showFilters'] ) && isset( $_GET['sector'] ) ? sanitize_title( wp_unslash( $_GET['sector'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

// Sectores presentes en la cartera (solo los que tienen startups).
$mwm_sectors = array();
foreach ( $mwm_all as $mwm_s ) {
	if ( '' !== $mwm_s['sector_slug'] ) {
		$mwm_sectors[ $mwm_s['sector_slug'] ] = $mwm_s['sector_name'];
	}
}
asort( $mwm_sectors );
if ( $mwm_current && ! isset( $mwm_sectors[ $mwm_current ] ) ) {
	$mwm_current = '';
}

$mwm_bg      = 'alt' === ( $attributes['background'] ?? 'white' ) ? ' is-bg-alt' : '';
$mwm_base    = remove_query_arg( 'sector' );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-startups-grid mwm-section alignfull' . $mwm_bg ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-mwm-startups>
	<div class="mwm-container">
		<?php if ( $attributes['eyebrow'] || $attributes['title'] || $attributes['lead'] ) : ?>
			<header class="mwm-section-head">
				<div class="mwm-section-head__text">
					<?php if ( $attributes['eyebrow'] ) : ?>
						<p class="mwm-eyebrow is-primary"><?php echo esc_html( $attributes['eyebrow'] ); ?></p>
					<?php endif; ?>
					<?php if ( $attributes['title'] ) : ?>
						<h2 class="mwm-section-head__title is-sm"><?php echo mwm_uca_title( (string) $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php endif; ?>
					<?php if ( $attributes['lead'] ) : ?>
						<p class="mwm-section-head__lead"><?php echo esc_html( $attributes['lead'] ); ?></p>
					<?php endif; ?>
				</div>
			</header>
		<?php endif; ?>

		<?php if ( ! empty( $attributes['showFilters'] ) && count( $mwm_sectors ) > 1 ) : ?>
			<nav class="mwm-startups-grid__filters" aria-label="<?php esc_attr_e( 'Filtrar por sector', 'ucaemprende' ); ?>">
				<a class="mwm-pill<?php echo '' === $mwm_current ? ' is-active' : ''; ?>" href="<?php echo esc_url( $mwm_base ); ?>" data-sector=""<?php echo '' === $mwm_current ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $attributes['allLabel'] ); ?></a>
				<?php foreach ( $mwm_sectors as $mwm_slug => $mwm_name ) : ?>
					<a class="mwm-pill<?php echo $mwm_slug === $mwm_current ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'sector', $mwm_slug, $mwm_base ) ); ?>" data-sector="<?php echo esc_attr( $mwm_slug ); ?>"<?php echo $mwm_slug === $mwm_current ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $mwm_name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( $mwm_all ) : ?>
			<?php $mwm_visible = $mwm_current ? count( wp_list_filter( $mwm_all, array( 'sector_slug' => $mwm_current ) ) ) : count( $mwm_all ); ?>
			<p class="mwm-startups-grid__count" aria-live="polite" data-mwm-startups-count><?php echo esc_html( 1 === $mwm_visible ? __( '1 proyecto', 'ucaemprende' ) : sprintf( /* translators: %d: número de proyectos */ __( '%d proyectos', 'ucaemprende' ), $mwm_visible ) ); ?></p>
			<div class="mwm-stories__grid mwm-startups-grid__grid">
				<?php
				foreach ( $mwm_all as $mwm_s ) {
					$mwm_card = mwm_uca_stories_card( $mwm_s, '' === (string) $attributes['title'] ? 'h2' : 'h3' );
					if ( $mwm_current && $mwm_s['sector_slug'] !== $mwm_current ) {
						$mwm_card = preg_replace( '/^<article /', '<article hidden ', ltrim( $mwm_card ), 1 );
					}
					echo $mwm_card; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
			<div class="mwm-empty" data-mwm-startups-empty hidden>
				<p><?php echo esc_html( $attributes['emptyText'] ); ?></p>
			</div>
		<?php else : ?>
			<div class="mwm-empty">
				<p class="mwm-empty__title"><?php esc_html_e( 'Pronto contaremos aquí sus proyectos', 'ucaemprende' ); ?></p>
				<p><?php esc_html_e( 'Aún no hay proyectos publicados.', 'ucaemprende' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
