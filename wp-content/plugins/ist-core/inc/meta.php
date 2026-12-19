<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_pestanas( string $tipo ): array {
	if ( 'destino' === $tipo ) {
		return array(
			'portada'   => 'Portada',
			'datos'     => 'Datos del país',
			'mas'       => 'Más información',
			'preguntas' => 'Preguntas',
			'fotos'     => 'Fotos',
		);
	}

	return array(
		'portada'   => 'Portada',
		'listas'    => 'Listas',
		'mas'       => 'Más información',
		'duracion'  => 'Duración',
		'preguntas' => 'Preguntas',
		'fotos'     => 'Fotos',
	);
}

function ist_campos( string $tipo ): array {
	$faq = array( 'pestana' => 'preguntas', 'label' => 'Preguntas frecuentes', 'tipo' => 'faq' );

	if ( 'destino' === $tipo ) {
		return array(
			'ist_titulo'     => array( 'pestana' => 'portada', 'label' => 'Título grande de la página', 'tipo' => 'texto', 'ayuda' => 'Para resaltar unas palabras, ponlas entre asteriscos. Ejemplo: Estudiar y *trabajar en Australia*' ),
			'ist_opciones_titulo' => array( 'pestana' => 'portada', 'label' => 'Título de la sección de programas', 'tipo' => 'texto', 'ayuda' => 'Sale sobre las tarjetas de los programas de este país. Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale un título general.' ),
			'ist_opciones_texto'  => array( 'pestana' => 'portada', 'label' => 'Descripción de la sección de programas', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo de ese título. Si la dejas vacía, sale una descripción general.' ),
			'ist_para_quien' => array( 'pestana' => 'datos', 'label' => 'Para quién es', 'tipo' => 'parrafo' ),
			'ist_idioma'     => array( 'pestana' => 'datos', 'label' => 'Idioma', 'tipo' => 'texto', 'ayuda' => 'Sale también en el pase de abordar.' ),
			'ist_moneda'     => array( 'pestana' => 'datos', 'label' => 'Moneda', 'tipo' => 'texto', 'ayuda' => 'Sale también en el pase de abordar.' ),
			'ist_visa'       => array( 'pestana' => 'datos', 'label' => 'Visa', 'tipo' => 'texto' ),
			'ist_bloques'    => array( 'pestana' => 'mas', 'label' => 'Bloques de información', 'tipo' => 'bloques', 'ayuda' => 'Para lo que no cabe en las otras pestañas: áreas, comparar países, modalidades. Salen después de los datos del país, en este orden.' ),
			'ist_faq'        => $faq,
		);
	}

	return array(
		'ist_titulo'                 => array( 'pestana' => 'portada', 'label' => 'Título grande de la página', 'tipo' => 'texto', 'ayuda' => 'Para resaltar unas palabras, ponlas entre asteriscos. Ejemplo: Estudiar inglés y *trabajar en Australia*' ),
		'ist_subtitulo'              => array( 'pestana' => 'portada', 'label' => 'Datos del pase de abordar', 'tipo' => 'texto', 'ayuda' => 'Separa los datos con " · ". Ejemplo: Desde 4 meses · Sin nivel previo de inglés. Salen también en la tarjeta del programa.' ),
		'ist_boton'                  => array( 'pestana' => 'portada', 'label' => 'Texto del botón principal', 'tipo' => 'texto', 'ayuda' => 'Si lo dejas vacío dice "Asesoría gratuita".' ),
		'ist_destino'                => array( 'pestana' => 'portada', 'label' => 'País', 'tipo' => 'destino', 'ayuda' => 'Solo para páginas de un país. Pone la bandera y hace que el programa aparezca en ese destino.' ),
		'ist_filtros'                => array( 'pestana' => 'portada', 'label' => 'Aparece en el filtro de la página Programas', 'tipo' => 'filtros', 'solo_principal' => true ),
		'ist_opciones_titulo'        => array( 'pestana' => 'portada', 'label' => 'Título de la sección de opciones', 'tipo' => 'texto', 'ayuda' => 'Sale sobre las tarjetas de los países u opciones de este programa. Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale un título general.', 'solo_principal' => true ),
		'ist_opciones_texto'         => array( 'pestana' => 'portada', 'label' => 'Descripción de la sección de opciones', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo de ese título. Si la dejas vacía, sale una descripción general.', 'solo_principal' => true ),
		'ist_vivir'                  => array( 'pestana' => 'listas', 'label' => 'Lo que ganas', 'tipo' => 'lista' ),
		'ist_incluye'                => array( 'pestana' => 'listas', 'label' => 'Qué incluye', 'tipo' => 'lista' ),
		'ist_requisitos'             => array( 'pestana' => 'listas', 'label' => 'Requisitos', 'tipo' => 'lista' ),
		'ist_requisitos_migratorios' => array( 'pestana' => 'listas', 'label' => 'Requisitos migratorios', 'tipo' => 'lista' ),
		'ist_bloques'                => array( 'pestana' => 'mas', 'label' => 'Bloques de información', 'tipo' => 'bloques', 'ayuda' => 'Para lo que no cabe en las otras pestañas: áreas, comparar países, modalidades. Salen después de las listas, en este orden.' ),
		'ist_duracion'               => array( 'pestana' => 'duracion', 'label' => 'Duración', 'tipo' => 'texto', 'ayuda' => 'Si el programa dura siempre lo mismo. Ejemplo: 8 a 10 semanas' ),
		'ist_fechas'                 => array( 'pestana' => 'duracion', 'label' => 'Fechas', 'tipo' => 'texto', 'ayuda' => 'Ejemplo: Mayo a agosto' ),
		'ist_duracion_min'           => array( 'pestana' => 'duracion', 'label' => 'Duración mínima', 'tipo' => 'texto', 'ayuda' => 'Ejemplo: 4 meses' ),
		'ist_duracion_opciones'      => array( 'pestana' => 'duracion', 'label' => 'Duración más elegida', 'tipo' => 'texto' ),
		'ist_duracion_extension'     => array( 'pestana' => 'duracion', 'label' => 'Extensión', 'tipo' => 'texto' ),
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

function ist_bloque( array $bloque ): array {
	$elementos = $bloque['elementos'] ?? null;
	if ( null === $elementos ) {
		$puntos    = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) ( $bloque['puntos'] ?? '' ) ) ), 'strlen' ) );
		$pares     = array_map( static fn( $punto ) => array_map( 'trim', explode( ': ', $punto, 2 ) ), $puntos );
		$con_dato  = $pares && ! array_filter( $pares, static fn( $par ) => 2 !== count( $par ) );
		$elementos = array_map( static fn( $punto, $par ) => $con_dato ? array( 'nombre' => $par[0], 'detalle' => $par[1] ) : array( 'nombre' => $punto ), $puntos, $pares );
	}
	$limpios = array();
	foreach ( (array) $elementos as $elemento ) {
		$limpio = array(
			'foto'    => absint( $elemento['foto'] ?? 0 ),
			'nombre'  => sanitize_text_field( $elemento['nombre'] ?? '' ),
			'detalle' => sanitize_textarea_field( $elemento['detalle'] ?? '' ),
		);
		if ( $limpio['foto'] || '' !== $limpio['nombre'] . $limpio['detalle'] ) {
			$limpios[] = $limpio;
		}
	}

	return array(
		'titulo'    => sanitize_text_field( $bloque['titulo'] ?? '' ),
		'texto'     => sanitize_textarea_field( $bloque['texto'] ?? '' ),
		'elementos' => $limpios,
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
		case 'bloques':
			$out = array();
			foreach ( (array) $valor as $bloque ) {
				$limpio = ist_bloque( (array) $bloque );
				if ( '' !== $limpio['titulo'] . $limpio['texto'] || $limpio['elementos'] ) {
					$out[] = $limpio;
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
			'bloques' => array(
				'array',
				array(
					'type'       => 'object',
					'properties' => array(
						'titulo'    => array( 'type' => 'string' ),
						'texto'     => array( 'type' => 'string' ),
						'elementos' => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'foto'    => array( 'type' => 'integer' ),
									'nombre'  => array( 'type' => 'string' ),
									'detalle' => array( 'type' => 'string' ),
								),
							),
						),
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
