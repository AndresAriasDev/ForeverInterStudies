<?php
/**
 * En el sitio de pruebas se sube código nuevo todo el tiempo; cualquier caché
 * (plugin, navegador o proxy de Hostinger) esconde lo recién subido. Aquí se
 * desactiva por completo, solo para ese dominio. Se borra cuando el sitio pase
 * a producción.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'send_headers',
	static function () {
		$fis_host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';

		if ( ! str_ends_with( $fis_host, 'hostingersite.com' ) ) {
			return;
		}

		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}

		nocache_headers();
	}
);
