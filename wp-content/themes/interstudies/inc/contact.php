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

function ist_whatsapp_url( string $mensaje = '' ): string {
	$url = 'https://wa.me/' . IST_WHATSAPP;
	if ( '' !== $mensaje ) {
		$url .= '?text=' . rawurlencode( $mensaje );
	}
	return $url;
}
