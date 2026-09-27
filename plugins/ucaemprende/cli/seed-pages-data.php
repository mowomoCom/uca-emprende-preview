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
			return array( 'icon' => $r[0], 'title' => $r[1], 'desc' => $r[2], 'number' => $r[3] ?? '' );
		},
		$rows
	);
};

return array(
	'inicio'      => array(
		'title'   => 'Inicio',
		'content' => $b( 'hero-home' ) . $b( 'activities-upcoming' ) . $b( 'promo-card' ) . $b( 'stories' ),
	),
	'sobre'       => array(
		'title'   => 'Sobre UCA Emprende',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow' => 'Quiénes somos',
				'title'   => 'Cuatro décadas poniendo el emprendimiento en el ==centro== de la UCA.',
				'lead'    => 'Somos la Cátedra de Emprendedores de la Fundación Universidad de Cádiz. Desde 1981 acompañamos a estudiantes, docentes y alumni que quieren convertir una idea en una empresa real.',
			)
		) . $b( 'text-media' ) . $b(
			'feature-grid',
			array(
				'variant'     => 'plain',
				'columns'     => 4,
				'showNumbers' => false,
				'eyebrow'     => 'Cómo trabajamos',
				'title'       => 'Cuatro principios que no negociamos.',
				'items'       => $mwm_items(
					array(
						array( 'users', 'Cercanía', 'Acompañamos de tú a tú, sin burocracia. La primera cita siempre es un café, no un formulario.' ),
						array( 'target', 'Rigor', 'Método antes que humo. Validar, medir y decidir con datos, no con corazonadas.' ),
						array( 'home', 'Comunidad', 'Nadie emprende solo. La red alumni y El Olivillo son el motor de todo lo que hacemos.' ),
						array( 'sparkles', 'Impacto', 'Proyectos que crean empleo y transforman el tejido productivo de la bahía de Cádiz.' ),
					)
				),
			)
		) . $b( 'milestones' ) . $b( 'team-grid' ) . $b(
			'cta-band',
			array(
				'variant'   => 'oscuro',
				'title'     => '¿Tienes una idea? Hablemos.',
				'text'      => 'La primera cita es gratuita y sin compromiso. Te ayudamos a decidir el siguiente paso.',
				'cta1Label' => 'Contactar',
				'cta1Url'   => '/contacto/',
				'cta2Label' => 'Ver programas',
				'cta2Url'   => '/programas/',
			)
		),
	),
	'actividades' => array(
		'title'   => 'Actividades',
		'content' => $b(
			'hero-interior',
			array(
				'variant'     => 'buscador',
				'eyebrow'     => 'Agenda UCA Emprende · curso 2026/27',
				'title'       => "Un *plan*\ncada semana.",
				'lead'        => 'Talleres, webinars, programas y convocatorias para toda la comunidad UCA. Filtra por lo que te interesa y apúntate en dos clicks — todas son <strong>gratuitas</strong>.',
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
	'coworking'   => array(
		'title'   => 'Coworking El Olivillo',
		'content' => $b( 'hero-split', array( 'breadcrumbLabel' => 'Coworking' ) ) . $b(
			'stats',
			array(
				'items' => array(
					array( 'value' => '600', 'suffix' => 'm²', 'label' => 'de espacio de trabajo' ),
					array( 'value' => '80', 'suffix' => '+', 'label' => 'emprendedores en la comunidad' ),
					array( 'value' => '2', 'suffix' => '', 'label' => 'salas de reuniones reservables' ),
					array( 'value' => '45', 'suffix' => '€', 'label' => 'cuota flexible al mes' ),
				),
			)
		) . $b( 'pricing-plans' ) . $b(
			'feature-grid',
			array(
				'variant'     => 'cards',
				'columns'     => 3,
				'showNumbers' => false,
				'background'  => 'alt',
				'eyebrow'     => 'Qué encontrarás',
				'title'       => 'Todo lo que necesitas para arrancar.',
				'items'       => $mwm_items(
					array(
						array( 'briefcase', 'Puestos fijos y flex', 'Mesas amplias con monitor opcional y sillas ergonómicas.' ),
						array( 'users', 'Dos salas de reuniones', 'Reservables desde la comunidad, con pantalla y videollamada.' ),
						array( 'lightbulb', 'Zona maker', 'Espacio de prototipado para dar forma a tus primeras ideas.' ),
						array( 'award', 'Mentoring semanal', 'Sesiones con mentores especializados por sector.' ),
						array( 'sparkles', 'Eventos y networking', 'Agenda propia de talleres, demo days y encuentros.' ),
						array( 'mapPin', 'Casco histórico', 'A dos minutos de la playa de la Caleta, en el centro de Cádiz.' ),
					)
				),
			)
		) . $b( 'gallery-grid' ) . $b(
			'cta-band',
			array(
				'variant'     => 'oscuro-imagen',
				'eyebrow'     => 'Ven a conocerlo',
				'title'       => 'Pásate por El Olivillo.',
				'text'        => 'Reserva una visita guiada y te enseñamos el espacio, las salas y cómo funciona la comunidad. Sin compromiso.',
				'rows'        => array(
					array( 'icon' => 'mapPin', 'label' => '', 'value' => 'Calle del Olivillo, 2 · 11002 Cádiz' ),
					array( 'icon' => 'clock', 'label' => '', 'value' => 'Lunes a viernes · 9:00 a 21:00' ),
					array( 'icon' => 'send', 'label' => '', 'value' => 'emprende@uca.es · 956 015 898' ),
				),
				'cta1Label'   => 'Reservar visita',
				'cta1Url'     => '/contacto/',
				'cta1Variant' => 'primary',
				'cta2Label'   => 'Ver actividades',
				'cta2Url'     => '/actividades/',
				'cta2Variant' => 'white',
			)
		),
	),
	'programas'   => array(
		'title'   => 'Programas',
		'content' => $b( 'hero-interior' ) . $b( 'feature-grid', array( 'spacing' => 'flush' ) ) . $b( 'programs-list' ) . $b( 'cta-band' ),
	),
	'blog'        => array(
		'title'   => 'Blog',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow' => 'Blog UCA Emprende',
				'title'   => 'Ideas, guías y ==aprendizajes==.',
				'lead'    => 'Todo lo que aprendemos acompañando a emprendedores, en artículos cortos y prácticos. Sin postureo.',
			)
		) . $b( 'blog-featured' ) . $b( 'blog-grid' ) . $b( 'newsletter-band' ),
	),
	'startups'    => array(
		'title'   => 'Startups',
		'content' => $b(
			'hero-interior',
			array(
				'eyebrow' => 'Casos de éxito',
				'title'   => 'Empezaron *como tú*.',
				'lead'    => 'Startups que nacieron en las aulas de la UCA, crecieron en El Olivillo y hoy compiten en su mercado. Todas siguen en la red alumni.',
			)
		) . $b( 'startups-grid', array( 'eyebrow' => '', 'title' => '', 'lead' => '' ) ) . $b(
			'cta-band',
			array(
				'variant'   => 'azul',
				'title'     => '¿Serás la próxima historia?',
				'text'      => 'Cuéntanos tu idea en una primera cita gratuita y te orientamos hacia el programa que encaja contigo.',
				'cta1Label' => 'Pedir cita',
				'cta1Url'   => '/contacto/',
				'cta2Label' => 'Ver programas',
				'cta2Url'   => '/programas/',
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
);
