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

function ist_forms_validar( array $campos, array $datos ): array {
	$errores = array();
	foreach ( $campos as $clave => $campo ) {
		$valor = $datos[ $clave ];
		$bien  = '' !== $valor || ! $campo['obligatorio'];
		if ( '' !== $valor ) {
			$digitos = strlen( preg_replace( '/\D/', '', $valor ) );
			$bien    = match ( true ) {
				'telefono' === $campo['tipo'] => $digitos >= 7 && $digitos <= 15,
				'correo' === $campo['tipo']   => (bool) is_email( $valor ),
				ist_forms_es_lista( $campo )  => isset( $campo['valores'][ $valor ] ),
				default                       => true,
			};
		}
		if ( ! $bien ) {
			$errores[ $clave ] = ist_forms_mensaje( $campo );
		}
	}
	if ( '' === ist_forms_enviado( 'acepta' ) ) {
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

	$campos  = ist_forms_activos();
	$datos   = array_map( static fn( array $campo ): string => ist_forms_enviado( $campo['clave'] ), $campos );
	$errores = ist_forms_validar( $campos, $datos );
	if ( $errores ) {
		ist_forms_responder( false, array( 'errores' => $errores ), 422 );
	}

	$clave  = 'ist_forms_' . substr( wp_hash( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ), 0, 20 );
	$envios = (int) get_transient( $clave );
	if ( $envios >= IST_FORMS_MAXIMO ) {
		ist_forms_responder( false, array(), 429 );
	}

	$pagina = absint( ist_forms_enviado( 'pagina' ) );
	$extras = array();
	foreach ( $campos as $clave => $campo ) {
		if ( ist_forms_es_lista( $campo ) && '' !== $datos[ $clave ] ) {
			$datos[ $clave ] = (string) $campo['valores'][ $datos[ $clave ] ];
		}
		if ( str_starts_with( $clave, 'extra_' ) ) {
			if ( '' !== $datos[ $clave ] ) {
				$extras[ $campo['etiqueta'] ] = $datos[ $clave ];
			}
			unset( $datos[ $clave ] );
		}
	}
	$datos += array_fill_keys( array_keys( ist_forms_campos() ), '' );
	$datos['pagina']   = $pagina && is_post_publicly_viewable( $pagina ) ? (string) get_permalink( $pagina ) : esc_url_raw( (string) strtok( (string) wp_get_referer(), '?#' ) );

	$id = ist_forms_guardar( $datos, $extras );
	if ( ! $id ) {
		ist_forms_responder( false, array(), 500 );
	}
	set_transient( $clave, $envios + 1, 10 * MINUTE_IN_SECONDS );
	ist_forms_avisar( $id, $datos, $extras );

	do_action( 'ist_forms_solicitud_guardada', $id, $datos, $extras );
	ist_forms_responder( true );
}

function ist_forms_guardar( array $datos, array $extras ): int {
	$meta = array( '_ist_estado' => 'nueva', '_ist_extras' => $extras );
	foreach ( $datos as $campo => $valor ) {
		$meta[ '_ist_' . $campo ] = $valor;
	}

	return (int) wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'ist_solicitud',
				'post_status'  => 'publish',
				'post_title'   => trim( $datos['nombre'] . ' ' . $datos['apellidos'] ),
				'post_content' => implode( ' ', array_filter( array( ...array_values( array_diff_key( $datos, array( 'pagina' => '' ) ) ), ...array_values( $extras ) ) ) ),
				'meta_input'   => $meta,
			)
		)
	);
}

function ist_forms_avisar( int $id, array $datos, array $extras ): void {
	$lineas = array();
	foreach ( ist_forms_campos() as $campo => $etiqueta ) {
		if ( '' !== $datos[ $campo ] ) {
			$lineas[] = $etiqueta . ': ' . $datos[ $campo ];
		}
	}
	foreach ( $extras as $etiqueta => $valor ) {
		$lineas[] = $etiqueta . ': ' . $valor;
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
