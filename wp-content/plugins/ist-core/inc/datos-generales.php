<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_datos_campos(): array {
	return array(
		'Cómo te acompañamos (sale en todos los programas)' => array(
			'acompanamos_titulo' => array( 'Título', 'texto', 'Cómo te acompañamos' ),
			'acompanamos_texto'  => array( 'Descripción', 'parrafo', 'Cinco pasos claros, de la primera conversación al día del viaje.' ),
			'acompanamos_pasos'  => array( 'Pasos: uno por línea, con el título, dos puntos y la explicación', 'parrafo', "Asesoría personalizada: Conversamos sobre lo que quieres lograr.\nEvaluación de perfil: Revisamos tu perfil académico, tu nivel de idioma y tus objetivos.\nElección del programa ideal: Te proponemos el programa y destino que mejor encajen contigo.\nProceso de aplicación y visa: Te acompañamos con la postulación, los documentos y la visa. La decisión final es del consulado.\nPreparación antes del viaje: Te orientamos para que llegues listo a tu destino y seguimos en contacto durante tu estadía." ),
		),
		'Preguntas frecuentes (las preguntas se escriben en cada página)' => array(
			'faq_titulo'     => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Lo que necesitas saber *antes de irte*' ),
			'faq_duda'       => array( 'Invitación: frase corta', 'texto', '¿Tu duda no está aquí?' ),
			'faq_invitacion' => array( 'Invitación: título', 'texto', 'Cuéntanos tu caso y te orientamos gratis.' ),
			'faq_boton'      => array( 'Invitación: botón (baja al formulario)', 'texto', 'Escríbenos tu duda' ),
		),
		'Formulario de asesoría (sale en programas y destinos)' => array(
			'asesoria_etiqueta' => array( 'Etiqueta', 'texto', 'Asesoría gratuita' ),
			'asesoria_titulo'   => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Tu próximo destino *empieza aquí*' ),
			'asesoria_texto'    => array( 'Descripción', 'parrafo', 'Déjanos tus datos y uno de nuestros asesores se comunicará contigo.' ),
			'asesoria_pasos'    => array( 'Pasos: uno por línea, con el título, dos puntos y la explicación', 'parrafo', "Déjanos tus datos: Completa el formulario, solo toma un momento.\nUn asesor te escribe: Te contactamos por WhatsApp o correo.\nEliges tu programa: Te orientamos hacia tu destino ideal." ),
			'asesoria_tarjeta'  => array( 'Formulario: título', 'texto', 'Solicita tu asesoría gratuita' ),
			'asesoria_boton'    => array( 'Formulario: botón', 'texto', 'Solicita tu asesoría gratuita' ),
		),
		'Página Programas' => array(
			'programas_titulo' => array( 'Título', 'texto', 'Programas para estudiar y trabajar en el extranjero' ),
			'programas_texto'  => array( 'Texto', 'parrafo', 'Ocho programas, nueve países y una pregunta para empezar: ¿qué quieres lograr? Compara duración, edad e idioma, y elige con calma.' ),
		),
		'Página Destinos' => array(
			'destinos_titulo'        => array( 'Título', 'texto', 'Países para estudiar y trabajar en el extranjero' ),
			'destinos_texto'         => array( 'Texto', 'parrafo', 'A veces primero eliges el país y después el programa. Mira qué puedes hacer en cada uno y cuál va con tu idioma, tu presupuesto y tu plan.' ),
		),
	);
}

function ist_dato( string $clave ): string {
	$guardados = get_option( 'ist_datos', array() );
	if ( is_array( $guardados ) && array_key_exists( $clave, $guardados ) ) {
		return (string) $guardados[ $clave ];
	}
	foreach ( ist_datos_campos() as $campos ) {
		if ( isset( $campos[ $clave ] ) ) {
			return $campos[ $clave ][2];
		}
	}
	return '';
}

add_filter( 'option_page_capability_ist_datos', static fn() => 'edit_pages' );

add_action(
	'admin_init',
	static function () {
		register_setting(
			'ist_datos',
			'ist_datos',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $valor ) {
					$out = array();
					foreach ( ist_datos_campos() as $campos ) {
						foreach ( $campos as $clave => $campo ) {
							$v           = (string) ( $valor[ $clave ] ?? '' );
							$out[ $clave ] = 'parrafo' === $campo[1] ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
						}
					}
					return $out;
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	static function () {
		add_menu_page(
			'Datos generales',
			'InterStudies',
			'edit_pages',
			'ist-datos',
			static function () {
				echo '<div class="wrap"><h1>Datos generales</h1>';
				settings_errors();
				echo '<form method="post" action="options.php">';
				settings_fields( 'ist_datos' );
				foreach ( ist_datos_campos() as $grupo => $campos ) {
					echo '<h2>' . esc_html( $grupo ) . '</h2><table class="form-table" role="presentation">';
					foreach ( $campos as $clave => $campo ) {
						$id = 'ist-dato-' . $clave;
						echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $campo[0] ) . '</label></th><td>';
						if ( 'parrafo' === $campo[1] ) {
							echo '<textarea class="large-text" rows="' . ( 'acompanamos_pasos' === $clave ? 10 : 4 ) . '" id="' . esc_attr( $id ) . '" name="ist_datos[' . esc_attr( $clave ) . ']">' . esc_textarea( ist_dato( $clave ) ) . '</textarea>';
						} else {
							echo '<input class="large-text" type="text" id="' . esc_attr( $id ) . '" name="ist_datos[' . esc_attr( $clave ) . ']" value="' . esc_attr( ist_dato( $clave ) ) . '">';
						}
						echo '</td></tr>';
					}
					echo '</table>';
				}
				submit_button( 'Guardar cambios' );
				echo '</form></div>';
			},
			'dashicons-admin-site-alt3',
			19
		);
	}
);
