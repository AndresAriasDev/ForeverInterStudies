<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_meta( string $clave, ?int $id = null ) {
	return get_post_meta( $id ?? get_the_ID(), $clave, true );
}

function ist_general( string $clave ): string {
	return function_exists( 'ist_dato' ) ? ist_dato( $clave ) : '';
}

function ist_titulo_pagina( int $id ): string {
	return (string) ist_meta( 'ist_titulo', $id ) ?: get_the_title( $id );
}

function ist_titulo_html( int $id ): string {
	return ist_resaltar( ist_titulo_pagina( $id ) );
}

function ist_resaltar( string $texto ): string {
	return preg_replace( '/\*([^*]+)\*/', '<span class="resalte">$1</span>', esc_html( $texto ) );
}

function ist_bandera_url( int $destino_id ): string {
	$slug = (string) get_post_field( 'post_name', $destino_id );
	$ruta = "assets/img/banderas/{$slug}.svg";

	return '' !== $slug && file_exists( get_theme_file_path( $ruta ) ) ? get_theme_file_uri( $ruta ) : '';
}

function ist_bandera( int $destino_id ): void {
	$url = $destino_id ? ist_bandera_url( $destino_id ) : '';
	if ( '' !== $url ) {
		printf( '<img class="bandera" src="%s" alt="" width="54" height="36">', esc_url( $url ) );
	}
}

function ist_foto( int $id, string $clave ): int {
	$img = 'ist_foto_principal' === $clave ? (int) get_post_thumbnail_id( $id ) : (int) ist_meta( $clave, $id );

	return $img && wp_attachment_is_image( $img ) ? $img : 0;
}

