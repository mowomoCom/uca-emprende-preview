<?php
/**
 * Composición de cada página con bloques mwm/* (textos de la maqueta).
 * Se incluye desde mwm_uca_seed_pages(); $b = 'mwm_uca_seed_block'.
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$b = 'mwm_uca_seed_block';

$mwm_items = static function ( array $rows ): array {
	return array_map(
		static function ( $r ) {
			$item = array( 'icon' => $r[0], 'title' => $r[1], 'desc' => $r[2], 'number' => $r[3] ?? '' );
			if ( ! empty( $r[4] ) ) {
				$item['url'] = $r[4]; // Tarjeta enlazada (feature-grid).
			}
			return $item;
		},
		$rows
	);
};

// Datos de contacto de Ajustes → UCA Emprende (para las bandas que los muestran como texto).
$mwm_contact_address = trim( mwm_uca_setting( 'direccion' ) . ' · ' . mwm_uca_setting( 'cp_ciudad' ), ' ·' );
$mwm_contact_line    = trim( mwm_uca_setting( 'email' ) . ' · ' . mwm_uca_setting( 'telefono' ), ' ·' );

return array(
	'inicio'      => array(
		'title'   => 'Inicio',
		'content' => $b( 'hero-home' ) . $b( 'activities-upcoming' ) . $b( 'newsletter-band', array( 'anchor' => 'newsletter' ) ) . $b( 'advice-band' ) . $b( 'promo-card' ) . $b( 'impact' ) . $b( 'news-latest' ),
	),
	'ucaemprende' => array(
		'title'   => 'UCAEmprende',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow' => 'Quiénes somos',
				'title'   => 'Apoyo al emprendimiento en la ==Universidad de Cádiz==.',
				'lead'    => 'UCAEmprende es el Servicio de Apoyo al Emprendimiento de la Universidad de Cádiz. Desde 2009 acompañamos a estudiantes, egresados y personal de la UCA que quieren explorar una idea, desarrollar un proyecto o poner en marcha una iniciativa emprendedora.',
				'ctaLabel'  => 'Pide cita',
				'ctaUrl'    => '/asesoramiento/#pide-cita',
				'cta2Label' => 'Qué hacemos',
				'cta2Url'   => '/apoyo/',
			)
		) . $b(
			'text-media',
			array(
				'eyebrow'   => 'Qué hacemos',
				'title'     => 'Asesoramiento, actividades y espacios para emprender.',
				'body'      => 'Ofrecemos <strong>asesoramiento personalizado</strong> para explorar una idea o dar el siguiente paso con un proyecto, un programa de <strong>actividades</strong> para aprender y conectar con otras personas emprendedoras, y <strong>espacios de trabajo</strong> en el Centro de Transferencia Empresarial El Olivillo, en Cádiz.<br><br>Nuestros servicios están dirigidos a estudiantes, egresados y personal de la Universidad de Cádiz.',
				'imageAlt'  => 'Personas trabajando en un proyecto emprendedor',
				'showStats' => false,
			)
		) . $b( 'impact', array( 'background' => 'white' ) ) . $b(
			'feature-grid',
			array(
				'variant'     => 'plain',
				'columns'     => 4,
				'showNumbers' => false,
				'background'  => 'alt',
				'eyebrow'     => 'Cómo trabajamos',
				'title'       => 'Un acompañamiento cercano y adaptado a cada proyecto.',
				'items'       => $mwm_items(
					array(
						array( 'users', 'Cercanía', 'Atención personalizada, adaptada al momento en que se encuentra cada idea o proyecto.' ),
						array( 'target', 'Método', 'Herramientas para validar ideas, ordenar prioridades y tomar decisiones con información.' ),
						array( 'home', 'Comunidad', 'Actividades y espacios para conectar con otras personas emprendedoras de la UCA.' ),
						array( 'sparkles', 'Impacto', 'Del conocimiento universitario a proyectos e iniciativas con recorrido real.' ),
					)
				),
			)
		) . $b(
			'feature-grid',
			array(
				'variant'     => 'cards',
				'columns'     => 3,
				'showNumbers' => false,
				'eyebrow'     => 'Conoce UCAEmprende',
				'title'       => 'Todo sobre el servicio.',
				'items'       => $mwm_items(
					array(
						array( 'lightbulb', 'Qué hacemos', 'Servicios de apoyo al emprendimiento de la Universidad de Cádiz.', '', '/apoyo/' ),
						array( 'users', 'Equipo', 'Las personas que forman UCAEmprende y cómo contactar con ellas.', '', '/equipo/' ),
						array( 'trendingUp', 'Proyectos apoyados', 'Iniciativas vinculadas a UCAEmprende y alojadas en El Olivillo.', '', '/alojados-uca-emprende/' ),
						array( 'book', 'Impacto y memorias', 'Memorias de actividad y datos de impacto del servicio.', '', '/memoria-actividades-ucaemprende/' ),
						array( 'globe', 'Noticias', 'Novedades, convocatorias y oportunidades para emprender.', '', '/blog/' ),
						array( 'mail', 'Contacto', 'Dónde estamos y cómo hablar con el equipo.', '', '/contacto/' ),
					)
				),
			)
		) . $b(
			'cta-band',
			array(
				'variant'   => 'oscuro',
				'title'     => '¿Tienes una idea? Hablemos.',
				'text'      => 'Pide cita con el equipo de UCAEmprende y te ayudamos a decidir el siguiente paso.',
				'cta1Label' => 'Pide cita',
				'cta1Url'   => '/asesoramiento/#pide-cita',
				'cta2Label' => 'Contacto',
				'cta2Url'   => '/contacto/',
			)
		),
	),
	'actividades' => array(
		'title'   => 'Actividades',
		'content' => $b(
			'hero-interior',
			array(
				'variant'     => 'buscador',
				'eyebrow'     => 'Actividades UCAEmprende',
				'title'       => "Un *plan*\ncada semana.",
				'lead'        => 'Consulta los próximos cursos, talleres y encuentros de UCAEmprende. Filtra por fecha o tipo de actividad y encuentra la que te ayude a aprender, conectar o avanzar con tu proyecto.',
				'suggestions' => array( 'Premio Atrévete', 'El Olivillo', 'Demo Day' ),
			)
		) . $b( 'calls-open' ) . $b( 'activities-explorer' ) . $b(
			'cta-band',
			array(
				'variant'     => 'alt',
				'eyebrow'     => '¿Echas algo en falta?',
				'title'       => 'Propón una actividad para tu facultad.',
				'text'        => '¿Eres docente, alumno o alumni con una idea de taller, mesa o evento? Cuéntanoslo — respondemos en menos de 7 días.',
				'cta1Label'   => 'Proponer actividad',
				'cta1Url'     => '/contacto/',
				'cta1Variant' => 'secondary',
				'cta2Label'   => 'Ver guía',
				'cta2Url'     => '/contacto/',
				'cta2Variant' => 'outline',
			)
		),
	),
	'olivillo'    => array(
		'title'   => 'Coworking UCA – El Olivillo',
		// Retirado por indicación del cliente: tarifas 85/45 €, «80+ emprendedores», «mentoring semanal»,
		// «Reservar visita», cifra de 600 m² (no verificada), horario y dirección antiguos.
		'content' => $b(
			'hero-split',
			array(
				'breadcrumbLabel' => 'Coworking UCA – El Olivillo',
				'eyebrow'         => 'Espacios para emprender',
				'title'           => 'Coworking UCA – ==El Olivillo==',
				'lead'            => 'Un espacio de trabajo y comunidad en el centro de Cádiz para impulsar ideas y proyectos vinculados a la Universidad de Cádiz. Dispone de puestos de trabajo de uso flexible, salas y zonas de encuentro, con el acompañamiento del equipo UCAEmprende.',
				'cta1Label'       => 'Solicitar un espacio',
				'cta1Url'         => '/solicitud-espacios/',
				'cta2Label'       => 'Pide cita',
				'cta2Url'         => '/asesoramiento/#pide-cita',
				'imageAlt'        => 'Coworking UCA – El Olivillo',
				'showStat'        => false,
				'statValue'       => '',
				'statSuffix'      => '',
				'statLabel'       => '',
			)
		) . $b(
			'pricing-plans',
			array(
				'eyebrow'       => 'Acceso',
				'title'         => 'Acceso ==sin coste==.',
				'lead'          => 'El uso del coworking tiene un coste de <strong>0 €</strong> para las ideas y proyectos vinculados a la Universidad de Cádiz. Solicita tu espacio y el equipo de UCAEmprende te informará de la disponibilidad.',
				'featuredLabel' => '',
				'plans'         => array(
					array(
						'name'     => 'Coworking UCA – El Olivillo',
						'price'    => '0 €',
						'period'   => 'de coste',
						'desc'     => 'Espacio de trabajo y comunidad en el Centro de Transferencia Empresarial El Olivillo.',
						'features' => array( '16 puestos de uso flexible', 'Salas y zonas de encuentro', 'Acompañamiento del equipo UCAEmprende' ),
						'featured' => false,
						'tone'     => 'primary',
						'ctaLabel' => 'Solicitar un espacio',
						'ctaUrl'   => '/solicitud-espacios/',
					),
				),
			)
		) . $b(
			'feature-grid',
			array(
				'variant'     => 'cards',
				'columns'     => 3,
				'showNumbers' => false,
				'background'  => 'alt',
				'eyebrow'     => 'Qué encontrarás',
				'title'       => 'Un lugar para avanzar con tu proyecto.',
				'items'       => $mwm_items(
					array(
						array( 'briefcase', 'Puestos de uso flexible', '16 puestos de trabajo para desarrollar tu idea o tu proyecto.' ),
						array( 'users', 'Salas y zonas de encuentro', 'Espacios para reunirte, trabajar en equipo y compartir con otras personas emprendedoras.' ),
						array( 'lightbulb', 'Acompañamiento UCAEmprende', 'El equipo de UCAEmprende te orienta y te acerca al asesoramiento del servicio.', '', '/asesoramiento/' ),
						array( 'calendar', 'Actividades', 'Cursos, talleres y encuentros para aprender y conectar.', '', '/actividades/' ),
						array( 'trendingUp', 'Iniciativas alojadas', 'Conoce los proyectos que trabajan hoy en El Olivillo.', '', '/alojados-uca-emprende/' ),
						array( 'mapPin', 'En el centro de Cádiz', 'Centro de Transferencia Empresarial El Olivillo · Avenida Duque de Nájera, 14.' ),
					)
				),
			)
		) . $b(
			'gallery-grid',
			array(
				'eyebrow' => 'El espacio',
				'title'   => 'Un vistazo a El Olivillo',
				'items'   => array(
					array( 'image' => null, 'alt' => 'Puestos de trabajo del coworking El Olivillo', 'span' => '4x1', 'fallback' => 'img/defaults/olivillo.jpg' ),
					array( 'image' => null, 'alt' => 'Centro de Transferencia Empresarial El Olivillo, en Cádiz', 'span' => '2x1', 'fallback' => 'img/defaults/olivillo-fachada.jpg' ),
					array( 'image' => null, 'alt' => 'Reunión de trabajo en una sala de El Olivillo', 'span' => '2x1', 'fallback' => 'img/defaults/mentores.jpg' ),
				),
			)
		) . $b(
			'cta-band',
			array(
				'variant'     => 'oscuro-imagen',
				'eyebrow'     => 'Espacios para emprender',
				'title'       => '¿Quieres trabajar en El Olivillo?',
				'text'        => 'Cuéntanos tu proyecto y solicita un puesto en el coworking. Te informaremos de la disponibilidad y de cómo funciona el espacio.',
				'rows'        => array_values(
					array_filter(
						array(
							'' !== $mwm_contact_address ? array( 'icon' => 'mapPin', 'label' => '', 'value' => $mwm_contact_address ) : null,
							'' !== $mwm_contact_line ? array( 'icon' => 'send', 'label' => '', 'value' => $mwm_contact_line ) : null,
						)
					)
				),
				'cta1Label'   => 'Solicitar un espacio',
				'cta1Url'     => '/solicitud-espacios/',
				'cta1Variant' => 'primary',
				'cta2Label'   => 'Ver otros espacios',
				'cta2Url'     => '/espacios-para-emprender/',
				'cta2Variant' => 'white',
			)
		),
	),
	'programas'   => array(
		'title'   => 'Programas',
		'content' => $b( 'hero-interior' ) . $b( 'feature-grid', array( 'spacing' => 'flush' ) ) . $b( 'programs-list' ) . $b( 'cta-band' ),
	),
	'blog'        => array(
		'title'   => 'Noticias',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow' => 'Noticias UCAEmprende',
				'title'   => 'Noticias y ==oportunidades==.',
				'lead'    => 'Conoce las últimas novedades, convocatorias, programas y oportunidades relacionadas con el emprendimiento en la Universidad de Cádiz.',
			)
		) . $b( 'blog-featured', array( 'linkLabel' => 'Leer noticia' ) ) . $b( 'blog-grid' ) . $b( 'newsletter-band' ),
	),
	'alojados-uca-emprende' => array(
		'title'   => 'Proyectos apoyados',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow' => 'Proyectos apoyados · Iniciativas alojadas',
				'title'   => 'Del conocimiento a ==soluciones reales==.',
				'lead'    => 'Conoce algunas de las iniciativas vinculadas a UCAEmprende que transforman el conocimiento, la experiencia y la tecnología en soluciones reales. Muchas de ellas trabajan hoy en el coworking UCA – El Olivillo.',
			)
		) . $b( 'startups-grid', array( 'eyebrow' => '', 'title' => '', 'lead' => '', 'allLabel' => 'Todos', 'emptyText' => 'Todavía no hay proyectos en este sector.' ) ) . $b(
			'cta-band',
			array(
				'variant'   => 'azul',
				'title'     => '¿Tienes un proyecto?',
				'text'      => 'Pide cita con el equipo de UCAEmprende o solicita un espacio en el coworking UCA – El Olivillo.',
				'cta1Label' => 'Pide cita',
				'cta1Url'   => '/asesoramiento/#pide-cita',
				'cta2Label' => 'Solicitar un espacio',
				'cta2Url'   => '/solicitud-espacios/',
			)
		),
	),
	'contacto'    => array(
		'title'   => 'Contacto',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow' => 'Hablemos',
				'title'   => 'Cuéntanos tu ==proyecto==.',
				'lead'    => 'La primera cita es gratuita y sin compromiso. Escríbenos, pásate por El Olivillo o llámanos: como te venga mejor.',
			)
		) . $b( 'contact-block' ) . $b( 'location-card' ) . $b( 'faq' ),
	),
	'asesoramiento'           => array(
		'title'   => 'Asesoramiento',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow'   => 'Asesoramiento UCAEmprende',
				'title'     => 'Te ayudamos a avanzar con tu ==proyecto==.',
				'lead'      => '¿Tienes una idea, estás desarrollando un proyecto o necesitas orientación para dar el siguiente paso? El equipo de UCAEmprende ofrece asesoramiento personalizado a estudiantes, egresados y personal de la Universidad de Cádiz.',
				'ctaLabel'  => 'Pide cita',
				'ctaUrl'    => '#pide-cita',
			)
		) . $b(
			'advice-band',
			array(
				'eyebrow'     => 'Cómo trabajamos',
				'title'       => 'Un acompañamiento personalizado, paso a paso.',
				'text'        => 'Da igual en qué punto esté tu idea: pide cita, cuéntanos tu proyecto y te orientamos sobre el siguiente paso, las actividades que te pueden ayudar y los recursos de la Universidad de Cádiz a tu alcance.',
				'buttonLabel' => '',
			)
		) . $b(
			'contact-block',
			array(
				'anchor'    => 'pide-cita',
				'formTitle' => 'Pide cita',
				'formId'    => (string) get_option( 'mwm_uca_pide_cita_form', '' ),
				'padTop'    => true,
				// Sin horarios ni plazos de respuesta hasta que el cliente los confirme.
				'cards'     => array(
					array( 'type' => 'address', 'icon' => 'mapPin', 'label' => 'Dónde estamos', 'value' => '', 'sub' => '' ),
					array( 'type' => 'email', 'icon' => 'mail', 'label' => 'Escríbenos', 'value' => '', 'sub' => '' ),
					array( 'type' => 'phone', 'icon' => 'phone', 'label' => 'Llámanos', 'value' => '', 'sub' => '' ),
				),
			)
		),
	),
	'espacios-para-emprender' => array(
		'title'   => 'Espacios para emprender',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow' => 'Espacios para emprender',
				'title'   => 'Un lugar para trabajar tu ==proyecto==.',
				'lead'    => 'Coworking, despachos de incubación y comunidad en el Centro de Transferencia Empresarial El Olivillo, en el centro de Cádiz, para ideas y proyectos vinculados a la Universidad de Cádiz.',
				'ctaLabel'  => 'Solicitar un espacio',
				'ctaUrl'    => '/solicitud-espacios/',
			)
		) . $b(
			'feature-grid',
			array(
				'variant'     => 'cards',
				'columns'     => 2,
				'showNumbers' => false,
				'spacing'     => 'flush',
				'items'       => array(
					array( 'icon' => 'users', 'title' => 'Coworking UCA — El Olivillo', 'desc' => '16 puestos de trabajo de uso flexible, salas y zonas de encuentro, con un coste de 0 €.', 'url' => '/olivillo/' ),
					array( 'icon' => 'briefcase', 'title' => 'Incubación de empresas', 'desc' => 'Despachos en el edificio El Olivillo para iniciativas empresariales vinculadas a la Universidad de Cádiz.', 'url' => '/despachos-de-incubacion-de-empresas-en-el-edificio-el-olivillo/' ),
					array( 'icon' => 'send', 'title' => 'Solicitar un espacio', 'desc' => 'Cuéntanos tu proyecto y solicita un puesto en el coworking o un despacho.', 'url' => '/solicitud-espacios/' ),
					array( 'icon' => 'lightbulb', 'title' => 'Iniciativas alojadas', 'desc' => 'Conoce los proyectos que trabajan hoy en El Olivillo.', 'url' => '/alojados-uca-emprende/' ),
				),
			)
		) . $b(
			'cta-band',
			array(
				'variant'     => 'alt',
				'eyebrow'     => 'Asesoramiento UCAEmprende',
				'title'       => '¿No sabes qué espacio encaja con tu proyecto?',
				'text'        => 'Pide cita con el equipo de UCAEmprende y te orientamos.',
				'cta1Label'   => 'Pide cita',
				'cta1Url'     => '/asesoramiento/#pide-cita',
				'cta1Variant' => 'primary',
				'cta2Label'   => 'Contacto',
				'cta2Url'     => '/contacto/',
				'cta2Variant' => 'outline',
			)
		),
	),
) + array_map(
	// Páginas que ya existen en producción: aquí solo evitan 404 en local (el seed no las toca si existen).
	static function ( $title ) use ( $b ) {
		return array(
			'title'       => $title,
			'content'     => $b( 'hero-interior', array( 'eyebrow' => 'UCAEmprende', 'title' => $title, 'lead' => 'Contenido pendiente de migrar desde la web actual de UCAEmprende.' ) ),
			'placeholder' => true, // Nunca sobrescribe una página existente (ni con --update).
		);
	},
	array(
		'apoyo'                                                          => 'Qué hacemos',
		'equipo'                                                         => 'Equipo',
		'memoria-actividades-ucaemprende'                                => 'Impacto y memorias',
		'despachos-de-incubacion-de-empresas-en-el-edificio-el-olivillo' => 'Incubación de empresas',
		'solicitud-espacios'                                             => 'Solicitar un espacio',
		'consentimiento-informado-boletin-electronico'                   => 'Información sobre protección de datos del boletín electrónico',
	)
);
