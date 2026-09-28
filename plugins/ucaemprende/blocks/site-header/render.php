<?php
/**
 * Cabecera del sitio: barra institucional + logo, menú principal (2 niveles), buscador,
 * botón «Pide cita» y menú móvil con acordeón.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/walker.php';

$mwm_show_top    = ! empty( $attributes['showTopBar'] );
$mwm_show_search = ! empty( $attributes['showSearch'] );
$mwm_show_cta    = ! empty( $attributes['showCta'] );

$mwm_uid = wp_unique_id( 'mwm-header-' );

// Barra institucional: texto + enlaces (Ajustes → UCA Emprende → Cabecera).
$mwm_top_label = trim( (string) mwm_uca_setting( 'top_label' ) );
$mwm_top_links = array();
foreach ( array( 1, 2 ) as $mwm_i ) {
	$mwm_label = (string) mwm_uca_setting( 'top_' . $mwm_i . '_label' );
	if ( '' !== $mwm_label ) {
		$mwm_top_links[] = array( $mwm_label, mwm_uca_url( mwm_uca_setting( 'top_' . $mwm_i . '_url' ) ) );
	}
}

// Menú principal: ubicación "principal" (2 niveles); si no hay menú asignado, respaldo plano.
$mwm_menu        = '';
$mwm_menu_mobile = '';
if ( has_nav_menu( 'principal' ) ) {
	$mwm_menu_args = array(
		'theme_location' => 'principal',
		'container'      => false,
		'menu_class'     => 'mwm-site-header__menu',
		'depth'          => 2,
		'echo'           => false,
		'fallback_cb'    => false,
	);

	$mwm_menu        = (string) wp_nav_menu(
		array_merge(
			$mwm_menu_args,
			array(
				'menu_id' => $mwm_uid . '-menu',
				'walker'  => new Mwm_Uca_Header_Walker( $mwm_uid . '-d', 'desktop' ),
			)
		)
	);
	$mwm_menu_mobile = (string) wp_nav_menu(
		array_merge(
			$mwm_menu_args,
			array(
				'menu_id' => $mwm_uid . '-menu-m',
				'walker'  => new Mwm_Uca_Header_Walker( $mwm_uid . '-m', 'mobile' ),
			)
		)
	);
	// Los <li> llevan id="menu-item-N": se quitan de la copia móvil para no duplicar IDs.
	$mwm_menu_mobile = (string) preg_replace( '/\sid="menu-item-\d+"/', '', $mwm_menu_mobile );
} else {
	$mwm_fallback = array(
		'actividades'   => __( 'Actividades', 'ucaemprende' ),
		'asesoramiento' => __( 'Asesoramiento', 'ucaemprende' ),
		'olivillo'      => __( 'Espacios para emprender', 'ucaemprende' ),
		'blog'          => __( 'Noticias', 'ucaemprende' ),
		'ucaemprende'   => __( 'UCAEmprende', 'ucaemprende' ),
	);
	$mwm_menu     = '<ul class="mwm-site-header__menu">';
	foreach ( $mwm_fallback as $mwm_slug => $mwm_label ) {
		$mwm_active = is_page( $mwm_slug );
		$mwm_menu  .= sprintf(
			'<li class="menu-item%s"><a href="%s"%s>%s</a></li>',
			$mwm_active ? ' current-menu-item' : '',
			esc_url( mwm_uca_page_url( $mwm_slug ) ),
			$mwm_active ? ' aria-current="page"' : '',
			esc_html( $mwm_label )
		);
	}
	$mwm_menu       .= '</ul>';
	$mwm_menu_mobile = $mwm_menu;
}

$mwm_logo_id = (int) get_theme_mod( 'custom_logo' );
$mwm_logo    = $mwm_logo_id
	? wp_get_attachment_image( $mwm_logo_id, 'medium', false, array( 'class' => 'mwm-site-header__logo-img', 'alt' => '' ) )
	: '<img class="mwm-site-header__logo-img" src="' . esc_url( mwm_uca_theme_asset( 'img/logo-uca-emprende.png' ) ) . '" alt="" width="60" height="60">';

$mwm_cta = $mwm_show_cta ? mwm_uca_button( (string) mwm_uca_setting( 'cta_label' ), mwm_uca_url( mwm_uca_setting( 'cta_url' ) ), 'primary', 'md', array( 'class' => 'mwm-site-header__cta' ) ) : '';

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-site-header' ) );
?>
<div <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-mwm-header>
	<?php if ( $mwm_show_top && ( $mwm_top_links || '' !== $mwm_top_label ) ) : ?>
		<div class="mwm-site-header__top">
			<div class="mwm-site-header__top-inner">
				<?php if ( '' !== $mwm_top_label ) : ?>
					<p class="mwm-site-header__top-label"><?php echo esc_html( $mwm_top_label ); ?></p>
				<?php endif; ?>
				<?php if ( $mwm_top_links ) : ?>
					<ul class="mwm-site-header__top-list">
						<?php foreach ( $mwm_top_links as $mwm_link ) : ?>
							<li><a href="<?php echo esc_url( $mwm_link[1] ); ?>"><?php echo esc_html( $mwm_link[0] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<div class="mwm-site-header__bar">
		<div class="mwm-container mwm-site-header__inner">
			<a class="mwm-site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo $mwm_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="mwm-sr-only"><?php esc_html_e( 'UCAEmprende · Inicio', 'ucaemprende' ); ?></span>
			</a>

			<nav class="mwm-site-header__nav" aria-label="<?php esc_attr_e( 'Principal', 'ucaemprende' ); ?>" data-mwm-nav>
				<?php echo $mwm_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</nav>

			<div class="mwm-site-header__actions">
				<?php if ( $mwm_show_search ) : ?>
					<button type="button" class="mwm-site-header__search-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $mwm_uid ); ?>-search" aria-label="<?php esc_attr_e( 'Buscar', 'ucaemprende' ); ?>" data-mwm-search-toggle>
						<?php echo mwm_uca_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				<?php endif; ?>

				<?php echo $mwm_cta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

				<button type="button" class="mwm-site-header__burger" aria-expanded="false" aria-controls="<?php echo esc_attr( $mwm_uid ); ?>-mobile" aria-label="<?php esc_attr_e( 'Abrir menú', 'ucaemprende' ); ?>" data-label-open="<?php esc_attr_e( 'Abrir menú', 'ucaemprende' ); ?>" data-label-close="<?php esc_attr_e( 'Cerrar menú', 'ucaemprende' ); ?>" data-mwm-burger>
					<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" focusable="false">
						<g class="mwm-burger-open"><line x1="3" y1="5" x2="17" y2="5"/><line x1="3" y1="10" x2="17" y2="10"/><line x1="3" y1="15" x2="17" y2="15"/></g>
						<g class="mwm-burger-close"><line x1="4" y1="4" x2="16" y2="16"/><line x1="16" y1="4" x2="4" y2="16"/></g>
					</svg>
				</button>
			</div>
		</div>

		<?php if ( $mwm_show_search ) : ?>
			<div class="mwm-site-header__search" id="<?php echo esc_attr( $mwm_uid ); ?>-search" hidden>
				<form class="mwm-container mwm-site-header__search-form" role="search" aria-label="<?php esc_attr_e( 'Buscador del sitio', 'ucaemprende' ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="mwm-sr-only" for="<?php echo esc_attr( $mwm_uid ); ?>-s"><?php esc_html_e( 'Buscar en UCAEmprende', 'ucaemprende' ); ?></label>
					<?php echo mwm_uca_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<input type="search" id="<?php echo esc_attr( $mwm_uid ); ?>-s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Buscar actividades, programas, noticias…', 'ucaemprende' ); ?>" required>
					<button type="submit" class="mwm-btn mwm-btn--secondary mwm-btn--sm"><?php esc_html_e( 'Buscar', 'ucaemprende' ); ?></button>
				</form>
			</div>
		<?php endif; ?>

		<nav class="mwm-site-header__mobile" id="<?php echo esc_attr( $mwm_uid ); ?>-mobile" aria-label="<?php esc_attr_e( 'Principal (móvil)', 'ucaemprende' ); ?>" data-mwm-mobile-nav>
			<?php if ( $mwm_show_search ) : ?>
				<form class="mwm-site-header__mobile-search" role="search" aria-label="<?php esc_attr_e( 'Buscador del sitio (menú)', 'ucaemprende' ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="mwm-sr-only" for="<?php echo esc_attr( $mwm_uid ); ?>-ms"><?php esc_html_e( 'Buscar en UCAEmprende', 'ucaemprende' ); ?></label>
					<input type="search" id="<?php echo esc_attr( $mwm_uid ); ?>-ms" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Buscar actividades, noticias…', 'ucaemprende' ); ?>" required>
					<button type="submit" class="mwm-btn mwm-btn--secondary mwm-btn--sm" aria-label="<?php esc_attr_e( 'Buscar', 'ucaemprende' ); ?>"><?php echo mwm_uca_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</form>
			<?php endif; ?>
			<?php echo $mwm_menu_mobile; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</nav>
	</div>
</div>
