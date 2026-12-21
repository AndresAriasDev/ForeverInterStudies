<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ist_programas_portada();
ist_programas_etapas( $wp_query->posts );
ist_programas_grupos( $wp_query->posts );
ist_programas_porque();
ist_seccion_acompanamos();
ist_programas_preguntas();
ist_seccion_asesoria();

get_footer();
