<?php
/**
 * Consentimiento de cookies: banner propio ligero + panel de preferencias.
 *
 * - Primera visita: banner con «Aceptar todas / Rechazar / Configurar».
 * - Panel (role="dialog", aria-modal) con categorías Necesarias (siempre activas) y Analíticas.
 * - La elección se guarda en la cookie `mwm_uca_consent` (JSON {v, analytics, ts}, 6 meses).
 * - Scripts no necesarios: se registran con el filtro `mwm_uca_consent_scripts` y se imprimen
 *   inactivos (type="text/plain" data-mwm-consent="analytics"); assets/cookies.js los activa
 *   al consentir.
 * - Reabrir el panel: window.mwmUcaCookies.open() o cualquier elemento [data-mwm-cookies-open].
 *
 * Ejemplo de registro (en el tema o un plugin):
 *
 *     add_filter( 'mwm_uca_consent_scripts', function ( $scripts ) {
 *         $scripts[] = array( 'category' => 'analytics', 'src' => 'https://www.googletagmanager.com/gtag/js?id=G-XXXX', 'attrs' => array( 'async' => true ) );
 *         $scripts[] = array( 'category' => 'analytics', 'inline' => "window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-XXXX');" );
 *         return $scripts;
 *     } );
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Cookies {

	const COOKIE   = 'mwm_uca_consent';
	const VERSION  = 1;
	const MAX_AGE  = 15552000; // 180 días (6 meses).
	const HANDLE   = 'mwm-uca-cookies';

	/** Categorías opcionales admitidas (las necesarias no se piden). */
	const CATEGORIES = array( 'analytics' );

	public function init(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'wp_head', array( $this, 'print_head_scripts' ), 99 );
		add_action( 'wp_footer', array( $this, 'render' ), 20 );
		add_action( 'wp_footer', array( $this, 'print_footer_scripts' ), 30 );
	}

	/**
	 * Solo en el front público (no admin, editor, personalizador ni embeds).
	 */
	private function is_enabled(): bool {
		if ( is_admin() || wp_doing_ajax() || is_customize_preview() || is_embed() || is_feed() ) {
			return false;
		}
		/**
		 * Permite desactivar el banner (p. ej. en una landing concreta).
		 *
		 * @param bool $enabled
		 */
		return (bool) apply_filters( 'mwm_uca_cookies_enabled', true );
	}

	/**
	 * Consentimiento guardado (null si el visitante aún no ha elegido o la versión no coincide).
	 *
	 * @return array{v:int,analytics:bool,ts:int}|null
	 */
	public static function consent(): ?array {
		if ( empty( $_COOKIE[ self::COOKIE ] ) ) {
			return null;
		}
		$data = json_decode( wp_unslash( (string) $_COOKIE[ self::COOKIE ] ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( ! is_array( $data ) || (int) ( $data['v'] ?? 0 ) !== self::VERSION ) {
			return null;
		}
		return array(
			'v'         => self::VERSION,
			'analytics' => ! empty( $data['analytics'] ),
			'ts'        => (int) ( $data['ts'] ?? 0 ),
		);
	}

	/**
	 * ¿Ha aceptado el visitante esta categoría? (Para decidir en PHP; las necesarias, siempre.)
	 */
	public static function allows( string $category ): bool {
		if ( 'necessary' === $category ) {
			return true;
		}
		$consent = self::consent();
		return $consent && ! empty( $consent[ $category ] );
	}

	public function enqueue(): void {
		if ( ! $this->is_enabled() ) {
			return;
		}
		$css = MWM_UCA_PLUGIN_DIR . 'assets/cookies.css';
		$js  = MWM_UCA_PLUGIN_DIR . 'assets/cookies.js';
		wp_enqueue_style( self::HANDLE, MWM_UCA_PLUGIN_URL . 'assets/cookies.css', array(), (string) filemtime( $css ) );
		wp_enqueue_script(
			self::HANDLE,
			MWM_UCA_PLUGIN_URL . 'assets/cookies.js',
			array(),
			(string) filemtime( $js ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	/**
	 * Scripts no necesarios registrados, normalizados.
	 *
	 * @return array<int,array{category:string,src:string,inline:string,location:string,attrs:array}>
	 */
	private function scripts(): array {
		/**
		 * Scripts que requieren consentimiento.
		 *
		 * Cada elemento: array(
		 *   'category' => 'analytics',          // obligatoria
		 *   'src'      => 'https://…',          // o 'inline'
		 *   'inline'   => 'código JS',
		 *   'location' => 'footer' | 'head',    // por defecto footer
		 *   'attrs'    => array( 'async' => true, 'id' => '…' ),
		 * )
		 *
		 * @param array $scripts
		 */
		$raw = apply_filters( 'mwm_uca_consent_scripts', array() );
		$out = array();
		foreach ( (array) $raw as $item ) {
			if ( ! is_array( $item ) || ! in_array( $item['category'] ?? '', self::CATEGORIES, true ) ) {
				continue;
			}
			$src    = isset( $item['src'] ) ? (string) $item['src'] : '';
			$inline = isset( $item['inline'] ) ? (string) $item['inline'] : '';
			if ( '' === $src && '' === $inline ) {
				continue;
			}
			$out[] = array(
				'category' => (string) $item['category'],
				'src'      => $src,
				'inline'   => $inline,
				'location' => 'head' === ( $item['location'] ?? '' ) ? 'head' : 'footer',
				'attrs'    => isset( $item['attrs'] ) && is_array( $item['attrs'] ) ? $item['attrs'] : array(),
			);
		}
		return $out;
	}

	public function print_head_scripts(): void {
		$this->print_scripts( 'head' );
	}

	public function print_footer_scripts(): void {
		$this->print_scripts( 'footer' );
	}

	/**
	 * Imprime los scripts inactivos: el navegador no ejecuta ni descarga type="text/plain".
	 */
	private function print_scripts( string $location ): void {
		if ( ! $this->is_enabled() ) {
			return;
		}
		foreach ( $this->scripts() as $script ) {
			if ( $location !== $script['location'] ) {
				continue;
			}
			$attrs = ' type="text/plain" data-mwm-consent="' . esc_attr( $script['category'] ) . '"';
			if ( '' !== $script['src'] ) {
				$attrs .= ' data-src="' . esc_url( $script['src'] ) . '"';
			}
			foreach ( $script['attrs'] as $name => $value ) {
				$name = strtolower( preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $name ) );
				if ( '' === $name || in_array( $name, array( 'type', 'src' ), true ) || str_starts_with( $name, 'on' ) || false === $value ) {
					continue;
				}
				$attrs .= true === $value ? ' ' . $name : ' ' . $name . '="' . esc_attr( (string) $value ) . '"';
			}
			// El código inline lo registra un desarrollador (confiable); solo se impide cerrar la etiqueta.
			$code = str_ireplace( '</script', '<\/script', $script['inline'] );
			echo "<script{$attrs}>{$code}</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Banner + panel de preferencias (ocultos hasta que cookies.js decide).
	 */
	public function render(): void {
		if ( ! $this->is_enabled() ) {
			return;
		}
		$policy = mwm_uca_page_url( 'politica-de-cookies' );
		$config = array(
			'cookie'  => self::COOKIE,
			'version' => self::VERSION,
			'maxAge'  => self::MAX_AGE,
		);
		?>
		<div class="mwm-cookies" data-mwm-cookies="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<section class="mwm-cookies__banner" aria-labelledby="mwm-cookies-banner-title" data-mwm-cookies-banner hidden>
				<div class="mwm-cookies__banner-text">
					<h2 class="mwm-cookies__title" id="mwm-cookies-banner-title"><?php esc_html_e( 'Tu privacidad en UCAEmprende', 'ucaemprende' ); ?></h2>
					<p class="mwm-cookies__desc">
						<?php esc_html_e( 'Usamos cookies técnicas, necesarias para que la web funcione, y solo con tu permiso cookies analíticas para saber cómo se usa y mejorarla. Puedes aceptarlas, rechazarlas o elegir, y cambiar de opinión cuando quieras desde «Personalizar cookies» en el pie de página.', 'ucaemprende' ); ?>
						<a href="<?php echo esc_url( $policy ); ?>"><?php esc_html_e( 'Política de cookies', 'ucaemprende' ); ?></a>
					</p>
				</div>
				<div class="mwm-cookies__actions">
					<button type="button" class="mwm-btn mwm-btn--outline mwm-btn--sm" data-mwm-cookies-settings><?php esc_html_e( 'Configurar', 'ucaemprende' ); ?></button>
					<button type="button" class="mwm-btn mwm-btn--secondary mwm-btn--sm" data-mwm-cookies-reject><?php esc_html_e( 'Rechazar', 'ucaemprende' ); ?></button>
					<button type="button" class="mwm-btn mwm-btn--secondary mwm-btn--sm" data-mwm-cookies-accept><?php esc_html_e( 'Aceptar todas', 'ucaemprende' ); ?></button>
				</div>
			</section>

			<div class="mwm-cookies__overlay" data-mwm-cookies-overlay hidden></div>

			<div class="mwm-cookies__dialog" role="dialog" aria-modal="true" aria-labelledby="mwm-cookies-dialog-title" aria-describedby="mwm-cookies-dialog-desc" tabindex="-1" data-mwm-cookies-dialog hidden>
				<div class="mwm-cookies__dialog-head">
					<h2 class="mwm-cookies__title" id="mwm-cookies-dialog-title"><?php esc_html_e( 'Personalizar cookies', 'ucaemprende' ); ?></h2>
					<button type="button" class="mwm-cookies__close" data-mwm-cookies-close aria-label="<?php esc_attr_e( 'Cerrar sin guardar', 'ucaemprende' ); ?>">
						<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
					</button>
				</div>
				<p class="mwm-cookies__desc" id="mwm-cookies-dialog-desc">
					<?php esc_html_e( 'Elige qué cookies permites. Las necesarias no se pueden desactivar porque sin ellas la web no funciona. Tu elección se guarda durante 6 meses.', 'ucaemprende' ); ?>
					<a href="<?php echo esc_url( $policy ); ?>"><?php esc_html_e( 'Ver la Política de cookies', 'ucaemprende' ); ?></a>
				</p>

				<ul class="mwm-cookies__cats">
					<li class="mwm-cookies__cat">
						<div class="mwm-cookies__cat-head">
							<label class="mwm-cookies__cat-label" for="mwm-cookies-necessary"><?php esc_html_e( 'Necesarias', 'ucaemprende' ); ?></label>
							<span class="mwm-cookies__always" id="mwm-cookies-necessary-state"><?php esc_html_e( 'Siempre activas', 'ucaemprende' ); ?></span>
							<input type="checkbox" role="switch" class="mwm-cookies__switch" id="mwm-cookies-necessary" checked disabled aria-describedby="mwm-cookies-necessary-state mwm-cookies-necessary-desc">
						</div>
						<p class="mwm-cookies__cat-desc" id="mwm-cookies-necessary-desc"><?php esc_html_e( 'Permiten navegar y usar funciones básicas: recordar esta elección de cookies, la sesión de quien administra la web o la suscripción al boletín. No recogen datos para analítica ni publicidad.', 'ucaemprende' ); ?></p>
					</li>
					<li class="mwm-cookies__cat">
						<div class="mwm-cookies__cat-head">
							<label class="mwm-cookies__cat-label" for="mwm-cookies-analytics"><?php esc_html_e( 'Analíticas', 'ucaemprende' ); ?></label>
							<input type="checkbox" role="switch" class="mwm-cookies__switch" id="mwm-cookies-analytics" name="analytics" data-mwm-cookies-category="analytics" aria-describedby="mwm-cookies-analytics-desc">
						</div>
						<p class="mwm-cookies__cat-desc" id="mwm-cookies-analytics-desc"><?php esc_html_e( 'Nos ayudan a saber, de forma agregada, cuántas personas visitan la web y qué páginas usan más, para mejorarla. Solo se activan si las aceptas.', 'ucaemprende' ); ?></p>
					</li>
				</ul>

				<div class="mwm-cookies__actions">
					<button type="button" class="mwm-btn mwm-btn--outline mwm-btn--sm" data-mwm-cookies-reject><?php esc_html_e( 'Rechazar todas', 'ucaemprende' ); ?></button>
					<button type="button" class="mwm-btn mwm-btn--outline mwm-btn--sm" data-mwm-cookies-save><?php esc_html_e( 'Guardar preferencias', 'ucaemprende' ); ?></button>
					<button type="button" class="mwm-btn mwm-btn--secondary mwm-btn--sm" data-mwm-cookies-accept><?php esc_html_e( 'Aceptar todas', 'ucaemprende' ); ?></button>
				</div>
			</div>

			<p class="mwm-sr-only" role="status" aria-live="polite" data-mwm-cookies-status></p>
		</div>
		<?php
	}
}
