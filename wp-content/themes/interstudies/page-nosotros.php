<?php
/**
 * Página con la dirección /nosotros/. Sus textos están en InterStudies → Página Nosotros.
 *
 * @package interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ist_nosotros_portada();
ist_nosotros_historia();
ist_nosotros_esperar();
ist_nosotros_mision();
ist_nosotros_cifras();
ist_nosotros_donde();
ist_nosotros_equipo();
ist_nosotros_testimonios();
ist_nosotros_oficina();
ist_seccion_asesoria(
	array(
		'titulo' => ist_general( 'nosotros_asesoria_titulo' ),
		'texto'  => ist_general( 'nosotros_asesoria_texto' ),
	)
);

get_footer();
