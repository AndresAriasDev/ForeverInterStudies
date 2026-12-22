<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ist_programas_portada();
ist_programas_lista( $wp_query->posts );
ist_programas_porque();
ist_seccion_acompanamos();
ist_preguntas_generales( 'programas_faq' );
ist_seccion_asesoria();

get_footer();
