<?php
/**
 * Walker del menú principal: desplegables accesibles (patrón disclosure).
 *
 * Cada ítem de primer nivel con hijos sigue siendo un enlace y lleva detrás un <button> con
 * aria-expanded/aria-controls que abre su submenú (<ul id="…">). view.js gestiona hover, foco,
 * teclado (Escape, flechas) y el acordeón del menú móvil.
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Mwm_Uca_Header_Walker' ) ) {
	class Mwm_Uca_Header_Walker extends Walker_Nav_Menu {

		/**
		 * Prefijo de los IDs de submenú (distinto para la copia de escritorio y la móvil).
		 *
		 * @var string
		 */
		private $prefix;

		/**
		 * 'desktop' (chevron) o 'mobile' (acordeón +/−).
		 *
		 * @var string
		 */
		private $mode;

		/**
		 * ID del último ítem de primer nivel con hijos (para enlazar botón y submenú).
		 *
		 * @var int
		 */
		private $parent_id = 0;

		public function __construct( string $prefix, string $mode = 'desktop' ) {
			$this->prefix = $prefix;
			$this->mode   = 'mobile' === $mode ? 'mobile' : 'desktop';
		}

		private function sub_id( int $item_id ): string {
			return $this->prefix . '-sub-' . $item_id;
		}

		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$output .= sprintf(
				'<ul class="sub-menu mwm-site-header__submenu" id="%s" data-mwm-submenu>',
				esc_attr( $this->sub_id( $this->parent_id ) )
			);
		}

		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$output .= '</ul>';
		}

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			parent::start_el( $output, $data_object, $depth, $args, $current_object_id );

			$classes = (array) ( $data_object->classes ?? array() );
			if ( 0 !== (int) $depth || ! in_array( 'menu-item-has-children', $classes, true ) ) {
				return;
			}

			$this->parent_id = (int) $data_object->ID;
			$title           = wp_strip_all_tags( (string) apply_filters( 'the_title', $data_object->title, $data_object->ID ) );

			if ( 'mobile' === $this->mode ) {
				$icon = '<svg class="mwm-site-header__sub-icon" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" focusable="false"><line x1="3" y1="9" x2="15" y2="9"/><line class="mwm-site-header__sub-icon-v" x1="9" y1="3" x2="9" y2="15"/></svg>';
			} else {
				$icon = mwm_uca_icon( 'chevronDown', 16 );
			}

			$output .= sprintf(
				'<button type="button" class="mwm-site-header__sub-toggle" aria-expanded="false" aria-controls="%1$s" data-mwm-sub-toggle><span class="mwm-sr-only">%2$s</span>%3$s</button>',
				esc_attr( $this->sub_id( $this->parent_id ) ),
				/* translators: %s: nombre de la sección del menú. */
				esc_html( sprintf( __( 'Submenú de %s', 'ucaemprende' ), $title ) ),
				$icon
			);
		}
	}
}
