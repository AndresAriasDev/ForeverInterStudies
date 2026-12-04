<?php
/**
 * Plugin Name: FIS Core
 * Description: Contenido y funcionalidad de InterStudies: tipos de contenido (programas, destinos) y sus campos.
 * Version: 0.1.0
 * Requires PHP: 8.2
 * Text Domain: fis-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIS_CORE_VERSION', '0.1.0' );
define( 'FIS_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once FIS_CORE_PATH . 'inc/post-types.php';
require_once FIS_CORE_PATH . 'inc/meta.php';
require_once FIS_CORE_PATH . 'inc/forms.php';

/**
 * Al activar: registra los tipos de contenido y refresca las URLs.
 */
register_activation_hook(
	__FILE__,
	static function () {
		fis_register_post_types();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
