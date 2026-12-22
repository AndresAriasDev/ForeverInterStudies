<?php
/**
 * Plugin Name: IST Traspaso
 * Description: Mantiene la landing temporal y el sitio nuevo en el mismo WordPress, y pasa el contenido de un sitio a otro sin borrar nada.
 * Version: 1.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.2
 * Text Domain: ist-traspaso
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IST_TR_VERSION', '1.1.0' );
define( 'IST_TR_URL', plugin_dir_url( __FILE__ ) );

const IST_TR_TEMA = 'interstudies';

require_once __DIR__ . '/inc/convivencia.php';
require_once __DIR__ . '/inc/exportar.php';
require_once __DIR__ . '/inc/importar.php';
require_once __DIR__ . '/inc/pantalla.php';

register_activation_hook( __FILE__, 'ist_tr_activar' );
