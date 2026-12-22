<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_es_nosotros(): bool {
	return is_page( 'nosotros' );
}

function ist_nosotros_portada(): void {
	ist_banner(
		array(
			'fotos'    => array_map( 'intval', explode( ',', ist_general( 'nosotros_foto' ) ) ),
			'etiqueta' => ist_general( 'nosotros_etiqueta' ),
			'titulo'   => ist_general( 'nosotros_titulo' ) ?: get_the_title(),
			'texto'    => ist_general( 'nosotros_texto' ),
			'botones'  => array(
				array( ist_general( 'nosotros_boton' ) ?: 'Quiero asesoría', '#formulario' ),
				array( 'Ver programas', home_url( '/programas/' ) ),
			),
			'datos'    => ist_lineas( 'nosotros_datos' ),
		)
	);
}

function ist_nosotros_foto( string $clave ): void {
	$img = ist_foto_general( $clave ) ?: ist_foto_ejemplo();
	if ( $img ) {
		echo '<div class="incluye__foto">' . wp_get_attachment_image( $img, 'large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 92vw, 570px' ) ) . '</div>';
	}
}

function ist_nosotros_historia(): void {
	$titulo = ist_general( 'nosotros_historia_titulo' );
	if ( '' === $titulo ) {
		return;
	}
	?>
	<section class="section">
		<div class="wrap incluye incluye--foto historia">
			<?php ist_nosotros_foto( 'nosotros_historia_foto' ); ?>
			<div>
				<h2><?php echo ist_resaltar( $titulo ); ?></h2>
				<?php foreach ( ist_lineas( 'nosotros_historia_texto' ) as $parrafo ) : ?>
					<p class="lead"><?php echo esc_html( $parrafo ); ?></p>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

function ist_nosotros_icono( string $titulo ): string {
	$iconos = array(
		'visa|documento|requisito'  => 'documento',
		'proceso|orden|paso|tiempo' => 'calendario',
		'caso|perfil|persona|ti\b'  => 'personas',
		'asesor|respuesta|consulta' => 'idioma',
		'programa|estudi|formaci'   => 'birrete',
		'destino|pa[ií]s|viaje'     => 'avion',
	);
	foreach ( $iconos as $palabras => $icono ) {
		if ( preg_match( "/{$palabras}/iu", $titulo ) ) {
			return $icono;
		}
	}

	return '';
}

function ist_nosotros_esperar(): void {
	$titulo = ist_general( 'nosotros_esperar_titulo' );
	$puntos = ist_pasos( 'nosotros_esperar_lista' );
	if ( '' === $titulo || ! $puntos ) {
		return;
	}
	?>
	<section class="section section--arena">
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, ist_general( 'nosotros_esperar_texto' ) ); ?>
			<ul class="boletos" style="--ist-columnas: <?php echo in_array( count( $puntos ), array( 3, 5, 6, 9 ), true ) ? 3 : 4; ?>">
				<?php foreach ( $puntos as list( $nombre, $detalle ) ) : ?>
					<li class="boleto">
						<div class="boleto__cuerpo">
							<div class="boleto__talon"><span class="boleto__icono"><?php echo ist_icono( ist_nosotros_icono( $nombre ) ); ?></span></div>
							<div class="boleto__texto">
								<?php if ( '' !== $nombre ) : ?><h3><?php echo esc_html( $nombre ); ?></h3><?php endif; ?>
								<p><?php echo esc_html( $detalle ); ?></p>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
}

