<?php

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
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 60,
				'width'       => 240,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		register_nav_menus(
			array(
				'principal' => 'Menú principal',
				'footer'    => 'Menú del pie',
			)
		);
	}
);

function ist_asset_version( string $ruta_relativa ): string {
	$ruta_absoluta = get_theme_file_path( $ruta_relativa );
	$fecha         = file_exists( $ruta_absoluta ) ? filemtime( $ruta_absoluta ) : false;

	return $fecha ? (string) $fecha : IST_THEME_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'ist-main',
			get_theme_file_uri( 'assets/css/main.css' ),
			array(),
			ist_asset_version( 'assets/css/main.css' )
		);

		wp_enqueue_script(
			'ist-main',
			get_theme_file_uri( 'assets/js/main.js' ),
			array(),
			ist_asset_version( 'assets/js/main.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_dequeue_style( 'classic-theme-styles' );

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

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_setting(
			'ist_logo_footer',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'ist_logo_footer',
				array(
					'label'       => 'Logo claro para el footer',
					'description' => 'Versión del logo para el pie de página (fondo oscuro). Si se deja vacío, se muestra el nombre del sitio en texto.',
					'section'     => 'title_tagline',
					'priority'    => 9,
				)
			)
		);
	}
);

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );

// "auto" elige la foto por el ancho de su caja, y las recortadas con object-fit salían borrosas. Mandan los `sizes` de cada plantilla.
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
