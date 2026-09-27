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
			'direccion'       => array( 'Dirección', 'text', 'Centro de Transferencia Empresarial El Olivillo · Avenida Duque de Nájera, 14', 'contacto' ),
			'cp_ciudad'       => array( 'CP y ciudad', 'text', '11002 Cádiz', 'contacto' ),
			'telefono'        => array( 'Teléfono', 'text', '956 015 379', 'contacto' ),
			'email'           => array( 'Email', 'email', 'ucaemprende@uca.es', 'contacto' ),
			'horario'         => array( 'Horario de atención (vacío = no se muestra)', 'text', '', 'contacto' ),
			'mapa_url'        => array( 'Enlace a Google Maps', 'url', 'https://maps.google.com/?q=Avenida+Duque+de+N%C3%A1jera+14+11002+C%C3%A1diz', 'contacto' ),
			'top_label'       => array( 'Barra superior · texto institucional', 'text', 'Servicio de Apoyo al Emprendimiento UCA', 'cabecera' ),
			'top_1_label'     => array( 'Barra superior · enlace 1 (texto)', 'text', 'Contacto', 'cabecera' ),
			'top_1_url'       => array( 'Barra superior · enlace 1 (URL)', 'url', '/contacto/', 'cabecera' ),
			'top_2_label'     => array( 'Barra superior · enlace 2 (texto)', 'text', 'Recibe actividades', 'cabecera' ),
			'top_2_url'       => array( 'Barra superior · enlace 2 (URL)', 'url', '/#newsletter', 'cabecera' ),
			'cta_label'       => array( 'Botón de cabecera (texto)', 'text', 'Pide cita', 'cabecera' ),
			'cta_url'         => array( 'Botón de cabecera (URL)', 'url', '/asesoramiento/#pide-cita', 'cabecera' ),
			'footer_titulo'   => array( 'Pie · título de la columna de identidad', 'text', 'UCAEmprende', 'pie' ),
			'footer_texto'    => array( 'Pie · texto institucional', 'textarea', 'Servicio de Apoyo al Emprendimiento de la Universidad de Cádiz.', 'pie' ),
			'footer_texto_2'  => array( 'Pie · texto de apoyo', 'textarea', 'Apoyamos a estudiantes, egresados y personal de la UCA en el desarrollo de ideas y proyectos emprendedores.', 'pie' ),
			'footer_copy'     => array( 'Copyright (tras «© año»)', 'text', 'Universidad de Cádiz · UCAEmprende', 'pie' ),
			'impacto_1_valor' => array( 'Indicador 1 · cifra', 'text', 'Más de 47.000', 'impacto' ),
			'impacto_1_texto' => array( 'Indicador 1 · texto', 'text', 'participaciones en actividades', 'impacto' ),
			'impacto_2_valor' => array( 'Indicador 2 · cifra', 'text', '2.292', 'impacto' ),
			'impacto_2_texto' => array( 'Indicador 2 · texto', 'text', 'personas emprendedoras acompañadas', 'impacto' ),
			'impacto_3_valor' => array( 'Indicador 3 · cifra', 'text', '1.690', 'impacto' ),
			'impacto_3_texto' => array( 'Indicador 3 · texto', 'text', 'proyectos apoyados', 'impacto' ),
			'impacto_nota'    => array( 'Nota de los datos', 'text', 'Datos acumulados desde noviembre de 2009 hasta diciembre de 2025.', 'impacto' ),
			'facebook'        => array( 'Facebook', 'url', '', 'redes' ),
			'twitter'         => array( 'X / Twitter', 'url', '', 'redes' ),
			'linkedin'        => array( 'LinkedIn', 'url', '', 'redes' ),
			'instagram'       => array( 'Instagram', 'url', '', 'redes' ),
			'youtube'         => array( 'YouTube', 'url', '', 'redes' ),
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
			'impacto'  => __( 'Impacto (cifras de la home y de UCAEmprende)', 'ucaemprende' ),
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
