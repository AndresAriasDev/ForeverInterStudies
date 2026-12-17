<?php
/**
 * Plugin Name: IST Core
 * Description: Contenido y funcionalidad de InterStudies: tipos de contenido (programas, destinos) y sus campos.
 * Version: 0.1.0
 * Requires PHP: 8.2
 * Text Domain: ist-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IST_CORE_VERSION', '0.1.0' );
define( 'IST_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once IST_CORE_PATH . 'inc/post-types.php';
require_once IST_CORE_PATH . 'inc/meta.php';

/**
 * Al activar: registra los tipos de contenido y refresca las URLs.
 */
register_activation_hook(
	__FILE__,
	static function () {
		ist_register_post_types();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
