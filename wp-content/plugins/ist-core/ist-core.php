<?php
/**
 * Plugin Name: IST Core
 * Description: Contenido y funcionalidad de InterStudies: tipos de contenido (programas, destinos) y sus campos.
 * Version: 0.10.0
 * Requires PHP: 8.2
 * Text Domain: ist-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IST_CORE_VERSION', '0.10.0' );
define( 'IST_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'IST_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once IST_CORE_PATH . 'inc/post-types.php';
require_once IST_CORE_PATH . 'inc/inicio.php';
require_once IST_CORE_PATH . 'inc/meta.php';
require_once IST_CORE_PATH . 'inc/datos-generales.php';
require_once IST_CORE_PATH . 'inc/blog.php';

if ( is_admin() ) {
	require_once IST_CORE_PATH . 'inc/campos.php';
}

register_activation_hook(
	__FILE__,
	static function () {
		ist_register_post_types();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