function ist_pase( int $id, int $destino, string $lugar, array $datos ): void {
	$principal = ist_foto( $id, 'ist_foto_principal' );
	?>
	<div class="pase-caja">
		<?php foreach ( array( 1, 2 ) as $n ) : ?>
			<?php $img = ist_foto( $id, "ist_foto_polaroid_{$n}" ); ?>
			<?php if ( $img ) : ?>
				<?php echo wp_get_attachment_image( $img, 'medium', false, array( 'class' => "polaroid polaroid--{$n}", 'loading' => 'eager', 'sizes' => '(max-width: 900px) 140px, 190px' ) ); ?>
			<?php endif; ?>
		<?php endforeach; ?>
		<div class="pase">
			<div class="pase__cuerpo">
				<?php if ( $principal ) : ?>
					<?php echo wp_get_attachment_image( $principal, 'medium_large', false, array( 'class' => 'pase__foto', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 320px, 350px' ) ); ?>
				<?php endif; ?>
				<div class="pase__marca"><span>InterStudies</span><span>Pase de abordar</span></div>
				<div class="pase__ruta">
					<div class="pase__punto">
						<span class="pase__rotulo">Origen</span>
						<strong>GYE</strong>
						<span>Guayaquil</span>
					</div>
					<span class="pase__vuelo" aria-hidden="true"></span>
					<div class="pase__punto pase__punto--fin">
						<span class="pase__rotulo">Destino</span>
						<?php ist_bandera( $destino ); ?>
						<span><?php echo esc_html( $lugar ); ?></span>
					</div>
				</div>
			</div>
			<div class="pase__talon">
				<?php if ( $datos ) : ?>
					<ul class="pase__datos">
						<?php foreach ( $datos as $dato ) : ?>
							<li><?php echo esc_html( $dato ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<span class="pase__codigo" aria-hidden="true"></span>
			</div>
		</div>
	</div>
	<?php
}

function ist_seccion_vive( int $id, string $lugar ): void {
	$fotos = array();
	for ( $n = 1; $n <= 5; $n++ ) {
		$img = ist_foto( $id, "ist_foto_vive_{$n}" );
		if ( $img ) {
			$fotos[] = $img;
		}
	}
	if ( ! $fotos ) {
		return;
	}
	?>
	<section class="section">
		<div class="wrap">
			<div class="cabecera"><h2>Así se vive<?php if ( '' !== $lugar ) : ?> en <span class="resalte"><?php echo esc_html( $lugar ); ?></span><?php endif; ?></h2></div>
			<div class="mosaico mosaico--<?php echo count( $fotos ); ?> carrusel" data-carrusel>
				<?php foreach ( $fotos as $i => $img ) : ?>
					<button type="button" class="mosaico__foto" popovertarget="ist-foto-<?php echo (int) $i; ?>" aria-label="Ver foto <?php echo (int) $i + 1; ?> en grande">
						<?php echo wp_get_attachment_image( $img, 0 === $i ? 'large' : 'medium_large', false, array( 'loading' => 'lazy', 'sizes' => 0 === $i ? '(max-width: 760px) 82vw, 590px' : '(max-width: 760px) 82vw, 290px' ) ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $fotos as $i => $img ) : ?>
				<div class="visor" popover id="ist-foto-<?php echo (int) $i; ?>">
					<?php echo wp_get_attachment_image( $img, 'full', false, array( 'loading' => 'lazy', 'sizes' => '92vw' ) ); ?>
					<button type="button" class="visor__cerrar" popovertarget="ist-foto-<?php echo (int) $i; ?>" popovertargetaction="hide" aria-label="Cerrar">&times;</button>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}

function ist_hijos( int $id ): array {
	return get_posts(
		array(
			'post_type'   => 'programa',
			'post_parent' => $id,
			'numberposts' => -1,
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
}

function ist_destino_por_nombre( string $nombre ): int {
	static $destinos = null;
	$destinos ??= array_column( get_posts( array( 'post_type' => 'destino', 'numberposts' => -1 ) ), 'ID', 'post_title' );

	return (int) ( $destinos[ $nombre ] ?? 0 );
}

function ist_seccion_bloques( int $id, bool $arena = true ): void {
	if ( ! function_exists( 'ist_bloque' ) ) {
		return;
	}
	foreach ( array_filter( (array) ist_meta( 'ist_bloques', $id ) ) as $bloque ) {
		$bloque    = ist_bloque( (array) $bloque );
		$elementos = array_map(
			static fn( $e ) => array(
				'foto'    => $e['foto'] && wp_attachment_is_image( $e['foto'] ) ? $e['foto'] : 0,
				'nombre'  => $e['nombre'],
				'texto'   => $e['detalle'],
				'destino' => ist_destino_por_nombre( $e['nombre'] ),
			),
			$bloque['elementos']
		);
		$con_foto  = (bool) array_filter( array_column( $elementos, 'foto' ) );
		$lista     = $elementos && ! $con_foto && ! array_filter( array_column( $elementos, 'texto' ), 'strlen' );
		?>
		<section class="section<?php echo $arena ? ' section--arena' : ''; ?>">
			<div class="wrap<?php echo $lista ? ' bloque-lista' : ''; ?>">
				<?php if ( '' !== $bloque['titulo'] . $bloque['texto'] ) : ?>
					<div class="cabecera">
						<?php if ( '' !== $bloque['titulo'] ) : ?><h2><?php echo ist_resaltar( $bloque['titulo'] ); ?></h2><?php endif; ?>
						<?php if ( '' !== $bloque['texto'] ) : ?><p class="lead"><?php echo nl2br( esc_html( $bloque['texto'] ) ); ?></p><?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $lista ) : ?>
					<ul class="lista-check">
						<?php foreach ( $elementos as $e ) : ?><li><?php echo esc_html( $e['nombre'] ); ?></li><?php endforeach; ?>
					</ul>
				<?php elseif ( $elementos ) : ?>
					<?php ist_opciones( $elementos, $con_foto, $con_foto ); ?>
				<?php endif; ?>
			</div>
		</section>
		<?php
		$arena = ! $arena;
	}
}

function ist_seccion_faq( int $id ): void {
	$faq = array_values( array_filter( (array) ist_meta( 'ist_faq', $id ) ) );
	if ( ! $faq ) {
		return;
	}
	$columnas = count( $faq ) > 3 ? array_chunk( $faq, (int) ceil( count( $faq ) / 2 ) ) : array( $faq );
	echo '<section class="section"><div class="wrap"><div class="cabecera"><h2>Preguntas <span class="resalte">frecuentes</span></h2></div>';
	echo '<div class="acordeon' . ( 1 === count( $columnas ) ? ' acordeon--una' : '' ) . '">';
	$primera = true;
	foreach ( $columnas as $columna ) {
		echo '<div class="acordeon__columna">';
		foreach ( $columna as $par ) {
			printf( '<details name="preguntas"%s><summary>%s</summary><p>%s</p></details>', $primera ? ' open' : '', esc_html( $par['pregunta'] ), nl2br( esc_html( $par['respuesta'] ) ) );
			$primera = false;
		}
		echo '</div>';
	}
	echo '</div></div></section>';

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_map(
			static fn( $par ) => array(
				'@type'          => 'Question',
				'name'           => $par['pregunta'],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $par['respuesta'] ),
			),
			$faq
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>';
}

function ist_seccion_acompanamos(): void {
	$pasos = array_filter( array_map( 'trim', preg_split( '/\R/', ist_general( 'acompanamos_pasos' ) ) ) );
	if ( ! $pasos ) {
		return;
	}
	echo '<section class="section section--arena"><div class="wrap"><div class="cabecera"><h2>' . esc_html( ist_general( 'acompanamos_titulo' ) ) . '</h2></div><ol class="pasos">';
	foreach ( $pasos as $paso ) {
		echo '<li>' . esc_html( $paso ) . '</li>';
	}
	echo '</ol></div></section>';
}

function ist_seccion_cierre( string $titulo, string $texto, string $boton ): void {
	if ( '' === $titulo ) {
		return;
	}
	?>
	<section class="section section--oscura">
		<div class="wrap">
			<div class="cabecera">
				<h2><?php echo esc_html( $titulo ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
				<div class="botones">
					<a class="btn" href="<?php echo esc_url( home_url( '/asesoria-gratuita/' ) ); ?>"><?php echo esc_html( $boton ); ?></a>
					<a class="btn btn--terciario" href="<?php echo esc_url( ist_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">Escribir por WhatsApp</a>
				</div>
			</div>
		</div>
	</section>
	<?php
}

function ist_opcion_programa( WP_Post $p, string $nombre = '' ): array {
	return array(
		'url'     => (string) get_permalink( $p ),
		'foto'    => ist_foto( $p->ID, 'ist_foto_tarjeta' ),
		'nombre'  => $nombre ?: $p->post_title,
		'texto'   => (string) ist_meta( 'ist_subtitulo', $p->ID ),
		'destino' => (int) ist_meta( 'ist_destino', $p->ID ),
		'accion'  => 'Ver programa',
		'filtros' => (array) ( ist_meta( 'ist_filtros', $p->ID ) ?: array() ),
	);
}

function ist_opcion_destino( WP_Post $d ): array {
	return array(
		'url'     => (string) get_permalink( $d ),
		'foto'    => ist_foto( $d->ID, 'ist_foto_tarjeta' ),
		'nombre'  => $d->post_title,
		'texto'   => '',
		'destino' => $d->ID,
		'accion'  => 'Ver programas',
		'filtros' => array(),
	);
}

function ist_opciones( array $opciones, bool $carrusel = true, bool $con_foto = true ): void {
	$total    = count( $opciones );
	$columnas = in_array( $total, array( 4, 7, 8 ), true ) || $total > 9 ? 4 : 3;
	if ( ! $con_foto && in_array( $total, array( 2, 4 ), true ) ) {
		$columnas = 2;
	}
	?>
	<ul class="opciones opciones--<?php echo (int) $columnas; ?><?php echo $carrusel ? ' carrusel' : ''; ?>"<?php echo $carrusel ? ' data-carrusel' : ''; ?>>
		<?php foreach ( $opciones as $opcion ) : ?>
			<?php
			$url   = $opcion['url'] ?? '';
			$tag   = '' !== $url ? 'a' : 'div';
			$datos = array_values( array_filter( array_map( 'trim', explode( ' · ', $opcion['texto'] ) ), 'strlen' ) );
			?>
			<li<?php echo isset( $opcion['filtros'] ) ? ' data-filtros="' . esc_attr( implode( ' ', $opcion['filtros'] ) ) . '"' : ''; ?>>
				<<?php echo $tag; ?> class="opcion<?php echo $con_foto ? '' : ' opcion--dato'; ?>"<?php echo '' !== $url ? ' href="' . esc_url( $url ) . '"' : ''; ?>>
					<?php if ( $con_foto ) : ?>
						<div class="opcion__foto">
							<?php
							if ( $opcion['foto'] ) {
								echo wp_get_attachment_image( $opcion['foto'], 'large', false, array( 'class' => 'opcion__img', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 80vw, (max-width: 1000px) 46vw, 370px' ) );
							}
							ist_bandera( $opcion['destino'] );
							?>
						</div>
					<?php endif; ?>
					<div class="opcion__texto">
						<?php if ( '' !== $opcion['nombre'] ) : ?>
							<h3><?php if ( ! $con_foto ) { ist_bandera( $opcion['destino'] ); } ?><?php echo esc_html( $opcion['nombre'] ); ?></h3>
						<?php endif; ?>
						<?php if ( '' === $url && count( $datos ) > 1 ) : ?>
							<ul class="opcion__datos">
								<?php foreach ( $datos as $dato ) : ?><li><?php echo esc_html( $dato ); ?></li><?php endforeach; ?>
							</ul>
						<?php elseif ( $datos ) : ?>
							<p><?php echo nl2br( esc_html( $opcion['texto'] ) ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $url ) : ?><span class="opcion__accion"><?php echo esc_html( $opcion['accion'] ); ?></span><?php endif; ?>
					</div>
				</<?php echo $tag; ?>>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

function ist_seccion_opciones( string $titulo, string $texto, array $opciones, bool $destacada = true ): void {
	if ( ! $opciones ) {
		return;
	}
	?>
	<section class="section<?php echo $destacada ? ' section--oscura section--opciones' : ''; ?>">
		<div class="wrap">
			<div class="cabecera">
				<h2><?php echo ist_resaltar( $titulo ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
			</div>
			<?php ist_opciones( $opciones ); ?>
		</div>
	</section>
	<?php
}

add_action(
	'pre_get_posts',
	static function ( WP_Query $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! $q->is_post_type_archive( array( 'programa', 'destino' ) ) ) {
			return;
		}
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		if ( $q->is_post_type_archive( 'programa' ) ) {
			$q->set( 'post_parent', 0 );
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_singular( array( 'programa', 'destino' ) ) || is_post_type_archive( array( 'programa', 'destino' ) ) ) {
			wp_enqueue_style( 'ist-paginas', get_theme_file_uri( 'assets/css/paginas.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/paginas.css' ) );
		}
		if ( is_singular( array( 'programa', 'destino' ) ) ) {
			wp_enqueue_script( 'ist-carrusel', get_theme_file_uri( 'assets/js/carrusel.js' ), array(), ist_asset_version( 'assets/js/carrusel.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
		if ( is_post_type_archive( 'programa' ) ) {
			wp_enqueue_script( 'ist-filtro', get_theme_file_uri( 'assets/js/filtro.js' ), array(), ist_asset_version( 'assets/js/filtro.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	25
);
