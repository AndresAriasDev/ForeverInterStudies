<?php
/**
 * Plugin Name: IST Forms
 * Description: Formulario de asesoría de InterStudies: validación, antispam, solicitudes en el admin y correo de aviso.
 * Version: 0.2.0
 * Requires PHP: 8.2
 * Text Domain: ist-forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IST_FORMS_VERSION', '0.2.0' );
define( 'IST_FORMS_PATH', plugin_dir_path( __FILE__ ) );
define( 'IST_FORMS_URL', plugin_dir_url( __FILE__ ) );

require_once IST_FORMS_PATH . 'inc/ajustes.php';
require_once IST_FORMS_PATH . 'inc/campos.php';
require_once IST_FORMS_PATH . 'inc/solicitudes.php';
require_once IST_FORMS_PATH . 'inc/formulario.php';
require_once IST_FORMS_PATH . 'inc/envio.php';

if ( is_admin() ) {
	require_once IST_FORMS_PATH . 'inc/admin.php';
	require_once IST_FORMS_PATH . 'inc/editor.php';
}

register_activation_hook(
	__FILE__,
	static function () {
		foreach ( array( 'administrator', 'editor' ) as $rol ) {
			get_role( $rol )?->add_cap( 'ist_solicitudes' );
		}
		add_role( 'ist_asesor', 'Asesor', array( 'read' => true, 'ist_solicitudes' => true ) );
	}
);
