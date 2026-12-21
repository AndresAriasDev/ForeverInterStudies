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

function ist_programa_destinos( WP_Post $p ): array {
	$ids = array_map( static fn( $x ) => (int) ist_meta( 'ist_destino', $x->ID ), array_merge( array( $p ), ist_hijos( $p->ID ) ) );

	return array_values( array_unique( array_filter( $ids, static fn( $id ) => $id && 'publish' === get_post_status( $id ) ) ) );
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
		$opciones[] = array_merge(
			ist_opcion_programa( $p ),
			array( 'texto' => '', 'destino' => 0, 'destinos' => ist_programa_destinos( $p ), 'filtros' => $filtros )
		);
	}
	$filtros = function_exists( 'ist_filtros' ) ? array_intersect_key( ist_filtros(), array_flip( $usados ) ) : array();
	$texto   = ist_general( 'programas_lista_texto' );
	?>
	<section class="section section--arena" id="programas">
		<div class="wrap">
			<div class="cabecera">
				<h2><?php echo ist_resaltar( ist_general( 'programas_lista_titulo' ) ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
			</div>
			<?php if ( count( $filtros ) > 1 ) : ?>
				<div class="filtro" role="group" aria-label="Filtrar programas">
					<button type="button" aria-pressed="true" data-filtro="">Todos</button>
					<?php foreach ( $filtros as $clave => $nombre ) : ?>
						<button type="button" aria-pressed="false" data-filtro="<?php echo esc_attr( $clave ); ?>"><?php echo esc_html( $nombre ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php
			ist_opciones( $opciones );
			ist_programas_duda();
			?>
		</div>
	</section>
	<?php
}

function ist_programas_duda(): void {
	$titulo = ist_general( 'programas_duda_titulo' );
	if ( '' === $titulo ) {
		return;
	}
	?>
	<div class="duda section--oscura">
		<div>
			<h3><?php echo esc_html( $titulo ); ?></h3>
			<p><?php echo esc_html( ist_general( 'programas_duda_texto' ) ); ?></p>
		</div>
		<div class="botones">
			<a class="btn" href="#formulario"><?php echo esc_html( ist_general( 'programas_boton' ) ?: 'Quiero asesoría' ); ?></a>
			<a class="btn btn--terciario" href="<?php echo esc_url( ist_whatsapp_url( 'Hola, InterStudies. Quiero información sobre sus programas en el extranjero.' ) ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
		</div>
	</div>
	<?php
}

function ist_programas_porque(): void {
	$razones = ist_lineas( 'programas_porque_lista' );
	if ( $razones ) {
		ist_seccion_incluye( ist_general( 'programas_porque_titulo' ), ist_general( 'programas_porque_texto' ), array( '' => $razones ), ist_foto_general( 'programas_porque_foto' ), false );
	}
}

function ist_programas_preguntas(): void {
	$faq = array();
	foreach ( ist_lineas( 'programas_faq' ) as $linea ) {
		if ( preg_match( '/^(.+?\?)\s+(.+)$/u', $linea, $par ) ) {
			$faq[] = array( 'pregunta' => $par[1], 'respuesta' => $par[2] );
		}
	}
	ist_seccion_preguntas( $faq );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_post_type_archive( 'programa' ) ) {
			wp_enqueue_style( 'ist-programas', get_theme_file_uri( 'assets/css/programas.css' ), array( 'ist-paginas' ), ist_asset_version( 'assets/css/programas.css' ) );
			wp_enqueue_script( 'ist-filtro', get_theme_file_uri( 'assets/js/filtro.js' ), array(), ist_asset_version( 'assets/js/filtro.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	26
);
