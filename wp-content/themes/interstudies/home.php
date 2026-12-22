<?php
/**
 * Portada del blog y páginas de categoría y etiqueta. Los textos de la portada están en InterStudies → Página Blog.
 *
 * @package interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ist_blog_portada();
ist_blog_lista( $wp_query->posts );
ist_blog_asesoria();

get_footer();
