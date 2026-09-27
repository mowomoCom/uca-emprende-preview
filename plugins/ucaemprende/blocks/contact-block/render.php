<?php
/**
 * Formulario + tarjetas de contacto (ContactoPage.jsx → FORM + DATOS).
 *
 * Formulario: formId del bloque → opción mwm_uca_contact_form → formulario estático de la maqueta (sin envío).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_contact_block_card' ) ) {
	/**
	 * Normaliza una tarjeta: rellena con los ajustes globales y construye el enlace.
	 *
	 * @return array{value:string,sub:string,href:string}
	 */
	function mwm_uca_contact_block_card( array $card ): array {
		$type  = (string) ( $card['type'] ?? 'custom' );
		$value = trim( (string) ( $card['value'] ?? '' ) );
		$sub   = trim( (string) ( $card['sub'] ?? '' ) );
		$href  = '';

		switch ( $type ) {
			case 'address':
				if ( '' === $value ) {
					$value = (string) mwm_uca_setting( 'direccion' );
					if ( '' === $sub ) {
						$sub = (string) mwm_uca_setting( 'cp_ciudad' );
					}
				}
				break;
			case 'email':
				$value = '' === $value ? (string) mwm_uca_setting( 'email' ) : $value;
				$href  = is_email( $value ) ? 'mailto:' . antispambot( $value ) : '';
				$value = is_email( $value ) ? antispambot( $value ) : $value;
				break;
			case 'phone':
				$value = '' === $value ? (string) mwm_uca_setting( 'telefono' ) : $value;
				$tel   = preg_replace( '/[^0-9+]/', '', $value );
				$href  = $tel ? 'tel:' . $tel : '';
				break;
		}

		return array(
			'value' => $value,
			'sub'   => $sub,
			'href'  => $href,
		);
	}
}

