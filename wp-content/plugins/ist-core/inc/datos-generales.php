<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Todos los campos de todas las pantallas, por clave. */
function ist_datos_campos(): array {
	return array_merge( ...array_values( ist_datos_generales() ), ...array_values( ist_datos_programas() ), ...array_values( ist_datos_destinos() ), ...array_values( ist_datos_nosotros() ), ...array_values( ist_datos_blog() ), ...array_values( ist_datos_contacto() ), ...array_values( ist_datos_gracias() ), ...array_values( ist_datos_error() ) );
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
			'asesoria_pasos'    => array( 'Pasos: uno por línea, con el título, dos puntos y la explicación', 'parrafo', "Déjanos tus datos: Completa el formulario, solo toma un momento.\nUn asesor te escribe: Te contactamos por WhatsApp o correo.\nEliges tu programa: Te orientamos hacia tu destino ideal." ),
			'asesoria_tarjeta'  => array( 'Título sobre el formulario', 'texto', 'Solicita tu asesoría gratuita' ),
		),
		'Mensajes de WhatsApp (se escriben solos al abrir el chat)' => array(
			'whatsapp_general'  => array( 'General', 'texto', 'Hola, InterStudies. Quiero información sobre sus programas en el extranjero.', 'Sale en el inicio, los listados, el blog y donde no haya otro mensaje. Los de Nosotros, Contacto y Gracias se cambian en sus pantallas.' ),
			'whatsapp_programa' => array( 'Desde un programa', 'texto', 'Hola, InterStudies. Me interesa el programa {programa} y quiero saber si cumplo los requisitos.', '{programa} se cambia solo por el nombre del programa. Para un mensaje distinto en uno, escríbelo en su ficha, pestaña Portada.' ),
			'whatsapp_destino'  => array( 'Desde un destino', 'texto', 'Hola, InterStudies. Quiero información sobre sus programas en {pais}.', '{pais} se cambia solo por el nombre del país. Para un mensaje distinto en uno, escríbelo en su ficha, pestaña Portada.' ),
			'whatsapp_articulo' => array( 'Desde un artículo del blog', 'texto', 'Hola, InterStudies. Leí "{articulo}" y quiero más información.', '{articulo} se cambia solo por el título del artículo.' ),
		),
	);
}

