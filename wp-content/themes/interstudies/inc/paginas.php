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
	$ejemplo   = 'destino' === get_post_type( $id ) ? ist_foto_ejemplo() : 0;
	?>
	<div class="pase-caja">
		<?php foreach ( array( 1, 2 ) as $n ) : ?>
			<?php $img = ist_foto( $id, "ist_foto_polaroid_{$n}" ) ?: $ejemplo; ?>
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

/** Imagen "Foto de ejemplo" de Medios. Si se borra de Medios, los espacios vacíos dejan de rellenarse. */
function ist_foto_ejemplo(): int {
	static $img = null;
	$img ??= (int) ( get_posts( array( 'post_type' => 'attachment', 'name' => 'foto-de-ejemplo-reemplazar', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids' ) )[0] ?? 0 );

	return $img;
}

/** Rellena los espacios sin foto con la de ejemplo, después de las reales. No guarda nada. */
function ist_completar_fotos( array $fotos, int $total ): array {
	$ejemplo = ist_foto_ejemplo();

	return $ejemplo ? array_pad( $fotos, $total, $ejemplo ) : $fotos;
}

function ist_seccion_vive( int $id, string $lugar, bool $arena = false ): bool {
	$fotos = array();
	for ( $n = 1; $n <= 5; $n++ ) {
		$img = ist_foto( $id, "ist_foto_vive_{$n}" );
		if ( $img ) {
			$fotos[] = $img;
		}
	}
	if ( 'destino' === get_post_type( $id ) ) {
		$fotos = ist_completar_fotos( $fotos, 5 );
	}
	if ( ! $fotos ) {
		return $arena;
	}
	$titulo = (string) ist_meta( 'ist_vive_titulo', $id ) ?: ( '' !== $lugar ? "Un día cualquiera en *{$lugar}*" : 'Lo que vas a *contar al volver*' );
	$texto  = (string) ist_meta( 'ist_vive_texto', $id ) ?: ( '' !== $lugar ? 'Las clases o el trabajo, los amigos nuevos y las calles que van a ser tu barrio: mira cómo se vive allá antes de hacer la maleta.' : 'Amigos de otros países, una rutina nueva y lugares que hoy solo ves en pantalla. Abre una foto y empieza a imaginarlo.' );
	ist_seccion_mosaico( $titulo, $texto, $fotos, $arena );

	return ! $arena;
}

/** Hasta cinco fotos que se abren en grande (assets/js/visor.js). La primera va más grande. */
function ist_seccion_mosaico( string $titulo, string $texto, array $fotos, bool $arena ): void {
	?>
	<section class="section<?php echo $arena ? ' section--arena' : ''; ?>">
		<div class="wrap">
			<div class="cabecera">
				<h2><?php echo ist_resaltar( $titulo ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
			</div>
			<div class="mosaico mosaico--<?php echo count( $fotos ); ?> carrusel" data-carrusel data-galeria>
				<?php foreach ( $fotos as $i => $img ) : ?>
					<a class="mosaico__foto" href="<?php echo esc_url( wp_get_attachment_image_url( $img, 'full' ) ); ?>" aria-label="Ver foto <?php echo (int) $i + 1; ?> en grande">
						<?php echo wp_get_attachment_image( $img, 0 === $i ? 'large' : 'medium_large', false, array( 'loading' => 'lazy', 'sizes' => 0 === $i ? '(max-width: 760px) 82vw, 590px' : '(max-width: 760px) 82vw, 290px' ) ); ?>
					</a>
				<?php endforeach; ?>
			</div>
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

function ist_icono( string $slug ): string {
	$trazo = ist_iconos()[ $slug ][1] ?? 'M5 12.5l4.5 4.5L19 7.5';

	return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr( $trazo ) . '"/></svg>';
}

function ist_marca_elemento( array $elemento ): void {
	$destino = ist_destino_por_nombre( $elemento['nombre'] );
	if ( '' === $elemento['icono'] && $destino && '' !== ist_bandera_url( $destino ) ) {
		ist_bandera( $destino );
		return;
	}
	echo '<span class="info__icono">' . ist_icono( $elemento['icono'] ) . '</span>';
}

function ist_leer_detalle( string $detalle ): array {
	$leido = array( 'frase' => '', 'datos' => array() );
	foreach ( array_filter( array_map( 'trim', preg_split( '/\R/', $detalle ) ), 'strlen' ) as $linea ) {
		if ( preg_match( '/^([^:]{2,40}):\s+(.+)$/u', $linea, $par ) ) {
			$leido['datos'][] = array( $par[1], $par[2] );
		} else {
			$leido['frase'] = trim( $leido['frase'] . ' ' . $linea );
		}
	}

	return $leido;
}

function ist_info_duo( array $elementos, array $lecturas ): void {
	$filas = array();
	foreach ( $lecturas as $i => $lectura ) {
		foreach ( $lectura['datos'] as list( $rotulo, $valor ) ) {
			$filas[ $rotulo ][ $i ] = $valor;
		}
	}
	?>
	<table class="duo" role="table">
		<thead role="rowgroup">
			<tr role="row">
				<td role="cell"><span class="pase__vuelo" aria-hidden="true"></span></td>
				<?php foreach ( $elementos as $i => $e ) : ?>
					<th role="columnheader" scope="col">
						<?php ist_marca_elemento( $e ); ?>
						<span class="duo__nombre"><?php echo esc_html( $e['nombre'] ); ?></span>
						<?php if ( '' !== $lecturas[ $i ]['frase'] ) : ?><span class="duo__frase"><?php echo esc_html( $lecturas[ $i ]['frase'] ); ?></span><?php endif; ?>
					</th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody role="rowgroup">
			<?php foreach ( $filas as $rotulo => $valores ) : ?>
				<tr role="row">
					<th role="rowheader" scope="row"><span><?php echo esc_html( $rotulo ); ?></span></th>
					<?php foreach ( array_keys( $elementos ) as $i ) : ?>
						<td role="cell"><?php echo esc_html( $valores[ $i ] ?? '–' ); ?></td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Programas hijos que nombra el detalle ("Malta para inglés, Alemania para alemán"), en ese orden.
 * Vale el nombre del destino o el del título del programa ("Inglés en Dubái").
 */
function ist_hijos_nombrados( string $detalle, array $hijos ): array {
	$hallados = array();
	foreach ( $hijos as $hijo ) {
		$destino = (int) ist_meta( 'ist_destino', $hijo->ID );
		$nombres = array( $destino ? get_post_field( 'post_title', $destino, 'raw' ) : '', preg_replace( '/^.*\sen\s/u', '', $hijo->post_title ) );
		foreach ( array_filter( $nombres, 'strlen' ) as $nombre ) {
			$lugar = mb_stripos( $detalle, $nombre );
			if ( false !== $lugar ) {
				$hallados[ $lugar ] = $hijo;
				break;
			}
		}
	}
	ksort( $hallados );

	return array_values( $hallados );
}

function ist_info_postales( array $elementos, array $rumbos ): void {
	$palabras = array_unique( array_map( static fn( $e ) => strtok( $e['nombre'], ' ' ), $elementos ) );
	$comienzo = 1 === count( $palabras ) ? $palabras[0] : '';
	$postales = array();
	foreach ( $elementos as $i => $e ) {
		$fotos      = array_filter( array_map( static fn( $hijo ) => ist_foto( $hijo->ID, 'ist_foto_vive_1' ) ?: ist_foto( $hijo->ID, 'ist_foto_tarjeta' ), $rumbos[ $i ] ) );
		$postales[] = array(
			'comienzo' => $comienzo,
			'frase'    => trim( mb_substr( $e['nombre'], mb_strlen( $comienzo ) ) ),
			'foto'     => (int) reset( $fotos ),
			'pista'    => 1 === count( $rumbos[ $i ] ) ? 'Ver destino' : 'Ver ' . count( $rumbos[ $i ] ) . ' destinos',
			'dorso'    => $e['nombre'],
			'enlaces'  => $rumbos[ $i ],
		);
	}
	ist_postales( $postales );
}

/**
 * Postales que se giran: delante, foto y frase; detrás, un texto y los programas con su enlace.
 *
 * @param array $postales Lista de comienzo (palabra resaltada), frase, foto (ID), pista, dorso y enlaces (programas).
 */
function ist_postales( array $postales ): void {
	wp_enqueue_script( 'ist-postales', get_theme_file_uri( 'assets/js/postales.js' ), array(), ist_asset_version( 'assets/js/postales.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	$total = count( $postales );
	?>
	<ul class="postales carrusel" data-postales data-carrusel="5" style="--ist-columnas: <?php echo (int) ( $total < 6 ? $total : ceil( $total / 2 ) ); ?>">
		<?php foreach ( $postales as $i => $postal ) : ?>
			<li class="postal" style="--ist-i: <?php echo (int) $i; ?>; --ist-lado: <?php echo $i % 2 ? 1 : -1; ?>">
				<div class="postal__giro">
					<button class="postal__frente" type="button">
						<span class="postal__foto"><?php echo $postal['foto'] ? wp_get_attachment_image( $postal['foto'], 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 76vw, (max-width: 1000px) 30vw, 240px' ) ) : ''; ?></span>
						<span class="postal__frase"><?php if ( '' !== $postal['comienzo'] ) : ?><span class="resalte"><?php echo esc_html( $postal['comienzo'] ); ?></span> <?php endif; ?><?php echo esc_html( $postal['frase'] ); ?></span>
						<span class="postal__pista"><?php echo esc_html( $postal['pista'] ); ?></span>
					</button>
					<div class="postal__dorso">
						<p class="postal__titulo"><?php echo esc_html( $postal['dorso'] ); ?></p>
						<ul class="postal__destinos">
							<?php foreach ( $postal['enlaces'] as $hijo ) : ?>
								<?php $dato = trim( explode( '·', (string) ist_meta( 'ist_subtitulo', $hijo->ID ) )[0] ); ?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $hijo ) ); ?>">
										<?php ist_bandera( (int) ist_meta( 'ist_destino', $hijo->ID ) ); ?>
										<span><strong><?php echo esc_html( $hijo->post_title ); ?></strong><?php if ( '' !== $dato ) : ?><span><?php echo esc_html( $dato ); ?></span><?php endif; ?></span>
										<?php if ( 1 === count( $postal['enlaces'] ) ) : ?><span class="postal__ver">Ver programa</span><?php endif; ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
						<button class="postal__volver" type="button">Volver a la foto</button>
					</div>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

function ist_fondo( int $img ): void {
	if ( $img ) {
		echo wp_get_attachment_image( $img, 'large', false, array( 'class' => 'fondo', 'alt' => '', 'loading' => 'lazy', 'sizes' => '100vw' ) );
	}
}

function ist_clase_seccion( bool $arena, int $fondo ): string {
	return $fondo ? ' section--oscura section--foto' : ( $arena ? ' section--arena' : '' );
}

function ist_seccion_incluye( string $titulo, string $texto, array $listas, int $img, bool $arena, bool $derecha = false, string $boton = '' ): void {
	$grupo = wp_unique_id( 'lista-' );
	$clase = $img ? ' incluye--foto' . ( $derecha ? ' incluye--derecha' : '' ) : '';
	?>
	<section class="section<?php echo $arena ? ' section--arena' : ''; ?>">
		<div class="wrap incluye<?php echo esc_attr( $clase ); ?>">
			<?php if ( $img ) : ?>
				<div class="incluye__foto"><?php echo wp_get_attachment_image( $img, 'large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 92vw, 570px' ) ); ?></div>
			<?php endif; ?>
			<div>
				<h2><?php echo ist_resaltar( $titulo ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo nl2br( esc_html( $texto ) ); ?></p><?php endif; ?>
				<?php foreach ( $listas as $subtitulo => $items ) : ?>
					<?php if ( $subtitulo ) : ?><h3><?php echo esc_html( $subtitulo ); ?></h3><?php endif; ?>
					<ul class="incluye__lista">
						<?php foreach ( $items as $item ) : ?>
							<?php list( $nombre, $detalle ) = array_pad( array_map( 'trim', explode( ': ', $item, 2 ) ), 2, '' ); ?>
							<li>
								<?php if ( '' !== $detalle ) : ?>
									<details name="<?php echo esc_attr( $grupo ); ?>">
										<summary><span class="incluye__nombre"><?php echo esc_html( $nombre ); ?></span></summary>
										<p><?php echo esc_html( $detalle ); ?></p>
									</details>
								<?php else : ?>
									<span class="incluye__nombre"><?php echo esc_html( $item ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endforeach; ?>
				<?php ist_boton_asesoria( $boton ); ?>
			</div>
		</div>
	</section>
	<?php
}

function ist_seccion_nombres( array $bloque, int $img, bool $arena, bool $derecha = true ): void {
	$total = count( $bloque['elementos'] );
	?>
	<section class="section<?php echo $arena ? ' section--arena' : ''; ?>">
		<div class="wrap incluye<?php echo $img ? ' incluye--foto' : ''; ?><?php echo $derecha || ! $img ? ' incluye--derecha' : ''; ?>">
			<?php if ( $img ) : ?>
				<div class="incluye__foto"><?php echo wp_get_attachment_image( $img, 'large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 92vw, 570px' ) ); ?></div>
			<?php endif; ?>
			<div>
				<?php if ( '' !== $bloque['titulo'] ) : ?><h2><?php echo ist_resaltar( $bloque['titulo'] ); ?></h2><?php endif; ?>
				<?php if ( '' !== $bloque['texto'] ) : ?><p class="lead"><?php echo nl2br( esc_html( $bloque['texto'] ) ); ?></p><?php endif; ?>
				<ul class="incluye__lista<?php echo $total > 5 ? ' incluye__lista--dos' : ''; ?>">
					<?php foreach ( $bloque['elementos'] as $e ) : ?>
						<?php $propia = '' !== $e['icono'] || ist_destino_por_nombre( $e['nombre'] ); ?>
						<li<?php echo $propia ? ' class="incluye__propia"' : ''; ?>>
							<?php
							if ( $propia ) {
								ist_marca_elemento( $e );
							}
							?>
							<span class="incluye__nombre"><?php echo esc_html( $e['nombre'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
	<?php
}

function ist_seccion_bloques( int $id, bool $arena = true, bool $derecha = true ): bool {
	if ( ! function_exists( 'ist_bloque' ) ) {
		return $arena;
	}
	$hijos = ist_hijos( $id );
	foreach ( array_filter( (array) ist_meta( 'ist_bloques', $id ) ) as $bloque ) {
		$bloque    = ist_bloque( (array) $bloque );
		$elementos = $bloque['elementos'];
		$total     = count( $elementos );
		$lecturas  = array_map( static fn( $e ) => ist_leer_detalle( $e['detalle'] ), $elementos );
		$rumbos    = $total > 3 && $total < 9 && ! array_filter( array_column( $elementos, 'paises' ), 'strlen' ) ? array_filter( array_map( static fn( $e ) => ist_hijos_nombrados( $e['detalle'], $hijos ), $elementos ) ) : array();
		$duo       = 2 === $total && min( array_map( static fn( $l ) => count( $l['datos'] ), $lecturas ) ) >= 2;
		$forma     = array_filter( array_column( $elementos, 'paises' ), 'strlen' ) ? 'fichas' : ( ! array_filter( array_column( $elementos, 'detalle' ), 'strlen' ) ? 'lista' : ( $total <= 3 ? 'columnas' : 'filas' ) );
		$fondo     = $bloque['fondo'] && wp_attachment_is_image( $bloque['fondo'] ) ? $bloque['fondo'] : 0;
		if ( $elementos && 'lista' === $forma ) {
			ist_seccion_nombres( $bloque, $fondo, $arena, $derecha );
			$derecha = $fondo ? ! $derecha : $derecha;
			$arena = ! $arena;
			continue;
		}
		?>
		<section class="section<?php echo esc_attr( ist_clase_seccion( $arena, $fondo ) ); ?>">
			<?php ist_fondo( $fondo ); ?>
			<div class="wrap">
				<?php if ( '' !== $bloque['titulo'] . $bloque['texto'] ) : ?>
					<div class="cabecera">
						<?php if ( '' !== $bloque['titulo'] ) : ?><h2><?php echo ist_resaltar( $bloque['titulo'] ); ?></h2><?php endif; ?>
						<?php if ( '' !== $bloque['texto'] ) : ?><p class="lead"><?php echo nl2br( esc_html( $bloque['texto'] ) ); ?></p><?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $rumbos && count( $rumbos ) === $total ) : ?>
					<?php ist_info_postales( $elementos, $rumbos ); ?>
				<?php elseif ( $duo ) : ?>
					<?php ist_info_duo( $elementos, $lecturas ); ?>
				<?php elseif ( $elementos ) : ?>
					<ul class="info info--<?php echo esc_attr( $forma ); ?>" style="--ist-total: <?php echo (int) $total; ?>">
						<?php foreach ( $elementos as $e ) : ?>
							<?php $datos = array_values( array_filter( array_map( 'trim', explode( ' · ', $e['detalle'] ) ), 'strlen' ) ); ?>
							<li>
								<?php ist_marca_elemento( $e ); ?>
								<h3><?php echo esc_html( $e['nombre'] ); ?></h3>
								<?php if ( count( $datos ) > 1 ) : ?>
									<ul class="info__datos"><?php foreach ( $datos as $dato ) : ?><li><?php echo esc_html( $dato ); ?></li><?php endforeach; ?></ul>
								<?php elseif ( $datos ) : ?>
									<p><?php echo nl2br( esc_html( $e['detalle'] ) ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== $e['paises'] ) : ?>
									<ul class="info__paises" aria-label="Países donde aplica">
										<?php foreach ( array_filter( array_map( 'trim', explode( ',', $e['paises'] ) ), 'strlen' ) as $pais ) : ?>
											<li><?php ist_bandera( ist_destino_por_nombre( $pais ) ); ?><?php echo esc_html( $pais ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>
		<?php
		$arena = ! $arena;
	}

	return $arena;
}

function ist_seccion_faq( int $id ): void {
	ist_seccion_preguntas( array_values( array_filter( (array) ist_meta( 'ist_faq', $id ) ) ) );
}

function ist_seccion_preguntas( array $faq, string $titulo = '' ): void {
	if ( ! $faq ) {
		return;
	}
	$columnas = count( $faq ) > 3 ? array_chunk( $faq, (int) ceil( count( $faq ) / 2 ) ) : array( $faq );
	?>
	<section class="section section--oscura section--faq">
		<div class="wrap">
			<div class="cabecera">
				<span class="etiqueta">Preguntas frecuentes</span>
				<h2><?php echo ist_resaltar( $titulo ?: ist_general( 'faq_titulo' ) ?: 'Preguntas *frecuentes*' ); ?></h2>
			</div>
			<div class="acordeon<?php echo 1 === count( $columnas ) ? ' acordeon--una' : ''; ?>">
				<?php foreach ( $columnas as $columna ) : ?>
					<div class="acordeon__columna">
						<?php foreach ( $columna as $par ) : ?>
							<details name="preguntas"><summary><?php echo esc_html( $par['pregunta'] ); ?></summary><p><?php echo nl2br( esc_html( $par['respuesta'] ) ); ?></p></details>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php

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

function ist_opcion_programa( WP_Post $p, string $nombre = '' ): array {
	return array(
		'id'      => $p->ID,
		'nombre'  => $nombre ?: $p->post_title,
		'texto'   => (string) ist_meta( 'ist_subtitulo', $p->ID ),
		'destino' => (int) ist_meta( 'ist_destino', $p->ID ),
		'accion'  => 'Ver programa',
	);
}

function ist_opcion_destinos( array $ids ): void {
	if ( ! $ids ) {
		return;
	}
	$nombres = array_map( 'get_the_title', $ids );
	$resto   = array_splice( $nombres, 3 );
	?>
	<div class="opcion__destinos">
		<div class="opcion__banderas"><?php array_map( 'ist_bandera', $ids ); ?></div>
		<p>
			<?php echo esc_html( implode( "\u{00A0}· ", $nombres ) ); ?>
			<?php if ( $resto ) : ?>
				<span aria-hidden="true">+<?php echo count( $resto ); ?></span><span class="solo-lector"><?php echo esc_html( implode( ', ', $resto ) ); ?></span>
			<?php endif; ?>
		</p>
	</div>
	<?php
}

function ist_opciones( array $opciones, bool $carrusel = true ): void {
	$total    = count( $opciones );
	$columnas = in_array( $total, array( 4, 7, 8 ), true ) || $total > 9 ? 4 : 3;
	?>
	<ul class="opciones opciones--<?php echo (int) $columnas; ?><?php echo $carrusel ? ' carrusel' : ''; ?>"<?php echo $carrusel ? ' data-carrusel' : ''; ?>>
		<?php foreach ( $opciones as $opcion ) : ?>
			<?php $img = $opcion['foto'] ?? ist_foto( $opcion['id'], 'ist_foto_tarjeta' ); ?>
			<li<?php echo isset( $opcion['filtros'] ) ? ' data-filtros="' . esc_attr( implode( ' ', $opcion['filtros'] ) ) . '"' : ''; ?>>
				<a class="opcion" href="<?php echo esc_url( get_permalink( $opcion['id'] ) ); ?>">
					<div class="opcion__foto">
						<?php
						if ( $img ) {
							echo wp_get_attachment_image( $img, 'large', false, array( 'class' => 'opcion__img', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 80vw, (max-width: 1000px) 46vw, 370px' ) );
						}
						ist_bandera( $opcion['destino'] );
						?>
					</div>
					<div class="opcion__texto">
						<h3><?php echo esc_html( $opcion['nombre'] ); ?></h3>
						<?php if ( '' !== $opcion['texto'] ) : ?><p><?php echo esc_html( $opcion['texto'] ); ?></p><?php endif; ?>
						<?php ist_opcion_destinos( $opcion['destinos'] ?? array() ); ?>
						<span class="opcion__accion"><?php echo esc_html( $opcion['accion'] ); ?></span>
					</div>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

function ist_seccion_opciones( string $titulo, string $texto, array $opciones, bool $destacada = true, string $ancla = '' ): void {
	if ( ! $opciones ) {
		return;
	}
	?>
	<section class="section<?php echo $destacada ? ' section--oscura section--opciones' : ''; ?>"<?php echo '' !== $ancla ? ' id="' . esc_attr( $ancla ) . '"' : ''; ?>>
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
		if ( is_singular( array( 'programa', 'destino' ) ) || is_post_type_archive( array( 'programa', 'destino' ) ) || ist_es_inicio() || ist_es_nosotros() ) {
			wp_enqueue_style( 'ist-paginas', get_theme_file_uri( 'assets/css/paginas.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/paginas.css' ) );
		}
		if ( is_singular( array( 'programa', 'destino' ) ) || is_post_type_archive( array( 'programa', 'destino' ) ) || ist_es_inicio() ) {
			wp_enqueue_script( 'ist-carrusel', get_theme_file_uri( 'assets/js/carrusel.js' ), array(), ist_asset_version( 'assets/js/carrusel.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
		if ( is_singular( array( 'programa', 'destino' ) ) || is_post_type_archive( 'destino' ) ) {
			wp_enqueue_script( 'ist-visor', get_theme_file_uri( 'assets/js/visor.js' ), array(), ist_asset_version( 'assets/js/visor.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	25
);
