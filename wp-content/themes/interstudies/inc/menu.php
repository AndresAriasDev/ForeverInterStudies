<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_menu_items(): array {
	return array(
		array(
			'id'     => 'programas',
			'label'  => 'Programas',
			'ruta'   => '/programas/',
			'todos'  => 'Ver todos los programas',
			'hijos'  => array(
				'work-and-travel'   => 'Work and Travel',
				'pasantias-pagadas' => 'Pasantías pagadas',
				'idiomas'           => 'Idiomas',
				'diplomados'        => 'Diplomados',
				'maestrias'         => 'Maestrías',
				'au-pair'           => 'Au Pair',
				'camp-counselor'    => 'Camp Counselor',
				'pregrados'         => 'Pregrados en España',
			),
		),
		array(
			'id'       => 'destinos',
			'label'    => 'Destinos',
			'ruta'     => '/destinos/',
			'todos'    => 'Ver todos los destinos',
			'banderas' => true,
			'hijos'    => array(
				'estados-unidos'         => 'Estados Unidos',
				'canada'                 => 'Canadá',
				'australia'              => 'Australia',
				'nueva-zelanda'          => 'Nueva Zelanda',
				'malta'                  => 'Malta',
				'espana'                 => 'España',
				'alemania'               => 'Alemania',
				'holanda'                => 'Holanda',
				'emiratos-arabes-unidos' => 'Emiratos Árabes Unidos',
			),
		),
		array(
			'id'    => 'nosotros',
			'label' => 'Nosotros',
			'ruta'  => '/nosotros/',
		),
		array(
			'id'    => 'blog',
			'label' => 'Blog',
			'ruta'  => '/blog/',
		),
	);
}

function ist_ruta_activa( string $ruta ): bool {
	$actual = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$base   = (string) wp_parse_url( home_url( $ruta ), PHP_URL_PATH );

	return str_starts_with( trailingslashit( $actual ), $base );
}