function ist_datos_programas(): array {
	return array(
		'Portada' => array(
			'programas_foto'     => array( 'Fotos de fondo (hasta 6)', 'fotos', '', 'Cambian solas cada 6 segundos, en este orden; el texto no cambia. Con una sola foto, el fondo queda fijo; sin fotos, sale azul. Usa fotos horizontales, de 1600 px de ancho o más, con la persona a la derecha: el texto va a la izquierda.' ),
			'programas_etiqueta' => array( 'Etiqueta', 'texto', 'Asesoría gratuita desde Guayaquil' ),
			'programas_titulo'   => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Programas para estudiar y trabajar *en el extranjero*' ),
			'programas_texto'    => array( 'Texto', 'parrafo', 'Ocho programas, nueve países y una pregunta para empezar: ¿qué quieres lograr? Mira a dónde te lleva cada programa y elige con calma.' ),
			'programas_boton'    => array( 'Botón que lleva al formulario', 'texto', 'Quiero asesoría', 'De 2 a 4 palabras, para que quede en una línea.' ),
			'programas_datos'    => array( 'Datos debajo de los botones: uno por línea', 'parrafo', "8 programas\n9 destinos\nGuía con documentos y visa", 'Si la línea empieza con un número, sale destacado. Las demás llevan un ícono. Quedan mejor tres datos cortos.' ),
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

function ist_datos_destinos(): array {
	return array(
		'Portada' => array(
			'destinos_foto'     => array( 'Fotos de fondo (hasta 6)', 'fotos', '', 'Cambian solas cada 6 segundos, en este orden; el texto no cambia. Si no eliges ninguna, salen las fotos de los primeros países. Usa fotos horizontales, de 1600 px de ancho o más: el texto va a la izquierda.' ),
			'destinos_etiqueta' => array( 'Etiqueta', 'texto', 'Asesoría gratuita desde Guayaquil' ),
			'destinos_titulo'   => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Países para estudiar y trabajar *en el extranjero*' ),
			'destinos_texto'    => array( 'Texto', 'parrafo', 'Elige primero el país y después el programa. Mira cuál va con tu idioma, tu presupuesto y tu plan.' ),
			'destinos_boton'    => array( 'Botón que lleva al formulario', 'texto', 'Quiero asesoría', 'De 2 a 4 palabras, para que quede en una línea.' ),
			'destinos_datos'    => array( 'Datos debajo de los botones: uno por línea', 'parrafo', "9 destinos\n8 programas", 'Si la línea empieza con un número, sale destacado. Las demás llevan un ícono.' ),
		),
		'Países (las tarjetas salen solas: foto y frase se cambian en la ficha de cada destino)' => array(
			'destinos_lista_titulo' => array( 'Título (entre asteriscos va resaltado)', 'texto', '¿A qué país *quieres ir*?' ),
			'destinos_lista_texto'  => array( 'Descripción', 'parrafo', 'Entra en el que más te llame y mira qué puedes estudiar o en qué puedes trabajar allá.', 'Sin título, tampoco sale.' ),
		),
		'Cómo elegir' => array(
			'destinos_elegir_foto'   => array( 'Foto', 'foto', '' ),
			'destinos_elegir_titulo' => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Cómo elegir *tu destino*' ),
			'destinos_elegir_texto'  => array( 'Descripción', 'parrafo', 'No hay un país ideal para todos. Hay uno que va con tu meta, y estas pistas te acercan.' ),
			'destinos_elegir_lista'  => array( 'Pistas: una por línea, con el título, dos puntos y la explicación', 'parrafo', "El idioma que quieres usar: En España estudias y haces prácticas en español. Para inglés tienes Estados Unidos, Canadá, Australia, Nueva Zelanda, Malta y Dubái; para alemán, Alemania.\nTu presupuesto: Suma la matrícula y lo que cuesta vivir allá. En Alemania, las universidades públicas tienen matrícula casi gratuita; en Emiratos Árabes Unidos, las pasantías incluyen alojamiento.\nTrabajar mientras estudias: Australia te permite estudiar inglés y trabajar, según tu visa y el límite de horas vigente.\nEl tiempo que tienes: Hay cursos de idiomas desde 3 meses, Work and Travel de unos 3 meses y programas de 12 meses, como Au Pair o las pasantías.", 'La explicación se abre al tocar. Sin pistas, la sección no sale.' ),
			'destinos_elegir_boton'  => array( 'Botón que lleva al formulario', 'texto', 'Comparar con un asesor', 'Vacío, no sale.' ),
		),
		'Galería' => array(
			'destinos_vive_fotos'  => array( 'Fotos (salen hasta 5)', 'fotos', '', 'La primera sale en grande. Si no eliges ninguna, sale la primera foto de la galería de cada país.' ),
			'destinos_vive_titulo' => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Lo que vas a *contar al volver*' ),
			'destinos_vive_texto'  => array( 'Descripción', 'parrafo', 'Amigos de otros países, una rutina nueva y lugares que hoy solo ves en pantalla.' ),
		),
		'Preguntas frecuentes' => array(
			'destinos_faq' => array( 'Una por línea: la pregunta con sus signos y, seguida, la respuesta', 'parrafo', "¿Cuál es el mejor país para estudiar en el extranjero? Depende de tu meta, tu idioma y tu presupuesto. Estados Unidos es el destino con más programas, Australia combina estudio y trabajo, y Alemania tiene matrícula casi gratuita en universidades públicas.\n¿En qué países puedo estudiar y trabajar a la vez? Depende del programa y de tu visa. En Australia puedes estudiar inglés y trabajar, y durante una maestría también hay opciones en Canadá, España y Alemania. Cada país fija su límite de horas.\n¿A qué país puedo ir si no hablo inglés? A España, donde estudias y haces prácticas en español. Si quieres aprender inglés, en Australia y Canadá puedes empezar sin nivel previo.\n¿Qué país es más económico para estudiar? Compara la matrícula y el costo de vida. En Alemania, la matrícula es casi gratuita en universidades públicas; en España, el costo de vida es más accesible que en otros países europeos.\n¿Qué visa necesito? Depende del país, el programa y la duración. Te explicamos cuál te corresponde y te guiamos con los documentos, según los requisitos vigentes. La decisión final es del consulado.\n¿Y si ya sé qué programa quiero, pero no el país? Entra en el programa y mira en qué países está disponible. En tu asesoría gratuita comparamos dos o tres opciones contigo." ),
		),
		'Sección del formulario' => array(
			'destinos_asesoria_titulo' => array( 'Título (entre asteriscos va resaltado)', 'texto', '¿Dudas *entre dos países*?', 'Vacío, sale el de Datos generales.' ),
		),
	);
}

function ist_datos_nosotros(): array {
	$titulo  = 'Título (entre asteriscos va resaltado)';
	$ocultar = 'Vacío, la sección no sale.';

	return array(
		'Portada' => array(
			'nosotros_foto'     => array( 'Fotos de fondo (hasta 6)', 'fotos', '', 'Cambian solas cada 6 segundos, en este orden; el texto no cambia. Con una sola foto, el fondo queda fijo; sin fotos, sale azul. Usa fotos horizontales, de 1600 px de ancho o más, con las personas a la derecha: el texto va a la izquierda.' ),
			'nosotros_etiqueta' => array( 'Etiqueta', 'texto', 'Quiénes somos' ),
			'nosotros_titulo'   => array( $titulo, 'texto', 'Somos InterStudies, agencia de estudios en el extranjero *en Guayaquil*' ),
			'nosotros_texto'    => array( 'Texto', 'parrafo', 'Acompañamos a jóvenes y profesionales de Ecuador que quieren estudiar, trabajar o hacer prácticas en otro país, con información clara desde la primera conversación.' ),
			'nosotros_boton'    => array( 'Botón que lleva al formulario', 'texto', 'Quiero asesoría', 'De 2 a 4 palabras, para que quede en una línea.' ),
			'nosotros_datos'    => array( 'Datos debajo de los botones: uno por línea', 'parrafo', "8 programas\n9 destinos", 'Si la línea empieza con un número, sale destacado. Las demás llevan un ícono. Quedan mejor tres datos cortos.' ),
		),
		'Nuestra historia' => array(
			'nosotros_historia_foto'   => array( 'Foto', 'foto', '', 'Sin foto, sale la imagen de ejemplo.' ),
			'nosotros_historia_titulo' => array( $titulo, 'texto', 'Somos el puente entre *tus sueños y el mundo*', $ocultar ),
			'nosotros_historia_texto'  => array( 'Texto: deja una línea en blanco entre párrafos', 'parrafo', "InterStudies es una agencia educativa que ofrece a estudiantes y jóvenes profesionales de Ecuador oportunidades de estudio, trabajo e intercambio cultural en el extranjero.\n\nDesde nuestros inicios acompañamos a cada participante de forma personalizada, con programas que unen educación, experiencia internacional y desarrollo profesional, junto a instituciones y aliados en distintos países.\n\nNo solo gestionamos procesos. Queremos que vuelvas con más preparación, otra visión del mundo y nuevas puertas abiertas." ),
		),
		'Qué puedes esperar' => array(
			'nosotros_esperar_titulo' => array( $titulo, 'texto', 'Lo que puedes esperar *de nosotros*', $ocultar ),
			'nosotros_esperar_texto'  => array( 'Descripción', 'parrafo', 'Irte a otro país es una decisión grande, para ti y para tu familia. Así trabajamos contigo.' ),
			'nosotros_esperar_lista'  => array( 'Puntos: uno por línea, con el título, dos puntos y la explicación', 'parrafo', "Asesores que conocen cada programa: Te explican diferencias, requisitos y tiempos sin rodeos.\nAtención a tu caso: Partimos de tu perfil, tu nivel de idioma y tu presupuesto.\nTodo el proceso en orden: Inscripción, documentos y seguimiento con herramientas digitales, para que sepas en qué paso estás.\nClaridad con la visa: La decide el consulado. Nosotros te ayudamos a llegar bien preparado.", 'Quedan mejor cuatro o seis. El ícono sale solo, según el título.' ),
		),
		'Misión y visión' => array(
			'nosotros_mision_foto'   => array( 'Foto de fondo', 'foto', '', 'Sale detrás, con un velo azul. Sin foto, el fondo queda azul.' ),
			'nosotros_mision_titulo' => array( $titulo, 'texto', 'Misión y visión *de InterStudies*', $ocultar ),
			'nosotros_mision'        => array( 'Misión: frase principal', 'parrafo', 'Impulsar el desarrollo académico, profesional y personal de jóvenes y profesionales.', 'Sale en grande. Vacía, el bloque no sale.' ),
			'nosotros_mision_texto'  => array( 'Misión: texto de apoyo', 'parrafo', 'Lo hacemos con experiencias internacionales de estudio, trabajo y cultura, y te acompañamos en cada etapa.' ),
			'nosotros_vision'        => array( 'Visión: frase principal', 'parrafo', 'Ser un referente en programas de intercambio y experiencias internacionales.', 'Sale en grande. Vacía, el bloque no sale.' ),
			'nosotros_vision_texto'  => array( 'Visión: texto de apoyo', 'parrafo', 'Queremos inspirar a jóvenes y profesionales a desarrollarse como ciudadanos del mundo, con visión global y competencias académicas y culturales.' ),
		),
		'Cifras (opcional)' => array(
			'nosotros_cifras_titulo' => array( $titulo, 'texto', 'InterStudies *en cifras*' ),
			'nosotros_cifras'        => array( 'Una por línea, empezando con el número', 'parrafo', '', 'Ejemplo de formato: 9 destinos. Solo cifras que puedas comprobar. Sin cifras, la sección no sale.' ),
		),
		'Dónde puedes estudiar (los países salen solos, con sus programas publicados)' => array(
			'nosotros_donde_titulo' => array( $titulo, 'texto', 'Dónde puedes *estudiar y trabajar*', $ocultar ),
			'nosotros_donde_texto'  => array( 'Descripción', 'parrafo', 'Elige un país y mira qué programas tiene.' ),
		),
		'Equipo (opcional)' => array(
			'nosotros_equipo_titulo' => array( $titulo, 'texto', 'Quién *te acompaña*' ),
			'nosotros_equipo_texto'  => array( 'Descripción', 'parrafo', '' ),
			'nosotros_equipo'        => array( 'Personas: una por línea, con el nombre, dos puntos y el cargo', 'parrafo', '', 'Sin personas, la sección no sale.' ),
			'nosotros_equipo_fotos'  => array( 'Fotos (hasta 6)', 'fotos', '', 'En el mismo orden que las personas: la primera foto es de la primera línea.' ),
		),
		'Testimonios (opcional)' => array(
			'nosotros_testimonios_titulo' => array( $titulo, 'texto', 'Lo que cuentan *quienes ya viajaron*' ),
			'nosotros_testimonios'        => array( 'Uno por línea: nombre y programa, dos puntos y lo que dijo', 'parrafo', '', 'Solo testimonios reales y con permiso de la persona. Sin testimonios, la sección no sale.' ),
		),
		'Oficina (dirección, WhatsApp y correo salen solos)' => array(
			'nosotros_oficina_foto'   => array( 'Foto', 'foto', '', 'Sin foto, sale la imagen de ejemplo.' ),
			'nosotros_oficina_titulo' => array( $titulo, 'texto', 'Nuestra oficina *en Guayaquil*', $ocultar ),
			'nosotros_oficina_texto'  => array( 'Descripción', 'parrafo', 'Conversa con nosotros en persona, por WhatsApp o por correo.' ),
			'nosotros_oficina_boton'  => array( 'Botón de WhatsApp', 'texto', 'Escribir por WhatsApp', 'De 2 a 4 palabras. Vacío, no sale.' ),
			'nosotros_oficina_mensaje' => array( 'Mensaje que se escribe solo en WhatsApp', 'texto', 'Hola, InterStudies. Quiero información para estudiar en el extranjero.', 'Corto. Sale en todos los enlaces de WhatsApp de esta página.' ),
		),
		'Sección del formulario' => array(
			'nosotros_asesoria_titulo' => array( $titulo, 'texto', 'Cuéntanos a dónde *quieres llegar*', 'Vacío, sale el de Datos generales.' ),
		),
	);
}

function ist_datos_blog(): array {
	$titulo = 'Título (entre asteriscos va resaltado)';

	return array(
		'Inicio del blog (los artículos salen solos, primero el más reciente)' => array(
			'blog_titulo' => array( $titulo, 'texto', '¿Sobre qué *quieres leer*?', 'Es el título principal de la página. En una categoría sale su nombre.' ),
			'blog_texto'  => array( 'Descripción', 'parrafo', 'Guías para estudiar y trabajar en el extranjero. Elige un tema o empieza por lo más nuevo.', 'En una categoría sale su descripción, que se cambia en Entradas → Categorías.' ),
		),
		'Al final de cada artículo' => array(
			'blog_invita_titulo'       => array( $titulo, 'texto', '¿Prefieres que te lo *expliquemos a ti*?', 'Vacío, el recuadro no sale.' ),
			'blog_invita_texto'        => array( 'Descripción', 'parrafo', 'Cuéntanos tu caso y te decimos qué opciones van contigo. La primera conversación es gratis.' ),
			'blog_boton'               => array( 'Botón que lleva al formulario', 'texto', 'Quiero asesoría', 'De 2 a 4 palabras, para que quede en una línea.' ),
			'blog_invita_whatsapp'     => array( 'Botón de WhatsApp', 'texto', 'Escribir por WhatsApp', 'El mensaje se cambia en Datos generales. Vacío, no sale.' ),
			'blog_relacionadas_titulo' => array( 'Título de los artículos relacionados (entre asteriscos va resaltado)', 'texto', 'Sigue *leyendo*', 'Salen hasta tres, primero los de la misma categoría. Vacío, la sección no sale.' ),
		),
		'Sección del formulario' => array(
			'blog_asesoria_titulo' => array( $titulo, 'texto', 'De leer a *hacer la maleta*', 'Vacío, sale el de Datos generales.' ),
		),
	);
}

function ist_datos_contacto(): array {
	$titulo = 'Título (entre asteriscos va resaltado)';

	return array(
		'Portada' => array(
			'contacto_foto'     => array( 'Fotos de fondo (hasta 6)', 'fotos', '', 'Cambian solas cada 6 segundos, en este orden; el texto no cambia. Con una sola foto, el fondo queda fijo; sin fotos, sale azul. Usa fotos horizontales, de 1600 px de ancho o más, con las personas a la derecha: el texto va a la izquierda.' ),
			'contacto_etiqueta' => array( 'Etiqueta', 'texto', 'Asesoría gratuita desde Guayaquil' ),
			'contacto_titulo'   => array( $titulo, 'texto', 'Habla con un asesor *de InterStudies*' ),
			'contacto_texto'    => array( 'Texto', 'parrafo', 'Cuéntanos qué te gustaría hacer y te orientamos sin costo. Si todavía no sabes qué programa elegir, también sirve.' ),
			'contacto_boton'    => array( 'Botón que lleva al formulario', 'texto', 'Dejar mis datos', 'De 2 a 4 palabras, para que quede en una línea.' ),
			'contacto_whatsapp' => array( 'Botón de WhatsApp', 'texto', 'Ir a WhatsApp', 'De 2 a 3 palabras, para que quede en una línea.' ),
			'contacto_mensaje'  => array( 'Mensaje que se escribe solo en WhatsApp', 'texto', 'Hola, InterStudies. Quiero hablar con un asesor sobre sus programas en el extranjero.', 'Corto. Sale en todos los enlaces de WhatsApp de esta página.' ),
			'contacto_datos'    => array( 'Datos debajo de los botones: uno por línea', 'parrafo', "8 programas\n9 destinos", 'Si la línea empieza con un número, sale destacado. Las demás llevan un ícono.' ),
		),
		'Formas de contacto (el número, el correo y la dirección salen solos)' => array(
			'contacto_vias_titulo'    => array( $titulo, 'texto', 'Elige cómo *prefieres hablar*', 'Vacío, la sección no sale.' ),
			'contacto_vias_texto'     => array( 'Descripción', 'parrafo', '' ),
			'contacto_via_whatsapp'   => array( 'WhatsApp: explicación', 'texto', 'Escríbenos y conversa directo con un asesor.' ),
			'contacto_whatsapp_boton' => array( 'WhatsApp: botón', 'texto', 'Escribir por WhatsApp' ),
			'contacto_via_correo'     => array( 'Correo: explicación', 'texto', 'Para contarnos tu caso con más detalle.' ),
			'contacto_correo_boton'   => array( 'Correo: botón', 'texto', 'Enviar un correo' ),
			'contacto_oficina_boton'  => array( 'Oficina: botón que abre Google Maps', 'texto', 'Ver en Google Maps' ),
			'contacto_horario'        => array( 'Oficina: horario de atención', 'texto', '', 'Ejemplo de formato: Lunes a viernes, de 9:00 a 18:00. Vacío, no sale.' ),
		),
		'Preguntas frecuentes' => array(
			'contacto_faq_titulo' => array( $titulo, 'texto', 'Antes *de escribirnos*' ),
			'contacto_faq'        => array( 'Una por línea: la pregunta con sus signos y, seguida, la respuesta', 'parrafo', "¿La asesoría tiene costo? No. La asesoría para conocer los programas y saber cuáles van contigo es gratuita y no te compromete a contratar.\n¿Qué pasa después de enviar el formulario? Un asesor te escribe por WhatsApp o correo para conocer tu caso y orientarte hacia el programa que va contigo.\n¿Y si todavía no sé qué programa elegir? Para eso es la asesoría. Nos cuentas qué quieres lograr y te mostramos dos o tres opciones para comparar.\n¿Me ayudan con la visa? Sí. Te explicamos los requisitos y te guiamos con los documentos y la entrevista, cuando aplica. La aprobación la decide el consulado o la embajada.", 'Quedan mejor cuatro. Vacío, la sección no sale.' ),
		),
		'Sección del formulario' => array(
			'contacto_asesoria_titulo' => array( $titulo, 'texto', 'Déjanos tus datos y *te escribimos*', 'Vacío, sale el de Datos generales.' ),
		),
	);
}

function ist_datos_gracias(): array {
	$titulo = 'Título (entre asteriscos va resaltado)';

	return array(
		'Confirmación (sale después de enviar el formulario)' => array(
			'gracias_etiqueta' => array( 'Etiqueta', 'texto', 'Solicitud enviada' ),
			'gracias_titulo'   => array( $titulo, 'texto', '¡Listo! Ya *tenemos tus datos*' ),
			'gracias_texto'    => array( 'Qué pasa después', 'parrafo', 'Un asesor te escribirá por WhatsApp o correo. Mientras tanto, mira los requisitos del programa que te interesa.', 'No prometas un tiempo de respuesta que no se pueda cumplir siempre.' ),
			'gracias_boton'    => array( 'Botón que lleva a Programas', 'texto', 'Ver programas', 'De 2 a 4 palabras, para que quede en una línea.' ),
			'gracias_whatsapp' => array( 'Botón de WhatsApp', 'texto', 'Escribir por WhatsApp', 'Vacío, no sale.' ),
			'gracias_mensaje'  => array( 'Mensaje que se escribe solo en WhatsApp', 'texto', 'Hola, InterStudies. Acabo de dejar mis datos en la web y quiero más información.' ),
		),
		'Artículos del blog (salen solos, los tres más recientes)' => array(
			'gracias_blog_titulo' => array( $titulo, 'texto', 'Mientras tanto, *sigue explorando*', 'Vacío, la sección no sale.' ),
			'gracias_blog_texto'  => array( 'Descripción', 'parrafo', 'Guías cortas para llegar a tu asesoría con las ideas más claras.' ),
		),
	);
}

function ist_datos_error(): array {
	return array(
		'Lo que ve quien abre una dirección que no existe' => array(
			'error_etiqueta' => array( 'Etiqueta', 'texto', 'Error 404' ),
			'error_titulo'   => array( 'Título (entre asteriscos va resaltado)', 'texto', 'Esta página no existe, pero *tu próximo destino* sí' ),
			'error_texto'    => array( 'Texto', 'parrafo', 'Puede que la dirección haya cambiado o esté mal escrita. Busca por programa y país, o sigue por uno de estos caminos.' ),
			'error_accesos'  => array( 'Accesos: uno por línea, con Programas, Destinos, Blog o Contacto, dos puntos y la explicación', 'parrafo', "Programas: Estudia, trabaja o haz prácticas en otro país.\nDestinos: Mira qué puedes hacer en cada país.\nBlog: Guías sobre visas, idiomas y vida afuera.\nContacto: Cuéntanos qué buscas y te orientamos.", 'El enlace y el ícono salen solos, según el nombre.' ),
			'error_whatsapp' => array( 'Botón de WhatsApp', 'texto', 'Escribir por WhatsApp', 'Vacío, no sale.' ),
		),
	);
}

function ist_dato( string $clave ): string {
	$guardados = get_option( 'ist_datos', array() );
	if ( is_array( $guardados ) && array_key_exists( $clave, $guardados ) ) {
		return (string) $guardados[ $clave ];
	}

	return ist_datos_campos()[ $clave ][2] ?? '';
}

function ist_sanear_dato( string $tipo, $valor ): string {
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
				// Cada pantalla envía solo sus campos: los de las otras conservan lo guardado.
				'sanitize_callback' => static function ( $valor ) {
					$valor = (array) $valor;
					$out   = (array) get_option( 'ist_datos', array() );
					foreach ( ist_datos_campos() as $clave => $campo ) {
						if ( array_key_exists( $clave, $valor ) ) {
							$out[ $clave ] = ist_sanear_dato( $campo[1], $valor[ $clave ] );
						}
					}
					return array_intersect_key( $out, ist_datos_campos() );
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
			ist_pintar_lista_fotos( $nombre, explode( ',', $valor ) );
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
		$paginas = array(
			'ist-datos-programas' => array( 'Página Programas', 'ist_datos_programas' ),
			'ist-datos-destinos'  => array( 'Página Destinos', 'ist_datos_destinos' ),
			'ist-datos-nosotros'  => array( 'Página Nosotros', 'ist_datos_nosotros' ),
			'ist-datos-blog'      => array( 'Página Blog', 'ist_datos_blog' ),
			'ist-datos-contacto'  => array( 'Página Contacto', 'ist_datos_contacto' ),
			'ist-datos-gracias'   => array( 'Página Gracias', 'ist_datos_gracias' ),
			'ist-datos-error'     => array( 'Página de error 404', 'ist_datos_error' ),
		);
		foreach ( $paginas as $slug => list( $titulo, $campos ) ) {
			$pagina = add_submenu_page( 'ist-datos', $titulo, $titulo, 'edit_pages', $slug, static fn() => ist_pintar_datos( $titulo, $campos() ) );
			add_action( "admin_print_styles-{$pagina}", 'ist_cargar_campos' );
		}
	}
);
