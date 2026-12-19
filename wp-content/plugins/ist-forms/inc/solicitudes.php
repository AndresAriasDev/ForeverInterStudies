<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_forms_estados(): array {
	return array(
		'nueva'      => 'Nueva',
		'contactada' => 'Contactada',
		'cerrada'    => 'Cerrada',
	);
}

function ist_forms_campos(): array {
	$etiquetas = array();
	foreach ( ist_forms_config()['campos'] as $campo ) {
		if ( ! str_starts_with( $campo['clave'], 'extra_' ) ) {
			$etiquetas[ $campo['clave'] ] = $campo['etiqueta'];
		}
	}

	return $etiquetas + array( 'pagina' => 'Página de origen' );
}

function ist_forms_extras( int $id ): array {
	return array_filter( (array) get_post_meta( $id, '_ist_extras', true ) );
}

function ist_forms_dato( int $id, string $campo ): string {
	return (string) get_post_meta( $id, '_ist_' . $campo, true );
}

function ist_forms_whatsapp_url( string $numero ): string {
	$digitos = preg_replace( '/\D/', '', $numero );
	if ( 10 === strlen( $digitos ) && str_starts_with( $digitos, '09' ) ) {
		$digitos = '593' . substr( $digitos, 1 );
	}

	return 'https://wa.me/' . preg_replace( '/^00/', '', $digitos );
}

add_action(
	'init',
	static function () {
		$permisos = array_fill_keys( array( 'edit_posts', 'edit_others_posts', 'edit_published_posts', 'edit_private_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_others_posts', 'delete_published_posts', 'delete_private_posts' ), 'ist_solicitudes' );
		register_post_type(
			'ist_solicitud',
			array(
				'labels'          => array(
					'name'               => 'Solicitudes',
					'singular_name'      => 'Solicitud',
					'menu_name'          => 'Formularios',
					'all_items'          => 'Solicitudes',
					'edit_item'          => 'Solicitud',
					'search_items'       => 'Buscar solicitudes',
					'not_found'          => 'Todavía no hay solicitudes',
					'not_found_in_trash' => 'No hay solicitudes en la papelera',
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 22,
				'supports'        => false,
				'capability_type' => array( 'ist_solicitud', 'ist_solicitudes' ),
				'map_meta_cap'    => true,
				'capabilities'    => $permisos + array( 'create_posts' => 'do_not_allow' ),
			)
		);
	}
);
