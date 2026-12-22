<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ist_destinos_portada( $wp_query->posts );
ist_destinos_lista( $wp_query->posts );
ist_destinos_elegir();
ist_destinos_galeria( $wp_query->posts );
ist_preguntas_generales( 'destinos_faq' );
ist_seccion_asesoria(
	array(
		'titulo' => ist_general( 'destinos_asesoria_titulo' ),
		'texto'  => ist_general( 'destinos_asesoria_texto' ),
	)
);

get_footer();
