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
	$titulo = (string) ist_meta( 'ist_vive_titulo', $id ) ?: ( '' !== $lugar ? "Un día cualquiera en *{$lugar}*" : 'Lo que vas a *contar al volver*' );
	$texto  = (string) ist_meta( 'ist_vive_texto', $id ) ?: ( '' !== $lugar ? 'Las clases o el trabajo, los amigos nuevos y las calles que van a ser tu barrio: mira cómo se vive allá antes de hacer la maleta.' : 'Amigos de otros países, una rutina nueva y lugares que hoy solo ves en pantalla. Abre una foto y empieza a imaginarlo.' );
	?>
	<section class="section">
		<div class="wrap">
			<div class="cabecera">
				<h2><?php echo ist_resaltar( $titulo ); ?></h2>
				<p class="lead"><?php echo esc_html( $texto ); ?></p>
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

function ist_marca_elemento( array $elemento ): void {
	$destino = ist_destino_por_nombre( $elemento['nombre'] );
	if ( '' === $elemento['icono'] && $destino && '' !== ist_bandera_url( $destino ) ) {
		ist_bandera( $destino );
		return;
	}
	$trazo = ist_iconos()[ $elemento['icono'] ][1] ?? 'M5 12.5l4.5 4.5L19 7.5';
	echo '<span class="info__icono"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr( $trazo ) . '"/></svg></span>';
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

function ist_fondo( int $img ): void {
	if ( $img ) {
		echo wp_get_attachment_image( $img, 'large', false, array( 'class' => 'fondo', 'alt' => '', 'loading' => 'lazy', 'sizes' => '100vw' ) );
	}
}

function ist_clase_seccion( bool $arena, int $fondo ): string {
	return $fondo ? ' section--oscura section--foto' : ( $arena ? ' section--arena' : '' );
}

function ist_seccion_listas( array $listas, bool $arena, bool $foto_derecha = false ): void {
	$con_fotos = (bool) array_filter( array_column( $listas, 2 ) );
	$clase     = $con_fotos ? 'filas' : ( array( 1 => 'una', 3 => 'tres' )[ count( $listas ) ] ?? 'dos' );
	?>
	<section class="section<?php echo $arena ? ' section--arena' : ''; ?>">
		<div class="wrap">
			<div class="listas listas--<?php echo esc_attr( $clase . ( $foto_derecha ? ' listas--derecha' : '' ) ); ?>">
				<?php foreach ( $listas as list( $nombre, $items, $img ) ) : ?>
					<div class="listas__bloque<?php echo $img ? ' listas__bloque--foto' : ''; ?>">
						<?php if ( $img ) : ?>
							<?php echo wp_get_attachment_image( $img, 'large', false, array( 'class' => 'listas__foto', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 92vw, 570px' ) ); ?>
						<?php endif; ?>
						<div>
							<h2><?php echo esc_html( $nombre ); ?></h2>
							<ul class="lista-check">
								<?php foreach ( $items as $item ) : ?>
									<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

function ist_seccion_incluye( array $items, string $texto, int $img, bool $arena ): void {
	?>
	<section class="section<?php echo $arena ? ' section--arena' : ''; ?>">
		<div class="wrap incluye<?php echo $img ? ' incluye--foto' : ''; ?>">
			<?php if ( $img ) : ?>
				<div class="incluye__foto"><?php echo wp_get_attachment_image( $img, 'large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 92vw, 570px' ) ); ?></div>
			<?php endif; ?>
			<div>
				<h2>Qué <span class="resalte">incluye</span></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo nl2br( esc_html( $texto ) ); ?></p><?php endif; ?>
				<ul class="incluye__lista">
					<?php foreach ( $items as $item ) : ?>
						<?php list( $nombre, $detalle ) = array_pad( array_map( 'trim', explode( ': ', $item, 2 ) ), 2, '' ); ?>
						<li>
							<?php if ( '' !== $detalle ) : ?>
								<details name="incluye">
									<summary><span class="incluye__nombre"><?php echo esc_html( $nombre ); ?></span></summary>
									<p><?php echo esc_html( $detalle ); ?></p>
								</details>
							<?php else : ?>
								<span class="incluye__nombre"><?php echo esc_html( $item ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
	<?php
}

function ist_pildoras( array $elementos, string $pagina ): void {
	wp_enqueue_script( 'ist-pildoras', get_theme_file_uri( 'assets/js/pildoras.js' ), array(), ist_asset_version( 'assets/js/pildoras.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	$ayuda = ist_general( 'pildoras_ayuda' );
	?>
	<div class="pildoras" data-pildoras="<?php echo esc_attr( "Hola, vi {$pagina} en la web y me interesa: " ); ?>">
		<ul class="pildoras__lista">
			<?php foreach ( $elementos as $e ) : ?>
				<li>
					<label class="pildora">
						<input type="checkbox" value="<?php echo esc_attr( $e['nombre'] ); ?>" autocomplete="off">
						<?php
						if ( '' !== $e['icono'] || ist_destino_por_nombre( $e['nombre'] ) ) {
							ist_marca_elemento( $e );
						} else {
							echo '<span class="pildora__marca" aria-hidden="true"></span>';
						}
						?>
						<span><?php echo esc_html( $e['nombre'] ); ?></span>
					</label>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="pildoras__pie">
			<p aria-live="polite" data-pildoras-texto><?php echo esc_html( $ayuda ); ?></p>
			<a class="btn" href="<?php echo esc_url( ist_whatsapp_url( "Hola, vi {$pagina} en la web y quiero más información." ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( ist_general( 'pildoras_boton' ) ?: 'WhatsApp' ); ?></a>
		</div>
	</div>
	<?php
}

function ist_seccion_bloques( int $id, bool $arena = true ): void {
	if ( ! function_exists( 'ist_bloque' ) ) {
		return;
	}
	foreach ( array_filter( (array) ist_meta( 'ist_bloques', $id ) ) as $bloque ) {
		$bloque    = ist_bloque( (array) $bloque );
		$elementos = $bloque['elementos'];
		$total     = count( $elementos );
		$lecturas  = array_map( static fn( $e ) => ist_leer_detalle( $e['detalle'] ), $elementos );
		$duo       = 2 === $total && min( array_map( static fn( $l ) => count( $l['datos'] ), $lecturas ) ) >= 2;
		$forma     = array_filter( array_column( $elementos, 'paises' ), 'strlen' ) ? 'fichas' : ( ! array_filter( array_column( $elementos, 'detalle' ), 'strlen' ) ? 'lista' : ( $total <= 3 ? 'columnas' : 'filas' ) );
		$fondo     = $bloque['fondo'] && wp_attachment_is_image( $bloque['fondo'] ) ? $bloque['fondo'] : 0;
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
				<?php if ( $duo ) : ?>
					<?php ist_info_duo( $elementos, $lecturas ); ?>
				<?php elseif ( $elementos && 'lista' === $forma ) : ?>
					<?php ist_pildoras( $elementos, get_post_field( 'post_title', $id, 'raw' ) ); ?>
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
}

function ist_tramo_meses( string $fechas ): array {
	$meses = array( 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );
	$lista = implode( '|', $meses );
	if ( ! preg_match( "/^(?:de )?({$lista}) (?:a|hasta) ({$lista})$/i", trim( $fechas ), $tramo ) ) {
		return array();
	}
	$inicio = array_search( strtolower( $tramo[1] ), $meses, true );
	$fin    = array_search( strtolower( $tramo[2] ), $meses, true );
	$salida = array();
	foreach ( $meses as $i => $mes ) {
		$salida[ substr( $mes, 0, 3 ) ] = $inicio <= $fin ? $i >= $inicio && $i <= $fin : $i >= $inicio || $i <= $fin;
	}

	return $salida;
}

function ist_seccion_duracion( int $id ): void {
	$fechas = trim( (string) ist_meta( 'ist_fechas', $id ) );
	$datos  = array_filter(
		array(
			'Duración'        => trim( (string) ist_meta( 'ist_duracion', $id ) ),
			'Duración mínima' => trim( (string) ist_meta( 'ist_duracion_min', $id ) ),
			'Fechas'          => $fechas,
			'Lo más elegido'  => trim( (string) ist_meta( 'ist_duracion_opciones', $id ) ),
			'Extensión'       => trim( (string) ist_meta( 'ist_duracion_extension', $id ) ),
		),
		'strlen'
	);
	if ( ! $datos ) {
		return;
	}
	$titulo    = (string) ist_meta( 'ist_duracion_titulo', $id ) ?: ( '' !== $fechas ? 'Duración y *fechas*' : '¿Cuánto tiempo *dura*?' );
	$texto     = (string) ist_meta( 'ist_duracion_texto', $id );
	$meses     = ist_tramo_meses( $fechas );
	$principal = array_key_first( $datos );
	?>
	<section class="section">
		<div class="wrap tiempo">
			<div class="tiempo__texto">
				<h2><?php echo ist_resaltar( $titulo ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo nl2br( esc_html( $texto ) ); ?></p><?php endif; ?>
			</div>
			<dl class="tiempo__datos">
				<?php foreach ( $datos as $nombre => $valor ) : ?>
					<div<?php echo $nombre === $principal ? ' class="tiempo__principal' . ( mb_strlen( $valor ) > 20 ? ' tiempo__principal--largo' : '' ) . '"' : ''; ?>>
						<dt><?php echo esc_html( $nombre ); ?></dt>
						<dd>
							<?php echo esc_html( $valor ); ?>
							<?php if ( 'Fechas' === $nombre && $meses ) : ?>
								<span class="tiempo__meses" aria-hidden="true">
									<?php foreach ( $meses as $mes => $activo ) : ?><span<?php echo $activo ? ' class="es-activo"' : ''; ?>><?php echo esc_html( $mes ); ?></span><?php endforeach; ?>
								</span>
							<?php endif; ?>
						</dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>
	<?php
}

function ist_seccion_faq( int $id ): void {
	$faq = array_values( array_filter( (array) ist_meta( 'ist_faq', $id ) ) );
	if ( ! $faq ) {
		return;
	}
	$columnas = count( $faq ) > 3 ? array_chunk( $faq, (int) ceil( count( $faq ) / 2 ) ) : array( $faq );
	?>
	<section class="section section--oscura section--faq">
		<div class="wrap">
			<div class="cabecera">
				<span class="etiqueta">Preguntas frecuentes</span>
				<h2><?php echo ist_resaltar( ist_general( 'faq_titulo' ) ?: 'Preguntas *frecuentes*' ); ?></h2>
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
		'filtros' => (array) ( ist_meta( 'ist_filtros', $p->ID ) ?: array() ),
	);
}

function ist_opcion_destino( WP_Post $d ): array {
	return array(
		'id'      => $d->ID,
		'nombre'  => $d->post_title,
		'texto'   => '',
		'destino' => $d->ID,
		'accion'  => 'Ver programas',
		'filtros' => array(),
	);
}

function ist_opciones( array $opciones, bool $carrusel = true ): void {
	$total    = count( $opciones );
	$columnas = in_array( $total, array( 4, 7, 8 ), true ) || $total > 9 ? 4 : 3;
	?>
	<ul class="opciones opciones--<?php echo (int) $columnas; ?><?php echo $carrusel ? ' carrusel' : ''; ?>"<?php echo $carrusel ? ' data-carrusel' : ''; ?>>
		<?php foreach ( $opciones as $opcion ) : ?>
			<?php $img = ist_foto( $opcion['id'], 'ist_foto_tarjeta' ); ?>
			<li data-filtros="<?php echo esc_attr( implode( ' ', $opcion['filtros'] ) ); ?>">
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
						<span class="opcion__accion"><?php echo esc_html( $opcion['accion'] ); ?></span>
					</div>
				</a>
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
			wp_enqueue_script( 'ist-visor', get_theme_file_uri( 'assets/js/visor.js' ), array(), ist_asset_version( 'assets/js/visor.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
		if ( is_post_type_archive( 'programa' ) ) {
			wp_enqueue_script( 'ist-filtro', get_theme_file_uri( 'assets/js/filtro.js' ), array(), ist_asset_version( 'assets/js/filtro.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	25
);
