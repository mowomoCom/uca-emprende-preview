<?php
/**
 * Habilita y sanitiza la subida de SVG para los campos de icono de los
 * repetidores (bloqueada por WordPress por defecto por seguridad).
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Svg_Support {

	/** Etiquetas permitidas en un SVG sanitizado. */
	const ALLOWED_TAGS = array(
		'svg', 'g', 'path', 'circle', 'rect', 'ellipse', 'line', 'polyline',
		'polygon', 'defs', 'clippath', 'mask', 'pattern', 'symbol', 'use',
		'lineargradient', 'radialgradient', 'stop', 'title', 'desc', 'text', 'tspan',
	);

	/** Atributos permitidos en cualquier etiqueta de la lista anterior. */
	const ALLOWED_ATTRS = array(
		'id', 'class', 'style', 'viewbox', 'width', 'height', 'fill', 'fill-rule',
		'fill-opacity', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin',
		'stroke-dasharray', 'stroke-opacity', 'opacity', 'transform', 'd', 'cx', 'cy',
		'r', 'rx', 'ry', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'points', 'offset',
		'stop-color', 'stop-opacity', 'gradientunits', 'gradienttransform',
		'preserveaspectratio', 'clip-path', 'clip-rule', 'mask', 'xmlns', 'xmlns:xlink',
		'xlink:href', 'href', 'aria-hidden',
	);

	public function init(): void {
		add_filter( 'upload_mimes', array( $this, 'allow_svg_mime' ) );
		add_filter( 'wp_check_filetype_and_ext', array( $this, 'fix_svg_filetype' ), 10, 4 );
		add_filter( 'wp_handle_upload_prefilter', array( $this, 'sanitize_on_upload' ) );
	}

	/**
	 * Permite subir .svg a la biblioteca de medios, solo a usuarios que ya
	 * pueden editar temas/bloques (misma capability que el resto del plugin).
	 */
	public function allow_svg_mime( array $mimes ): array {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return $mimes;
		}
		$mimes['svg'] = 'image/svg+xml';
		return $mimes;
	}

	/**
	 * WordPress no reconoce la extensión svg como válida por sí solo aunque
	 * esté en upload_mimes; este es el fix estándar para wp_check_filetype_and_ext.
	 */
	public function fix_svg_filetype( array $data, string $file, string $filename, $mimes ): array {
		if ( ! empty( $data['ext'] ) && ! empty( $data['type'] ) ) {
			return $data;
		}

		$filetype = wp_check_filetype( $filename, $mimes );
		if ( 'svg' === $filetype['ext'] ) {
			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}

		return $data;
	}

	/**
	 * Sanitiza el contenido del archivo SVG subido antes de guardarlo.
	 */
	public function sanitize_on_upload( array $file ): array {
		if ( 'image/svg+xml' !== ( $file['type'] ?? '' ) ) {
			return $file;
		}

		$raw = file_get_contents( $file['tmp_name'] );
		if ( false === $raw ) {
			$file['error'] = __( 'No se pudo leer el archivo SVG.', 'ucaemprende' );
			return $file;
		}

		$clean = self::sanitize( $raw );
		if ( null === $clean ) {
			$file['error'] = __( 'El archivo SVG no es válido o contiene contenido no permitido.', 'ucaemprende' );
			return $file;
		}

		file_put_contents( $file['tmp_name'], $clean );
		return $file;
	}

	/**
	 * Devuelve el SVG saneado (solo etiquetas/atributos de la allowlist,
	 * sin scripts, manejadores de eventos ni referencias externas) o null si
	 * el contenido no es un SVG válido.
	 */
	public static function sanitize( string $raw ): ?string {
		$raw = trim( $raw );
		if ( '' === $raw ) {
			return null;
		}

		$doc = new \DOMDocument();
		$previous_state = libxml_use_internal_errors( true );
		$loaded = $doc->loadXML( $raw, LIBXML_NONET );
		libxml_clear_errors();
		libxml_use_internal_errors( $previous_state );

		if ( ! $loaded ) {
			return null;
		}

		foreach ( iterator_to_array( $doc->childNodes ) as $child ) {
			if ( XML_DOCUMENT_TYPE_NODE === $child->nodeType ) {
				$doc->removeChild( $child );
			}
		}

		$svg = $doc->getElementsByTagName( 'svg' )->item( 0 );
		if ( ! $svg instanceof \DOMElement ) {
			return null;
		}

		self::clean_attributes( $svg );
		self::clean_children( $svg );

		return $doc->saveXML( $svg );
	}

	/**
	 * Elimina hijos con etiquetas no permitidas (script, foreignObject,
	 * iframe, image, animate…), comentarios e instrucciones de procesamiento,
	 * y sanea los atributos de los que sí se conservan.
	 */
	private static function clean_children( \DOMElement $node ): void {
		foreach ( iterator_to_array( $node->childNodes ) as $child ) {
			if ( XML_COMMENT_NODE === $child->nodeType || XML_PI_NODE === $child->nodeType ) {
				$node->removeChild( $child );
				continue;
			}

			if ( XML_ELEMENT_NODE !== $child->nodeType ) {
				continue;
			}

			if ( ! in_array( strtolower( $child->nodeName ), self::ALLOWED_TAGS, true ) ) {
				$node->removeChild( $child );
				continue;
			}

			self::clean_attributes( $child );
			self::clean_children( $child );
		}
	}

	private static function clean_attributes( \DOMElement $el ): void {
		foreach ( iterator_to_array( $el->attributes ) as $attr ) {
			$name  = strtolower( $attr->name );
			$value = trim( $attr->value );

			if ( ! in_array( $name, self::ALLOWED_ATTRS, true ) ) {
				$el->removeAttribute( $attr->name );
				continue;
			}

			if ( in_array( $name, array( 'href', 'xlink:href' ), true ) && ( '' === $value || '#' !== $value[0] ) ) {
				$el->removeAttribute( $attr->name );
				continue;
			}

			if ( 'style' === $name && false !== stripos( $value, 'expression' ) ) {
				$el->removeAttribute( $attr->name );
			}
		}
	}
}
