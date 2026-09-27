<?php
/**
 * Comandos WP-CLI de UCA Emprende.
 *
 * wp mwm-uca seed   → crea páginas, menús, taxonomías y contenido de ejemplo de la maqueta.
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( file_exists( __DIR__ . '/seed.php' ) ) {
	require_once __DIR__ . '/seed.php';
}
