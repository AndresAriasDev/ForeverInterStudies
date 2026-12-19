<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const IST_FORMS_MAXIMO = 15;

add_action( 'admin_post_ist_solicitud', 'ist_forms_recibir' );
add_action( 'admin_post_nopriv_ist_solicitud', 'ist_forms_recibir' );

function ist_forms_enviado( string $campo, int $maximo = 120 ): string {
	$valor = $_POST[ 'ist_' . $campo ] ?? '';

	return is_string( $valor ) ? mb_substr( sanitize_text_field( wp_unslash( $valor ) ), 0, $maximo ) : '';
}

function ist_forms_leer(): array {
	return array(
		'nombre'      => ist_forms_enviado( 'nombre', 60 ),
		'apellidos'   => ist_forms_enviado( 'apellidos', 80 ),
		'whatsapp'    => ist_forms_enviado( 'whatsapp', 30 ),
		'correo'      => ist_forms_enviado( 'correo', 100 ),
		'programa'    => ist_forms_enviado( 'programa' ),
		'destino'     => ist_forms_enviado( 'destino' ),
		'temporada'   => ist_forms_enviado( 'temporada' ),
		'institucion' => ist_forms_enviado( 'institucion' ),
		'acepta'      => ist_forms_enviado( 'acepta' ),
	);
}

function ist_forms_validar( array $datos, array $programas, array $destinos ): array {
	$errores = array();
	if ( '' === $datos['nombre'] ) {
		$errores['nombre'] = 'Escribe tu nombre.';
	}
	if ( '' === $datos['apellidos'] ) {
		$errores['apellidos'] = 'Escribe tus apellidos.';
	}
	$digitos = strlen( preg_replace( '/\D/', '', $datos['whatsapp'] ) );
	if ( $digitos < 7 || $digitos > 15 ) {
		$errores['whatsapp'] = 'Escribe un número válido.';
	}
	if ( ! is_email( $datos['correo'] ) ) {
		$errores['correo'] = 'Escribe un correo válido.';
	}
	if ( $programas && 'no-se' !== $datos['programa'] && ! isset( $programas[ $datos['programa'] ] ) ) {
		$errores['programa'] = 'Elige un programa.';
	}
	if ( '' !== $datos['destino'] && ! isset( $destinos[ $datos['destino'] ] ) ) {
		$errores['destino'] = 'Elige un destino de la lista.';
	}
	if ( '' !== $datos['temporada'] && ! in_array( $datos['temporada'], ist_forms_temporadas(), true ) ) {
		$errores['temporada'] = 'Elige una temporada de la lista.';
	}
	if ( '' === $datos['acepta'] ) {
		$errores['acepta'] = 'Marca la casilla para que podamos contactarte.';
	}

	return $errores;
}

function ist_forms_responder( bool $ok, array $datos = array(), int $codigo = 200 ): never {
	$gracias = $ok ? (int) ist_forms_ajuste( 'gracias' ) : 0;
	$url     = $gracias && 'publish' === get_post_status( $gracias ) ? (string) get_permalink( $gracias ) : '';
	if ( '' !== ist_forms_enviado( 'json' ) ) {
		wp_send_json( $datos + array( 'ok' => $ok, 'url' => $url ), $codigo );
	}
	if ( '' === $url ) {
		$volver = remove_query_arg( 'solicitud', wp_get_referer() ?: home_url( '/' ) );
		$url    = add_query_arg( 'solicitud', $ok ? 'ok' : 'error', strtok( $volver, '#' ) ) . '#formulario';
	}
	wp_safe_redirect( $url, 303 );
	exit;
}

function ist_forms_recibir(): void {
	nocache_headers();
	if ( ! wp_verify_nonce( ist_forms_enviado( 'nonce' ), 'ist_solicitud' ) ) {
		ist_forms_responder( false, array( 'nonce' => wp_create_nonce( 'ist_solicitud' ) ), 403 );
	}
	if ( '' !== ist_forms_enviado( 'web' ) ) {
		ist_forms_responder( true );
	}

	$programas = ist_forms_opciones( 'programa' );
	$destinos  = ist_forms_opciones( 'destino' );
	$datos     = ist_forms_leer();
	$errores   = ist_forms_validar( $datos, $programas, $destinos );
	if ( $errores ) {
		ist_forms_responder( false, array( 'errores' => $errores ), 422 );
	}

	$clave  = 'ist_forms_' . substr( wp_hash( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ), 0, 20 );
	$envios = (int) get_transient( $clave );
	if ( $envios >= IST_FORMS_MAXIMO ) {
		ist_forms_responder( false, array(), 429 );
	}

	$pagina = absint( ist_forms_enviado( 'pagina' ) );
	unset( $datos['acepta'] );
	$datos['programa'] = 'no-se' === $datos['programa'] ? 'Todavía no sé' : ( $programas[ $datos['programa'] ] ?? '' );
	$datos['destino']  = $destinos[ $datos['destino'] ] ?? '';
	$datos['pagina']   = $pagina && is_post_publicly_viewable( $pagina ) ? (string) get_permalink( $pagina ) : esc_url_raw( (string) strtok( (string) wp_get_referer(), '?#' ) );

	$id = ist_forms_guardar( $datos );
	if ( ! $id ) {
		ist_forms_responder( false, array(), 500 );
	}
	set_transient( $clave, $envios + 1, 10 * MINUTE_IN_SECONDS );
	ist_forms_avisar( $id, $datos );

	do_action( 'ist_forms_solicitud_guardada', $id, $datos );
	ist_forms_responder( true );
}

function ist_forms_guardar( array $datos ): int {
	$meta = array( '_ist_estado' => 'nueva' );
	foreach ( $datos as $campo => $valor ) {
		$meta[ '_ist_' . $campo ] = $valor;
	}

	return (int) wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'ist_solicitud',
				'post_status'  => 'publish',
				'post_title'   => $datos['nombre'] . ' ' . $datos['apellidos'],
				'post_content' => implode( ' ', array( $datos['correo'], $datos['whatsapp'], $datos['programa'], $datos['destino'], $datos['institucion'] ) ),
				'meta_input'   => $meta,
			)
		)
	);
}

function ist_forms_avisar( int $id, array $datos ): void {
	$lineas = array();
	foreach ( ist_forms_campos() as $campo => $etiqueta ) {
		if ( '' !== $datos[ $campo ] ) {
			$lineas[] = $etiqueta . ': ' . $datos[ $campo ];
		}
	}
	$cuerpo = implode( "\n", $lineas )
		. "\n\nResponder por WhatsApp: " . ist_forms_whatsapp_url( $datos['whatsapp'] )
		. "\nVer la solicitud: " . admin_url( 'post.php?post=' . $id . '&action=edit' );

	$enviado = wp_mail(
		ist_forms_correos( ist_forms_ajuste( 'correos' ) ),
		'Nueva solicitud de asesoría: ' . $datos['nombre'] . ' ' . $datos['apellidos'],
		$cuerpo,
		array( 'Reply-To: ' . $datos['correo'] )
	);
	if ( ! $enviado ) {
		update_post_meta( $id, '_ist_aviso_fallo', '1' );
	}
	if ( '1' === ist_forms_ajuste( 'confirmacion' ) ) {
		wp_mail( $datos['correo'], ist_forms_ajuste( 'confirmacion_asunto' ), ist_forms_ajuste( 'confirmacion_texto' ) );
	}
}
