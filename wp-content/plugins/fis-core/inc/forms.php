<?php
/**
 * Formulario de asesoría gratuita (temporal): envío por admin-post (sin JS)
 * y por admin-ajax (con JS, con errores por campo). Antispam sin CAPTCHA:
 * honeypot + trampa de tiempo.
 *
 * @package fis-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lee y sanea los campos del formulario desde $_POST.
 */
function fis_asesoria_leer_datos(): array {
	return array(
		'nombres'   => sanitize_text_field( wp_unslash( $_POST['fis_nombres'] ?? '' ) ),
		'apellidos' => sanitize_text_field( wp_unslash( $_POST['fis_apellidos'] ?? '' ) ),
		'celular'   => sanitize_text_field( wp_unslash( $_POST['fis_celular'] ?? '' ) ),
		'correo'    => sanitize_email( wp_unslash( $_POST['fis_correo'] ?? '' ) ),
		'programa'  => sanitize_text_field( wp_unslash( $_POST['fis_programa'] ?? '' ) ),
		'mensaje'   => sanitize_textarea_field( wp_unslash( $_POST['fis_mensaje'] ?? '' ) ),
		'acepta'    => ! empty( $_POST['fis_acepta'] ),
	);
}

/**
 * Valida los datos ya saneados. Devuelve un arreglo [campo => mensaje].
 */
function fis_asesoria_validar( array $datos ): array {
	$errores = array();

	if ( '' === $datos['nombres'] ) {
		$errores['fis_nombres'] = 'Escribe tu nombre.';
	}
	if ( '' === $datos['apellidos'] ) {
		$errores['fis_apellidos'] = 'Escribe tus apellidos.';
	}
	if ( '' === $datos['celular'] ) {
		$errores['fis_celular'] = 'Escribe tu celular o WhatsApp.';
	}
	if ( '' === $datos['correo'] ) {
		$errores['fis_correo'] = 'Escribe tu correo electrónico.';
	} elseif ( ! is_email( $datos['correo'] ) ) {
		$errores['fis_correo'] = 'Escribe un correo válido.';
	}
	if ( '' === $datos['programa'] ) {
		$errores['fis_programa'] = 'Elige un programa.';
	}
	if ( ! $datos['acepta'] ) {
		$errores['fis_acepta'] = 'Debes aceptar para continuar.';
	}

	return $errores;
}

/**
 * Arma el correo HTML y lo envía a la casilla del panel de administración.
 */
function fis_asesoria_enviar_correo( array $datos ): void {
	$asunto = 'Nueva solicitud de asesoría — ' . $datos['nombres'] . ' ' . $datos['apellidos'];

	$filas = array(
		'Nombres'            => $datos['nombres'],
		'Apellidos'          => $datos['apellidos'],
		'Celular / WhatsApp' => $datos['celular'],
		'Correo'             => $datos['correo'],
		'Programa de interés' => '' !== $datos['programa'] ? $datos['programa'] : 'No especificado',
	);

	$filas_html = '';
	foreach ( $filas as $etiqueta => $valor ) {
		$filas_html .= '<tr>'
			. '<td style="padding:10px 0;border-bottom:1px solid #eee;font-weight:700;color:#2E2A4E;width:170px;">' . esc_html( $etiqueta ) . '</td>'
			. '<td style="padding:10px 0;border-bottom:1px solid #eee;color:#2E2A4E;">' . esc_html( $valor ) . '</td>'
			. '</tr>';
	}

	$mensaje_html = '';
	if ( '' !== $datos['mensaje'] ) {
		$mensaje_html = '<p style="margin:20px 0 0;color:#2E2A4E;line-height:1.6;">'
			. '<strong>Mensaje:</strong><br>' . nl2br( esc_html( $datos['mensaje'] ) )
			. '</p>';
	}

	$whatsapp_url = esc_url( fis_whatsapp_url( 'Hola ' . $datos['nombres'] . ', recibimos tu solicitud de asesoría en InterStudies.' ) );

	$cuerpo = '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"></head>'
		. '<body style="margin:0;padding:0;background:#F8F6F2;font-family:Arial,Helvetica,sans-serif;">'
		. '<table role="presentation" width="100%" style="background:#F8F6F2;padding:32px 0;"><tr><td align="center">'
		. '<table role="presentation" width="600" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;">'
		. '<tr><td style="background:#2E2A4E;padding:24px 32px;">'
		. '<span style="color:#ffffff;font-size:20px;font-weight:700;">InterStudies</span><br>'
		. '<span style="color:#F3A83C;font-size:14px;">Nueva solicitud de asesoría gratuita</span>'
		. '</td></tr>'
		. '<tr><td style="padding:32px;">'
		. '<table role="presentation" width="100%" style="border-collapse:collapse;font-size:15px;">' . $filas_html . '</table>'
		. $mensaje_html
		. '<p style="margin:28px 0 0;">'
		. '<a href="' . $whatsapp_url . '" style="background:#F28A3C;color:#ffffff;padding:12px 24px;border-radius:10px;text-decoration:none;font-weight:700;display:inline-block;">Responder por WhatsApp</a>'
		. '</p>'
		. '</td></tr>'
		. '<tr><td style="padding:16px 32px;background:#F8F6F2;font-size:12px;color:#5B5873;">Enviado desde el formulario de asesoría de foreverinterstudies.com</td></tr>'
		. '</table></td></tr></table></body></html>';

	wp_mail(
		FIS_EMAIL,
		$asunto,
		$cuerpo,
		array(
			'Content-Type: text/html; charset=UTF-8',
			'Reply-To: ' . $datos['correo'],
		)
	);
}

