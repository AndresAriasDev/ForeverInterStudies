<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_register_post_types() {
	$supports = array( 'title', 'editor', 'page-attributes', 'revisions', 'custom-fields' );

	register_post_type(
		'programa',
		array(
			'labels'        => array(
				'name'              => 'Programas',
				'singular_name'     => 'Programa',
				'add_new_item'      => 'Añadir programa',
				'edit_item'         => 'Editar programa',
				'new_item'          => 'Nuevo programa',
				'view_item'         => 'Ver programa',
				'search_items'      => 'Buscar programas',
				'not_found'         => 'No hay programas',
				'parent_item_colon' => 'Programa padre:',
				'all_items'         => 'Todos los programas',
			),
			'public'        => true,
			'hierarchical'  => true,
			'has_archive'   => 'programas',
			'rewrite'       => array(
				'slug'       => 'programas',
				'with_front' => false,
			),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-airplane',
			'menu_position' => 20,
			'supports'      => $supports,
		)
	);

	register_post_type(
		'destino',
		array(
			'labels'        => array(
				'name'          => 'Destinos',
				'singular_name' => 'Destino',
				'add_new_item'  => 'Añadir destino',
				'edit_item'     => 'Editar destino',
				'all_items'     => 'Todos los destinos',
			),
			'public'        => true,
			'hierarchical'  => false,
			'has_archive'   => 'destinos',
			'rewrite'       => array(
				'slug'       => 'destinos',
				'with_front' => false,
			),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-location-alt',
			'menu_position' => 21,
			'supports'      => $supports,
		)
	);
}
add_action( 'init', 'ist_register_post_types' );
