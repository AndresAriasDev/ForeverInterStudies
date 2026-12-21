<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Cualquier página con la plantilla Inicio: la portada del sitio, una copia o un borrador. */
function ist_es_inicio(): bool {
	return is_page_template( 'plantilla-inicio.php' );
}

function ist_inicio_lista( string $clave ): array {
	return array_values( array_filter( (array) ist_meta( $clave ) ) );
}

function ist_inicio_portada(): void {
	$boton   = (string) ist_meta( 'ist_boton' );
	$botones = '' !== $boton ? array( array( $boton, '#formulario' ) ) : array();
	if ( '' !== (string) ist_meta( 'ist_programas_titulo' ) ) {
		$botones[] = array( 'Ver programas', '#programas' );
	}
	ist_banner(
		array(
			'fotos'    => array_map( 'intval', ist_inicio_lista( 'ist_fotos_fondo' ) ),
			'etiqueta' => (string) ist_meta( 'ist_etiqueta' ),
			'titulo'   => ist_titulo_pagina( get_the_ID() ),
			'texto'    => (string) ist_meta( 'ist_texto' ),
			'botones'  => $botones,
			'datos'    => ist_inicio_lista( 'ist_datos_portada' ),
		)
	);
}

function ist_inicio_cabecera( string $titulo, string $texto ): void {
	?>
	<div class="cabecera">
		<h2><?php echo ist_resaltar( $titulo ); ?></h2>
		<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
	</div>
	<?php
}

