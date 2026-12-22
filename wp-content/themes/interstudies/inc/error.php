<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_error_accesos(): array {
	$rutas   = array(
		'programas' => array( '/programas/', 'birrete' ),
		'destinos'  => array( '/destinos/', 'avion' ),
		'blog'      => array( '/blog/', 'documento' ),
		'contacto'  => array( '/contacto/', 'idioma' ),
	);
	$accesos = array();
	foreach ( ist_pasos( 'error_accesos' ) as list( $nombre, $detalle ) ) {
		$ruta = $rutas[ sanitize_title( $nombre ) ] ?? null;
		if ( $ruta ) {
			$accesos[] = array( $nombre, $detalle, home_url( $ruta[0] ), $ruta[1] );
		}
	}

	return $accesos;
}

function ist_error_pagina(): void {
	$etiqueta  = ist_general( 'error_etiqueta' );
	$texto     = ist_general( 'error_texto' );
	$whats     = ist_general( 'error_whatsapp' );
	$programas = ist_programas_principales();
	$accesos   = ist_error_accesos();
	?>
	<section class="section section--arena aviso">
		<div class="wrap">
			<div class="cabecera">
				<?php if ( '' !== $etiqueta ) : ?><span class="etiqueta"><?php echo esc_html( $etiqueta ); ?></span><?php endif; ?>
				<h1><?php echo ist_resaltar( ist_general( 'error_titulo' ) ?: 'Esta página no existe' ); ?></h1>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
			</div>
			<?php if ( $programas ) { ist_buscador( $programas ); } ?>
			<?php if ( $accesos ) : ?>
				<ul class="accesos">
					<?php foreach ( $accesos as list( $nombre, $detalle, $enlace, $icono ) ) : ?>
						<li>
							<a class="acceso" href="<?php echo esc_url( $enlace ); ?>">
								<span class="acceso__icono"><?php echo ist_icono( $icono ); ?></span>
								<span><strong><?php echo esc_html( $nombre ); ?></strong><span class="acceso__detalle"><?php echo esc_html( $detalle ); ?></span></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( '' !== $whats ) : ?>
				<div class="botones botones--cierre botones--centro"><a class="btn" href="<?php echo esc_url( ist_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $whats ); ?></a></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/** Yoast deja el título de esta página en el idioma con el que se instaló. */
add_filter( 'wpseo_title', static fn( $titulo ) => is_404() ? 'Página no encontrada | InterStudies' : $titulo );
