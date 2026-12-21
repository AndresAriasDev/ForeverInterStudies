<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_datos_campos(): array {
	return ist_datos_generales() + ist_datos_programas();
}

function ist_datos_generales(): array {
	return array(
		'Cómo te acompañamos (sale en todos los programas)' => array(
			'acompanamos_titulo' => array( 'Título', 'texto', 'Cómo te acompañamos' ),
			'acompanamos_texto'  => array( 'Descripción', 'parrafo', 'Cinco pasos claros, de la primera conversación al día del viaje.' ),
			'acompanamos_pasos'  => array( 'Pasos: uno por línea, con el título, dos puntos y la explicación', 'parrafo', "Asesoría personalizada: Conversamos sobre lo que quieres lograr.\nEvaluación de perfil: Revisamos tu perfil académico, tu nivel de idioma y tus objetivos.\nElección del programa ideal: Te proponemos el programa y destino que mejor encajen contigo.\nProceso de aplicación y visa: Te acompañamos con la postulación, los documentos y la visa. La decisión final es del consulado.\nPreparación antes del viaje: Te orientamos para que llegues listo a tu destino y seguimos en contacto durante tu estadía." ),
		),
		'Preguntas frecuentes (las preguntas se escriben en cada página)' => array(
			'faq_titulo' => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Lo que necesitas saber *antes de irte*' ),
		),
		'Sección del formulario (el código de Zoho se pega en Formularios)' => array(
			'asesoria_etiqueta' => array( 'Etiqueta', 'texto', 'Asesoría gratuita' ),
			'asesoria_titulo'   => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Tu próximo destino *empieza aquí*' ),
			'asesoria_texto'    => array( 'Descripción', 'parrafo', 'Déjanos tus datos y uno de nuestros asesores se comunicará contigo.' ),
			'asesoria_pasos'    => array( 'Pasos: uno por línea, con el título, dos puntos y la explicación', 'parrafo', "Déjanos tus datos: Completa el formulario, solo toma un momento.\nUn asesor te escribe: Te contactamos por WhatsApp o correo.\nEliges tu programa: Te orientamos hacia tu destino ideal." ),
			'asesoria_tarjeta'  => array( 'Título sobre el formulario', 'texto', 'Solicita tu asesoría gratuita' ),
		),
		'Página Destinos' => array(
			'destinos_titulo'        => array( 'Título', 'texto', 'Países para estudiar y trabajar en el extranjero' ),
			'destinos_texto'         => array( 'Texto', 'parrafo', 'A veces primero eliges el país y después el programa. Mira qué puedes hacer en cada uno y cuál va con tu idioma, tu presupuesto y tu plan.' ),
		),
	);
}

