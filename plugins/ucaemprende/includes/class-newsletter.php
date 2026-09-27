<?php
/**
 * Formulario propio del boletín (bloque mwm/newsletter-band) conectado al plugin Newsletter
 * (thenewsletterplugin).
 *
 * El formulario envía los campos estándar del plugin (ne, ny, nr, nlang, nfid) a:
 * - /?na=s        sin JavaScript (flujo normal del plugin, con redirección).
 * - /?na=ajaxsub  con JavaScript (view.js del bloque).
 *
 * El plugin NO valida la casilla de privacidad (ny) en el servidor, así que aquí se valida
 * cuando la petición viene de nuestro formulario (nfid=mwm-uca):
 * - acción `newsletter_action` (prioridad 1, antes que el propio plugin, que usa la 10):
 *   rechaza la petición si falta ny, si el email no es válido o si se ha rellenado el honeypot.
 * - filtro `newsletter_subscription` (dentro de subscribe2()): segunda barrera por si otra vía
 *   llegara a crear la suscripción con nuestro form_id sin ny.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Newsletter_Band {

	/** Identificador del formulario (campo nfid → TNP_Subscription::$form_id). */
	const FORM_ID = 'mwm-uca';

	/** Campo trampa: los humanos no lo ven ni lo rellenan. */
	const HONEYPOT = 'mwm_nl_hp';

	/** Parámetro de vuelta al bloque en el flujo sin JavaScript. */
	const QUERY_VAR = 'mwm_nl';

	public function init(): void {
		add_action( 'newsletter_action', array( $this, 'guard' ), 1, 1 );
		add_filter( 'newsletter_subscription', array( $this, 'filter_subscription' ), 1, 1 );
	}

	/**
	 * ¿Está activo el plugin Newsletter?
	 */
	public static function is_available(): bool {
		return class_exists( '\NewsletterSubscription' );
	}

	/**
	 * Idioma que espera el plugin (vacío si el sitio no es multilingüe).
	 */
	public static function language(): string {
		if ( ! self::is_available() ) {
			return '';
		}
		return (string) \NewsletterSubscription::instance()->language();
	}

	/**
	 * Textos del plugin (en texto plano) que el JS usa para distinguir las respuestas de ajaxsub:
	 * «ya suscrito» (error_text) y «revisa tu correo» (confirmation_text, doble opt-in).
	 *
	 * @return array{exists:string,pending:string}
	 */
	public static function plugin_texts(): array {
		if ( ! self::is_available() ) {
			return array( 'exists' => '', 'pending' => '' );
		}
		$module = \NewsletterSubscription::instance();
		return array(
			'exists'  => self::plain( (string) $module->get_text( 'error_text' ) ),
			'pending' => self::plain( (string) $module->get_text( 'confirmation_text' ) ),
		);
	}

	/**
	 * HTML → texto plano de una línea.
	 */
	public static function plain( string $html ): string {
		return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) ) );
	}

	/**
	 * Mensajes de error (también los usa el render del bloque en el flujo sin JavaScript).
	 */
	public static function messages(): array {
		return array(
			'email'   => __( 'Escribe un correo electrónico válido, por ejemplo nombre@correo.es.', 'ucaemprende' ),
			'privacy' => __( 'Para suscribirte tienes que aceptar la información sobre protección de datos del boletín.', 'ucaemprende' ),
			'spam'    => __( 'No hemos podido procesar la suscripción. Recarga la página e inténtalo de nuevo.', 'ucaemprende' ),
			'failed'  => __( 'No hemos podido completar la suscripción. Si acabas de intentarlo, espera un minuto y vuelve a probar.', 'ucaemprende' ),
			'network' => __( 'No hemos podido conectar con el servidor. Comprueba tu conexión e inténtalo de nuevo.', 'ucaemprende' ),
			'sending' => __( 'Enviando tu suscripción…', 'ucaemprende' ),
		);
	}

	/**
	 * Valida las peticiones de suscripción de nuestro formulario antes de que las procese el plugin.
	 *
	 * @param string $action Acción del plugin (parámetro na).
	 */
	public function guard( $action ): void {
		if ( ! in_array( $action, array( 's', 'subscribe', 'sa', 'ajaxsub' ), true ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulario público (puede estar cacheado); el plugin tampoco usa nonce.
		$form_id = isset( $_REQUEST['nfid'] ) ? sanitize_key( wp_unslash( $_REQUEST['nfid'] ) ) : '';
		if ( self::FORM_ID !== $form_id ) {
			return;
		}

		$is_ajax  = in_array( $action, array( 'sa', 'ajaxsub' ), true );
		$email    = isset( $_REQUEST['ne'] ) ? trim( (string) wp_unslash( $_REQUEST['ne'] ) ) : '';
		$accepted = ! empty( $_REQUEST['ny'] );
		$honeypot = isset( $_REQUEST[ self::HONEYPOT ] ) ? (string) wp_unslash( $_REQUEST[ self::HONEYPOT ] ) : '';
		$return   = isset( $_REQUEST['mwm_nl_return'] ) ? esc_url_raw( wp_unslash( $_REQUEST['mwm_nl_return'] ) ) : '';
		// phpcs:enable

		$error = '';
		if ( '' !== $honeypot ) {
			$error = 'spam';
		} elseif ( ! is_email( $email ) ) {
			$error = 'email';
		} elseif ( ! $accepted ) {
			$error = 'privacy';
		}

		$return = '' !== $return ? wp_validate_redirect( $return, '' ) : '';
		if ( '' === $return ) {
			$referer = (string) wp_get_referer();
			$return  = '' !== $referer ? wp_validate_redirect( $referer, '' ) : '';
		}
		$return = strtok( $return, '#' );
		if ( ! $return || false !== strpos( $return, 'na=' ) ) {
			$return = home_url( '/' );
		}
		$return = remove_query_arg( self::QUERY_VAR, $return );

		if ( '' !== $error ) {
			$messages = self::messages();
			if ( $is_ajax ) {
				nocache_headers();
				wp_send_json(
					array(
						'ok'      => false,
						'code'    => $error,
						'field'   => 'spam' === $error ? '' : $error,
						'message' => $messages[ $error ],
					),
					400
				);
			}
			wp_safe_redirect( add_query_arg( self::QUERY_VAR, $error, $return ) . '#newsletter' );
			exit;
		}

		if ( ! $is_ajax ) {
			// Sin JavaScript: al confirmarse, volver al bloque con el mensaje de éxito
			// (el plugin respeta ncu en redirect_to_confirmed()).
			// El plugin añade sus parámetros (&nm=confirmed) al final: el ancla se pone al redirigir.
			$_REQUEST['ncu'] = add_query_arg( self::QUERY_VAR, 'ok', $return );
			add_filter(
				'wp_redirect',
				static function ( $location ) {
					if ( is_string( $location ) && false !== strpos( $location, self::QUERY_VAR . '=ok' ) && false === strpos( $location, '#' ) ) {
						$location .= '#newsletter';
					}
					return $location;
				}
			);

			// La página antibot del plugin reenvía el formulario con JavaScript: sin JS se quedaría
			// en blanco. Para nuestro formulario (ya validado y con honeypot) se da por superada,
			// salvo que se active el captcha en Newsletter → Seguridad.
			$antispam = \NewsletterSubscription::instance()->get_options( 'antispam' );
			if ( empty( $antispam['captcha'] ) ) {
				$_POST['ts'] = (string) time();
			}
		}
	}

	/**
	 * Segunda barrera: sin aceptación no se crea la suscripción de nuestro formulario.
	 *
	 * @param \TNP_Subscription|false $subscription Suscripción en curso.
	 * @return \TNP_Subscription|false
	 */
	public function filter_subscription( $subscription ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( is_object( $subscription ) && self::FORM_ID === ( $subscription->form_id ?? '' ) && empty( $_REQUEST['ny'] ) ) {
			return false;
		}
		return $subscription;
	}
}