function ist_inicio_paises(): array {
	static $destinos = null;

	return $destinos ??= get_posts( array( 'post_type' => 'destino', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
}

function ist_inicio_buscador(): void {
	$titulo    = (string) ist_meta( 'ist_buscador_titulo' );
	$programas = ist_programas_principales();
	if ( '' === $titulo || ! $programas ) {
		return;
	}
	$nota = (string) ist_meta( 'ist_buscador_nota' );
	?>
	<section class="section section--arena">
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, (string) ist_meta( 'ist_buscador_texto' ) ); ?>
			<form class="buscador" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" data-buscador>
				<label class="buscador__campo">
					<span>Quiero hacer…</span>
					<select name="ist_programa">
						<option value="">Elige un programa</option>
						<?php foreach ( $programas as $p ) : ?>
							<option value="<?php echo esc_attr( $p->post_name ); ?>" data-destinos="<?php echo esc_attr( implode( ' ', array_map( static fn( $id ) => get_post_field( 'post_name', $id ), ist_programa_destinos( $p ) ) ) ); ?>"><?php echo esc_html( $p->post_title ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<span class="pase__vuelo" aria-hidden="true"></span>
				<label class="buscador__campo">
					<span>En…</span>
					<select name="ist_destino">
						<option value="">Elige un destino</option>
						<?php foreach ( ist_inicio_paises() as $d ) : ?>
							<option value="<?php echo esc_attr( $d->post_name ); ?>"><?php echo esc_html( $d->post_title ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<button class="btn" type="submit">Ver opciones</button>
			</form>
			<?php if ( '' !== $nota ) : ?><p class="buscador__nota"><a href="#formulario"><?php echo esc_html( $nota ); ?></a></p><?php endif; ?>
		</div>
	</section>
	<?php
}

/** Página que corresponde a lo elegido: el programa en ese país, el programa, el destino o el listado. */
function ist_buscador_url( string $programa, string $destino ): string {
	$p = '' !== $programa ? get_page_by_path( $programa, OBJECT, 'programa' ) : null;
	$d = '' !== $destino ? get_page_by_path( $destino, OBJECT, 'destino' ) : null;
	$p = $p && 'publish' === $p->post_status ? $p : null;
	$d = $d && 'publish' === $d->post_status ? $d : null;
	if ( $p && $d ) {
		$en_pais = array_values( array_filter( ist_hijos( $p->ID ), static fn( $h ) => (int) ist_meta( 'ist_destino', $h->ID ) === $d->ID ) );
		// Con varias opciones en el mismo país (Work and Travel), se eligen en la página del programa.
		return (string) get_permalink( 1 === count( $en_pais ) ? $en_pais[0] : $p );
	}

	return $p || $d ? (string) get_permalink( $p ?? $d ) : home_url( '/programas/' );
}

add_action(
	'template_redirect',
	static function () {
		if ( ! isset( $_GET['ist_programa'] ) && ! isset( $_GET['ist_destino'] ) ) {
			return;
		}
		$leer = static fn( $clave ) => isset( $_GET[ $clave ] ) && is_string( $_GET[ $clave ] ) ? sanitize_title( wp_unslash( $_GET[ $clave ] ) ) : '';
		wp_safe_redirect( ist_buscador_url( $leer( 'ist_programa' ), $leer( 'ist_destino' ) ) );
		exit;
	},
	1
);

function ist_inicio_etapas(): void {
	$titulo   = (string) ist_meta( 'ist_etapas_titulo' );
	$postales = array();
	foreach ( ist_inicio_lista( 'ist_etapas' ) as $etapa ) {
		$programas = array_values( array_filter( array_map( 'get_post', (array) $etapa['programas'] ), static fn( $p ) => $p && 'programa' === $p->post_type && 'publish' === $p->post_status ) );
		if ( ! $programas ) {
			continue;
		}
		$postales[] = array(
			'comienzo' => '',
			'frase'    => $etapa['nombre'],
			'foto'     => wp_attachment_is_image( (int) $etapa['foto'] ) ? (int) $etapa['foto'] : 0,
			'pista'    => 1 === count( $programas ) ? 'Ver programa' : 'Ver ' . count( $programas ) . ' programas',
			'dorso'    => $etapa['texto'] ?: $etapa['nombre'],
			'enlaces'  => $programas,
		);
	}
	if ( '' === $titulo || ! $postales ) {
		return;
	}
	?>
	<section class="section">
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, (string) ist_meta( 'ist_etapas_texto' ) ); ?>
			<?php ist_postales( $postales ); ?>
		</div>
	</section>
	<?php
}

function ist_inicio_programas(): void {
	$titulo = (string) ist_meta( 'ist_programas_titulo' );
	if ( '' !== $titulo ) {
		ist_seccion_opciones( $titulo, (string) ist_meta( 'ist_programas_texto' ), array_map( 'ist_opcion_principal', ist_programas_principales() ), true, 'programas' );
	}
}

function ist_inicio_porque(): void {
	$titulo  = (string) ist_meta( 'ist_porque_titulo' );
	$razones = ist_inicio_lista( 'ist_porque' );
	if ( '' !== $titulo && $razones ) {
		ist_seccion_incluye( $titulo, (string) ist_meta( 'ist_porque_texto' ), array( '' => $razones ), ist_foto( get_the_ID(), 'ist_porque_foto' ), true, false, (string) ist_meta( 'ist_porque_boton' ) );
	}
}

function ist_inicio_proceso(): void {
	$titulo = (string) ist_meta( 'ist_proceso_titulo' );
	if ( '' !== $titulo ) {
		ist_seccion_pasos( $titulo, (string) ist_meta( 'ist_proceso_texto' ), ist_leer_pasos( ist_inicio_lista( 'ist_proceso' ) ), false, (string) ist_meta( 'ist_proceso_boton' ) );
	}
}

function ist_inicio_destinos(): void {
	$titulo   = (string) ist_meta( 'ist_destinos_titulo' );
	$destinos = ist_inicio_paises();
	if ( '' === $titulo || ! $destinos ) {
		return;
	}
	$cuenta = array_count_values( array_merge( array(), ...array_map( 'ist_programa_destinos', ist_programas_principales() ) ) );
	?>
	<section class="section section--arena">
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, (string) ist_meta( 'ist_destinos_texto' ) ); ?>
			<ul class="paises carrusel" data-carrusel>
				<?php foreach ( $destinos as $i => $d ) : ?>
					<?php
					$img   = ist_foto( $d->ID, 'ist_foto_tarjeta' );
					$frase = (string) ist_meta( 'ist_frase', $d->ID );
					$total = $cuenta[ $d->ID ] ?? 0;
					$sizes = $i ? '(max-width: 760px) 80vw, (max-width: 1000px) 46vw, 280px' : '(max-width: 760px) 80vw, (max-width: 1000px) 92vw, 580px';
					?>
					<li>
						<a class="pais" href="<?php echo esc_url( get_permalink( $d ) ); ?>">
							<?php echo $img ? wp_get_attachment_image( $img, 'large', false, array( 'class' => 'pais__foto', 'alt' => '', 'loading' => 'lazy', 'sizes' => $sizes ) ) : ''; ?>
							<?php ist_bandera( $d->ID ); ?>
							<h3><?php echo esc_html( $d->post_title ); ?></h3>
							<?php if ( '' !== $frase ) : ?><p><?php echo esc_html( $frase ); ?></p><?php endif; ?>
							<?php if ( $total ) : ?><span class="pais__total"><?php echo esc_html( 1 === $total ? '1 programa' : "{$total} programas" ); ?></span><?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
}

function ist_inicio_guias(): void {
	$titulo = (string) ist_meta( 'ist_guias_titulo' );
	if ( '' === $titulo ) {
		return;
	}
	$guias = array();
	foreach ( get_posts( array( 'numberposts' => 3 ) ) as $e ) {
		$guias[] = array(
			'id'      => $e->ID,
			'nombre'  => $e->post_title,
			'texto'   => '',
			'destino' => 0,
			'accion'  => 'Leer guía',
			'foto'    => ist_foto( $e->ID, 'ist_foto_principal' ),
		);
	}
	ist_seccion_opciones( $titulo, (string) ist_meta( 'ist_guias_texto' ), $guias, false );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ist_es_inicio() ) {
			wp_enqueue_style( 'ist-inicio', get_theme_file_uri( 'assets/css/inicio.css' ), array( 'ist-paginas', 'ist-programas' ), ist_asset_version( 'assets/css/inicio.css' ) );
			wp_enqueue_script( 'ist-buscador', get_theme_file_uri( 'assets/js/buscador.js' ), array(), ist_asset_version( 'assets/js/buscador.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	27
);
