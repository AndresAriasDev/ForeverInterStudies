<?php
/**
 * Datos de contacto confirmados. Un solo lugar para header, footer,
 * botón flotante y formulario.
 *
 * @package interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const IST_EMAIL    = 'info@interstudiescultural.com';
const IST_WHATSAPP = '593989540146';
const IST_WHATSAPP_VISIBLE = '+593 98 954 0146';
const IST_DIRECCION = 'Av. Francisco de Orellana, Edificio Torre Millenium, piso 9, oficina 906';
const IST_MAPA_URL = 'https://maps.app.goo.gl/bFNfBxNai7Z4YkJL9';

/** Mensaje que se escribe solo en WhatsApp, según la página que se está viendo. */
function ist_whatsapp_mensaje(): string {
	$id      = is_singular() ? get_queried_object_id() : 0;
	$mensaje = '';
	if ( is_singular( array( 'programa', 'destino' ) ) ) {
		$mensaje = (string) ist_meta( 'ist_whatsapp', $id ) ?: ist_general( 'whatsapp_' . get_post_type( $id ) );
	} elseif ( is_singular( 'post' ) ) {
		$mensaje = ist_general( 'whatsapp_articulo' );
	} elseif ( ist_es_nosotros() ) {
		$mensaje = ist_general( 'nosotros_oficina_mensaje' );
	} elseif ( ist_es_contacto() ) {
		$mensaje = ist_general( 'contacto_mensaje' );
	} elseif ( ist_es_gracias() ) {
		$mensaje = ist_general( 'gracias_mensaje' );
	}
	$nombre = $id ? html_entity_decode( (string) get_post_field( 'post_title', $id, 'raw' ), ENT_QUOTES, 'UTF-8' ) : '';

	return trim( str_replace( array( '{programa}', '{pais}', '{país}', '{articulo}' ), $nombre, $mensaje ?: ist_general( 'whatsapp_general' ) ) );
}

function ist_whatsapp_url(): string {
	$mensaje = ist_whatsapp_mensaje();

	return 'https://wa.me/' . IST_WHATSAPP . ( '' !== $mensaje ? '?text=' . rawurlencode( $mensaje ) : '' );
}
