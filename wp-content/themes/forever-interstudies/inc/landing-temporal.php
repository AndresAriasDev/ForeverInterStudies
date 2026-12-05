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
					'label'       => 'Foto de respaldo para "Nuestros programas"',
					'description' => 'Se usa en la pestaña que no tenga su propia foto más abajo.',
					'section'     => 'fis_landing_temporal',
				)
			)
		);

		$fis_programas_fotos = array(
			'work-and-travel' => 'Work and Travel',
			'pasantias'       => 'Pasantías',
			'camps'           => 'Camps',
			'australia'       => 'Australia',
			'canada'          => 'Canadá',
			'espana'          => 'España',
			'nueva-zelanda'   => 'Nueva Zelanda',
		);

		foreach ( $fis_programas_fotos as $fis_programa_id => $fis_programa_etiqueta ) {
			$wp_customize->add_setting(
				"fis_landing_programa_imagen_{$fis_programa_id}",
				array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					"fis_landing_programa_imagen_{$fis_programa_id}",
					array(
						'label'   => "Foto de portada — {$fis_programa_etiqueta}",
						'section' => 'fis_landing_temporal',
					)
				)
			);
		}

		for ( $fis_i = 1; $fis_i <= 10; $fis_i++ ) {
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
	}
);
