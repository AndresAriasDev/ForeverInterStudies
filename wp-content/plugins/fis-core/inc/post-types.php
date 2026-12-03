<?php
/**
 * Tipos de contenido.
 *
 * - programa: jerárquico. Padre = hub (/programas/idiomas/), hijo = país (/programas/idiomas/australia/).
 * - destino:  una página por país (/destinos/australia/).
 *
 * @package fis-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fis_register_post_types() {
	register_post_type(
		'programa',
		array(
			'labels'        => array(
				'name'               => 'Programas',
				'singular_name'      => 'Programa',
				'add_new_item'       => 'Añadir programa',
				'edit_item'          => 'Editar programa',
				'new_item'           => 'Nuevo programa',
				'view_item'          => 'Ver programa',
				'search_items'       => 'Buscar programas',
				'not_found'          => 'No hay programas',
				'parent_item_colon'  => 'Programa padre (hub):',
				'all_items'          => 'Todos los programas',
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
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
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
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'fis_register_post_types' );
