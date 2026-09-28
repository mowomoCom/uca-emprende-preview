<?php
/**
 * Esquema de metacampos de los CPT.
 *
 * Mismo formato que los attributes de los bloques (type/label/control/default/item),
 * así el editor pinta el panel de datos del CPT con el mismo motor de controles
 * (assets/editor.js → renderField). Cada campo se registra con register_post_meta
 * y show_in_rest para que Gutenberg lo guarde.
 *
 * Controles: text, textarea, richtext, url, number, toggle, date, select, media, list, repeater.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Meta_Schema {

	/** Tonos de color reutilizados por programas, convocatorias y startups. */
	const TONES = array(
		array( 'value' => 'primary', 'label' => 'Azul' ),
		array( 'value' => 'accent', 'label' => 'Naranja' ),
		array( 'value' => 'muted', 'label' => 'Neutro' ),
	);

	/**
	 * Devuelve el esquema completo, agrupado por post type.
	 * Cada grupo: [ 'panel' => título del panel, 'fields' => [ key => def ] ].
	 */
	public static function all(): array {
		$icons = mwm_uca_icon_options();

		return array(
			'actividad'    => array(
				'panel'  => __( 'Datos de la actividad', 'ucaemprende' ),
				'fields' => array(
					'lead'             => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Entradilla (lead)', 'ucaemprende' ) ),
					'fecha'            => array( 'type' => 'string', 'control' => 'date', 'label' => __( 'Fecha', 'ucaemprende' ) ),
					'hora'             => array( 'type' => 'string', 'control' => 'time', 'label' => __( 'Hora de inicio', 'ucaemprende' ) ),
					'hora_fin'         => array( 'type' => 'string', 'control' => 'time', 'label' => __( 'Hora de fin', 'ucaemprende' ) ),
					'duracion'         => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Duración (p. ej. 3 h)', 'ucaemprende' ) ),
					'lugar'            => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Lugar', 'ucaemprende' ), 'default' => 'El Olivillo' ),
					'modalidad'        => array(
						'type'    => 'string',
						'control' => 'select',
						'label'   => __( 'Modalidad', 'ucaemprende' ),
						'default' => 'Presencial',
						'options' => array(
							array( 'value' => 'Presencial', 'label' => 'Presencial' ),
							array( 'value' => 'Online', 'label' => 'Online' ),
							array( 'value' => 'Híbrido', 'label' => 'Híbrido' ),
						),
					),
					'precio'           => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Precio', 'ucaemprende' ), 'default' => 'Gratuita' ),
					'plazas_total'     => array( 'type' => 'integer', 'control' => 'number', 'label' => __( 'Plazas totales (0 = sin límite)', 'ucaemprende' ) ),
					'plazas_ocupadas'  => array( 'type' => 'integer', 'control' => 'number', 'label' => __( 'Plazas ocupadas', 'ucaemprende' ) ),
					'plazas_texto'     => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Texto de plazas si no hay cupo (p. ej. Entrada libre)', 'ucaemprende' ) ),
					'inscripcion_estado' => array(
						'type'    => 'string',
						'control' => 'select',
						'label'   => __( 'Estado de inscripción', 'ucaemprende' ),
						'help'    => __( 'Cerrada o completa: la actividad no aparece en la home. Con plazas totales y todas ocupadas se considera completa automáticamente.', 'ucaemprende' ),
						'default' => 'abierta',
						'options' => array(
							array( 'value' => 'abierta', 'label' => 'Inscripción abierta' ),
							array( 'value' => 'sin-inscripcion', 'label' => 'Entrada libre (sin inscripción)' ),
							array( 'value' => 'completa', 'label' => 'Plazas completas' ),
							array( 'value' => 'cerrada', 'label' => 'Inscripción cerrada' ),
						),
					),
					'destacar_home'    => array( 'type' => 'boolean', 'control' => 'toggle', 'label' => __( 'Fijar en la home (aparece siempre entre las próximas)', 'ucaemprende' ) ),
					'destacada'        => array( 'type' => 'boolean', 'control' => 'toggle', 'label' => __( 'Actividad destacada', 'ucaemprende' ) ),
					'inscripcion_url'  => array( 'type' => 'string', 'control' => 'url', 'label' => __( 'URL de inscripción', 'ucaemprende' ) ),
					'inscripcion_nota' => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Nota bajo el botón', 'ucaemprende' ), 'default' => 'Recibirás la confirmación y el acceso por correo electrónico.' ),
					'aprendizajes'     => array( 'type' => 'array', 'control' => 'list', 'label' => __( 'Qué te llevas', 'ucaemprende' ) ),
					'agenda'           => array(
						'type'    => 'array',
						'control' => 'repeater',
						'label'   => __( 'Programa (agenda)', 'ucaemprende' ),
						'item'    => array(
							'etiqueta' => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Hora', 'ucaemprende' ) ),
							'titulo'   => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Título', 'ucaemprende' ) ),
							'desc'     => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Descripción', 'ucaemprende' ) ),
						),
					),
					'ponente_nombre'   => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Ponente · nombre', 'ucaemprende' ) ),
					'ponente_cargo'    => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Ponente · cargo', 'ucaemprende' ) ),
					'ponente_bio'      => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Ponente · bio', 'ucaemprende' ) ),
					'ponente_foto'     => array( 'type' => 'object', 'control' => 'media', 'label' => __( 'Ponente · foto', 'ucaemprende' ) ),
				),
			),
			'programa'     => array(
				'panel'  => __( 'Datos del programa', 'ucaemprende' ),
				'fields' => array(
					'tag'           => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Etiqueta (p. ej. Programa intensivo)', 'ucaemprende' ) ),
					'icono'         => array( 'type' => 'string', 'control' => 'select', 'label' => __( 'Icono', 'ucaemprende' ), 'default' => 'graduationCap', 'options' => $icons ),
					'tono'          => array( 'type' => 'string', 'control' => 'select', 'label' => __( 'Tono', 'ucaemprende' ), 'default' => 'primary', 'options' => self::TONES ),
					'destacado'     => array( 'type' => 'boolean', 'control' => 'toggle', 'label' => __( 'Destacado (★ Más popular)', 'ucaemprende' ) ),
					'lead'          => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Entradilla (lead)', 'ucaemprende' ) ),
					'datos'         => array(
						'type'    => 'array',
						'control' => 'repeater',
						'label'   => __( 'Datos del listado (3 pares clave/valor)', 'ucaemprende' ),
						'item'    => array(
							'clave' => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Clave', 'ucaemprende' ) ),
							'valor' => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Valor', 'ucaemprende' ) ),
						),
					),
					'duracion'      => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Duración', 'ucaemprende' ) ),
					'formato'       => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Formato', 'ucaemprende' ) ),
					'dedicacion'    => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Dedicación', 'ucaemprende' ) ),
					'plazas'        => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Plazas', 'ucaemprende' ) ),
					'estado'        => array(
						'type'    => 'string',
						'control' => 'select',
						'label'   => __( 'Estado de la convocatoria', 'ucaemprende' ),
						'default' => 'abierta',
						'options' => array(
							array( 'value' => 'abierta', 'label' => 'Abierta' ),
							array( 'value' => 'proximamente', 'label' => 'Próximamente' ),
							array( 'value' => 'cerrada', 'label' => 'Cerrada' ),
						),
					),
					'inicio'        => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Inicio (p. ej. Septiembre 2026)', 'ucaemprende' ) ),
					'cierre'        => array( 'type' => 'string', 'control' => 'date', 'label' => __( 'Cierre de inscripción', 'ucaemprende' ) ),
					'solicitud_url' => array( 'type' => 'string', 'control' => 'url', 'label' => __( 'URL de solicitud', 'ucaemprende' ) ),
					'bases_pdf'     => array( 'type' => 'object', 'control' => 'media', 'label' => __( 'Bases (PDF)', 'ucaemprende' ), 'allowedTypes' => array( 'application/pdf' ) ),
					'nota'          => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Nota bajo los botones', 'ucaemprende' ), 'default' => 'Resolvemos las dudas sobre la convocatoria en una primera cita sin compromiso.' ),
					'dirigido'      => array( 'type' => 'array', 'control' => 'list', 'label' => __( 'A quién va dirigido', 'ucaemprende' ) ),
					'incluye'       => array(
						'type'    => 'array',
						'control' => 'repeater',
						'label'   => __( 'Qué incluye', 'ucaemprende' ),
						'item'    => array(
							'icono' => array( 'type' => 'string', 'control' => 'select', 'label' => __( 'Icono', 'ucaemprende' ), 'options' => $icons ),
							'titulo' => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Título', 'ucaemprende' ) ),
							'desc'  => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Descripción', 'ucaemprende' ) ),
						),
					),
					'fases'         => array(
						'type'    => 'array',
						'control' => 'repeater',
						'label'   => __( 'Itinerario (fases)', 'ucaemprende' ),
						'item'    => array(
							'etiqueta' => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Rango (p. ej. Semanas 1-3)', 'ucaemprende' ) ),
							'titulo'   => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Título', 'ucaemprende' ) ),
							'desc'     => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Descripción', 'ucaemprende' ) ),
						),
					),
					'mentores'      => array( 'type' => 'array', 'control' => 'list', 'label' => __( 'Mentores (Nombre · Área)', 'ucaemprende' ) ),
				),
			),
			'convocatoria' => array(
				'panel'  => __( 'Datos de la convocatoria', 'ucaemprende' ),
				'fields' => array(
					'tag'          => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Etiqueta', 'ucaemprende' ), 'default' => 'Convocatoria abierta' ),
					'desc'         => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Descripción corta', 'ucaemprende' ) ),
					'cierre'       => array( 'type' => 'string', 'control' => 'date', 'label' => __( 'Fecha de cierre', 'ucaemprende' ) ),
					'tono'         => array( 'type' => 'string', 'control' => 'select', 'label' => __( 'Tono', 'ucaemprende' ), 'default' => 'primary', 'options' => self::TONES ),
					'cta_texto'    => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Texto del botón', 'ucaemprende' ), 'help' => __( 'Vacío = el texto del bloque (Presentar proyecto).', 'ucaemprende' ) ),
					'cta_url'      => array( 'type' => 'string', 'control' => 'url', 'label' => __( 'URL del botón', 'ucaemprende' ) ),
					'bases_url'    => array( 'type' => 'string', 'control' => 'url', 'label' => __( 'URL de las bases', 'ucaemprende' ) ),
				),
			),
			'startup'      => array(
				'panel'  => __( 'Datos del proyecto', 'ucaemprende' ),
				'fields' => array(
					'subtitulo'      => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Título de apoyo (p. ej. Ingeniería y fabricación digital)', 'ucaemprende' ) ),
					'descripcion'    => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Descripción', 'ucaemprende' ) ),
					'destacado_home' => array( 'type' => 'boolean', 'control' => 'toggle', 'label' => __( 'Mostrar en la home (bloque Impacto)', 'ucaemprende' ), 'help' => __( 'Se muestran 3, por el campo «Orden» (Atributos) y después por fecha, del más reciente al más antiguo.', 'ucaemprende' ) ),
					'subsector'      => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Subsector (se muestra tras el sector: «HealthTech · Rendimiento»)', 'ucaemprende' ) ),
					'fundadores'     => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Fundadores', 'ucaemprende' ) ),
					'generacion'     => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Generación (p. ej. Generación 2023)', 'ucaemprende' ) ),
					'cita'           => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Cita', 'ucaemprende' ) ),
					'metrica'        => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Métrica destacada (p. ej. 1,2 M€)', 'ucaemprende' ) ),
					'metrica_label'  => array( 'type' => 'string', 'control' => 'text', 'label' => __( 'Etiqueta de la métrica', 'ucaemprende' ) ),
					'tono'           => array( 'type' => 'string', 'control' => 'select', 'label' => __( 'Tono', 'ucaemprende' ), 'default' => 'primary', 'options' => self::TONES ),
					'web'            => array( 'type' => 'string', 'control' => 'url', 'label' => __( 'Web', 'ucaemprende' ) ),
				),
			),
			'post'         => array(
				'panel'  => __( 'Opciones del artículo', 'ucaemprende' ),
				'fields' => array(
					'destacado' => array( 'type' => 'boolean', 'control' => 'toggle', 'label' => __( 'Artículo destacado en el blog', 'ucaemprende' ) ),
					'lead'      => array( 'type' => 'string', 'control' => 'textarea', 'label' => __( 'Entradilla (si vacía se usa el extracto)', 'ucaemprende' ) ),
				),
			),
		);
	}

	/**
	 * Esquema JSON para show_in_rest a partir de una definición de campo.
	 */
	public static function rest_schema( array $def ): array {
		$type = $def['type'] ?? 'string';

		if ( 'media' === ( $def['control'] ?? '' ) ) {
			return array(
				'type'                 => 'object', // REST solo expone metacampos con tipo escalar declarado (no admite array de tipos).
				'properties'           => array(
					'id'  => array( 'type' => 'integer' ),
					'url' => array( 'type' => 'string' ),
					'alt' => array( 'type' => 'string' ),
				),
				'additionalProperties' => true,
			);
		}

		if ( 'array' === $type ) {
			if ( 'repeater' === ( $def['control'] ?? '' ) ) {
				$props = array();
				foreach ( (array) ( $def['item'] ?? array() ) as $key => $sub ) {
					$props[ $key ] = self::rest_schema( $sub );
					// Los sub-campos nuevos llegan como null desde el editor.
					if ( ! is_array( $props[ $key ]['type'] ) ) {
						$props[ $key ]['type'] = array( $props[ $key ]['type'], 'null' );
					}
				}
				return array(
					'type'  => 'array',
					'items' => array(
						'type'                 => 'object',
						'properties'           => $props,
						'additionalProperties' => true,
					),
				);
			}
			return array(
				'type'  => 'array',
				'items' => array( 'type' => 'string' ),
			);
		}

		return array( 'type' => $type );
	}

	/**
	 * Valor por defecto seguro para register_post_meta.
	 */
	public static function default_value( array $def ) {
		if ( array_key_exists( 'default', $def ) ) {
			return $def['default'];
		}
		switch ( $def['type'] ?? 'string' ) {
			case 'array':
				return array();
			case 'integer':
				return 0;
			case 'boolean':
				return false;
			case 'object':
				return array();
			default:
				return '';
		}
	}
}
