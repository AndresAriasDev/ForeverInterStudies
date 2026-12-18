<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_campos( string $tipo ): array {
	$faq = array( 'label' => 'Preguntas frecuentes', 'tipo' => 'faq' );

	if ( 'destino' === $tipo ) {
		return array(
			'ist_titulo'     => array( 'label' => 'Título grande de la página', 'tipo' => 'texto', 'ayuda' => 'Para resaltar unas palabras, ponlas entre asteriscos. Ejemplo: Estudiar y *trabajar en Australia*' ),
			'ist_para_quien' => array( 'label' => 'Para quién es', 'tipo' => 'parrafo' ),
			'ist_idioma'     => array( 'label' => 'Idioma', 'tipo' => 'texto' ),
			'ist_moneda'     => array( 'label' => 'Moneda', 'tipo' => 'texto' ),
			'ist_visa'       => array( 'label' => 'Visa', 'tipo' => 'texto' ),
			'ist_faq'        => $faq,
		);
	}

	return array(
		'ist_titulo'                 => array( 'label' => 'Título grande de la página', 'tipo' => 'texto', 'ayuda' => 'Para resaltar unas palabras, ponlas entre asteriscos. Ejemplo: Estudiar inglés y *trabajar en Australia*' ),
		'ist_subtitulo'              => array( 'label' => 'Debajo del título', 'tipo' => 'texto', 'ayuda' => 'Separa los datos con " · ". Ejemplo: Desde 4 meses · Sin nivel previo de inglés' ),
		'ist_boton'                  => array( 'label' => 'Texto del botón principal', 'tipo' => 'texto' ),
		'ist_destino'                => array( 'label' => 'País', 'tipo' => 'destino', 'ayuda' => 'Solo para páginas de un país. Hace que el programa aparezca en ese destino.' ),
		'ist_filtros'                => array( 'label' => 'Aparece en el filtro', 'tipo' => 'filtros', 'ayuda' => 'Solo para los programas principales.' ),
		'ist_vivir'                  => array( 'label' => 'Lo que ganas', 'tipo' => 'lista' ),
		'ist_incluye'                => array( 'label' => 'Qué incluye', 'tipo' => 'lista' ),
		'ist_requisitos'             => array( 'label' => 'Requisitos', 'tipo' => 'lista' ),
		'ist_requisitos_migratorios' => array( 'label' => 'Requisitos migratorios', 'tipo' => 'lista' ),
		'ist_duracion_min'           => array( 'label' => 'Duración mínima', 'tipo' => 'texto', 'ayuda' => 'Ejemplo: 4 meses' ),
		'ist_duracion_opciones'      => array( 'label' => 'Duración más elegida', 'tipo' => 'texto' ),
		'ist_duracion_extension'     => array( 'label' => 'Extensión', 'tipo' => 'texto' ),
		'ist_edad'                   => array( 'label' => 'Edad', 'tipo' => 'texto', 'ayuda' => 'Ejemplo: 18 a 27 años' ),
		'ist_idioma_nivel'           => array( 'label' => 'Idioma o nivel', 'tipo' => 'texto' ),
		'ist_faq'                    => $faq,
	);
}

function ist_fotos( string $tipo ): array {
	$secciones = 'destino' === $tipo
		? array( 'ist_foto_para_quien' => 'Junto a "Para quién es"' )
		: array(
			'ist_foto_vivir'      => 'Junto a "Lo que ganas"',
			'ist_foto_requisitos' => 'Junto a "Requisitos"',
		);

	return array(
		'En el boleto'                  => array(
			'ist_foto_principal'  => 'Foto principal',
			'ist_foto_polaroid_1' => 'Polaroid izquierda',
			'ist_foto_polaroid_2' => 'Polaroid derecha',
		),
		'En las secciones'              => $secciones,
		'Así se vive (mosaico de fotos)' => array(
			'ist_foto_vive_1' => 'Foto grande',
			'ist_foto_vive_2' => 'Foto 2',
			'ist_foto_vive_3' => 'Foto 3',
			'ist_foto_vive_4' => 'Foto 4',
			'ist_foto_vive_5' => 'Foto 5',
		),
		'En los listados'               => array(
			'ist_foto_tarjeta' => 'Foto de la tarjeta',
		),
	);
}

function ist_filtros(): array {
	return array(
		'estudiar'  => 'Quiero estudiar',
		'trabajar'  => 'Quiero trabajar',
		'practicas' => 'Quiero hacer prácticas',
		'idioma'    => 'Quiero aprender un idioma',
	);
}

function ist_sanear_campo( string $tipo, $valor ) {
	switch ( $tipo ) {
		case 'destino':
		case 'foto':
			return absint( $valor );
		case 'parrafo':
			return sanitize_textarea_field( (string) $valor );
		case 'lista':
			$items = is_array( $valor ) ? $valor : preg_split( '/\R/', (string) $valor );
			return array_values( array_filter( array_map( 'sanitize_text_field', $items ), 'strlen' ) );
		case 'filtros':
			return array_values( array_intersect( array_keys( ist_filtros() ), (array) $valor ) );
		case 'faq':
			$out = array();
			foreach ( (array) $valor as $par ) {
				$p = sanitize_text_field( $par['pregunta'] ?? '' );
				$r = sanitize_textarea_field( $par['respuesta'] ?? '' );
				if ( '' !== $p && '' !== $r ) {
					$out[] = array( 'pregunta' => $p, 'respuesta' => $r );
				}
			}
			return $out;
	}
	return sanitize_text_field( (string) $valor );
}

add_action(
	'init',
	static function () {
		$esquemas = array(
			'destino' => array( 'integer', array() ),
			'lista'   => array( 'array', array( 'type' => 'string' ) ),
			'filtros' => array( 'array', array( 'type' => 'string' ) ),
			'faq'     => array(
				'array',
				array(
					'type'       => 'object',
					'properties' => array(
						'pregunta'  => array( 'type' => 'string' ),
						'respuesta' => array( 'type' => 'string' ),
					),
				),
			),
		);

		foreach ( array( 'programa', 'destino' ) as $post_type ) {
			foreach ( ist_fotos( $post_type ) as $espacios ) {
				foreach ( array_keys( $espacios ) as $clave ) {
					if ( 'ist_foto_principal' === $clave ) {
						continue;
					}
					register_post_meta(
						$post_type,
						$clave,
						array(
							'type'          => 'integer',
							'single'        => true,
							'show_in_rest'  => true,
							'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
						)
					);
				}
			}
			foreach ( ist_campos( $post_type ) as $clave => $campo ) {
				list( $type, $items ) = $esquemas[ $campo['tipo'] ] ?? array( 'string', array() );
				register_post_meta(
					$post_type,
					$clave,
					array(
						'type'          => $type,
						'single'        => true,
						'show_in_rest'  => 'array' === $type ? array( 'schema' => array( 'type' => 'array', 'items' => $items ) ) : true,
						'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
					)
				);
			}
		}
	}
);
