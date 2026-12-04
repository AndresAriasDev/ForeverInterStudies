<?php
/**
 * Configuración base, estilos y limpieza del <head>.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/main.css' );

		register_nav_menus(
			array(
				'principal' => 'Menú principal',
				'footer'    => 'Menú del pie',
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'fis-main',
			get_theme_file_uri( 'assets/css/main.css' ),
			array(),
			FIS_THEME_VERSION
		);

		wp_enqueue_script(
			'fis-main',
			get_theme_file_uri( 'assets/js/main.js' ),
			array(),
			FIS_THEME_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		// Estilos "classic theme" de WordPress que este tema no necesita.
		wp_dequeue_style( 'classic-theme-styles' );

		// Landing temporal (milestone "1. Landing temporal"): se borra junto con front-page.php.
		if ( is_front_page() ) {
			wp_enqueue_style(
				'fis-landing-temporal',
				get_theme_file_uri( 'assets/css/landing-temporal.css' ),
				array( 'fis-main' ),
				FIS_THEME_VERSION
			);

			wp_enqueue_script(
				'fis-landing-temporal',
				get_theme_file_uri( 'assets/js/landing-temporal.js' ),
				array(),
				FIS_THEME_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	},
	20
);

add_action(
	'wp_head',
	static function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/rubik-variable.woff2' ) )
		);
	},
	1
);

/* Limpieza del <head>: menos peticiones y menos ruido. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
