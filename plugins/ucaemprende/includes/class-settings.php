<?php
/**
 * Ajustes globales de UCA Emprende (Ajustes → UCA Emprende).
 *
 * Datos que se repiten en header, footer y bloques de contacto: dirección, teléfono,
 * email, horario, redes sociales y enlaces de la barra superior.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Settings {

	const OPTION = 'mwm_uca_settings';

	/**
	 * Campos: key => [label, tipo, default, sección].
	 */
	public static function fields(): array {
		return array(
			'direccion'       => array( 'Dirección', 'text', 'Calle del Olivillo, 2', 'contacto' ),
			'cp_ciudad'       => array( 'CP y ciudad', 'text', '11002 Cádiz', 'contacto' ),
			'telefono'        => array( 'Teléfono', 'text', '956 015 898', 'contacto' ),
			'email'           => array( 'Email', 'email', 'emprende@uca.es', 'contacto' ),
			'horario'         => array( 'Horario', 'text', 'Lunes a viernes · 8:00 – 21:00', 'contacto' ),
			'mapa_url'        => array( 'Enlace a Google Maps', 'url', 'https://maps.google.com/?q=Edificio+El+Olivillo+Cadiz', 'contacto' ),
			'top_1_label'     => array( 'Barra superior · enlace 1 (texto)', 'text', 'Vicerrectorado de Emprendimiento', 'cabecera' ),
			'top_1_url'       => array( 'Barra superior · enlace 1 (URL)', 'url', '#', 'cabecera' ),
			'top_2_label'     => array( 'Barra superior · enlace 2 (texto)', 'text', 'Servicio de Apoyo UCA Emprende', 'cabecera' ),
			'top_2_url'       => array( 'Barra superior · enlace 2 (URL)', 'url', '#', 'cabecera' ),
			'cta_label'       => array( 'Botón de cabecera (texto)', 'text', 'Inscríbete', 'cabecera' ),
			'cta_url'         => array( 'Botón de cabecera (URL)', 'url', '/actividades/', 'cabecera' ),
			'footer_texto'    => array( 'Texto institucional del pie', 'textarea', 'Cátedra de Emprendedores de la Fundación Universidad de Cádiz. Impulsamos el emprendimiento universitario desde 1979.', 'pie' ),
			'footer_copy'     => array( 'Copyright', 'text', 'Universidad de Cádiz · Cátedra de Emprendedores', 'pie' ),
			'newsletter_form' => array( 'ID del formulario CF7 del boletín', 'text', '', 'pie' ),
			'facebook'        => array( 'Facebook', 'url', '#', 'redes' ),
			'twitter'         => array( 'X / Twitter', 'url', '#', 'redes' ),
			'linkedin'        => array( 'LinkedIn', 'url', '#', 'redes' ),
			'instagram'       => array( 'Instagram', 'url', '#', 'redes' ),
			'youtube'         => array( 'YouTube', 'url', '#', 'redes' ),
		);
	}

	/**
	 * Lee un ajuste con su valor por defecto.
	 */
	public static function get( string $key, $fallback = '' ) {
		static $values = null;
		if ( null === $values ) {
			$values = (array) get_option( self::OPTION, array() );
		}
		if ( isset( $values[ $key ] ) && '' !== $values[ $key ] ) {
			return $values[ $key ];
		}
		$fields = self::fields();
		return $fields[ $key ][2] ?? $fallback;
	}

	public function init(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register' ) );
	}

	public function menu(): void {
		add_options_page(
			__( 'UCA Emprende', 'ucaemprende' ),
			__( 'UCA Emprende', 'ucaemprende' ),
			'manage_options',
			'mwm-uca-settings',
			array( $this, 'page' )
		);
	}

	public function register(): void {
		register_setting(
			'mwm_uca_settings_group',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => array(),
			)
		);
	}

	public function sanitize( $input ): array {
		$out = array();
		foreach ( self::fields() as $key => $f ) {
			$v = $input[ $key ] ?? '';
			switch ( $f[1] ) {
				case 'url':
					$out[ $key ] = esc_url_raw( trim( (string) $v ) );
					break;
				case 'email':
					$out[ $key ] = sanitize_email( (string) $v );
					break;
				case 'textarea':
					$out[ $key ] = sanitize_textarea_field( (string) $v );
					break;
				default:
					$out[ $key ] = sanitize_text_field( (string) $v );
			}
		}
		return $out;
	}

	public function page(): void {
		$sections = array(
			'contacto' => __( 'Contacto y ubicación', 'ucaemprende' ),
			'cabecera' => __( 'Cabecera', 'ucaemprende' ),
			'pie'      => __( 'Pie de página', 'ucaemprende' ),
			'redes'    => __( 'Redes sociales', 'ucaemprende' ),
		);
		$values   = (array) get_option( self::OPTION, array() );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Ajustes de UCA Emprende', 'ucaemprende' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'mwm_uca_settings_group' ); ?>
				<?php foreach ( $sections as $section => $title ) : ?>
					<h2><?php echo esc_html( $title ); ?></h2>
					<table class="form-table" role="presentation">
						<?php
						foreach ( self::fields() as $key => $f ) :
							if ( $f[3] !== $section ) {
								continue;
							}
							$name  = self::OPTION . '[' . $key . ']';
							$value = $values[ $key ] ?? '';
							?>
							<tr>
								<th scope="row"><label for="mwm-uca-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $f[0] ); ?></label></th>
								<td>
									<?php if ( 'textarea' === $f[1] ) : ?>
										<textarea class="large-text" rows="3" id="mwm-uca-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" placeholder="<?php echo esc_attr( $f[2] ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
									<?php else : ?>
										<input class="regular-text" type="<?php echo esc_attr( 'url' === $f[1] ? 'text' : $f[1] ); ?>" id="mwm-uca-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( $f[2] ); ?>">
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				<?php endforeach; ?>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
