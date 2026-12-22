<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Fotos elegidas en Página Destinos; si no hay, una foto de cada país. */
function ist_destinos_fotos( string $clave, array $destinos, string $campo, int $max ): array {
	$fotos = array_filter( array_map( 'intval', explode( ',', ist_general( $clave ) ) ), 'wp_attachment_is_image' );
	if ( ! $fotos ) {
		$fotos = array_filter( array_map( static fn( $d ) => ist_foto( $d->ID, $campo ), $destinos ) );
	}

	return array_slice( array_values( $fotos ), 0, $max );
}

function ist_destinos_portada( array $destinos ): void {
	ist_banner(
		array(
			'fotos'    => ist_destinos_fotos( 'destinos_foto', $destinos, 'ist_foto_principal', IST_BANNER_MAX ),
			'etiqueta' => ist_general( 'destinos_etiqueta' ),
			'titulo'   => ist_general( 'destinos_titulo' ),
			'texto'    => ist_general( 'destinos_texto' ),
			'botones'  => array(
				array( ist_general( 'destinos_boton' ) ?: 'Quiero asesoría', '#formulario' ),
				array( 'Ver destinos', '#destinos' ),
			),
			'datos'    => ist_lineas( 'destinos_datos' ),
		)
	);
}

/** La foto cubre la tarjeta a lo alto: el ancho que necesita depende de su proporción. Los altos son los de destinos.css. */
function ist_destino_sizes( int $img, bool $entera ): string {
	if ( $entera ) {
		return '(max-width: 1212px) 100vw, 1180px';
	}
	$datos = wp_get_attachment_metadata( $img );
	$forma = empty( $datos['height'] ) ? 1.5 : $datos['width'] / $datos['height'];

	return vsprintf( '(max-width: 760px) max(100vw, %dpx), (max-width: 1000px) max(50vw, %dpx), %dpx', array_map( static fn( $alto ) => (int) ceil( max( 280, $alto * $forma ) ), array( 288, 336, 384 ) ) );
}

function ist_destinos_lista( array $destinos ): void {
	if ( ! $destinos ) {
		return;
	}
	$titulo = ist_general( 'destinos_lista_titulo' );
	// La última, si queda sola en su fila, la ocupa entera.
	$ultimo = count( $destinos ) % 4 === 1 ? count( $destinos ) - 1 : -1;
	?>
	<section class="section section--arena" id="destinos">
		<div class="wrap">
			<?php if ( '' !== $titulo ) : ?>
				<?php ist_inicio_cabecera( $titulo, ist_general( 'destinos_lista_texto' ) ); ?>
			<?php else : ?>
				<h2 class="solo-lector">Destinos</h2>
			<?php endif; ?>
			<ul class="destinos">
				<?php foreach ( $destinos as $i => $d ) : ?>
					<?php
					$img   = ist_foto( $d->ID, 'ist_foto_tarjeta' );
					$frase = (string) ist_meta( 'ist_frase', $d->ID );
					$total = count( ist_destinos_programas()[ $d->ID ] ?? array() );
					?>
					<li>
						<a class="destino" href="<?php echo esc_url( get_permalink( $d ) ); ?>">
							<?php echo $img ? wp_get_attachment_image( $img, 'large', false, array( 'class' => 'destino__foto', 'loading' => 'lazy', 'sizes' => ist_destino_sizes( $img, $i === $ultimo ) ) ) : ''; ?>
							<?php ist_bandera( $d->ID ); ?>
							<h3><?php echo esc_html( $d->post_title ); ?></h3>
							<?php if ( '' !== $frase ) : ?><div class="destino__frase"><p><?php echo esc_html( $frase ); ?></p></div><?php endif; ?>
							<span class="destino__accion"><?php echo esc_html( $total ? sprintf( 'Ver %d %s', $total, 1 === $total ? 'programa' : 'programas' ) : 'Ver destino' ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
}

function ist_destinos_elegir(): void {
	$pistas = ist_lineas( 'destinos_elegir_lista' );
	if ( $pistas ) {
		ist_seccion_incluye( ist_general( 'destinos_elegir_titulo' ), ist_general( 'destinos_elegir_texto' ), array( '' => $pistas ), ist_foto_general( 'destinos_elegir_foto' ), false, false, ist_general( 'destinos_elegir_boton' ) );
	}
}

function ist_destinos_galeria( array $destinos ): void {
	$fotos = ist_destinos_fotos( 'destinos_vive_fotos', $destinos, 'ist_foto_vive_1', 5 );
	if ( $fotos ) {
		ist_seccion_mosaico( ist_general( 'destinos_vive_titulo' ), ist_general( 'destinos_vive_texto' ), $fotos, true );
	}
}

/** La lista de países, dentro de los datos estructurados que ya imprime Yoast para la página. */
add_filter(
	'wpseo_schema_webpage',
	static function ( $pagina ) {
		if ( ! is_array( $pagina ) || ! is_post_type_archive( 'destino' ) ) {
			return $pagina;
		}
		$items = array();
		foreach ( $GLOBALS['wp_query']->posts as $i => $d ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $d->post_title,
				'url'      => get_permalink( $d ),
			);
		}
		if ( $items ) {
			$pagina['mainEntity'] = array(
				'@type'           => 'ItemList',
				'numberOfItems'   => count( $items ),
				'itemListElement' => $items,
			);
		}

		return $pagina;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_post_type_archive( 'destino' ) ) {
			wp_enqueue_style( 'ist-destinos', get_theme_file_uri( 'assets/css/destinos.css' ), array( 'ist-paginas', 'ist-programas' ), ist_asset_version( 'assets/css/destinos.css' ) );
		}
	},
	27
);
