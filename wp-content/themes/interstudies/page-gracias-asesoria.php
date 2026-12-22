<?php
/**
 * Página con la dirección /gracias-asesoria/: a donde vuelve la persona después de enviar el formulario.
 * Sus textos están en InterStudies → Página Gracias. /gracias/ es de la landing y no se toca.
 *
 * @package interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ist_gracias_confirmacion();
ist_gracias_blog();

get_footer();
