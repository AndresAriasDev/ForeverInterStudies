<?php
/**
 * Campos personalizados (sin ACF), prefijo ist_.
 * Se registran con show_in_rest para poder editarlos desde el editor de bloques.
 *
 * @package ist-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_register_meta() {
	$can_edit = static function () {
		return current_user_can( 'edit_posts' );
	};

	$text = static function ( string $type = 'string', array $extra = array() ) use ( $can_edit ) {
		return array_merge(
			array(
				'type'              => $type,
				'single'            => true,
				'show_in_rest'      => true,
				'auth_callback'     => $can_edit,
			),
			$extra
		);
	};

	$list_of = static function ( array $items ) use ( $can_edit ) {
		return array(
			'type'          => 'array',
			'single'        => true,
			'auth_callback' => $can_edit,
			'show_in_rest'  => array(
				'schema' => array(
					'type'  => 'array',
					'items' => $items,
				),
			),
		);
	};

	$string_list = $list_of( array( 'type' => 'string' ) );

	/* ---------- Programa ---------- */
	$programa = array(
		'ist_destino'               => $text( 'integer', array( 'sanitize_callback' => 'absint' ) ),
		'ist_subtitulo'             => $text( 'string', array( 'sanitize_callback' => 'sanitize_text_field' ) ),
		'ist_duracion_min'          => $text( 'integer', array( 'sanitize_callback' => 'absint' ) ),
		'ist_duracion_unidad'       => $text( 'string', array( 'sanitize_callback' => 'sanitize_key' ) ), // semanas | meses | anios
		'ist_duracion_opciones'     => $text( 'string', array( 'sanitize_callback' => 'sanitize_text_field' ) ),
		'ist_duracion_extension'    => $text( 'string', array( 'sanitize_callback' => 'sanitize_text_field' ) ),
		'ist_temporada_inicio'      => $text( 'integer', array( 'sanitize_callback' => 'absint' ) ), // mes 1-12
		'ist_temporada_fin'         => $text( 'integer', array( 'sanitize_callback' => 'absint' ) ),
		'ist_edad_min'              => $text( 'integer', array( 'sanitize_callback' => 'absint' ) ),
		'ist_edad_max'              => $text( 'integer', array( 'sanitize_callback' => 'absint' ) ),
		'ist_idioma_nivel'          => $text( 'string', array( 'sanitize_callback' => 'sanitize_text_field' ) ),
		'ist_permite_trabajar'      => $text( 'string', array( 'sanitize_callback' => 'sanitize_key' ) ), // si | no | parcial
		'ist_vivir'                 => $string_list,
		'ist_incluye'               => $string_list,
		'ist_requisitos'            => $string_list,
		'ist_requisitos_migratorios' => $string_list,
		'ist_galeria'               => $list_of( array( 'type' => 'integer' ) ),
		'ist_faq'                   => $list_of(
			array(
				'type'       => 'object',
				'properties' => array(
					'pregunta'  => array( 'type' => 'string' ),
					'respuesta' => array( 'type' => 'string' ),
				),
			)
		),
	);

	foreach ( $programa as $key => $args ) {
		register_post_meta( 'programa', $key, $args );
	}

	/* ---------- Destino ---------- */
	$destino = array(
		'ist_bandera'  => $text( 'integer', array( 'sanitize_callback' => 'absint' ) ), // ID de imagen
		'ist_idioma'   => $text( 'string', array( 'sanitize_callback' => 'sanitize_text_field' ) ),
		'ist_moneda'   => $text( 'string', array( 'sanitize_callback' => 'sanitize_text_field' ) ),
		'ist_visa'     => $text( 'string', array( 'sanitize_callback' => 'sanitize_text_field' ) ),
		'ist_faq'      => $list_of(
			array(
				'type'       => 'object',
				'properties' => array(
					'pregunta'  => array( 'type' => 'string' ),
					'respuesta' => array( 'type' => 'string' ),
				),
			)
		),
	);

	foreach ( $destino as $key => $args ) {
		register_post_meta( 'destino', $key, $args );
	}
}
add_action( 'init', 'ist_register_meta' );
