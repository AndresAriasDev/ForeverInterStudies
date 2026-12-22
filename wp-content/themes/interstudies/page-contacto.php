<?php
/**
 * Página con la dirección /contacto/. Sus textos están en InterStudies → Página Contacto.
 *
 * @package interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ist_contacto_portada();
ist_contacto_vias();
ist_preguntas_generales( 'contacto_faq', ist_general( 'contacto_faq_titulo' ) );
ist_seccion_asesoria( array( 'titulo' => ist_general( 'contacto_asesoria_titulo' ) ) );

get_footer();
