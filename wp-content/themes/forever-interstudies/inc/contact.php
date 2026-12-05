<?php
/**
 * Datos de contacto confirmados. Un solo lugar para header, footer,
 * botón flotante y formulario.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const FIS_EMAIL    = 'interstudies.cultural@gmail.com';
const FIS_WHATSAPP = '593989540146';
const FIS_MAPA_URL = 'https://maps.app.goo.gl/bFNfBxNai7Z4YkJL9';

function fis_whatsapp_url( string $mensaje = '' ): string {
	$url = 'https://wa.me/' . FIS_WHATSAPP;
	if ( '' !== $mensaje ) {
		$url .= '?text=' . rawurlencode( $mensaje );
	}
	return $url;
}
