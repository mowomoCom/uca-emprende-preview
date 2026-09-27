<?php
/**
 * Pie del sitio: identidad + Servicios + UCAEmprende + Contacto, y franja legal.
 * Estructura del documento del cliente («Footer»: cuatro columnas más una franja inferior legal).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_a = $attributes;

if ( ! function_exists( 'mwm_uca_footer_menu_items' ) ) {
	/**
	 * Elementos de primer nivel del menú asignado a una ubicación ([] si no hay menú).
	 *
	 * @return array<int, array{title:string,url:string,current:bool}>
	 */
	function mwm_uca_footer_menu_items( string $location ): array {
		$locations = get_nav_menu_locations();
		if ( empty( $locations[ $location ] ) ) {
			return array();
		}
		$items = wp_get_nav_menu_items( (int) $locations[ $location ] );
		if ( ! $items ) {
			return array();
		}
		$current = untrailingslashit( (string) strtok( home_url( add_query_arg( array() ) ), '#' ) );
		$out     = array();
		foreach ( $items as $item ) {
			if ( (int) $item->menu_item_parent ) {
				continue;
			}
			$url   = mwm_uca_url( (string) $item->url );
			$out[] = array(
				'title'   => wp_strip_all_tags( (string) $item->title ),
				'url'     => $url,
				'current' => false === strpos( $url, '#' ) && untrailingslashit( $url ) === $current,
			);
		}
		return $out;
	}
}

if ( ! function_exists( 'mwm_uca_footer_link' ) ) {
	/**
	 * <li><a> de un elemento de menú del pie.
	 */
	function mwm_uca_footer_link( array $item ): string {
		return '<li><a href="' . esc_url( $item['url'] ) . '"' . ( $item['current'] ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['title'] ) . '</a></li>';
	}
}

/*
 * Columnas de menú (respaldo = estructura del documento si aún no hay menú asignado).
 */
$mwm_col1 = mwm_uca_footer_menu_items( 'footer-1' );
if ( ! $mwm_col1 ) {
	foreach ( array( 'Actividades' => '/actividades/', 'Asesoramiento' => '/asesoramiento/', 'Espacios para emprender' => '/espacios-para-emprender/', 'Pide cita' => '/asesoramiento/#pide-cita' ) as $mwm_t => $mwm_u ) {
		$mwm_col1[] = array( 'title' => $mwm_t, 'url' => mwm_uca_url( $mwm_u ), 'current' => false );
	}
}
$mwm_col2 = mwm_uca_footer_menu_items( 'footer-2' );
if ( ! $mwm_col2 ) {
	foreach ( array( 'Qué hacemos' => '/apoyo/', 'Equipo' => '/equipo/', 'Proyectos apoyados' => '/alojados-uca-emprende/', 'Impacto y memorias' => '/memoria-actividades-ucaemprende/', 'Noticias' => '/blog/', 'Contacto' => '/contacto/' ) as $mwm_t => $mwm_u ) {
		$mwm_col2[] = array( 'title' => $mwm_t, 'url' => mwm_uca_url( $mwm_u ), 'current' => false );
	}
}
$mwm_legal = mwm_uca_footer_menu_items( 'footer-legal' );
if ( ! $mwm_legal ) {
	foreach ( array( 'Aviso legal' => '/aviso-legal/', 'Política de privacidad' => 'https://www.uca.es/politica-de-privacidad/', 'Política de cookies' => '/politica-de-cookies/', 'Accesibilidad' => 'https://www.uca.es/accesibilidad/' ) as $mwm_t => $mwm_u ) {
		$mwm_legal[] = array( 'title' => $mwm_t, 'url' => mwm_uca_url( $mwm_u ), 'current' => false );
	}
}

// «Personalizar cookies»: acción (no enlace), justo después de «Política de cookies».
$mwm_cookies_label = trim( (string) ( $mwm_a['cookiesLabel'] ?? '' ) );
$mwm_cookies_btn   = '' !== $mwm_cookies_label
	? '<li><button type="button" class="mwm-site-footer__cookies" data-mwm-cookies-open>' . esc_html( $mwm_cookies_label ) . '</button></li>'
	: '';
$mwm_legal_html  = '';
$mwm_btn_printed = '' === $mwm_cookies_btn;
foreach ( $mwm_legal as $mwm_item ) {
	$mwm_legal_html .= mwm_uca_footer_link( $mwm_item );
	if ( ! $mwm_btn_printed && false !== strpos( $mwm_item['url'], 'cookies' ) ) {
		$mwm_legal_html .= $mwm_cookies_btn;
		$mwm_btn_printed = true;
	}
}
if ( ! $mwm_btn_printed ) {
	$mwm_legal_html .= $mwm_cookies_btn;
}

$mwm_title   = trim( (string) ( $mwm_a['brandTitle'] ?? '' ) );
$mwm_title   = '' !== $mwm_title ? $mwm_title : (string) mwm_uca_setting( 'footer_titulo' );
$mwm_text_1  = (string) mwm_uca_setting( 'footer_texto' );
$mwm_text_2  = (string) mwm_uca_setting( 'footer_texto_2' );
$mwm_address = (string) mwm_uca_setting( 'direccion' );
$mwm_city    = (string) mwm_uca_setting( 'cp_ciudad' );
$mwm_email   = (string) mwm_uca_setting( 'email' );
$mwm_phone   = (string) mwm_uca_setting( 'telefono' );
$mwm_tel     = preg_replace( '/[^0-9+]/', '', $mwm_phone );
$mwm_copy    = (string) mwm_uca_setting( 'footer_copy' );

