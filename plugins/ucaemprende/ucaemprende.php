<?php
/**
 * Plugin Name:       UCA Emprende — Bloques y contenidos
 * Plugin URI:        https://mowomo.com/
 * Description:       Bloques Gutenberg a medida de UCA Emprende (una sección del diseño = un bloque) y tipos de contenido: actividades, programas, convocatorias y startups.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Author:            mowomo
 * Author URI:        https://mowomo.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ucaemprende
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MWM_UCA_VERSION', '0.1.0' );
define( 'MWM_UCA_PLUGIN_FILE', __FILE__ );
define( 'MWM_UCA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MWM_UCA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MWM_UCA_BLOCKS_DIR', MWM_UCA_PLUGIN_DIR . 'blocks/' );

require_once MWM_UCA_PLUGIN_DIR . 'includes/helpers.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-meta-schema.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-post-types.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-queries.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-rest.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-settings.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-front.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-newsletter.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-cookies.php';
require_once MWM_UCA_PLUGIN_DIR . 'includes/class-plugin.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once MWM_UCA_PLUGIN_DIR . 'cli/class-cli.php';
}

/**
 * Arranca el plugin.
 */
function mwm_uca_bootstrap() {
	\MwmUcaEmprende\Plugin::instance()->init();
}
add_action( 'plugins_loaded', 'mwm_uca_bootstrap' );

register_activation_hook(
	__FILE__,
	function () {
		( new \MwmUcaEmprende\Post_Types() )->register();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
