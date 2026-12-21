<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const IST_PLANTILLA_INICIO = 'plantilla-inicio.php';

function ist_inicio_pestanas(): array {
	return array(
		'portada'    => 'Portada',
		'orientar'   => 'Buscador y etapas',
		'listados'   => 'Programas y destinos',
		'confianza'  => 'Por qué y proceso',
		'preguntas'  => 'Preguntas',
		'formulario' => 'Guías y formulario',
	);
}

function ist_inicio_campos(): array {
	$resaltar = 'Las palabras entre asteriscos van resaltadas. ';
	$ocultar  = 'Sin título, la sección no sale.';
	$boton    = 'Lleva al formulario. De 2 a 4 palabras, para que quede en una línea. Vacío, no sale.';

	return array(
		'ist_fotos_fondo'       => array( 'pestana' => 'portada', 'label' => 'Fotos de fondo (hasta 6)', 'tipo' => 'fotos', 'ayuda' => 'Cambian solas cada 6 segundos, en este orden; el texto no cambia. Con una sola foto, el fondo queda fijo; sin fotos, sale azul. Usa fotos horizontales, de 1600 px de ancho o más, con la persona a la derecha: el texto va a la izquierda.' ),
		'ist_etiqueta'          => array( 'pestana' => 'portada', 'label' => 'Etiqueta', 'tipo' => 'texto' ),
		'ist_titulo'            => array( 'pestana' => 'portada', 'label' => 'Título grande de la página', 'tipo' => 'texto', 'ayuda' => $resaltar . 'Ejemplo: Estudia y trabaja *en el extranjero*' ),
		'ist_texto'             => array( 'pestana' => 'portada', 'label' => 'Texto', 'tipo' => 'parrafo' ),
		'ist_boton'             => array( 'pestana' => 'portada', 'label' => 'Botón principal', 'tipo' => 'texto', 'ayuda' => $boton ),
		'ist_datos_portada'     => array( 'pestana' => 'portada', 'label' => 'Datos debajo de los botones', 'tipo' => 'lista', 'ayuda' => 'Si la línea empieza con un número, sale destacado. Las demás llevan un ícono. Quedan mejor tres datos cortos.' ),

		'ist_buscador_titulo'   => array( 'pestana' => 'orientar', 'label' => 'Título del buscador', 'tipo' => 'texto', 'ayuda' => $resaltar . $ocultar ),
		'ist_buscador_texto'    => array( 'pestana' => 'orientar', 'label' => 'Descripción del buscador', 'tipo' => 'parrafo' ),
		'ist_buscador_nota'     => array( 'pestana' => 'orientar', 'label' => 'Frase debajo del buscador', 'tipo' => 'texto', 'ayuda' => 'Lleva al formulario. Los programas y destinos del buscador salen solos.' ),
		'ist_etapas_titulo'     => array( 'pestana' => 'orientar', 'label' => 'Título de las etapas', 'tipo' => 'texto', 'ayuda' => $resaltar . $ocultar ),
		'ist_etapas_texto'      => array( 'pestana' => 'orientar', 'label' => 'Descripción de las etapas', 'tipo' => 'parrafo' ),
		'ist_etapas'            => array( 'pestana' => 'orientar', 'label' => 'Etapas', 'tipo' => 'etapas', 'ayuda' => 'Cada una sale como una postal que se gira: delante, la foto y el nombre; detrás, el texto y los programas marcados.' ),

		'ist_programas_titulo'  => array( 'pestana' => 'listados', 'label' => 'Título de los programas', 'tipo' => 'texto', 'ayuda' => $resaltar . $ocultar ),
		'ist_programas_texto'   => array( 'pestana' => 'listados', 'label' => 'Descripción de los programas', 'tipo' => 'parrafo', 'ayuda' => 'Las tarjetas salen solas. La foto se cambia en la ficha de cada programa.' ),
		'ist_destinos_titulo'   => array( 'pestana' => 'listados', 'label' => 'Título de los destinos', 'tipo' => 'texto', 'ayuda' => $resaltar . $ocultar ),
		'ist_destinos_texto'    => array( 'pestana' => 'listados', 'label' => 'Descripción de los destinos', 'tipo' => 'parrafo', 'ayuda' => 'Los países salen solos. La foto y la frase se cambian en la ficha de cada destino. El primero sale en grande.' ),

		'ist_porque_titulo'     => array( 'pestana' => 'confianza', 'label' => 'Título de "Por qué InterStudies"', 'tipo' => 'texto', 'ayuda' => $resaltar . $ocultar ),
		'ist_porque_texto'      => array( 'pestana' => 'confianza', 'label' => 'Descripción de "Por qué InterStudies"', 'tipo' => 'parrafo' ),
		'ist_porque'            => array( 'pestana' => 'confianza', 'label' => 'Razones', 'tipo' => 'lista', 'ayuda' => 'Escribe el título, dos puntos y la explicación. La explicación se abre al tocar.' ),
		'ist_porque_boton'      => array( 'pestana' => 'confianza', 'label' => 'Botón de "Por qué InterStudies"', 'tipo' => 'texto', 'ayuda' => $boton ),
		'ist_porque_foto'       => array( 'pestana' => 'confianza', 'label' => 'Foto de "Por qué InterStudies"', 'tipo' => 'foto' ),
		'ist_proceso_titulo'    => array( 'pestana' => 'confianza', 'label' => 'Título del proceso', 'tipo' => 'texto', 'ayuda' => $resaltar . $ocultar ),
		'ist_proceso_texto'     => array( 'pestana' => 'confianza', 'label' => 'Descripción del proceso', 'tipo' => 'parrafo' ),
		'ist_proceso'           => array( 'pestana' => 'confianza', 'label' => 'Pasos', 'tipo' => 'lista', 'ayuda' => 'Escribe el título, dos puntos y la explicación. El último paso sale resaltado.' ),
		'ist_proceso_boton'     => array( 'pestana' => 'confianza', 'label' => 'Botón del proceso', 'tipo' => 'texto', 'ayuda' => $boton ),

		'ist_faq_titulo'        => array( 'pestana' => 'preguntas', 'label' => 'Título', 'tipo' => 'texto', 'ayuda' => $resaltar . 'Si lo dejas vacío, sale el de Datos generales.' ),
		'ist_faq'               => array( 'pestana' => 'preguntas', 'label' => 'Preguntas frecuentes', 'tipo' => 'faq' ),
		'ist_faq_cierre'        => array( 'pestana' => 'preguntas', 'label' => 'Frase de cierre', 'tipo' => 'texto', 'ayuda' => 'Sale debajo de las preguntas, con un botón de WhatsApp. Vacía, no salen ni la frase ni el botón.' ),

		'ist_guias_titulo'      => array( 'pestana' => 'formulario', 'label' => 'Título de las guías del blog', 'tipo' => 'texto', 'ayuda' => $resaltar . 'Muestra las tres últimas entradas publicadas. Sin entradas, la sección no sale.' ),
		'ist_guias_texto'       => array( 'pestana' => 'formulario', 'label' => 'Descripción de las guías', 'tipo' => 'parrafo' ),
		'ist_asesoria_titulo'   => array( 'pestana' => 'formulario', 'label' => 'Título de la sección del formulario', 'tipo' => 'texto', 'ayuda' => $resaltar . 'Si lo dejas vacío, sale el de Datos generales.' ),
		'ist_asesoria_texto'    => array( 'pestana' => 'formulario', 'label' => 'Descripción de la sección del formulario', 'tipo' => 'parrafo', 'ayuda' => 'Si la dejas vacía, sale la de Datos generales.' ),
		'ist_asesoria_lista'    => array( 'pestana' => 'formulario', 'label' => 'Qué te llevas de la asesoría', 'tipo' => 'lista', 'ayuda' => 'Si la dejas vacía, salen los pasos de Datos generales.' ),
		'ist_asesoria_rotulo'   => array( 'pestana' => 'formulario', 'label' => 'Título de esa lista', 'tipo' => 'texto' ),
	);
}

/** Pantalla de campos que le toca a una entrada: su tipo de contenido o, en las páginas, su plantilla. */
function ist_tipo_ficha( ?WP_Post $post ): string {
	if ( ! $post ) {
		return '';
	}
	if ( 'page' === $post->post_type ) {
		return IST_PLANTILLA_INICIO === get_page_template_slug( $post ) ? 'inicio' : '';
	}

	return in_array( $post->post_type, array( 'programa', 'destino' ), true ) ? $post->post_type : '';
}