/**
 * Honeypot + trampa de tiempo. Devuelve true si la petición huele a bot.
 * Cuando el honeypot se disparó, el llamador debe responder como éxito
 * (sin enviar el correo) para no delatar el filtro.
 */
function fis_asesoria_es_honeypot(): bool {
	return ! empty( $_POST['fis_web'] );
}

function fis_asesoria_fallo_trampa_tiempo(): bool {
	$enviado_en = isset( $_POST['fis_ts'] ) ? (int) $_POST['fis_ts'] : 0;
	return $enviado_en <= 0 || ( time() - $enviado_en ) < 3;
}

/**
 * Envío con recarga de página (sin JS), vía admin-post.
 */
function fis_handle_asesoria_form(): void {
	$volver = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	if (
		! isset( $_POST['fis_asesoria_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fis_asesoria_nonce'] ) ), 'fis_asesoria' )
	) {
		wp_safe_redirect( add_query_arg( 'asesoria', 'error', $volver ) );
		exit;
	}

	if ( fis_asesoria_es_honeypot() ) {
		wp_safe_redirect( add_query_arg( 'asesoria', 'ok', home_url( '/#formulario' ) ) );
		exit;
	}

	if ( fis_asesoria_fallo_trampa_tiempo() ) {
		wp_safe_redirect( add_query_arg( 'asesoria', 'error', $volver ) );
		exit;
	}

	$datos   = fis_asesoria_leer_datos();
	$errores = fis_asesoria_validar( $datos );

	if ( ! empty( $errores ) ) {
		wp_safe_redirect( add_query_arg( 'asesoria', 'error', $volver ) );
		exit;
	}

	fis_asesoria_enviar_correo( $datos );

	wp_safe_redirect( home_url( '/?asesoria=ok#formulario' ) );
	exit;
}
add_action( 'admin_post_fis_asesoria', 'fis_handle_asesoria_form' );
add_action( 'admin_post_nopriv_fis_asesoria', 'fis_handle_asesoria_form' );

/**
 * Envío por AJAX (con JS): responde JSON con éxito o errores por campo.
 */
function fis_ajax_asesoria(): void {
	if (
		! isset( $_POST['fis_asesoria_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fis_asesoria_nonce'] ) ), 'fis_asesoria' )
	) {
		wp_send_json_error( array( 'mensaje' => 'Tu sesión expiró. Recarga la página e inténtalo de nuevo.' ) );
	}

	if ( fis_asesoria_es_honeypot() ) {
		wp_send_json_success();
	}

	if ( fis_asesoria_fallo_trampa_tiempo() ) {
		wp_send_json_error( array( 'mensaje' => 'No pudimos enviar el formulario. Inténtalo de nuevo.' ) );
	}

	$datos   = fis_asesoria_leer_datos();
	$errores = fis_asesoria_validar( $datos );

	if ( ! empty( $errores ) ) {
		wp_send_json_error( array( 'errores' => $errores ) );
	}

	fis_asesoria_enviar_correo( $datos );

	wp_send_json_success();
}
add_action( 'wp_ajax_fis_asesoria', 'fis_ajax_asesoria' );
add_action( 'wp_ajax_nopriv_fis_asesoria', 'fis_ajax_asesoria' );
