<?php
/**
 * Pie del sitio (Layout.jsx → FooterNewsletter + Footer).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_form_id = ! empty( $attributes['formId'] ) ? $attributes['formId'] : mwm_uca_setting( 'newsletter_form' );
$mwm_cf7     = ! empty( $attributes['showNewsletter'] ) ? mwm_uca_cf7( $mwm_form_id, 'mwm-form mwm-form--inverse mwm-site-footer__form', __( 'Suscripción al boletín (pie de página)', 'ucaemprende' ) ) : '';

/**
 * Columna de enlaces a partir de una ubicación de menú, con respaldo de la maqueta.
 */
$mwm_menu_column = static function ( string $location, array $fallback ): string {
	if ( has_nav_menu( $location ) ) {
		return (string) wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'mwm-site-footer__links',
				'depth'          => 1,
				'echo'           => false,
				'fallback_cb'    => false,
			)
		);
	}
	$html = '<ul class="mwm-site-footer__links">';
	foreach ( $fallback as $label => $url ) {
		$html .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return $html . '</ul>';
};

$mwm_col1 = $mwm_menu_column(
	'footer-1',
	array(
		'Memorias anuales'       => '#',
		'Personal y equipo'      => mwm_uca_page_url( 'sobre' ) . '#equipo',
		'Transparencia'          => '#',
		'Requisición de cuentas' => '#',
		'Normativa'              => '#',
	)
);
$mwm_col2 = $mwm_menu_column(
	'footer-2',
	array(
		'UCA.es'        => 'https://www.uca.es/',
		'Fundación UCA' => 'https://www.fueca.es/',
		'Transferencia' => '#',
		'OTRI'          => '#',
		'Cátedras'      => '#',
	)
);

if ( has_nav_menu( 'footer-legal' ) ) {
	$mwm_legal = (string) wp_nav_menu(
		array(
			'theme_location' => 'footer-legal',
			'container'      => false,
			'menu_class'     => 'mwm-site-footer__legal',
			'depth'          => 1,
			'echo'           => false,
			'fallback_cb'    => false,
		)
	);
} else {
	$mwm_legal = '<ul class="mwm-site-footer__legal">';
	foreach ( array( 'aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies', 'accesibilidad' => 'Accesibilidad' ) as $mwm_slug => $mwm_label ) {
		$mwm_legal .= '<li><a href="' . esc_url( mwm_uca_page_url( $mwm_slug ) ) . '">' . esc_html( $mwm_label ) . '</a></li>';
	}
	$mwm_legal .= '</ul>';
}

$mwm_email   = (string) mwm_uca_setting( 'email' );
$mwm_phone   = (string) mwm_uca_setting( 'telefono' );
$mwm_socials = array(
	'facebook'  => 'Facebook',
	'twitter'   => 'X (Twitter)',
	'linkedin'  => 'LinkedIn',
	'instagram' => 'Instagram',
	'youtube'   => 'YouTube',
);

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-site-footer' ) );
?>
<div <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( ! empty( $attributes['showNewsletter'] ) ) : ?>
			<div class="mwm-site-footer__newsletter">
				<div>
					<p class="mwm-site-footer__nl-eyebrow"><?php echo esc_html( $attributes['newsletterEyebrow'] ); ?></p>
					<p class="mwm-site-footer__nl-title"><?php echo esc_html( $attributes['newsletterTitle'] ); ?></p>
				</div>
				<?php if ( $mwm_cf7 ) : ?>
					<?php echo $mwm_cf7; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php elseif ( ! mwm_uca_is_editor_preview() ) : ?>
					<?php echo mwm_uca_form_unavailable( 'is-inverse' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<form class="mwm-form mwm-form--inverse mwm-site-footer__form" action="#" method="post" onsubmit="return false;">
						<div class="mwm-form__inline">
							<label class="mwm-sr-only" for="mwm-footer-nl"><?php esc_html_e( 'Tu email', 'ucaemprende' ); ?></label>
							<input type="email" id="mwm-footer-nl" name="email" required placeholder="tu.nombre@uca.es">
							<button type="submit" class="mwm-btn mwm-btn--primary"><?php esc_html_e( 'Suscribirme', 'ucaemprende' ); ?></button>
						</div>
					</form>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="mwm-site-footer__grid">
			<div class="mwm-site-footer__brand">
				<img class="mwm-site-footer__logo" src="<?php echo esc_url( mwm_uca_theme_asset( 'img/logo-uca.svg' ) ); ?>" alt="<?php esc_attr_e( 'Universidad de Cádiz', 'ucaemprende' ); ?>" width="160" height="56" loading="lazy">
				<p class="mwm-site-footer__text"><?php echo esc_html( mwm_uca_setting( 'footer_texto' ) ); ?></p>
				<ul class="mwm-site-footer__social">
					<?php
					foreach ( $mwm_socials as $mwm_key => $mwm_label ) :
						$mwm_url = (string) mwm_uca_setting( $mwm_key );
						if ( '' === $mwm_url ) {
							continue;
						}
						?>
						<li>
							<a href="<?php echo esc_url( $mwm_url ); ?>" aria-label="<?php echo esc_attr( $mwm_label ); ?>" target="_blank" rel="noopener">
								<?php echo mwm_uca_icon( $mwm_key, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="mwm-site-footer__col">
				<h2 class="mwm-site-footer__heading"><?php echo esc_html( $attributes['col1Title'] ); ?></h2>
				<?php echo $mwm_col1; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="mwm-site-footer__col">
				<h2 class="mwm-site-footer__heading"><?php echo esc_html( $attributes['col2Title'] ); ?></h2>
				<?php echo $mwm_col2; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="mwm-site-footer__col">
				<h2 class="mwm-site-footer__heading"><?php echo esc_html( $attributes['col3Title'] ); ?></h2>
				<ul class="mwm-site-footer__links">
					<li><?php echo esc_html( mwm_uca_setting( 'direccion' ) ); ?></li>
					<li><?php echo esc_html( mwm_uca_setting( 'cp_ciudad' ) ); ?></li>
					<?php if ( $mwm_phone ) : ?>
						<li><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $mwm_phone ) ); ?>"><?php echo esc_html( $mwm_phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $mwm_email ) : ?>
						<li><a href="mailto:<?php echo esc_attr( antispambot( $mwm_email ) ); ?>"><?php echo esc_html( antispambot( $mwm_email ) ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="mwm-site-footer__bottom">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( mwm_uca_setting( 'footer_copy' ) ); ?></span>
			<?php echo $mwm_legal; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</div>
