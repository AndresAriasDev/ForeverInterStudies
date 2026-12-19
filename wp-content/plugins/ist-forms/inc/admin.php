<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'manage_ist_solicitud_posts_columns',
	static fn( array $columnas ): array => array(
		'cb'           => $columnas['cb'] ?? '',
		'title'        => 'Nombre',
		'ist_contacto' => 'Contacto',
		'ist_interes'  => 'Programa y destino',
		'ist_estado'   => 'Estado',
		'date'         => 'Fecha',
	)
);

add_action(
	'manage_ist_solicitud_posts_custom_column',
	static function ( string $columna, int $id ): void {
		if ( 'ist_contacto' === $columna ) {
			$whatsapp = ist_forms_dato( $id, 'whatsapp' );
			$correo   = ist_forms_dato( $id, 'correo' );
			echo '<a href="' . esc_url( ist_forms_whatsapp_url( $whatsapp ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $whatsapp ) . '</a><br>';
			echo '<a href="' . esc_url( 'mailto:' . $correo ) . '">' . esc_html( $correo ) . '</a>';
		} elseif ( 'ist_interes' === $columna ) {
			echo esc_html( implode( ' · ', array_filter( array( ist_forms_dato( $id, 'programa' ), ist_forms_dato( $id, 'destino' ) ) ) ) );
		} elseif ( 'ist_estado' === $columna ) {
			$estado = ist_forms_dato( $id, 'estado' );
			echo 'nueva' === $estado ? '<strong>Nueva</strong>' : esc_html( ist_forms_estados()[ $estado ] ?? '' );
		}
	},
	10,
	2
);

add_filter(
	'post_row_actions',
	static function ( array $acciones, WP_Post $post ): array {
		if ( 'ist_solicitud' === $post->post_type ) {
			unset( $acciones['inline hide-if-no-js'], $acciones['view'] );
			if ( isset( $acciones['edit'] ) ) {
				$acciones['edit'] = '<a href="' . esc_url( get_edit_post_link( $post ) ) . '">Ver solicitud</a>';
			}
		}
		return $acciones;
	},
	10,
	2
);

add_filter(
	'bulk_actions-edit-ist_solicitud',
	static function ( array $acciones ): array {
		unset( $acciones['edit'] );
		return $acciones;
	}
);

function ist_forms_filtro( string $nombre ): string {
	return is_string( $_GET[ $nombre ] ?? null ) ? sanitize_text_field( wp_unslash( $_GET[ $nombre ] ) ) : '';
}

add_action(
	'restrict_manage_posts',
	static function ( string $tipo ): void {
		if ( 'ist_solicitud' !== $tipo ) {
			return;
		}
		$programas   = array_values( ist_forms_opciones( 'programa' ) );
		$programas[] = 'Todavía no sé';
		$filtros     = array(
			'ist_estado'   => array( 'Todos los estados', ist_forms_estados() ),
			'ist_programa' => array( 'Todos los programas', array_combine( $programas, $programas ) ),
		);
		foreach ( $filtros as $nombre => list( $todos, $opciones ) ) {
			echo '<select name="' . esc_attr( $nombre ) . '" aria-label="' . esc_attr( $todos ) . '"><option value="">' . esc_html( $todos ) . '</option>';
			foreach ( $opciones as $valor => $texto ) {
				echo '<option value="' . esc_attr( $valor ) . '"' . selected( ist_forms_filtro( $nombre ), $valor, false ) . '>' . esc_html( $texto ) . '</option>';
			}
			echo '</select>';
		}
	}
);

add_action(
	'manage_posts_extra_tablenav',
	static function ( string $lugar ): void {
		if ( 'top' === $lugar && 'ist_solicitud' === get_current_screen()?->post_type ) {
			echo '<div class="alignleft actions"><a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ist_exportar' ), 'ist_exportar' ) ) . '">Exportar todas (CSV)</a></div>';
		}
	}
);

add_action(
	'pre_get_posts',
	static function ( WP_Query $q ): void {
		if ( ! $q->is_main_query() || 'ist_solicitud' !== $q->get( 'post_type' ) ) {
			return;
		}
		$meta = array();
		foreach ( array( 'ist_estado', 'ist_programa' ) as $nombre ) {
			$valor = ist_forms_filtro( $nombre );
			if ( '' !== $valor ) {
				$meta[] = array( 'key' => '_' . $nombre, 'value' => $valor );
			}
		}
		if ( $meta ) {
			$q->set( 'meta_query', $meta );
		}
	}
);

add_action(
	'add_meta_boxes_ist_solicitud',
	static function (): void {
		remove_meta_box( 'submitdiv', 'ist_solicitud', 'side' );
		remove_meta_box( 'slugdiv', 'ist_solicitud', 'normal' );
		add_meta_box( 'ist-solicitud', 'Datos de la persona', 'ist_forms_caja_datos', 'ist_solicitud', 'normal', 'high' );
		add_meta_box( 'ist-estado', 'Seguimiento', 'ist_forms_caja_estado', 'ist_solicitud', 'side', 'high' );
	}
);