function ist_datos_programas(): array {
	$etapas = array(
		array( 'Terminé el colegio', 'Estudia tu carrera en España, aprende un idioma o vive un año con una familia anfitriona.', 'pregrados,idiomas,au-pair' ),
		array( 'Estoy en la universidad', 'Usa tus vacaciones para trabajar en Estados Unidos, o haz una pasantía pagada en tu área.', 'work-and-travel,camp-counselor,pasantias-pagadas' ),
		array( 'Ya me gradué', 'Especialízate fuera del país o suma experiencia internacional a tu hoja de vida.', 'maestrias,diplomados,pasantias-pagadas' ),
		array( 'Quiero aprender un idioma', 'Inglés en seis países o alemán en Alemania, desde 3 meses según el destino.', 'idiomas' ),
	);
	$campos_etapas = array(
		'programas_etapas_titulo' => array( 'Título (entre asteriscos va resaltado)', 'texto', '¿En qué *etapa estás*?' ),
		'programas_etapas_texto'  => array( 'Descripción', 'parrafo', 'No tienes que conocer todos los programas. Empieza por tu momento y te decimos cuáles van contigo.' ),
	);
	foreach ( $etapas as $i => list( $titulo, $texto, $programas ) ) {
		$n = $i + 1;
		$campos_etapas[ "programas_etapa_{$n}_titulo" ]    = array( "Etapa {$n}", 'texto', $titulo, 'Si la dejas vacía, esta etapa no sale.' );
		$campos_etapas[ "programas_etapa_{$n}_texto" ]     = array( "Etapa {$n}: descripción", 'parrafo', $texto );
		$campos_etapas[ "programas_etapa_{$n}_programas" ] = array( "Etapa {$n}: programas que recomiendas", 'programas', $programas );
	}

	return array(
		'Portada' => array(
			'programas_foto'     => array( 'Fotos de fondo (hasta 6)', 'fotos', '', 'Cambian solas cada 6 segundos, en este orden; el texto no cambia. Con una sola foto, el fondo queda fijo; sin fotos, sale azul. Usa fotos horizontales, de 1600 px de ancho o más, con la persona a la derecha: el texto va a la izquierda.' ),
			'programas_etiqueta' => array( 'Etiqueta', 'texto', 'Asesoría gratuita desde Guayaquil' ),
			'programas_titulo'   => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Programas para estudiar y trabajar *en el extranjero*' ),
			'programas_texto'    => array( 'Texto', 'parrafo', 'Ocho programas, nueve países y una pregunta para empezar: ¿qué quieres lograr? Compara duración, edad e idioma, y elige con calma.' ),
			'programas_boton'    => array( 'Botón que lleva al formulario', 'texto', 'Quiero asesoría', 'De 2 a 4 palabras, para que quede en una línea. Sale también en el aviso que va después de los programas.' ),
			'programas_datos'    => array( 'Datos debajo de los botones: uno por línea', 'parrafo', "8 programas\n9 destinos\nGuía con documentos y visa", 'Si la línea empieza con un número, sale destacado. Las demás llevan un ícono. Quedan mejor tres datos cortos.' ),
		),
		'Según la etapa' => $campos_etapas,
		'Programas (cada tarjeta se edita en la ficha de su programa)' => array(
			'programas_estudiar_titulo' => array( 'Grupo para estudiar: título', 'texto', 'Programas para *estudiar*' ),
			'programas_estudiar_texto'  => array( 'Grupo para estudiar: descripción', 'parrafo', 'Un idioma, un diplomado, una carrera completa o un posgrado. Elige según lo que ya estudiaste y el tiempo que tienes.' ),
			'programas_trabajar_titulo' => array( 'Grupo para trabajar: título', 'texto', 'Programas para *trabajar y hacer prácticas*' ),
			'programas_trabajar_texto'  => array( 'Grupo para trabajar: descripción', 'parrafo', 'Gana experiencia y usa el idioma todos los días: en un trabajo de temporada, en una pasantía de tu área o con una familia anfitriona.' ),
			'programas_duda_titulo'     => array( 'Aviso después de los programas: título', 'texto', '¿Todavía no sabes qué elegir?' ),
			'programas_duda_texto'      => array( 'Aviso después de los programas: texto', 'parrafo', 'Cuéntanos qué quieres lograr y te mostramos dos o tres opciones para comparar. La asesoría es gratuita.' ),
		),
		'Por qué InterStudies' => array(
			'programas_porque_foto'   => array( 'Foto', 'foto', '' ),
			'programas_porque_titulo' => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Por qué elegir *InterStudies*' ),
			'programas_porque_texto'  => array( 'Descripción', 'parrafo', 'Irte a otro país es una decisión grande, para ti y para tu familia. La tomas mejor con información clara y alguien que responda tus preguntas.' ),
			'programas_porque_lista'  => array( 'Razones: una por línea, con el título, dos puntos y la explicación', 'parrafo', "Primero tú, después el programa: Revisamos tu perfil, tu nivel de idioma y tu presupuesto antes de recomendarte una opción.\nComparas todo en un solo lugar: Ocho programas y nueve destinos. Si uno no va contigo, vemos otro sin empezar de cero.\nSabes qué te van a pedir: Te explicamos requisitos, documentos y tiempos desde el inicio, para que te prepares con calma.\nNo haces los trámites a ciegas: Te guiamos con la aplicación y la visa. La decisión final es del consulado, y nuestro trabajo es que llegues bien preparado.\nSeguimos cuando ya viajaste: Te acompañamos antes del viaje y durante tu estadía." ),
		),
		'Preguntas frecuentes' => array(
			'programas_faq' => array( 'Una por línea: la pregunta con sus signos y, seguida, la respuesta', 'parrafo', "¿La asesoría tiene costo? No. La asesoría para conocer los programas y saber cuáles van contigo es gratuita y no te compromete a contratar.\n¿Cuánto cuesta estudiar o trabajar en el extranjero? Depende del programa, el país, la duración y el alojamiento. En tu asesoría revisamos la opción que te interesa, qué incluye y qué respaldo económico te van a pedir.\n¿Necesito hablar inglés? No siempre. En los cursos de idiomas de destinos como Australia o Canadá puedes empezar sin nivel previo. Work and Travel, Au Pair y las pasantías en Estados Unidos piden un nivel intermedio.\n¿Me ayudan con la visa? Sí. Te explicamos los requisitos y te guiamos con los documentos y la entrevista, cuando aplica. La aprobación la decide el consulado o la embajada.\n¿Puedo trabajar mientras estudio? En algunos destinos sí, según el tipo de visa y el límite de horas de cada país. Australia es una de las opciones para estudiar inglés y trabajar.\n¿Desde qué edad puedo aplicar? Desde los 18 años. Algunos programas tienen edad máxima: Work and Travel hasta 27, Au Pair hasta 25 o 26 y las pasantías en Estados Unidos hasta 34.\n¿Con cuánto tiempo debo empezar? Con varios meses de anticipación. Hay programas con temporada o con una sola inscripción al año, como los pregrados en España, de febrero a abril.\n¿Y si todavía no sé qué programa elegir? Para eso es la asesoría. Nos cuentas qué quieres lograr y te mostramos dos o tres opciones para comparar." ),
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

function ist_sanear_dato( string $tipo, $valor ): string {
	if ( 'programas' === $tipo ) {
		return implode( ',', array_filter( array_map( 'sanitize_title', is_array( $valor ) ? $valor : explode( ',', (string) $valor ) ) ) );
	}
	if ( 'fotos' === $tipo ) {
		return implode( ',', array_slice( array_unique( array_filter( array_map( 'absint', is_array( $valor ) ? $valor : explode( ',', (string) $valor ) ) ) ), 0, 6 ) );
	}
	$valor = is_scalar( $valor ) ? (string) $valor : '';
	if ( 'foto' === $tipo ) {
		return absint( $valor ) ? (string) absint( $valor ) : '';
	}

	return 'parrafo' === $tipo ? sanitize_textarea_field( $valor ) : sanitize_text_field( $valor );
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
				// Cada pantalla envía solo sus campos: los de la otra conservan lo guardado.
				'sanitize_callback' => static function ( $valor ) {
					$valor = (array) $valor;
					$out   = (array) get_option( 'ist_datos', array() );
					foreach ( ist_datos_campos() as $campos ) {
						foreach ( $campos as $clave => $campo ) {
							if ( array_key_exists( $clave, $valor ) ) {
								$out[ $clave ] = ist_sanear_dato( $campo[1], $valor[ $clave ] );
							}
						}
					}
					return array_intersect_key( $out, array_merge( ...array_values( ist_datos_campos() ) ) );
				},
			)
		);
	}
);

