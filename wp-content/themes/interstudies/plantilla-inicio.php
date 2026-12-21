<?php
/**
 * Template Name: Inicio
 *
 * Todo sale de los campos de la propia página, así que una copia funciona por su cuenta.
 *
 * @package interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	ist_inicio_portada();
	ist_inicio_buscador();
	ist_inicio_etapas();
	ist_inicio_programas();
	ist_inicio_porque();
	ist_inicio_proceso();
	ist_inicio_destinos();
	ist_seccion_preguntas( ist_inicio_lista( 'ist_faq' ), (string) ist_meta( 'ist_faq_titulo' ), (string) ist_meta( 'ist_faq_cierre' ) );
	ist_inicio_guias();
	ist_seccion_asesoria(
		array(
			'titulo' => (string) ist_meta( 'ist_asesoria_titulo' ),
			'texto'  => (string) ist_meta( 'ist_asesoria_texto' ),
			'rotulo' => (string) ist_meta( 'ist_asesoria_rotulo' ),
			'lista'  => ist_inicio_lista( 'ist_asesoria_lista' ),
		)
	);
endwhile;

get_footer();