$mwm_a       = $attributes;
$mwm_cf7 = '';
foreach ( array_unique( array_filter( array( (string) ( $mwm_a['formId'] ?? '' ), (string) get_option( 'mwm_uca_contact_form', '' ) ) ) ) as $mwm_form_id ) {
	$mwm_cf7 = mwm_uca_cf7( $mwm_form_id, 'mwm-form mwm-contact-block__form', __( 'Formulario de contacto', 'ucaemprende' ) );
	// CF7 devuelve un aviso "Contact form not found" si el ID no existe: se prueba el siguiente.
	if ( false !== strpos( $mwm_cf7, 'wpcf7-form' ) ) {
		break;
	}
	$mwm_cf7 = '';
}
$mwm_title   = (string) ( $mwm_a['formTitle'] ?? '' );
if ( $mwm_cf7 && false !== strpos( $mwm_cf7, 'mwm-form__title' ) ) {
	$mwm_title = ''; // El formulario ya trae su título.
}
$mwm_uid   = wp_unique_id( 'mwm-contact-' );
$mwm_cards = array_filter( (array) ( $mwm_a['cards'] ?? array() ), 'is_array' );
$mwm_class = 'mwm-contact-block alignfull' . ( ! empty( $mwm_a['padTop'] ) ? ' has-pad-top' : '' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_class ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<div class="mwm-contact-block__grid">
			<div class="mwm-contact-block__box">
				<?php if ( '' !== trim( $mwm_title ) ) : ?>
					<h2 class="mwm-contact-block__title"><?php echo esc_html( $mwm_title ); ?></h2>
				<?php endif; ?>

				<?php if ( $mwm_cf7 ) : ?>
					<?php echo $mwm_cf7; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php elseif ( ! mwm_uca_is_editor_preview() ) : ?>
					<?php echo mwm_uca_form_unavailable(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<form class="mwm-form mwm-contact-block__form" action="#" method="post" onsubmit="return false;">
						<div class="mwm-form__row">
							<p><label for="<?php echo esc_attr( $mwm_uid ); ?>-nombre"><?php esc_html_e( 'Nombre', 'ucaemprende' ); ?></label><span class="wpcf7-form-control-wrap"><input type="text" id="<?php echo esc_attr( $mwm_uid ); ?>-nombre" name="nombre" required placeholder="<?php esc_attr_e( 'Tu nombre', 'ucaemprende' ); ?>"></span></p>
							<p><label for="<?php echo esc_attr( $mwm_uid ); ?>-email"><?php esc_html_e( 'Email', 'ucaemprende' ); ?></label><span class="wpcf7-form-control-wrap"><input type="email" id="<?php echo esc_attr( $mwm_uid ); ?>-email" name="email" required placeholder="tu.nombre@uca.es"></span></p>
						</div>
						<p><label for="<?php echo esc_attr( $mwm_uid ); ?>-motivo"><?php esc_html_e( 'Motivo de la consulta', 'ucaemprende' ); ?></label><span class="wpcf7-form-control-wrap"><select id="<?php echo esc_attr( $mwm_uid ); ?>-motivo" name="motivo">
							<?php foreach ( array( 'Quiero una primera cita', 'Información sobre programas', 'Coworking El Olivillo', 'Convocatorias y premios', 'Prensa o colaboración', 'Otro' ) as $mwm_r ) : ?>
								<option><?php echo esc_html( $mwm_r ); ?></option>
							<?php endforeach; ?>
						</select></span></p>
						<p><label for="<?php echo esc_attr( $mwm_uid ); ?>-mensaje"><?php esc_html_e( 'Mensaje', 'ucaemprende' ); ?></label><span class="wpcf7-form-control-wrap"><textarea id="<?php echo esc_attr( $mwm_uid ); ?>-mensaje" name="mensaje" rows="5" required placeholder="<?php esc_attr_e( 'Cuéntanos en qué punto estás y cómo podemos ayudarte.', 'ucaemprende' ); ?>"></textarea></span></p>
						<p class="mwm-form__legal"><label><input type="checkbox" name="privacidad" required><span><?php
							printf(
								/* translators: %s: enlace a la política de privacidad */
								esc_html__( 'He leído la %s y acepto el tratamiento de mis datos.', 'ucaemprende' ),
								'<a href="' . esc_url( mwm_uca_page_url( 'privacidad' ) ) . '">' . esc_html__( 'política de privacidad', 'ucaemprende' ) . '</a>'
							);
							?></span></label></p>
						<p><button type="submit" class="mwm-btn mwm-btn--primary mwm-btn--lg"><span><?php esc_html_e( 'Enviar mensaje', 'ucaemprende' ); ?></span><?php echo mwm_uca_icon( 'send', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></p>
					</form>
				<?php endif; ?>
			</div>

			<?php if ( $mwm_cards ) : ?>
				<ul class="mwm-contact-block__cards">
					<?php
					foreach ( $mwm_cards as $mwm_c ) :
						$mwm_n = mwm_uca_contact_block_card( $mwm_c );
						?>
						<li class="mwm-contact-block__card">
							<span class="mwm-contact-block__icon"><?php echo mwm_uca_icon( (string) ( $mwm_c['icon'] ?? 'mapPin' ), 22, 1.75 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<div>
								<?php if ( ! empty( $mwm_c['label'] ) ) : ?>
									<p class="mwm-contact-block__label"><?php echo esc_html( $mwm_c['label'] ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== $mwm_n['value'] ) : ?>
									<p class="mwm-contact-block__value">
										<?php if ( $mwm_n['href'] ) : ?>
											<a class="mwm-contact-block__link" href="<?php echo esc_attr( $mwm_n['href'] ); ?>"><?php echo esc_html( $mwm_n['value'] ); ?></a>
										<?php else : ?>
											<?php echo esc_html( $mwm_n['value'] ); ?>
										<?php endif; ?>
									</p>
								<?php endif; ?>
								<?php if ( '' !== $mwm_n['sub'] ) : ?>
									<p class="mwm-contact-block__sub"><?php echo esc_html( $mwm_n['sub'] ); ?></p>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