$mwm_contact_links = array();
foreach ( array( 'advice', 'newsletter' ) as $mwm_k ) {
	$mwm_label = trim( (string) ( $mwm_a[ $mwm_k . 'Label' ] ?? '' ) );
	$mwm_url   = trim( (string) ( $mwm_a[ $mwm_k . 'Url' ] ?? '' ) );
	if ( '' !== $mwm_label && '' !== $mwm_url ) {
		$mwm_contact_links[] = array( 'title' => $mwm_label, 'url' => mwm_uca_url( $mwm_url ) );
	}
}

// Redes: solo las que tengan URL en Ajustes → UCA Emprende.
$mwm_socials = array();
foreach ( array( 'facebook' => 'Facebook', 'twitter' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'youtube' => 'YouTube' ) as $mwm_key => $mwm_label ) {
	$mwm_url = trim( (string) mwm_uca_setting( $mwm_key ) );
	if ( '' !== $mwm_url ) {
		$mwm_socials[ $mwm_key ] = array( $mwm_label, $mwm_url );
	}
}

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-site-footer' ) );
?>
<div <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-site-footer__grid">
			<div class="mwm-site-footer__brand">
				<img class="mwm-site-footer__logo" src="<?php echo esc_url( mwm_uca_theme_asset( 'img/logo-uca.svg' ) ); ?>" alt="<?php esc_attr_e( 'Universidad de Cádiz', 'ucaemprende' ); ?>" width="160" height="56" loading="lazy">
				<?php if ( '' !== trim( $mwm_title ) ) : ?>
					<h2 class="mwm-site-footer__title"><?php echo esc_html( $mwm_title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== trim( $mwm_text_1 ) ) : ?>
					<p class="mwm-site-footer__text is-strong"><?php echo esc_html( $mwm_text_1 ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== trim( $mwm_text_2 ) ) : ?>
					<p class="mwm-site-footer__text"><?php echo esc_html( $mwm_text_2 ); ?></p>
				<?php endif; ?>
				<?php if ( $mwm_socials ) : ?>
					<ul class="mwm-site-footer__social">
						<?php foreach ( $mwm_socials as $mwm_key => $mwm_s ) : ?>
							<li>
								<a href="<?php echo esc_url( $mwm_s[1] ); ?>" aria-label="<?php echo esc_attr( $mwm_s[0] ); ?>">
									<?php echo mwm_uca_icon( $mwm_key, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<nav class="mwm-site-footer__col" aria-labelledby="mwm-footer-col-1">
				<h2 class="mwm-site-footer__heading" id="mwm-footer-col-1"><?php echo esc_html( $mwm_a['col1Title'] ?? '' ); ?></h2>
				<ul class="mwm-site-footer__links">
					<?php echo implode( '', array_map( 'mwm_uca_footer_link', $mwm_col1 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</ul>
			</nav>

			<nav class="mwm-site-footer__col" aria-labelledby="mwm-footer-col-2">
				<h2 class="mwm-site-footer__heading" id="mwm-footer-col-2"><?php echo esc_html( $mwm_a['col2Title'] ?? '' ); ?></h2>
				<ul class="mwm-site-footer__links">
					<?php echo implode( '', array_map( 'mwm_uca_footer_link', $mwm_col2 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</ul>
			</nav>

			<div class="mwm-site-footer__col">
				<h2 class="mwm-site-footer__heading"><?php echo esc_html( $mwm_a['col3Title'] ?? '' ); ?></h2>
				<?php if ( '' !== trim( $mwm_address . $mwm_city ) ) : ?>
					<address class="mwm-site-footer__address">
						<?php
						// Una línea por tramo («Edificio · Calle» → dos líneas) + CP y ciudad.
						$mwm_lines = array_filter( array_map( 'trim', array_merge( explode( '·', $mwm_address ), array( $mwm_city ) ) ), 'strlen' );
						echo implode( '<br>', array_map( 'esc_html', $mwm_lines ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					</address>
				<?php endif; ?>
				<ul class="mwm-site-footer__links">
					<?php if ( is_email( $mwm_email ) ) : ?>
						<li><a href="<?php echo esc_attr( 'mailto:' . antispambot( $mwm_email ) ); ?>"><?php echo esc_html( antispambot( $mwm_email ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( $mwm_tel ) : ?>
						<li><a href="<?php echo esc_attr( 'tel:' . $mwm_tel ); ?>"><?php echo esc_html( $mwm_phone ); ?></a></li>
					<?php endif; ?>
				</ul>
				<?php if ( $mwm_contact_links ) : ?>
					<ul class="mwm-site-footer__links mwm-site-footer__actions">
						<?php foreach ( $mwm_contact_links as $mwm_l ) : ?>
							<li><a class="mwm-site-footer__action" href="<?php echo esc_url( $mwm_l['url'] ); ?>"><span><?php echo esc_html( $mwm_l['title'] ); ?></span><?php echo mwm_uca_icon( 'arrowRight', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="mwm-site-footer__bottom">
			<p class="mwm-site-footer__copy">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $mwm_copy ); ?></p>
			<nav aria-label="<?php esc_attr_e( 'Información legal', 'ucaemprende' ); ?>">
				<ul class="mwm-site-footer__legal">
					<?php echo $mwm_legal_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</ul>
			</nav>
		</div>
	</div>
</div>
