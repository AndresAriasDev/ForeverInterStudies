<?php
/**
 * Una entrada del blog.
 *
 * @package interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();
	ist_blog_articulo( get_the_ID() );
	ist_blog_relacionadas( get_the_ID() );
	ist_blog_asesoria();
}

get_footer();
