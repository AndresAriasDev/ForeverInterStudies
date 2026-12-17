<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_colores(): array {
	return array(
		'indigo'        => array(
			'label'     => 'Azul principal',
			'default'   => '#17194F',
			'variables' => array( '--wp--preset--color--indigo', '--wp--preset--color--indigo-noche', '--wp--preset--color--gris-indigo' ),
		),
		'naranja'       => array(
			'label'     => 'Naranja (íconos y detalles)',
			'default'   => '#F28A3C',
			'variables' => array( '--wp--preset--color--naranja' ),
		),
		'ambar'         => array(
			'label'     => 'Ámbar (trazos y detalles sobre fondo oscuro)',
			'default'   => '#F3A83C',
			'variables' => array( '--wp--preset--color--ambar' ),
		),
		'naranja_texto' => array(
			'label'     => 'Naranja de textos y enlaces',
			'default'   => '#B84E17',
			'variables' => array( '--wp--preset--color--naranja-texto' ),
		),
		'arena'         => array(
			'label'     => 'Fondo suave de secciones',
			'default'   => '#F8F6F2',
			'variables' => array( '--wp--preset--color--arena' ),
		),
		'boton_inicio'  => array(
			'label'     => 'Botón principal: color inicial',
			'default'   => '#B85A0C',
			'variables' => array( '--ist-boton-inicio' ),
		),
		'boton_fin'     => array(
			'label'     => 'Botón principal: color final',
			'default'   => '#C4481E',
			'variables' => array( '--ist-boton-fin' ),
		),
	);
}

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_section(
			'ist_colores',
			array(
				'title'       => 'Colores de la marca',
				'description' => 'Cambian en todo el sitio. Para volver al color original de cada uno, usa el botón "Por defecto". Cuida que los textos se sigan leyendo bien sobre el fondo.',
				'priority'    => 25,
				'capability'  => 'manage_options',
			)
		);

		foreach ( ist_colores() as $clave => $color ) {
			$id = "ist_color_{$clave}";

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $color['default'],
					'capability'        => 'manage_options',
					'sanitize_callback' => 'sanitize_hex_color',
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$id,
					array(
						'label'   => $color['label'],
						'section' => 'ist_colores',
					)
				)
			);
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$css = '';

		foreach ( ist_colores() as $clave => $color ) {
			$valor = sanitize_hex_color( (string) get_theme_mod( "ist_color_{$clave}", $color['default'] ) );

			if ( ! $valor || 0 === strcasecmp( $valor, $color['default'] ) ) {
				continue;
			}

			foreach ( $color['variables'] as $variable ) {
				$css .= "{$variable}:{$valor};";
			}
		}

		if ( '' === $css ) {
			return;
		}

		$css .= '--wp--preset--gradient--boton:linear-gradient(135deg,var(--ist-boton-inicio) 0%,var(--ist-boton-fin) 100%);';

		wp_add_inline_style( 'ist-main', ':root:root{' . $css . '}' );
	},
	30
);
