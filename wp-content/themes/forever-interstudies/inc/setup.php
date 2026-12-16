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

/**
 * Versión de un asset del tema para el parámetro `?ver=`. Usa la fecha de
 * modificación del archivo: cambia solo (y siempre) cuando el archivo cambia,
 * sin depender de acordarse de subir FIS_THEME_VERSION a mano — eso es lo que
 * hacía que el sitio de pruebas siguiera sirviendo CSS/JS viejos con cada subida.
 */
function fis_asset_version( string $ruta_relativa ): string {
	$ruta_absoluta = get_theme_file_path( $ruta_relativa );
	$fecha         = file_exists( $ruta_absoluta ) ? filemtime( $ruta_absoluta ) : false;

	return $fecha ? (string) $fecha : FIS_THEME_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'fis-main',
			get_theme_file_uri( 'assets/css/main.css' ),
			array(),
			fis_asset_version( 'assets/css/main.css' )
		);

		wp_enqueue_script(
			'fis-main',
			get_theme_file_uri( 'assets/js/main.js' ),
			array(),
			fis_asset_version( 'assets/js/main.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		// Estilos "classic theme" de WordPress que este tema no necesita.
		wp_dequeue_style( 'classic-theme-styles' );

		if ( is_page( 'gracias' ) ) {
			// Reutiliza los estilos de la landing (tarjeta, pasos y footer), sin su JS.
			wp_enqueue_style(
				'fis-landing-temporal',
				get_theme_file_uri( 'assets/css/landing-temporal.css' ),
				array( 'fis-main' ),
				fis_asset_version( 'assets/css/landing-temporal.css' )
			);
			wp_enqueue_style(
				'fis-gracias',
				get_theme_file_uri( 'assets/css/gracias.css' ),
				array( 'fis-landing-temporal' ),
				fis_asset_version( 'assets/css/gracias.css' )
			);
		}

		// Landing temporal (milestone "1. Landing temporal"): se borra junto con front-page.php.
		if ( is_front_page() ) {
			wp_enqueue_style(
				'fis-landing-temporal',
				get_theme_file_uri( 'assets/css/landing-temporal.css' ),
				array( 'fis-main' ),
				fis_asset_version( 'assets/css/landing-temporal.css' )
			);

			wp_enqueue_script(
				'fis-landing-temporal',
				get_theme_file_uri( 'assets/js/landing-temporal.js' ),
				array(),
				fis_asset_version( 'assets/js/landing-temporal.js' ),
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

/* Logo claro para el footer (fondo oscuro): control adicional en Identidad del sitio. */
add_action(
	'customize_register',
	static function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_setting(
			'fis_logo_footer',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'fis_logo_footer',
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

/* Limpieza del <head>: menos peticiones y menos ruido. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );

/* La página de gracias solo tiene sentido después de enviar un formulario: fuera de buscadores. */
add_filter(
	'wp_robots',
	static function ( array $robots ): array {
		if ( is_page( 'gracias' ) ) {
			$robots['noindex'] = true;
		}
		return $robots;
	}
);
