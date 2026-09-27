<?php
/**
 * Textos legales orientativos (LegalPages.jsx). Deben validarlos los servicios jurídicos de la UCA.
 * Devuelve [ slug => [ title, lead, content (marcado de bloques core) ] ].
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_titular   = 'Fundación Universidad de Cádiz (Cátedra de Emprendedores)';
$mwm_direccion = 'Calle del Olivillo, 2 · 11002 Cádiz';
$mwm_email     = 'emprende@uca.es';

$mwm_docs = array(
	'aviso-legal'   => array(
		'Aviso legal',
		'Condiciones generales de uso del sitio web de UCA Emprende.',
		array(
			array( '1. Titular del sitio', "En cumplimiento de la Ley 34/2002 de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de que el titular de este sitio web es $mwm_titular, con domicilio en $mwm_direccion y dirección de contacto $mwm_email." ),
			array( '2. Objeto', 'El presente aviso regula el acceso y uso del sitio web de UCA Emprende, cuya finalidad es difundir las actividades, programas y servicios de apoyo al emprendimiento de la comunidad universitaria.' ),
			array( '3. Condiciones de uso', 'La persona usuaria se compromete a hacer un uso adecuado de los contenidos y a no emplearlos para actividades ilícitas o contrarias a la buena fe. El titular podrá retirar o suspender el acceso a los contenidos que incumplan la normativa vigente.' ),
			array( '4. Propiedad intelectual e industrial', 'Los contenidos, marcas, logotipos y diseños del sitio son titularidad de la Universidad de Cádiz o de terceros que han autorizado su uso. Queda prohibida su reproducción, distribución o transformación sin autorización expresa.' ),
			array( '5. Responsabilidad', 'El titular no se responsabiliza de los daños derivados del uso del sitio ni de la indisponibilidad temporal por causas técnicas. La información publicada puede actualizarse o modificarse sin previo aviso.' ),
			array( '6. Enlaces a terceros', 'El sitio puede incluir enlaces a páginas externas. El titular no asume responsabilidad sobre los contenidos ni las políticas de privacidad de dichos sitios.' ),
			array( '7. Legislación aplicable', 'Este aviso legal se rige por la legislación española. Para la resolución de cualquier controversia, las partes se someten a los juzgados y tribunales que correspondan conforme a derecho.' ),
		),
	),
	'privacidad'    => array(
		'Política de privacidad',
		'Cómo tratamos tus datos personales cuando usas este sitio o te pones en contacto con nosotros.',
		array(
			array( '1. Responsable del tratamiento', "El responsable del tratamiento de tus datos es $mwm_titular, con domicilio en $mwm_direccion. Puedes contactar en $mwm_email para cualquier cuestión relacionada con tus datos." ),
			array( '2. Qué datos recogemos', 'Recogemos los datos que nos facilitas voluntariamente a través de los formularios (nombre, correo electrónico y el contenido de tu mensaje) y los datos técnicos de navegación estrictamente necesarios para el funcionamiento del sitio.' ),
			array( '3. Con qué finalidad', 'Utilizamos tus datos para atender tus consultas, gestionar tu participación en actividades y programas y, si lo autorizas, enviarte el boletín con convocatorias y novedades.' ),
			array( '4. Legitimación', 'La base jurídica es tu consentimiento, el interés legítimo en atender tus solicitudes y, en su caso, el cumplimiento de obligaciones legales aplicables a la Universidad de Cádiz.' ),
			array( '5. Conservación', 'Conservamos tus datos mientras exista una relación con la persona interesada y, posteriormente, durante los plazos legalmente exigibles. Cuando dejen de ser necesarios, se suprimen de forma segura.' ),
			array( '6. Tus derechos', 'Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo a la dirección de contacto. También puedes reclamar ante la Agencia Española de Protección de Datos.' ),
		),
	),
	'cookies'       => array(
		'Política de cookies',
		'Qué cookies utiliza este sitio y cómo puedes gestionarlas.',
		array(
			array( '1. Qué son las cookies', 'Una cookie es un pequeño archivo que se almacena en tu dispositivo al visitar un sitio web. Sirven para recordar tus preferencias y para obtener información estadística sobre el uso del sitio.' ),
			array(
				'2. Cookies que utilizamos',
				'Este sitio utiliza únicamente las cookies necesarias para su funcionamiento y, en su caso, cookies de medición anónima. No se utilizan cookies publicitarias ni de perfilado.',
				array(
					array( 'Cookie', 'Tipo', 'Finalidad', 'Duración' ),
					array( 'Sesión técnica', 'Necesaria', 'Funcionamiento básico del sitio', 'Sesión' ),
					array( 'Preferencias', 'Necesaria', 'Recordar ajustes de la interfaz', '1 año' ),
					array( 'Analítica anónima', 'Analítica', 'Medir el uso agregado del sitio', '2 años' ),
				),
			),
			array( '3. Cómo gestionarlas', 'Puedes permitir, bloquear o eliminar las cookies desde la configuración de tu navegador. Ten en cuenta que desactivar las cookies necesarias puede afectar al funcionamiento del sitio.' ),
			array( '4. Consentimiento', 'Al continuar navegando, y salvo para las cookies estrictamente necesarias, se solicitará tu consentimiento previo. Podrás retirarlo en cualquier momento desde esta página.' ),
		),
	),
	'accesibilidad' => array(
		'Declaración de accesibilidad',
		'Nuestro compromiso para que este sitio sea usable por el mayor número de personas.',
		array(
			array( '1. Compromiso', 'UCA Emprende y la Universidad de Cádiz se comprometen a hacer accesible su sitio web de conformidad con el Real Decreto 1112/2018 sobre accesibilidad de los sitios web y aplicaciones del sector público.' ),
			array( '2. Nivel de conformidad', 'Este sitio pretende ser conforme con el nivel AA de las Pautas de Accesibilidad para el Contenido Web (WCAG 2.1) y la norma UNE-EN 301549. El estado de conformidad se revisará periódicamente.' ),
			array( '3. Estado actual', 'El sitio se encuentra en fase de revisión de accesibilidad. Se irán corrigiendo los aspectos detectados para alcanzar la plena conformidad.' ),
			array( '4. Contacto y reclamaciones', "Si detectas barreras de accesibilidad, puedes comunicárnoslo en $mwm_email. Atenderemos tu comunicación y, si procede, aplicaremos las medidas necesarias en un plazo razonable." ),
		),
	),
);

$mwm_out = array();
foreach ( $mwm_docs as $mwm_slug => $mwm_doc ) {
	$mwm_html = '';
	foreach ( $mwm_doc[2] as $mwm_sec ) {
		$mwm_id    = sanitize_title( preg_replace( '/^\d+\.\s*/', '', $mwm_sec[0] ) );
		$mwm_html .= '<!-- wp:heading {"anchor":"' . $mwm_id . '"} -->' . "\n" . '<h2 class="wp-block-heading" id="' . $mwm_id . '">' . esc_html( $mwm_sec[0] ) . "</h2>\n<!-- /wp:heading -->\n\n";
		$mwm_html .= "<!-- wp:paragraph -->\n<p>" . esc_html( $mwm_sec[1] ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		if ( ! empty( $mwm_sec[2] ) ) {
			$mwm_rows  = $mwm_sec[2];
			$mwm_head  = array_shift( $mwm_rows );
			$mwm_table = '<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr>';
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
			$mwm_html  .= "<!-- wp:table {\"hasFixedLayout\":true} -->\n" . $mwm_table . "\n<!-- /wp:table -->\n\n";
		}
	}
	$mwm_out[ $mwm_slug ] = array(
		'title'   => $mwm_doc[0],
		'lead'    => $mwm_doc[1],
		'content' => $mwm_html,
	);
}

return $mwm_out;
