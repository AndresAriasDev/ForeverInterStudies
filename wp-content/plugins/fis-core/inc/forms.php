<?php
/**
 * Formulario de asesoría gratuita (temporal): envío por admin-post.
 * Antispam sin CAPTCHA: honeypot + trampa de tiempo.
 *
 * @package fis-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fis_handle_asesoria_form(): void {
	$volver = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	if (
		! isset( $_POST['fis_asesoria_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fis_asesoria_nonce'] ) ), 'fis_asesoria' )
	) {
		wp_safe_redirect( add_query_arg( 'asesoria', 'error', $volver ) );
		exit;
	}

	// Honeypot: un bot rellena este campo oculto; se descarta en silencio.
	if ( ! empty( $_POST['fis_web'] ) ) {
		wp_safe_redirect( add_query_arg( 'asesoria', 'ok', home_url( '/#formulario' ) ) );
		exit;
	}

	// Trampa de tiempo: un humano tarda más de 3 segundos en llenar el formulario.
	$enviado_en = isset( $_POST['fis_ts'] ) ? (int) $_POST['fis_ts'] : 0;
	if ( $enviado_en <= 0 || ( time() - $enviado_en ) < 3 ) {
		wp_safe_redirect( add_query_arg( 'asesoria', 'error', $volver ) );
		exit;
	}

	$nombres   = sanitize_text_field( wp_unslash( $_POST['fis_nombres'] ?? '' ) );
	$apellidos = sanitize_text_field( wp_unslash( $_POST['fis_apellidos'] ?? '' ) );
	$celular   = sanitize_text_field( wp_unslash( $_POST['fis_celular'] ?? '' ) );
	$correo    = sanitize_email( wp_unslash( $_POST['fis_correo'] ?? '' ) );
	$programa  = sanitize_text_field( wp_unslash( $_POST['fis_programa'] ?? '' ) );
	$mensaje   = sanitize_textarea_field( wp_unslash( $_POST['fis_mensaje'] ?? '' ) );
	$acepta    = ! empty( $_POST['fis_acepta'] );

	if ( '' === $nombres || '' === $apellidos || '' === $celular || ! is_email( $correo ) || ! $acepta ) {
		wp_safe_redirect( add_query_arg( 'asesoria', 'error', $volver ) );
		exit;
	}

	$asunto = 'Nueva solicitud de asesoría — ' . $nombres . ' ' . $apellidos;
	$cuerpo = implode(
		"\n",
		array(
			'Nombres: ' . $nombres,
			'Apellidos: ' . $apellidos,
			'Celular / WhatsApp: ' . $celular,
			'Correo: ' . $correo,
			'Programa de interés: ' . ( '' !== $programa ? $programa : 'No especificado' ),
			'Mensaje: ' . ( '' !== $mensaje ? $mensaje : '—' ),
		)
	);

	wp_mail( FIS_EMAIL, $asunto, $cuerpo, array( 'Reply-To: ' . $correo ) );

	wp_safe_redirect( home_url( '/?asesoria=ok#formulario' ) );
	exit;
}
add_action( 'admin_post_fis_asesoria', 'fis_handle_asesoria_form' );
add_action( 'admin_post_nopriv_fis_asesoria', 'fis_handle_asesoria_form' );
