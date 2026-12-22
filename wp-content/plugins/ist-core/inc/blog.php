<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** En las entradas solo están los bloques que el diseño del blog cubre. */
add_filter(
	'allowed_block_types_all',
	static function ( $bloques, WP_Block_Editor_Context $contexto ) {
		if ( 'post' !== ( $contexto->post->post_type ?? '' ) ) {
			return $bloques;
		}

		return array(
			'core/paragraph',
			'core/heading',
			'core/list',
			'core/list-item',
			'core/image',
			'core/quote',
			'core/table',
			'core/buttons',
			'core/button',
			'core/separator',
			'core/details',
			'core/embed',
		);
	},
	10,
	2
);

// El H1 es el título de la entrada: dentro del texto se elige de H2 a H4.
add_filter(
	'register_block_type_args',
	static function ( array $args, string $nombre ): array {
		if ( 'core/heading' === $nombre && isset( $args['attributes']['levelOptions'] ) ) {
			$args['attributes']['levelOptions']['default'] = array( 2, 3, 4 );
		}

		return $args;
	},
	10,
	2
);