function ist_pintar_dato( string $clave, array $campo ): void {
	$id     = 'ist-dato-' . $clave;
	$nombre = 'ist_datos[' . $clave . ']';
	$valor  = ist_dato( $clave );
	echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $campo[0] ) . '</label></th><td>';
	switch ( $campo[1] ) {
		case 'parrafo':
			$filas = max( 3, min( 16, 2 * substr_count( $valor, "\n" ) + 2 ) );
			echo '<textarea class="large-text" rows="' . (int) $filas . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '">' . esc_textarea( $valor ) . '</textarea>';
			break;
		case 'foto':
			echo '<div style="width: 190px">';
			ist_pintar_selector_foto( $nombre, (int) $valor, $campo[0] );
			echo '</div>';
			break;
		case 'fotos':
			$fotos = array_map( 'intval', explode( ',', $valor ) );
			echo '<div class="ist-fotos__grilla">';
			for ( $n = 0; $n < 6; $n++ ) {
				ist_pintar_selector_foto( $nombre . '[]', $fotos[ $n ] ?? 0, 'Foto ' . ( $n + 1 ) );
			}
			echo '</div>';
			break;
		case 'programas':
			echo '<input type="hidden" name="' . esc_attr( $nombre ) . '" value="">';
			foreach ( get_posts( array( 'post_type' => 'programa', 'post_parent' => 0, 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $p ) {
				echo '<label class="ist-campo__check"><input type="checkbox" name="' . esc_attr( $nombre ) . '[]" value="' . esc_attr( $p->post_name ) . '"' . checked( in_array( $p->post_name, explode( ',', $valor ), true ), true, false ) . '> ' . esc_html( $p->post_title ) . '</label>';
			}
			break;
		default:
			echo '<input class="large-text" type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( $valor ) . '">';
	}
	if ( ! empty( $campo[3] ) ) {
		echo '<p class="description">' . esc_html( $campo[3] ) . '</p>';
	}
	echo '</td></tr>';
}

function ist_pintar_datos( string $titulo, array $grupos ): void {
	echo '<div class="wrap"><h1>' . esc_html( $titulo ) . '</h1>';
	settings_errors();
	echo '<form method="post" action="options.php">';
	settings_fields( 'ist_datos' );
	foreach ( $grupos as $grupo => $campos ) {
		echo '<h2>' . esc_html( $grupo ) . '</h2><table class="form-table" role="presentation">';
		foreach ( $campos as $clave => $campo ) {
			ist_pintar_dato( $clave, $campo );
		}
		echo '</table>';
	}
	submit_button( 'Guardar cambios' );
	echo '</form></div>';
}

add_action(
	'admin_menu',
	static function () {
		$generales = static fn() => ist_pintar_datos( 'Datos generales', ist_datos_generales() );
		add_menu_page( 'Datos generales', 'InterStudies', 'edit_pages', 'ist-datos', $generales, 'dashicons-admin-site-alt3', 19 );
		add_submenu_page( 'ist-datos', 'Datos generales', 'Datos generales', 'edit_pages', 'ist-datos', $generales );
		$pagina = add_submenu_page( 'ist-datos', 'Página Programas', 'Página Programas', 'edit_pages', 'ist-datos-programas', static fn() => ist_pintar_datos( 'Página Programas', ist_datos_programas() ) );
		add_action( "admin_print_styles-{$pagina}", 'ist_cargar_campos' );
	}
);