function ist_forms_caja_datos( WP_Post $post ): void {
	if ( ist_forms_dato( $post->ID, 'aviso_fallo' ) ) {
		echo '<div class="notice notice-warning inline"><p>El correo de aviso de esta solicitud no se pudo enviar.</p></div>';
	}
	echo '<table class="form-table" role="presentation">';
	foreach ( ist_forms_campos() as $campo => $etiqueta ) {
		$valor = ist_forms_dato( $post->ID, $campo );
		if ( '' === $valor ) {
			continue;
		}
		$url  = match ( $campo ) {
			'whatsapp' => ist_forms_whatsapp_url( $valor ),
			'correo'   => 'mailto:' . $valor,
			'pagina'   => $valor,
			default    => '',
		};
		$html = '' === $url ? esc_html( $valor ) : '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $valor ) . '</a>';
		echo '<tr><th scope="row">' . esc_html( $etiqueta ) . '</th><td>' . $html . '</td></tr>';
	}
	foreach ( ist_forms_extras( $post->ID ) as $etiqueta => $valor ) {
		echo '<tr><th scope="row">' . esc_html( $etiqueta ) . '</th><td>' . esc_html( $valor ) . '</td></tr>';
	}
	echo '<tr><th scope="row">Recibida</th><td>' . esc_html( get_the_date( 'd/m/Y H:i', $post ) ) . '</td></tr></table>';
}

function ist_forms_caja_estado( WP_Post $post ): void {
	wp_nonce_field( 'ist_estado', 'ist_estado_nonce' );
	echo '<p><label for="ist-estado-campo">Estado</label></p><p><select class="widefat" id="ist-estado-campo" name="ist_estado">';
	foreach ( ist_forms_estados() as $valor => $texto ) {
		echo '<option value="' . esc_attr( $valor ) . '"' . selected( ist_forms_dato( $post->ID, 'estado' ), $valor, false ) . '>' . esc_html( $texto ) . '</option>';
	}
	echo '</select></p>';
	submit_button( 'Guardar', 'primary', 'save', false );
	echo ' <a class="submitdelete" style="margin-left:12px" href="' . esc_url( (string) get_delete_post_link( $post ) ) . '">Mover a la papelera</a>';
}

add_action(
	'save_post_ist_solicitud',
	static function ( int $id ): void {
		$estado = sanitize_key( wp_unslash( $_POST['ist_estado'] ?? '' ) );
		if (
			isset( ist_forms_estados()[ $estado ] )
			&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ist_estado_nonce'] ?? '' ) ), 'ist_estado' )
			&& current_user_can( 'edit_post', $id )
		) {
			update_post_meta( $id, '_ist_estado', $estado );
		}
	}
);

add_action(
	'admin_menu',
	static function (): void {
		global $menu;
		if ( ! current_user_can( 'ist_solicitudes' ) ) {
			return;
		}
		$nuevas = ( new WP_Query( array( 'post_type' => 'ist_solicitud', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_ist_estado', 'meta_value' => 'nueva' ) ) )->found_posts;
		foreach ( $nuevas ? $menu : array() as $i => $item ) {
			if ( 'edit.php?post_type=ist_solicitud' === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod">' . (int) $nuevas . '</span>';
			}
		}
	},
	99
);

function ist_forms_celda( string $valor ): string {
	return preg_match( '/^[=+\-@\t\r]/', $valor ) ? "'" . $valor : $valor;
}

function ist_forms_csv( $salida ): void {
	fwrite( $salida, "\xEF\xBB\xBF" );
	$solicitudes = get_posts( array( 'post_type' => 'ist_solicitud', 'numberposts' => -1 ) );
	$extras      = array();
	foreach ( $solicitudes as $p ) {
		$extras += ist_forms_extras( $p->ID );
	}
	$extras = array_map( 'strval', array_keys( $extras ) );
	fputcsv( $salida, array_map( 'ist_forms_celda', array_merge( array( 'Fecha', 'Estado' ), array_values( ist_forms_campos() ), $extras ) ), ';', '"', '' );
	foreach ( $solicitudes as $p ) {
		$fila = array( get_the_date( 'Y-m-d H:i', $p ), ist_forms_estados()[ ist_forms_dato( $p->ID, 'estado' ) ] ?? '' );
		foreach ( array_keys( ist_forms_campos() ) as $campo ) {
			$fila[] = ist_forms_celda( ist_forms_dato( $p->ID, $campo ) );
		}
		$propios = ist_forms_extras( $p->ID );
		foreach ( $extras as $etiqueta ) {
			$fila[] = ist_forms_celda( (string) ( $propios[ $etiqueta ] ?? '' ) );
		}
		fputcsv( $salida, $fila, ';', '"', '' );
	}
}

add_action(
	'admin_post_ist_exportar',
	static function (): void {
		if ( ! current_user_can( 'ist_solicitudes' ) ) {
			wp_die( 'No tienes permiso para exportar solicitudes.', '', 403 );
		}
		check_admin_referer( 'ist_exportar' );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=UTF-8' );
		header( 'Content-Disposition: attachment; filename="solicitudes-' . wp_date( 'Y-m-d' ) . '.csv"' );
		ist_forms_csv( fopen( 'php://output', 'w' ) );
		exit;
	}
);
