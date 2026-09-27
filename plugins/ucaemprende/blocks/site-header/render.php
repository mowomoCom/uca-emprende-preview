<?php
/**
 * Cabecera del sitio (Layout.jsx → IntranetBar + Header).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_show_top    = ! empty( $attributes['showTopBar'] );
$mwm_show_search = ! empty( $attributes['showSearch'] );
$mwm_show_cta    = ! empty( $attributes['showCta'] );

$mwm_top_links = array();
foreach ( array( 1, 2 ) as $mwm_i ) {
	$mwm_label = (string) mwm_uca_setting( 'top_' . $mwm_i . '_label' );
	if ( '' !== $mwm_label ) {
		$mwm_top_links[] = array( $mwm_label, mwm_uca_url( mwm_uca_setting( 'top_' . $mwm_i . '_url' ) ) );
	}
}

// Menú principal: ubicación "principal"; si no hay menú asignado, respaldo con las páginas de la maqueta.
$mwm_menu = '';
if ( has_nav_menu( 'principal' ) ) {
	$mwm_menu = wp_nav_menu(
		array(
			'theme_location' => 'principal',
			'container'      => false,
			'menu_class'     => 'mwm-site-header__menu',
			'depth'          => 1,
			'echo'           => false,
			'fallback_cb'    => false,
		)
	);
} else {
	$mwm_fallback = array(
		''            => __( 'Inicio', 'ucaemprende' ),
		'sobre'       => __( 'Sobre UCA Emprende', 'ucaemprende' ),
		'actividades' => __( 'Actividades', 'ucaemprende' ),
		'coworking'   => __( 'Coworking', 'ucaemprende' ),
		'programas'   => __( 'Programas', 'ucaemprende' ),
		'blog'        => __( 'Blog', 'ucaemprende' ),
		'contacto'    => __( 'Contacto', 'ucaemprende' ),
	);
	$mwm_menu     = '<ul class="mwm-site-header__menu">';
	foreach ( $mwm_fallback as $mwm_slug => $mwm_label ) {
		$mwm_url    = '' === $mwm_slug ? home_url( '/' ) : mwm_uca_page_url( $mwm_slug );
		$mwm_active = ( '' === $mwm_slug && is_front_page() ) || ( '' !== $mwm_slug && is_page( $mwm_slug ) );
		$mwm_menu  .= sprintf(
			'<li class="menu-item%s"><a href="%s"%s>%s</a></li>',
			$mwm_active ? ' current-menu-item' : '',
			esc_url( $mwm_url ),
			$mwm_active ? ' aria-current="page"' : '',
			esc_html( $mwm_label )
		);
	}
	$mwm_menu .= '</ul>';
}

$mwm_logo_id  = (int) get_theme_mod( 'custom_logo' );
$mwm_logo     = $mwm_logo_id
	? wp_get_attachment_image( $mwm_logo_id, 'medium', false, array( 'class' => 'mwm-site-header__logo-img', 'alt' => get_bloginfo( 'name' ) ) )
	: '<img class="mwm-site-header__logo-img" src="' . esc_url( mwm_uca_theme_asset( 'img/logo-uca-emprende.png' ) ) . '" alt="' . esc_attr__( 'UCA Emprende', 'ucaemprende' ) . '" width="60" height="60">';

$mwm_uid = wp_unique_id( 'mwm-header-' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-site-header' ) );
?>
<div <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-mwm-header>
	<?php if ( $mwm_show_top && $mwm_top_links ) : ?>
		<div class="mwm-site-header__top">
			<ul class="mwm-site-header__top-list">
				<?php foreach ( $mwm_top_links as $mwm_link ) : ?>
					<li>
						<a href="<?php echo esc_url( $mwm_link[1] ); ?>">
							<?php echo esc_html( $mwm_link[0] ); ?>
							<?php echo mwm_uca_icon( 'arrowRight', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<div class="mwm-site-header__bar">
		<div class="mwm-container mwm-site-header__inner">
			<a class="mwm-site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo $mwm_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>

			<nav class="mwm-site-header__nav" aria-label="<?php esc_attr_e( 'Principal', 'ucaemprende' ); ?>">
				<?php echo $mwm_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</nav>

			<div class="mwm-site-header__actions">
				<?php if ( $mwm_show_search ) : ?>
					<button type="button" class="mwm-site-header__search-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $mwm_uid ); ?>-search" aria-label="<?php esc_attr_e( 'Buscar', 'ucaemprende' ); ?>" data-mwm-search-toggle>
						<?php echo mwm_uca_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				<?php endif; ?>

				<?php
				if ( $mwm_show_cta ) {
					echo mwm_uca_button( (string) mwm_uca_setting( 'cta_label' ), mwm_uca_url( mwm_uca_setting( 'cta_url' ) ), 'primary', 'md', array( 'class' => 'mwm-site-header__cta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>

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
				<form class="mwm-container mwm-site-header__search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="mwm-sr-only" for="<?php echo esc_attr( $mwm_uid ); ?>-s"><?php esc_html_e( 'Buscar en UCA Emprende', 'ucaemprende' ); ?></label>
					<?php echo mwm_uca_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<input type="search" id="<?php echo esc_attr( $mwm_uid ); ?>-s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Buscar actividades, programas, artículos…', 'ucaemprende' ); ?>">
					<button type="submit" class="mwm-btn mwm-btn--secondary mwm-btn--sm"><?php esc_html_e( 'Buscar', 'ucaemprende' ); ?></button>
				</form>
			</div>
		<?php endif; ?>

		<nav class="mwm-site-header__mobile" id="<?php echo esc_attr( $mwm_uid ); ?>-mobile" aria-label="<?php esc_attr_e( 'Principal (móvil)', 'ucaemprende' ); ?>" hidden>
			<?php echo preg_replace( '/\sid="[^"]*"/', '', $mwm_menu ); // Copia móvil sin IDs duplicados. phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $mwm_show_search ) : ?>
				<form class="mwm-site-header__mobile-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="mwm-sr-only" for="<?php echo esc_attr( $mwm_uid ); ?>-ms"><?php esc_html_e( 'Buscar en UCA Emprende', 'ucaemprende' ); ?></label>
					<input type="search" id="<?php echo esc_attr( $mwm_uid ); ?>-ms" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Buscar…', 'ucaemprende' ); ?>">
					<button type="submit" class="mwm-btn mwm-btn--secondary mwm-btn--sm" aria-label="<?php esc_attr_e( 'Buscar', 'ucaemprende' ); ?>"><?php echo mwm_uca_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</form>
			<?php endif; ?>
		</nav>
	</div>
</div>
