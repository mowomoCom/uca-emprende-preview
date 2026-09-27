<?php
/**
 * Proyección pública de actividades para el JSON embebido del explorador (mwm/activities-explorer).
 *
 * No registra rutas REST: el explorador pinta en el servidor y filtra en cliente sobre
 * el JSON embebido, así no hay superficie pública adicional.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rest {

	/**
	 * Campos que necesita view.js del explorador para filtrar y pintar una actividad.
	 *
	 * @param array $a Actividad normalizada (mwm_uca_activity()).
	 */
	public static function public_activity( array $a ): array {
		return array(
			'id'           => $a['id'],
			'title'        => html_entity_decode( $a['title'], ENT_QUOTES, 'UTF-8' ),
			'url'          => $a['url'],
			'desc'         => html_entity_decode( wp_strip_all_tags( $a['excerpt'] ), ENT_QUOTES, 'UTF-8' ),
			'date'         => $a['date']['ymd'],
			'day'          => $a['date']['day'],
			'dow'          => $a['date']['dow'],
			'month'        => $a['date']['month'],
			'year'         => $a['date']['year'],
			'time'         => $a['time'],
			'duration'     => $a['duration'],
			'location'     => $a['location'],
			'category'     => html_entity_decode( $a['category'], ENT_QUOTES, 'UTF-8' ),
			'categorySlug' => $a['category_slug'],
			'icon'         => mwm_uca_activity_icon( html_entity_decode( $a['category'], ENT_QUOTES, 'UTF-8' ) ),
			'seats'        => $a['seats'],
			'featured'     => $a['featured'],
			'image'        => $a['image_id'] ? (string) wp_get_attachment_image_url( $a['image_id'], 'medium' ) : '',
		);
	}
}
