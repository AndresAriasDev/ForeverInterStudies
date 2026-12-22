<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_pestanas( string $tipo ): array {
	if ( 'inicio' === $tipo ) {
		return ist_inicio_pestanas();
	}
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
		'preguntas' => 'Preguntas',
		'fotos'     => 'Fotos',
	);
}

function ist_campos( string $tipo ): array {
	if ( 'inicio' === $tipo ) {
		return ist_inicio_campos();
	}
	$faq = array( 'pestana' => 'preguntas', 'label' => 'Preguntas frecuentes', 'tipo' => 'faq' );

	if ( 'destino' === $tipo ) {
		return array(
			'ist_titulo'     => array( 'pestana' => 'portada', 'label' => 'Título grande de la página', 'tipo' => 'texto', 'ayuda' => 'Para resaltar unas palabras, ponlas entre asteriscos. Ejemplo: Estudiar y *trabajar en Australia*' ),
			'ist_frase'      => array( 'pestana' => 'portada', 'label' => 'Frase de la tarjeta', 'tipo' => 'texto', 'ayuda' => 'Una frase corta con lo que se puede hacer en este país. Sale en la página de inicio y en la página Destinos.' ),
			'ist_opciones_titulo' => array( 'pestana' => 'portada', 'label' => 'Título de la sección de programas', 'tipo' => 'texto', 'ayuda' => 'Sale sobre las tarjetas de los programas de este país. Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale un título general.' ),
			'ist_opciones_texto'  => array( 'pestana' => 'portada', 'label' => 'Descripción de la sección de programas', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo de ese título. Si la dejas vacía, sale una descripción general.' ),
			'ist_whatsapp'   => array( 'pestana' => 'portada', 'label' => 'Mensaje de WhatsApp (opcional)', 'tipo' => 'texto', 'ayuda' => 'Se escribe solo al abrir WhatsApp desde esta página. Si lo dejas vacío, sale el general de InterStudies → Datos generales, con el nombre de este país.' ),
			'ist_idioma'     => array( 'pestana' => 'datos', 'label' => 'Idioma', 'tipo' => 'texto', 'ayuda' => 'Sale en el pase de abordar.' ),
			'ist_moneda'     => array( 'pestana' => 'datos', 'label' => 'Moneda', 'tipo' => 'texto', 'ayuda' => 'Sale en el pase de abordar.' ),
			'ist_bloques'    => array( 'pestana' => 'mas', 'label' => 'Bloques de información', 'tipo' => 'bloques', 'ayuda' => 'Para lo que no cabe en las otras pestañas: áreas, modalidades, experiencia. Salen después de los programas del país, en este orden.' ),
			'ist_vive_titulo' => array( 'pestana' => 'fotos', 'label' => 'Título de la galería', 'tipo' => 'texto', 'ayuda' => 'Sale sobre las fotos de "Así se vive". Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale un título general.' ),
			'ist_vive_texto'  => array( 'pestana' => 'fotos', 'label' => 'Descripción de la galería', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo de ese título. Si la dejas vacía, sale una descripción general.' ),
			'ist_faq'        => $faq,
		);
	}

	return array(
		'ist_titulo'                 => array( 'pestana' => 'portada', 'label' => 'Título grande de la página', 'tipo' => 'texto', 'ayuda' => 'Para resaltar unas palabras, ponlas entre asteriscos. Ejemplo: Estudiar inglés y *trabajar en Australia*' ),
		'ist_subtitulo'              => array( 'pestana' => 'portada', 'label' => 'Datos del pase de abordar', 'tipo' => 'texto', 'ayuda' => 'Separa los datos con " · ". Ejemplo: Desde 4 meses · Sin nivel previo de inglés. Salen también en la tarjeta del programa.' ),
		'ist_boton'                  => array( 'pestana' => 'portada', 'label' => 'Texto del botón principal', 'tipo' => 'texto', 'ayuda' => 'Corto y directo, de 2 a 4 palabras (hasta 18 letras) para que quede en una sola línea. Ejemplo: Quiero aplicar. Si lo dejas vacío dice "Asesoría gratuita".' ),
		'ist_destino'                => array( 'pestana' => 'portada', 'label' => 'País', 'tipo' => 'destino', 'ayuda' => 'Solo para páginas de un país. Pone la bandera y hace que el programa aparezca en ese destino.' ),
		'ist_whatsapp'               => array( 'pestana' => 'portada', 'label' => 'Mensaje de WhatsApp (opcional)', 'tipo' => 'texto', 'ayuda' => 'Se escribe solo al abrir WhatsApp desde esta página. Si lo dejas vacío, sale el general de InterStudies → Datos generales, con el nombre de este programa.' ),
		'ist_filtros'                => array( 'pestana' => 'portada', 'label' => 'Para qué sirve este programa', 'tipo' => 'filtros', 'ayuda' => 'Decide con qué filtros sale en la página Programas. Puedes marcar varios.', 'solo_principal' => true ),
		'ist_opciones_titulo'        => array( 'pestana' => 'portada', 'label' => 'Título de la sección de opciones', 'tipo' => 'texto', 'ayuda' => 'Sale sobre las tarjetas de los países u opciones de este programa. Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale un título general.', 'solo_principal' => true ),
		'ist_opciones_texto'         => array( 'pestana' => 'portada', 'label' => 'Descripción de la sección de opciones', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo de ese título. Si la dejas vacía, sale una descripción general.', 'solo_principal' => true ),
		'ist_vivir_titulo'           => array( 'pestana' => 'listas', 'label' => 'Título de "Lo que ganas"', 'tipo' => 'texto', 'ayuda' => 'Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale "Lo que ganas".' ),
		'ist_vivir_texto'            => array( 'pestana' => 'listas', 'label' => 'Descripción de "Lo que ganas"', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo del título. Escribe un texto distinto en cada página: ayuda en Google. Si la dejas vacía, no sale.' ),
		'ist_vivir'                  => array( 'pestana' => 'listas', 'label' => 'Lo que ganas', 'tipo' => 'lista' ),
		'ist_incluye_titulo'         => array( 'pestana' => 'listas', 'label' => 'Título de "Qué incluye"', 'tipo' => 'texto', 'ayuda' => 'Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale "Qué incluye".' ),
		'ist_incluye_texto'          => array( 'pestana' => 'listas', 'label' => 'Descripción de "Qué incluye"', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo del título "Qué incluye". Nombra el programa y el país, y escribe un texto distinto en cada página: ayuda en Google. Si la dejas vacía, no sale.' ),
		'ist_incluye'                => array( 'pestana' => 'listas', 'label' => 'Qué incluye', 'tipo' => 'lista', 'ayuda' => 'Si quieres explicar un punto, escribe dos puntos y la explicación: "Matrícula: qué cubre". Ese punto se abre al tocarlo. La foto se elige en la pestaña Fotos.' ),
		'ist_requisitos_titulo'      => array( 'pestana' => 'listas', 'label' => 'Título de "Requisitos"', 'tipo' => 'texto', 'ayuda' => 'Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale "Requisitos para aplicar".' ),
		'ist_requisitos_texto'       => array( 'pestana' => 'listas', 'label' => 'Descripción de "Requisitos"', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo del título. Escribe un texto distinto en cada página: ayuda en Google. Si la dejas vacía, no sale.' ),
		'ist_requisitos'             => array( 'pestana' => 'listas', 'label' => 'Requisitos', 'tipo' => 'lista' ),
		'ist_requisitos_migratorios' => array( 'pestana' => 'listas', 'label' => 'Requisitos migratorios', 'tipo' => 'lista', 'ayuda' => 'Salen debajo de Requisitos, con su propio subtítulo.' ),
		'ist_bloques'                => array( 'pestana' => 'mas', 'label' => 'Bloques de información', 'tipo' => 'bloques', 'ayuda' => 'Para lo que no cabe en las otras pestañas: áreas, modalidades, experiencia. Salen después de las listas, en este orden.' ),
		'ist_vive_titulo'            => array( 'pestana' => 'fotos', 'label' => 'Título de la galería', 'tipo' => 'texto', 'ayuda' => 'Sale sobre las fotos de "Así se vive". Las palabras entre asteriscos van resaltadas. Si lo dejas vacío, sale un título general.' ),
		'ist_vive_texto'             => array( 'pestana' => 'fotos', 'label' => 'Descripción de la galería', 'tipo' => 'parrafo', 'ayuda' => 'Una o dos frases debajo de ese título. Si la dejas vacía, sale una descripción general.' ),
		'ist_faq'                    => $faq,
	);
}

function ist_fotos( string $tipo ): array {
	if ( 'inicio' === $tipo ) {
		return array();
	}
	$secciones = 'destino' === $tipo
		? array()
		: array(
			'ist_foto_vivir'      => 'Junto a "Lo que ganas"',
			'ist_foto_incluye'    => 'Junto a "Qué incluye"',
			'ist_foto_requisitos' => 'Junto a "Requisitos"',
		);

	return array_filter( array(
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
	) );
}

function ist_filtros(): array {
	return array(
		'estudiar'  => 'Quiero estudiar',
		'trabajar'  => 'Quiero trabajar',
		'practicas' => 'Quiero hacer prácticas',
		'idioma'    => 'Quiero aprender un idioma',
	);
}

function ist_iconos(): array {
	return array(
		'hotel'       => array( 'Hotel', 'M3 18v-7a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v7M3 15h18M6 8V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2M3 18v2M21 18v2M9 11h6' ),
		'brujula'     => array( 'Turismo', 'M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0-18zM15.5 8.5l-2 5l-5 2l2-5z' ),
		'cubiertos'   => array( 'Gastronomía', 'M7 3v18M4 3v5a3 3 0 0 0 6 0V3M17 21v-7M17 14c-2 0-3-2-3-5s1-6 3-6z' ),
		'avion'       => array( 'Viaje', 'M21 16v-2l-8-5V4a1.5 1.5 0 0 0-3 0v5l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1l3.5 1v-1.5L13 19v-5.5z' ),
		'maletin'     => array( 'Trabajo', 'M5 8h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2zM9 8V6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18' ),
		'birrete'     => array( 'Estudios', 'M12 5L2 10l10 5l10-5zM6 12v5c2 2 10 2 12 0v-5M22 10v6' ),
		'idioma'      => array( 'Idioma', 'M4 5h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1h-8l-5 4v-4H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM8 11h.01M12 11h.01M16 11h.01' ),
		'grafico'     => array( 'Negocios', 'M4 4v16h16M8 16v-4M12 16V8M16 16v-6' ),
		'pantalla'    => array( 'Tecnología', 'M5 4h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zM8 20h8M12 16v4' ),
		'salud'       => array( 'Salud y cuidado', 'M12 20C7 16 3 13 3 8.5A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 9 1.5C21 13 17 16 12 20z' ),
		'hoja'        => array( 'Campo y naturaleza', 'M5 19C4 10 10 4 20 4c0 10-6 16-15 15zM4 20L14 10' ),
		'estrella'    => array( 'Parques y eventos', 'M12 3l2.7 5.6l6.1.9l-4.4 4.3l1 6.1L12 17l-5.4 2.9l1-6.1L3.2 9.5l6.1-.9z' ),
		'personas'    => array( 'Personas', 'M9 5a3.5 3.5 0 1 0 0 7a3.5 3.5 0 0 0 0-7zM2.5 20a6.5 6.5 0 0 1 13 0M16 5.3a3.5 3.5 0 0 1 0 6.4M18 14.5a6.5 6.5 0 0 1 3.5 5.5' ),
		'calendario'  => array( 'Fechas', 'M5 5h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zM3 10h18M8 3v4M16 3v4' ),
		'moneda'      => array( 'Dinero', 'M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0-18zM15 9c-.5-1-1.5-1.5-3-1.5c-1.8 0-3 .8-3 2.2c0 3 6 1.6 6 4.6c0 1.4-1.2 2.2-3 2.2c-1.5 0-2.5-.5-3-1.5M12 6v12' ),
		'sobre'       => array( 'Correo', 'M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zM3 7l9 6l9-6' ),
		'pin'         => array( 'Lugar', 'M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11zM12 12.5a2.5 2.5 0 1 0 0-5a2.5 2.5 0 0 0 0 5z' ),
		'documento'   => array( 'Documentos', 'M6 3h8l5 5v12a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM14 3v5h5M9 13h6M9 17h6' ),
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
		$icono  = sanitize_key( $elemento['icono'] ?? '' );
		$limpio = array(
			'icono'   => isset( ist_iconos()[ $icono ] ) ? $icono : '',
			'nombre'  => sanitize_text_field( $elemento['nombre'] ?? '' ),
			'detalle' => sanitize_textarea_field( $elemento['detalle'] ?? '' ),
			'paises'  => sanitize_text_field( $elemento['paises'] ?? '' ),
		);
		if ( '' !== $limpio['nombre'] . $limpio['detalle'] ) {
			$limpios[] = $limpio;
		}
	}

	return array(
		'titulo'    => sanitize_text_field( $bloque['titulo'] ?? '' ),
		'texto'     => sanitize_textarea_field( $bloque['texto'] ?? '' ),
		'fondo'     => absint( $bloque['fondo'] ?? 0 ),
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
		case 'fotos':
			return array_slice( array_values( array_unique( array_filter( array_map( 'absint', (array) $valor ) ) ) ), 0, 6 );
		case 'etapas':
			$out = array();
			foreach ( (array) $valor as $etapa ) {
				$nombre = sanitize_text_field( $etapa['nombre'] ?? '' );
				if ( '' !== $nombre ) {
					$out[] = array(
						'nombre'    => $nombre,
						'texto'     => sanitize_textarea_field( $etapa['texto'] ?? '' ),
						'foto'      => absint( $etapa['foto'] ?? 0 ),
						'programas' => array_values( array_filter( array_map( 'absint', (array) ( $etapa['programas'] ?? array() ) ) ) ),
					);
				}
			}
			return $out;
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
			'foto'    => array( 'integer', array() ),
			'fotos'   => array( 'array', array( 'type' => 'integer' ) ),
			'etapas'  => array(
				'array',
				array(
					'type'       => 'object',
					'properties' => array(
						'nombre'    => array( 'type' => 'string' ),
						'texto'     => array( 'type' => 'string' ),
						'foto'      => array( 'type' => 'integer' ),
						'programas' => array( 'type' => 'array', 'items' => array( 'type' => 'integer' ) ),
					),
				),
			),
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
						'fondo'     => array( 'type' => 'integer' ),
						'elementos' => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'icono'   => array( 'type' => 'string' ),
									'paises'  => array( 'type' => 'string' ),
									'nombre'  => array( 'type' => 'string' ),
									'detalle' => array( 'type' => 'string' ),
								),
							),
						),
					),
				),
			),
		);

		foreach ( array( 'programa' => 'programa', 'destino' => 'destino', 'inicio' => 'page' ) as $ficha => $post_type ) {
			foreach ( ist_fotos( $ficha ) as $espacios ) {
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
			foreach ( ist_campos( $ficha ) as $clave => $campo ) {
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