function ist_nosotros_mision(): void {
	$titulo  = ist_general( 'nosotros_mision_titulo' );
	$bloques = array_filter(
		array(
			array( 'mision', 'Nuestra misión', 'brujula' ),
			array( 'vision', 'Nuestra visión', 'estrella' ),
		),
		static fn( $b ) => '' !== ist_general( "nosotros_{$b[0]}" )
	);
	if ( '' === $titulo || ! $bloques ) {
		return;
	}
	$fondo = ist_foto_general( 'nosotros_mision_foto' );
	?>
	<section class="section section--oscura<?php echo $fondo ? ' section--foto' : ''; ?>">
		<?php ist_fondo( $fondo ); ?>
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, '' ); ?>
			<div class="proposito">
				<?php foreach ( $bloques as list( $clave, $nombre, $icono ) ) : ?>
					<?php $texto = ist_general( "nosotros_{$clave}_texto" ); ?>
					<div class="proposito__bloque proposito__bloque--<?php echo esc_attr( $clave ); ?>">
						<div class="proposito__rotulo"><span class="proposito__icono"><?php echo ist_icono( $icono ); ?></span><h3><?php echo esc_html( $nombre ); ?></h3></div>
						<p class="proposito__frase"><?php echo nl2br( esc_html( ist_general( "nosotros_{$clave}" ) ) ); ?></p>
						<?php if ( '' !== $texto ) : ?><p class="proposito__texto"><?php echo nl2br( esc_html( $texto ) ); ?></p><?php endif; ?>
						<span class="proposito__marca" aria-hidden="true"><?php echo ist_icono( $icono ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

function ist_nosotros_cifras(): void {
	$cifras = array();
	foreach ( ist_lineas( 'nosotros_cifras' ) as $linea ) {
		if ( preg_match( '/^(\+?\d[\d.,]*[+%]?)\s+(.+)$/u', $linea, $partes ) ) {
			$cifras[] = array( $partes[1], $partes[2] );
		}
	}
	if ( ! $cifras ) {
		return;
	}
	$titulo = ist_general( 'nosotros_cifras_titulo' );
	?>
	<section class="section section--arena">
		<div class="wrap">
			<?php if ( '' !== $titulo ) { ist_inicio_cabecera( $titulo, '' ); } ?>
			<ul class="cifras">
				<?php foreach ( $cifras as list( $numero, $texto ) ) : ?>
					<li><strong><?php echo esc_html( $numero ); ?></strong> <span><?php echo esc_html( $texto ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
}

/** Solo los países con programas publicados. */
function ist_nosotros_donde(): void {
	$titulo   = ist_general( 'nosotros_donde_titulo' );
	$cuenta   = array_map( 'count', ist_destinos_programas() );
	$destinos = array_filter( ist_inicio_paises(), static fn( $d ) => ! empty( $cuenta[ $d->ID ] ) );
	if ( '' === $titulo || ! $destinos ) {
		return;
	}
	?>
	<section class="section">
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, ist_general( 'nosotros_donde_texto' ) ); ?>
			<ul class="rumbos">
				<?php foreach ( $destinos as $d ) : ?>
					<li>
						<a class="rumbo" href="<?php echo esc_url( get_permalink( $d ) ); ?>">
							<?php ist_bandera( $d->ID ); ?>
							<span>
								<strong><?php echo esc_html( $d->post_title ); ?></strong>
								<span><?php echo esc_html( 1 === $cuenta[ $d->ID ] ? '1 programa' : "{$cuenta[ $d->ID ]} programas" ); ?></span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="botones botones--cierre botones--centro"><a class="btn btn--secundario" href="<?php echo esc_url( home_url( '/destinos/' ) ); ?>">Ver todos los destinos</a></div>
		</div>
	</section>
	<?php
}

function ist_nosotros_equipo(): void {
	$personas = ist_lineas( 'nosotros_equipo' );
	if ( ! $personas ) {
		return;
	}
	$fotos  = array_values( array_filter( array_map( 'intval', explode( ',', ist_general( 'nosotros_equipo_fotos' ) ) ) ) );
	$titulo = ist_general( 'nosotros_equipo_titulo' );
	?>
	<section class="section section--arena">
		<div class="wrap">
			<?php if ( '' !== $titulo ) { ist_inicio_cabecera( $titulo, ist_general( 'nosotros_equipo_texto' ) ); } ?>
			<ul class="equipo">
				<?php foreach ( $personas as $i => $persona ) : ?>
					<?php
					list( $nombre, $cargo ) = array_pad( array_map( 'trim', explode( ': ', $persona, 2 ) ), 2, '' );
					$img = isset( $fotos[ $i ] ) && wp_attachment_is_image( $fotos[ $i ] ) ? $fotos[ $i ] : ist_foto_ejemplo();
					?>
					<li>
						<?php echo $img ? wp_get_attachment_image( $img, 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 44vw, 270px' ) ) : ''; ?>
						<h3><?php echo esc_html( $nombre ); ?></h3>
						<?php if ( '' !== $cargo ) : ?><p><?php echo esc_html( $cargo ); ?></p><?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
}

function ist_nosotros_testimonios(): void {
	$testimonios = array_filter( ist_pasos( 'nosotros_testimonios' ), static fn( $t ) => '' !== $t[0] );
	if ( ! $testimonios ) {
		return;
	}
	$titulo = ist_general( 'nosotros_testimonios_titulo' );
	?>
	<section class="section">
		<div class="wrap">
			<?php if ( '' !== $titulo ) { ist_inicio_cabecera( $titulo, '' ); } ?>
			<div class="testimonios">
				<?php foreach ( $testimonios as list( $nombre, $frase ) ) : ?>
					<figure>
						<blockquote><p><?php echo esc_html( $frase ); ?></p></blockquote>
						<figcaption><?php echo esc_html( $nombre ); ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

function ist_nosotros_oficina(): void {
	$titulo = ist_general( 'nosotros_oficina_titulo' );
	if ( '' === $titulo ) {
		return;
	}
	$texto = ist_general( 'nosotros_oficina_texto' );
	?>
	<section class="section section--arena">
		<div class="wrap incluye incluye--foto incluye--derecha">
			<?php ist_nosotros_foto( 'nosotros_oficina_foto' ); ?>
			<div>
				<h2><?php echo ist_resaltar( $titulo ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
				<dl class="oficina">
					<div><dt>Dirección</dt><dd><?php echo esc_html( IST_DIRECCION ); ?>, Guayaquil, Ecuador</dd></div>
					<div><dt>WhatsApp</dt><dd><a href="<?php echo esc_url( ist_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( IST_WHATSAPP_VISIBLE ); ?></a></dd></div>
					<div><dt>Correo</dt><dd><a href="mailto:<?php echo esc_attr( IST_EMAIL ); ?>"><?php echo str_replace( '@', '@<wbr>', esc_html( IST_EMAIL ) ); ?></a></dd></div>
				</dl>
				<div class="botones botones--cierre"><a class="btn btn--secundario" href="<?php echo esc_url( IST_MAPA_URL ); ?>" target="_blank" rel="noopener noreferrer">Cómo llegar</a></div>
			</div>
		</div>
	</section>
	<?php
}

add_filter( 'wpseo_schema_webpage_type', static fn( $tipo ) => ist_es_nosotros() ? array( 'WebPage', 'AboutPage' ) : $tipo );

/** Dirección y contacto dentro de la organización que ya imprime Yoast. */
add_filter(
	'wpseo_schema_organization',
	static function ( $organizacion ) {
		if ( ! is_array( $organizacion ) || ! ist_es_nosotros() ) {
			return $organizacion;
		}

		return array_merge(
			$organizacion,
			array(
				'@type'     => array( 'Organization', 'LocalBusiness' ),
				'name'      => 'InterStudies',
				'email'     => IST_EMAIL,
				'telephone' => '+' . IST_WHATSAPP,
				'hasMap'    => IST_MAPA_URL,
				'address'   => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => IST_DIRECCION,
					'addressLocality' => 'Guayaquil',
					'addressCountry'  => 'EC',
				),
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ist_es_nosotros() ) {
			wp_enqueue_style( 'ist-nosotros', get_theme_file_uri( 'assets/css/nosotros.css' ), array( 'ist-paginas' ), ist_asset_version( 'assets/css/nosotros.css' ) );
		}
	},
	27
);
