<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const IST_FORMS_FIJOS = array( 'nombre', 'whatsapp', 'correo' );

function ist_forms_campos_base(): array {
	$base = array(
		'nombre'      => array( 'Nombre', 'texto', 'Tu nombre', '1', '', array() ),
		'apellidos'   => array( 'Apellidos', 'texto', 'Tus apellidos', '1', '', array() ),
		'whatsapp'    => array( 'Celular / WhatsApp', 'telefono', '099 XXX XXXX', '1', '', array() ),
		'correo'      => array( 'Correo electrónico', 'correo', 'tucorreo@ejemplo.com', '1', '', array() ),
		'programa'    => array( 'Programa de interés', 'programas', 'Elige un programa', '1', '1', array() ),
		'destino'     => array( 'Destino', 'destinos', 'Selecciona', '', '', array() ),
		'temporada'   => array( 'Temporada', 'lista', 'Selecciona', '', '', array( 'Primavera', 'Verano', 'Invierno', 'No aplica' ) ),
		'institucion' => array( 'Universidad / Institución', 'texto', '¿Dónde estudias?', '', '1', array() ),
	);
	foreach ( $base as $clave => $c ) {
		$base[ $clave ] = array(
			'clave'       => $clave,
			'etiqueta'    => $c[0],
			'tipo'        => $c[1],
			'ejemplo'     => $c[2],
			'visible'     => '1',
			'obligatorio' => $c[3],
			'completo'    => $c[4],
			'opciones'    => $c[5],
		);
	}

	return $base;
}

function ist_forms_config(): array {
	$guardado = get_option( 'ist_forms_formulario' );

	return ( is_array( $guardado ) ? $guardado : array() ) + array(
		'titulo'         => 'Solicita tu asesoría gratuita',
		'boton'          => 'Solicita tu asesoría gratuita',
		'consentimiento' => 'Acepto que InterStudies use mis datos para contactarme.',
		'campos'         => array_values( ist_forms_campos_base() ),
	);
}

function ist_forms_opciones( string $tipo ): array {
	if ( ! post_type_exists( $tipo ) ) {
		return array();
	}

	return array_column(
		get_posts(
			array(
				'post_type'   => $tipo,
				'post_parent' => 0,
				'numberposts' => -1,
				'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			)
		),
		'post_title',
		'ID'
	);
}

function ist_forms_opciones_campo( array $campo ): array {
	switch ( $campo['tipo'] ) {
		case 'programas':
			$programas = ist_forms_opciones( 'programa' );
			return $programas ? $programas + array( 'no-se' => 'Todavía no sé' ) : array();
		case 'destinos':
			return ist_forms_opciones( 'destino' );
		case 'lista':
			return array_combine( $campo['opciones'], $campo['opciones'] );
	}

	return array();
}

function ist_forms_es_lista( array $campo ): bool {
	return in_array( $campo['tipo'], array( 'programas', 'destinos', 'lista' ), true );
}

function ist_forms_activos(): array {
	$activos = array();
	foreach ( ist_forms_config()['campos'] as $campo ) {
		$campo['valores'] = ist_forms_opciones_campo( $campo );
		if ( $campo['visible'] && ( $campo['valores'] || ! ist_forms_es_lista( $campo ) ) ) {
			$activos[ $campo['clave'] ] = $campo;
		}
	}

	return $activos;
}

function ist_forms_mensaje( array $campo ): string {
	return match ( true ) {
		'telefono' === $campo['tipo']    => 'Escribe un número válido.',
		'correo' === $campo['tipo']      => 'Escribe un correo válido.',
		ist_forms_es_lista( $campo )     => 'Elige una opción de la lista.',
		'nombre' === $campo['clave']     => 'Escribe tu nombre.',
		'apellidos' === $campo['clave']  => 'Escribe tus apellidos.',
		default                          => 'Completa este campo.',
	};
}

function ist_forms_sanear_config( $valor ): array {
	$valor   = is_array( $valor ) ? $valor : array();
	$base    = ist_forms_campos_base();
	$enviado = array_values( array_filter( (array) ( $valor['campos'] ?? array() ), 'is_array' ) );
	$numero  = 0;
	foreach ( $enviado as $c ) {
		$numero = max( $numero, (int) str_replace( 'extra_', '', (string) ( $c['clave'] ?? '' ) ) );
	}

	$campos = array();
	foreach ( $enviado as $c ) {
		$clave = sanitize_key( (string) ( $c['clave'] ?? '' ) );
		$texto = sanitize_text_field( (string) ( $c['etiqueta'] ?? '' ) );
		if ( isset( $campos[ $clave ] ) ) {
			continue;
		}
		if ( ! isset( $base[ $clave ] ) ) {
			if ( '' === $texto ) {
				continue;
			}
			if ( ! preg_match( '/^extra_\d+$/', $clave ) ) {
				$clave = 'extra_' . ( ++$numero );
			}
		}
		$opciones = $c['opciones'] ?? array();
		$opciones = is_array( $opciones ) ? $opciones : preg_split( '/\R/', (string) $opciones );
		$opciones = array_values( array_unique( array_filter( array_map( 'sanitize_text_field', $opciones ), 'strlen' ) ) );
		$fijo     = in_array( $clave, IST_FORMS_FIJOS, true );
		$campo    = array(
			'clave'       => $clave,
			'etiqueta'    => '' !== $texto ? $texto : $base[ $clave ]['etiqueta'],
			'tipo'        => $base[ $clave ]['tipo'] ?? ( 'lista' === ( $c['tipo'] ?? '' ) ? 'lista' : 'texto' ),
			'ejemplo'     => sanitize_text_field( (string) ( $c['ejemplo'] ?? '' ) ),
			'visible'     => $fijo || ! empty( $c['visible'] ) ? '1' : '',
			'obligatorio' => $fijo || ! empty( $c['obligatorio'] ) ? '1' : '',
			'completo'    => ! empty( $c['completo'] ) ? '1' : '',
			'opciones'    => array(),
		);
		if ( 'lista' === $campo['tipo'] ) {
			$campo['opciones'] = $opciones;
			if ( ! $opciones && $campo['visible'] && function_exists( 'add_settings_error' ) ) {
				add_settings_error( 'ist_forms_formulario', 'lista-' . $clave, 'El campo "' . $campo['etiqueta'] . '" no se muestra porque no tiene opciones.' );
			}
		}
		$campos[ $clave ] = $campo;
	}

	$textos = array();
	foreach ( array( 'titulo', 'boton', 'consentimiento' ) as $clave ) {
		$textos[ $clave ] = sanitize_text_field( (string) ( $valor[ $clave ] ?? '' ) );
	}
	$textos['boton']          = $textos['boton'] ?: 'Enviar';
	$textos['consentimiento'] = $textos['consentimiento'] ?: 'Acepto que InterStudies use mis datos para contactarme.';

	return $textos + array( 'campos' => array_values( $campos + $base ) );
}
