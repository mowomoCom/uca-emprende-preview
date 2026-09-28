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
		add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_plugin_assets' ), 100 );
		add_action( 'admin_init', array( $this, 'remove_plugin_block' ), 100 ); // El plugin lo registra en admin_init (10).
	}

	/**
	 * El plugin registra el bloque «tnp/minimal» (API v1, aviso de deprecación en el editor). La web usa
	 * su propio bloque de boletín (mwm/newsletter-band), así que se retira del editor.
	 */
	public function remove_plugin_block(): void {
		if ( \WP_Block_Type_Registry::get_instance()->is_registered( 'tnp/minimal' ) ) {
			unregister_block_type( 'tnp/minimal' );
		}
		wp_deregister_script( 'tnp-blocks' );
	}

	/**
	 * Nuestro formulario no usa el CSS/JS del plugin: se retiran salvo en su propia página (/newsletter/),
	 * donde el plugin pinta confirmaciones, perfil y baja.
	 */
	public function dequeue_plugin_assets(): void {
		if ( is_page( 'newsletter' ) ) {
			return;
		}
		wp_dequeue_style( 'newsletter' );
		wp_dequeue_script( 'newsletter' );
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
			return array( 'exists' => '', 'pending' => '', 'confirmed' => '' );
		}
		$module = \NewsletterSubscription::instance();
		return array(
			'exists'  => self::plain( (string) $module->get_text( 'error_text' ) ),
			'pending'   => self::plain( (string) $module->get_text( 'confirmation_text' ) ),
			'confirmed' => self::plain( (string) $module->get_text( 'confirmed_text' ) ),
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
			'exists'  => __( 'Este correo ya recibe nuestras actividades. Si no te llegan, revisa la carpeta de correo no deseado o escríbenos.', 'ucaemprende' ),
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
		// Las personas con permisos de gestión (altas manuales, pruebas) no pasan por esta validación.
		if ( current_user_can( 'manage_options' ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulario público (puede estar cacheado); el plugin tampoco usa nonce.
		// Toda suscripción pública exige email válido y aceptación (ny), venga o no de nuestro formulario:
		// si no, cualquiera podría dar de alta correos de terceros llamando a ?na=ajaxsub directamente.
		$form_id  = self::req( 'nfid' );
		$is_ours  = self::FORM_ID === sanitize_key( $form_id );
		$is_ajax  = in_array( $action, array( 'sa', 'ajaxsub' ), true );
		$email    = trim( self::req( 'ne' ) );
		$accepted = '' !== self::req( 'ny' );
		$honeypot = self::req( self::HONEYPOT );
		$return   = esc_url_raw( self::req( 'mwm_nl_return' ) );
		// phpcs:enable

		$error = '';
		if ( $is_ours && '' !== $honeypot ) {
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

		if ( ! $is_ajax && $is_ours ) {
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
	 * Lee un parámetro de la petición como cadena (vacía si falta o no es escalar).
	 *
	 * @param string $key Clave.
	 */
	private static function req( string $key ): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$value = $_REQUEST[ $key ] ?? '';
		return is_scalar( $value ) ? (string) wp_unslash( $value ) : '';
	}

	/**
	 * Segunda barrera: sin aceptación no se crea la suscripción de nuestro formulario.
	 *
	 * @param \TNP_Subscription|false $subscription Suscripción en curso.
	 * @return \TNP_Subscription|false
	 */
	public function filter_subscription( $subscription ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( is_object( $subscription ) && isset( $_REQUEST['na'] ) && ! current_user_can( 'manage_options' ) && '' === self::req( 'ny' ) ) {
			return false;
		}
		return $subscription;
	}
}
