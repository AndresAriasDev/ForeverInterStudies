<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_foto_general( string $clave ): int {
	$img = (int) ist_general( $clave );

	return $img && wp_attachment_is_image( $img ) ? $img : 0;
}

function ist_lineas( string $clave ): array {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', ist_general( $clave ) ) ), 'strlen' ) );
}

function ist_programas_portada(): void {
	ist_banner(
		array(
			'fotos'    => array_map( 'intval', explode( ',', ist_general( 'programas_foto' ) ) ),
			'etiqueta' => ist_general( 'programas_etiqueta' ),
			'titulo'   => ist_general( 'programas_titulo' ),
			'texto'    => ist_general( 'programas_texto' ),
			'botones'  => array(
				array( ist_general( 'programas_boton' ) ?: 'Quiero asesoría', '#formulario' ),
				array( 'Ver programas', '#programas' ),
			),
			'datos'    => ist_lineas( 'programas_datos' ),
		)
	);
}

function ist_programas_principales(): array {
	static $programas = null;

	return $programas ??= ist_hijos( 0 );
}

function ist_programa_destinos( WP_Post $p ): array {
	static $listos = array();
	if ( isset( $listos[ $p->ID ] ) ) {
		return $listos[ $p->ID ];
	}
	$ids = array_map( static fn( $x ) => (int) ist_meta( 'ist_destino', $x->ID ), array_merge( array( $p ), ist_hijos( $p->ID ) ) );

	return $listos[ $p->ID ] = array_values( array_unique( array_filter( $ids, static fn( $id ) => $id && 'publish' === get_post_status( $id ) ) ) );
}

/** Tarjeta de un programa principal: foto, nombre y sus destinos. */
function ist_opcion_principal( WP_Post $p ): array {
	return array_merge( ist_opcion_programa( $p ), array( 'texto' => '', 'destino' => 0, 'destinos' => ist_programa_destinos( $p ) ) );
}

/** Programas principales de cada destino, por ID de destino. */
function ist_destinos_programas(): array {
	static $lista = null;
	if ( null === $lista ) {
		$lista = array();
		foreach ( ist_programas_principales() as $p ) {
			foreach ( ist_programa_destinos( $p ) as $destino ) {
				$lista[ $destino ][] = $p;
			}
		}
	}

	return $lista;
}

/** Botones que filtran las tarjetas con `data-filtros` (assets/js/filtro.js). Con un solo filtro no salen. */
function ist_botones_filtro( array $usados, string $rotulo ): void {
	$filtros = function_exists( 'ist_filtros' ) ? array_intersect_key( ist_filtros(), array_flip( $usados ) ) : array();
	if ( count( $filtros ) < 2 ) {
		return;
	}
	?>
	<div class="filtro" role="group" aria-label="<?php echo esc_attr( $rotulo ); ?>">
		<button type="button" aria-pressed="true" data-filtro="">Todos</button>
		<?php foreach ( $filtros as $clave => $nombre ) : ?>
			<button type="button" aria-pressed="false" data-filtro="<?php echo esc_attr( $clave ); ?>"><?php echo esc_html( $nombre ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php
}

function ist_programas_lista( array $programas ): void {
	if ( ! $programas ) {
		return;
	}
	$opciones = array();
	$usados   = array();
	foreach ( $programas as $p ) {
		$filtros    = array_filter( (array) ist_meta( 'ist_filtros', $p->ID ) );
		$usados     = array_merge( $usados, $filtros );
		$opciones[] = ist_opcion_principal( $p ) + array( 'filtros' => $filtros );
	}
	?>
	<section class="section section--arena section--programas" id="programas">
		<div class="wrap">
			<h2 class="solo-lector">Programas</h2>
			<?php ist_botones_filtro( $usados, 'Filtrar programas' ); ?>
			<?php ist_opciones( $opciones ); ?>
		</div>
	</section>
	<?php
}

function ist_programas_porque(): void {
	$razones = ist_lineas( 'programas_porque_lista' );
	if ( $razones ) {
		ist_seccion_incluye( ist_general( 'programas_porque_titulo' ), ist_general( 'programas_porque_texto' ), array( '' => $razones ), ist_foto_general( 'programas_porque_foto' ), false );
	}
}

/** Preguntas de una página general: una por línea, la pregunta con sus signos y la respuesta. */
function ist_preguntas_generales( string $clave ): void {
	$faq = array();
	foreach ( ist_lineas( $clave ) as $linea ) {
		if ( preg_match( '/^(.+?\?)\s+(.+)$/u', $linea, $par ) ) {
			$faq[] = array( 'pregunta' => $par[1], 'respuesta' => $par[2] );
		}
	}
	ist_seccion_preguntas( $faq );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_post_type_archive( array( 'programa', 'destino' ) ) || ist_es_inicio() ) {
			wp_enqueue_style( 'ist-programas', get_theme_file_uri( 'assets/css/programas.css' ), array( 'ist-paginas' ), ist_asset_version( 'assets/css/programas.css' ) );
		}
		if ( is_post_type_archive( array( 'programa', 'destino' ) ) ) {
			wp_enqueue_script( 'ist-filtro', get_theme_file_uri( 'assets/js/filtro.js' ), array(), ist_asset_version( 'assets/js/filtro.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	26
);
