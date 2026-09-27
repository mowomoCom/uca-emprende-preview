<?php
/**
 * REST pública mwm/v1 para el explorador de actividades.
 *
 * GET /wp-json/mwm/v1/actividades?from=Y-m-d&to=Y-m-d
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rest {

	public function init(): void {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	public function routes(): void {
		register_rest_route(
			'mwm/v1',
			'/actividades',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => array( $this, 'activities' ),
				'args'                => array(
					'from' => array(
						'type'              => 'string',
						'validate_callback' => array( $this, 'is_date' ),
					),
					'to'   => array(
						'type'              => 'string',
						'validate_callback' => array( $this, 'is_date' ),
					),
				),
			)
		);
	}

	public function is_date( $value ): bool {
		return '' === $value || (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $value );
	}

	/**
	 * Devuelve las actividades del rango con los campos que pinta view.js.
	 */
	public function activities( \WP_REST_Request $request ): \WP_REST_Response {
		$args = array();
		if ( $request['from'] ) {
			$args['from'] = $request['from'];
		}
		if ( $request['to'] ) {
			$args['to'] = $request['to'];
		}
		$list = Queries::upcoming_activities( 200, $args );
		$out  = array_map( array( __CLASS__, 'public_activity' ), $list );

		return new \WP_REST_Response( $out );
	}

	/**
	 * Proyección pública de una actividad (también se usa para el JSON inicial del explorador).
	 */
	public static function public_activity( array $a ): array {
		return array(
			'id'       => $a['id'],
			'title'    => html_entity_decode( $a['title'], ENT_QUOTES, 'UTF-8' ),
			'url'      => $a['url'],
			'desc'     => wp_strip_all_tags( $a['excerpt'] ),
			'date'     => $a['date']['ymd'],
			'day'      => $a['date']['day'],
			'dow'      => $a['date']['dow'],
			'month'    => $a['date']['month'],
			'year'     => $a['date']['year'],
			'time'     => $a['time'],
			'duration' => $a['duration'],
			'location' => $a['location'],
			'category' => $a['category'],
			'icon'     => mwm_uca_activity_icon( $a['category'] ),
			'seats'    => $a['seats'],
			'featured' => $a['featured'],
			'image'    => $a['image_id'] ? (string) wp_get_attachment_image_url( $a['image_id'], 'medium' ) : '',
		);
	}
}
