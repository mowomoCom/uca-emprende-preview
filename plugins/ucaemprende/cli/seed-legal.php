<?php
/**
 * Textos legales ORIENTATIVOS de emprende.uca.es. Deben validarlos los servicios jurídicos de la UCA.
 * - Aviso legal: basado en el aviso institucional de la UCA (https://www.uca.es/aviso-legal/), adaptado.
 * - Política de cookies: estructura de https://www.uca.es/cookies/ con las cookies previstas del portal
 *   (tabla provisional, pendiente del inventario final de cookies).
 * La Política de privacidad y la Declaración de accesibilidad son enlaces institucionales de uca.es.
 *
 * Devuelve [ slug => [ title, lead, content (marcado de bloques core) ] ].
 * Cada sección: [ título, párrafos (string|array; HTML sencillo), filas de tabla (opcional, 1.ª = cabecera), lista (opcional) ].
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_titular   = 'Universidad de Cádiz, a través de UCAEmprende (Servicio de Apoyo al Emprendimiento de la Universidad de Cádiz)';
$mwm_sede      = 'Centro Cultural Reina Sofía, Paseo Carlos III, n.º 9, 11003 Cádiz';
$mwm_direccion = trim( mwm_uca_setting( 'direccion' ) . ', ' . mwm_uca_setting( 'cp_ciudad' ), ', ' );
$mwm_email     = (string) mwm_uca_setting( 'email' );
$mwm_mail_link = '<a href="mailto:' . esc_attr( antispambot( $mwm_email ) ) . '">' . esc_html( antispambot( $mwm_email ) ) . '</a>';
$mwm_privacy   = '<a href="https://www.uca.es/politica-de-privacidad/">Política de privacidad de la Universidad de Cádiz</a>';
$mwm_cookies   = '<a href="' . esc_url( home_url( '/politica-de-cookies/' ) ) . '">Política de cookies</a>';
$mwm_updated   = wp_date( 'j \d\e F \d\e Y' );
$mwm_pending   = '<em>[Texto orientativo pendiente de validación por la Universidad de Cádiz.]</em>';

$mwm_docs = array(
	'aviso-legal'         => array(
		'Aviso legal',
		'Condiciones de uso del sitio web emprende.uca.es de UCAEmprende, Universidad de Cádiz.',
		array(
			array(
				'1. Titular del sitio web',
				array(
					"En cumplimiento del artículo 10 de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de que el sitio web emprende.uca.es es titularidad de la $mwm_titular.",
					"Sede institucional de la Universidad de Cádiz: $mwm_sede. Datos de contacto de UCAEmprende: $mwm_direccion · $mwm_mail_link.",
					$mwm_pending,
				),
			),
			array(
				'2. Objeto',
				'Este sitio web tiene como finalidad difundir los servicios de apoyo al emprendimiento de la Universidad de Cádiz —asesoramiento, actividades, espacios para emprender y proyectos apoyados— y facilitar la relación de estudiantes, egresados y personal de la UCA con UCAEmprende. El acceso al sitio implica la aceptación de estas condiciones de uso.',
			),
			array(
				'3. Condiciones de uso',
				array(
					'La Universidad de Cádiz se reserva el derecho a modificar, en cualquier momento y sin previo aviso, la presentación, la configuración y los contenidos de este sitio web, así como las presentes condiciones.',
					'La persona usuaria se compromete a hacer un uso adecuado de los contenidos y servicios del sitio, de conformidad con la ley, la buena fe y el orden público, y a no emplearlos para actividades ilícitas o que puedan dañar los sistemas de la Universidad o de terceros.',
				),
			),
			array(
				'4. Propiedad intelectual e industrial',
				'Los contenidos del sitio (textos, imágenes, logotipos, marcas y diseño) son titularidad de la Universidad de Cádiz o de terceros que han autorizado su uso. Se autoriza su consulta y descarga para uso personal y no comercial, siempre que se cite la fuente y se respeten los derechos de propiedad intelectual e industrial. Cualquier otro uso requiere autorización previa.',
			),
			array(
				'5. Responsabilidad',
				array(
					'La información de este sitio tiene carácter general e informativo y no es necesariamente exhaustiva ni está siempre actualizada; las convocatorias, actividades y plazos se rigen por sus bases o documentos oficiales. La Universidad de Cádiz no se responsabiliza de los daños derivados del uso de la información del sitio ni de su indisponibilidad temporal por causas técnicas.',
				),
			),
			array(
				'6. Enlaces a sitios de terceros',
				'Este sitio puede incluir enlaces a páginas externas. La Universidad de Cádiz no controla ni asume responsabilidad sobre los contenidos, servicios o políticas de privacidad de dichos sitios.',
			),
			array(
				'7. Protección de datos y cookies',
				"El tratamiento de los datos personales que se recogen a través de este sitio se rige por la $mwm_privacy. La información sobre las cookies que utiliza este sitio está disponible en la $mwm_cookies.",
			),
			array(
				'8. Legislación aplicable',
				'Estas condiciones se rigen por la legislación española. Para la resolución de cualquier controversia, las partes se someterán a los juzgados y tribunales que correspondan conforme a derecho.',
			),
		),
	),
	'politica-de-cookies' => array(
		'Política de cookies',
		'Qué cookies utiliza emprende.uca.es y cómo puedes gestionarlas.',
		array(
			array(
				'1. Qué son las cookies',
				'Una cookie es un pequeño fichero que se descarga en tu dispositivo al acceder a determinadas páginas web. Las cookies permiten, entre otras cosas, que el sitio funcione correctamente, recordar tus preferencias u obtener información estadística sobre su uso.',
			),
			array(
				'2. Tipos de cookies',
				'Según su finalidad, las cookies pueden ser:',
				array(),
				array(
					'<strong>Técnicas o necesarias:</strong> permiten la navegación y el uso de las funciones básicas del sitio, como recordar tu elección sobre las cookies o mantener la sesión de las personas registradas. No requieren consentimiento.',
					'<strong>De personalización o preferencias:</strong> recuerdan opciones de la interfaz, como el idioma o la configuración del navegador.',
					'<strong>De análisis o medición:</strong> permiten conocer, de forma agregada, cómo se usa el sitio para mejorarlo. Solo se instalan si las aceptas.',
				),
			),
			array(
				'3. Cookies que utiliza este sitio',
				array(
					'La siguiente tabla recoge las cookies previstas en emprende.uca.es. Según quién las gestiona, son cookies propias (del dominio emprende.uca.es).',
					'Inventario obtenido recorriendo el portal (visitante anónimo, suscripción al boletín, aceptación y rechazo de cookies y acceso al área de gestión). Hoy el portal no utiliza cookies analíticas ni de terceros: si se incorporan, se pedirá tu consentimiento previo y se añadirán a esta tabla.',
				),
				array(
					array( 'Cookie', 'Tipo', 'Finalidad', 'Duración' ),
					array( 'mwm_uca_consent', 'Técnica (propia)', 'Guardar tu elección sobre el uso de cookies para no volver a preguntarte', '6 meses' ),
					array( 'newsletter-*', 'Técnica (propia, plugin del boletín)', 'Reconocer a la persona suscrita para gestionar su suscripción. Solo se instala al suscribirse', '30 días' ),
					array( 'wordpress_test_cookie', 'Técnica (propia)', 'Comprobar que el navegador acepta cookies. Solo en el acceso al área de gestión', 'Sesión' ),
					array( 'wordpress_*, wordpress_sec_*, wordpress_logged_in_*', 'Técnica (propia)', 'Autenticación y sesión iniciada. Solo para el personal que gestiona el sitio', 'Sesión o 14 días («Recuérdame»)' ),
					array( 'wp-settings-*, wp-settings-time-*', 'Técnica de preferencias (propia)', 'Recordar la configuración del área de gestión. Solo para el personal que gestiona el sitio', '1 año' ),
				),
			),
			array(
				'4. Cómo gestionar las cookies',
				array(
					'Puedes aceptar, rechazar o configurar las cookies no necesarias en cualquier momento desde el panel de preferencias:',
					'<button type="button" class="mwm-btn mwm-btn--outline mwm-btn--md" data-mwm-cookies-open>Personalizar cookies</button>',
					'También puedes permitir, bloquear o eliminar las cookies instaladas en tu dispositivo desde la configuración de tu navegador. Ten en cuenta que, si bloqueas las cookies técnicas, es posible que algunas funciones del sitio no estén disponibles.',
				),
			),
			array(
				'5. Más información',
				"Para cualquier cuestión sobre esta política puedes escribir a $mwm_mail_link. El tratamiento de datos personales se rige por la $mwm_privacy.",
			),
			array(
				'6. Actualización de esta política',
				array(
					"La Universidad de Cádiz puede modificar esta política para adaptarla a cambios normativos o a las cookies que utilice el sitio en cada momento. Última actualización: $mwm_updated.",
					$mwm_pending,
				),
			),
		),
	),
);

$mwm_out  = array();
$mwm_kses = static function ( string $html ): string {
	return wp_kses(
		$html,
		array(
			'a'      => array( 'href' => true ),
			'strong' => array(),
			'em'     => array(),
			'button' => array(
				'type'                  => true,
				'class'                 => true,
				'data-mwm-cookies-open' => true,
			),
		)
	);
};

foreach ( $mwm_docs as $mwm_slug => $mwm_doc ) {
	$mwm_html = '';
	foreach ( $mwm_doc[2] as $mwm_sec ) {
		$mwm_id    = sanitize_title( preg_replace( '/^\d+\.\s*/', '', $mwm_sec[0] ) );
		$mwm_html .= '<!-- wp:heading {"anchor":"' . $mwm_id . '"} -->' . "\n" . '<h2 class="wp-block-heading" id="' . $mwm_id . '">' . esc_html( $mwm_sec[0] ) . "</h2>\n<!-- /wp:heading -->\n\n";
		foreach ( (array) $mwm_sec[1] as $mwm_par ) {
			if ( false !== strpos( $mwm_par, '<button' ) ) {
				// El botón (acción, no enlace) va en un bloque HTML para que el editor no lo altere.
				$mwm_html .= "<!-- wp:html -->\n<p>" . $mwm_kses( $mwm_par ) . "</p>\n<!-- /wp:html -->\n\n";
				continue;
			}
			$mwm_html .= "<!-- wp:paragraph -->\n<p>" . $mwm_kses( $mwm_par ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
		if ( ! empty( $mwm_sec[3] ) ) {
			$mwm_html .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
			foreach ( $mwm_sec[3] as $mwm_li ) {
				$mwm_html .= "<!-- wp:list-item -->\n<li>" . $mwm_kses( $mwm_li ) . "</li>\n<!-- /wp:list-item -->";
			}
			$mwm_html .= "</ul>\n<!-- /wp:list -->\n\n";
		}
		if ( ! empty( $mwm_sec[2] ) ) {
			$mwm_rows  = $mwm_sec[2];
			$mwm_head  = array_shift( $mwm_rows );
			// Bloque HTML: la tabla hace scroll horizontal en móvil y debe poder enfocarse con teclado (axe: scrollable-region-focusable).
			$mwm_table = '<figure class="wp-block-table" tabindex="0" role="region" aria-label="' . esc_attr( $mwm_sec[0] ) . '"><table class="has-fixed-layout"><thead><tr>';
			foreach ( $mwm_head as $mwm_cell ) {
				$mwm_table .= '<th>' . esc_html( $mwm_cell ) . '</th>';
			}
			$mwm_table .= '</tr></thead><tbody>';
			foreach ( $mwm_rows as $mwm_row ) {
				$mwm_table .= '<tr>';
				foreach ( $mwm_row as $mwm_cell ) {
					$mwm_table .= '<td>' . esc_html( $mwm_cell ) . '</td>';
				}
				$mwm_table .= '</tr>';
			}
			$mwm_table .= '</tbody></table></figure>';
			$mwm_html  .= "<!-- wp:html -->\n" . $mwm_table . "\n<!-- /wp:html -->\n\n";
		}
	}
	$mwm_out[ $mwm_slug ] = array(
		'title'   => $mwm_doc[0],
		'lead'    => $mwm_doc[1],
		'content' => $mwm_html,
	);
}

return $mwm_out;
