<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_menu_hijos( string $tipo ): array {
	$posts = get_posts(
		array(
			'post_type'   => $tipo,
			'post_parent' => 0,
			'numberposts' => -1,
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);

	return wp_list_pluck( $posts, 'post_title', 'post_name' );
}

function ist_menu_items(): array {
	static $items = null;
	if ( null !== $items ) {
		return $items;
	}

	$items = array(
		array(
			'id'    => 'inicio',
			'label' => 'Inicio',
			'ruta'  => '/', // Mientras la portada sea la landing, ist-traspaso la cambia por /inicio/.
		),
		array(
			'id'    => 'programas',
			'label' => 'Programas',
			'ruta'  => '/programas/',
			'todos' => 'Ver todos los programas',
			'hijos' => ist_menu_hijos( 'programa' ),
		),
		array(
			'id'       => 'destinos',
			'label'    => 'Destinos',
			'ruta'     => '/destinos/',
			'todos'    => 'Ver todos los destinos',
			'banderas' => true,
			'hijos'    => ist_menu_hijos( 'destino' ),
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

	return $items;
}

function ist_ruta_activa( string $ruta ): bool {
	$actual = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$base   = (string) wp_parse_url( home_url( $ruta ), PHP_URL_PATH );

	// Todas las direcciones empiezan por la de Inicio: esa solo cuenta si es exacta.
	return '/' === $ruta ? trailingslashit( $actual ) === trailingslashit( $base ) : str_starts_with( trailingslashit( $actual ), $base );
}
