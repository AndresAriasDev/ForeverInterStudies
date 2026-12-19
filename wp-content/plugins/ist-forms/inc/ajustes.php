<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_forms_ajustes(): array {
	return array(
		'correos'             => array( 'Correos que reciben las solicitudes (separados por coma)', 'texto', defined( 'IST_EMAIL' ) ? IST_EMAIL : get_option( 'admin_email' ) ),
		'consentimiento'      => array( 'Texto de la casilla obligatoria', 'texto', 'Acepto que InterStudies use mis datos para contactarme.' ),
		'exito_titulo'        => array( 'Mensaje al enviar: título', 'texto', '¡Listo! Recibimos tus datos' ),
		'exito_texto'         => array( 'Mensaje al enviar: texto', 'parrafo', 'Un asesor te escribirá por WhatsApp o correo.' ),
		'error'               => array( 'Mensaje si algo falla', 'parrafo', 'No pudimos enviar tus datos. Inténtalo otra vez o escríbenos por WhatsApp.' ),
		'gracias'             => array( 'Página de gracias (opcional; si eliges una, reemplaza al mensaje)', 'pagina', '0' ),
		'confirmacion'        => array( 'Enviar un correo de confirmación a la persona', 'casilla', '1' ),
		'confirmacion_asunto' => array( 'Correo de confirmación: asunto', 'texto', 'Recibimos tu solicitud de asesoría' ),
		'confirmacion_texto'  => array( 'Correo de confirmación: texto', 'parrafo', "Hola:\n\nRecibimos tu solicitud de asesoría gratuita. Un asesor de InterStudies te escribirá por WhatsApp o correo.\n\nSi no hiciste esta solicitud, puedes ignorar este mensaje." ),
	);
}

function ist_forms_ajuste( string $clave ): string {
	$guardados = (array) get_option( 'ist_forms', array() );

	return (string) ( $guardados[ $clave ] ?? ist_forms_ajustes()[ $clave ][2] );
}

function ist_forms_correos( string $lista ): array {
	return array_values( array_filter( array_map( 'sanitize_email', explode( ',', $lista ) ), 'is_email' ) );
}

add_filter( 'option_page_capability_ist_forms', static fn() => 'edit_pages' );

add_action(
	'admin_init',
	static function () {
		register_setting(
			'ist_forms',
			'ist_forms',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $valor ): array {
					$out = array();
					foreach ( ist_forms_ajustes() as $clave => $campo ) {
						$v             = (string) ( $valor[ $clave ] ?? '' );
						$out[ $clave ] = match ( $campo[1] ) {
							'parrafo' => sanitize_textarea_field( $v ),
							'pagina'  => (string) absint( $v ),
							'casilla' => '' === $v ? '' : '1',
							default   => sanitize_text_field( $v ),
						};
					}
					$correos = ist_forms_correos( $out['correos'] );
					if ( ! $correos ) {
						add_settings_error( 'ist_forms', 'correos', 'Escribe al menos un correo válido. Se mantuvo el anterior.' );
						$correos = ist_forms_correos( ist_forms_ajuste( 'correos' ) );
					}
					$out['correos'] = implode( ', ', $correos );

					return $out;
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	static function () {
		add_submenu_page( 'edit.php?post_type=ist_solicitud', 'Ajustes de formularios', 'Ajustes', 'edit_pages', 'ist-forms', 'ist_forms_pantalla_ajustes' );
	}
);

function ist_forms_pantalla_ajustes(): void {
	echo '<div class="wrap"><h1>Ajustes de formularios</h1>';
	settings_errors();
	echo '<form method="post" action="options.php">';
	settings_fields( 'ist_forms' );
	echo '<table class="form-table" role="presentation">';
	foreach ( ist_forms_ajustes() as $clave => $campo ) {
		$id     = 'ist-forms-' . $clave;
		$nombre = 'ist_forms[' . $clave . ']';
		$valor  = ist_forms_ajuste( $clave );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $campo[0] ) . '</label></th><td>';
		switch ( $campo[1] ) {
			case 'parrafo':
				echo '<textarea class="large-text" rows="5" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '">' . esc_textarea( $valor ) . '</textarea>';
				break;
			case 'casilla':
				echo '<input type="checkbox" value="1" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '"' . checked( $valor, '1', false ) . '>';
				break;
			case 'pagina':
				wp_dropdown_pages( array( 'id' => $id, 'name' => $nombre, 'selected' => (int) $valor, 'show_option_none' => 'Ninguna: mostrar el mensaje', 'option_none_value' => '0' ) );
				break;
			default:
				echo '<input class="large-text" type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( $valor ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
	submit_button( 'Guardar cambios' );
	echo '</form></div>';
}
