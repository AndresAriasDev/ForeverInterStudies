<?php
/**
 * Imágenes editables de la landing temporal, vía Personalizar (sin ACF).
 * Se borra junto con front-page.php cuando llegue la home definitiva.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_section(
			'fis_landing_temporal',
			array(
				'title'       => 'Landing temporal — imágenes',
				'description' => 'Fotos de la landing temporal de la home. Esta sección desaparece cuando se reemplace por la home definitiva.',
				'priority'    => 30,
			)
		);

		$wp_customize->add_setting(
			'fis_landing_hero_imagen',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'fis_landing_hero_imagen',
				array(
					'label'   => 'Foto del hero (pase de abordar)',
					'section' => 'fis_landing_temporal',
				)
			)
		);

		$wp_customize->add_setting(
			'fis_landing_programa_imagen',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'fis_landing_programa_imagen',
				array(
					'label'       => 'Foto de ejemplo para "Nuestros programas"',
					'description' => 'Se usa en todas las pestañas mientras no haya una foto por destino.',
					'section'     => 'fis_landing_temporal',
				)
			)
		);

		for ( $fis_i = 1; $fis_i <= 7; $fis_i++ ) {
			$wp_customize->add_setting(
				"fis_landing_galeria_{$fis_i}",
				array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					"fis_landing_galeria_{$fis_i}",
					array(
						'label'   => "Foto de galería {$fis_i}",
						'section' => 'fis_landing_temporal',
					)
				)
			);
		}

		$wp_customize->add_setting(
			'fis_landing_galeria_restantes',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'fis_landing_galeria_restantes',
			array(
				'type'        => 'text',
				'label'       => 'Texto de "más fotos" en la galería',
				'description' => 'Por ejemplo "+6". Vacío = no se muestra esa casilla.',
				'section'     => 'fis_landing_temporal',
			)
		);
	}
);
