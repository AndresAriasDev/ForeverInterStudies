<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_error_pagina(): void {
	$etiqueta  = ist_general( 'error_etiqueta' );
	$texto     = ist_general( 'error_texto' );
	$programas = ist_programas_principales();
	?>
	<section class="section section--arena aviso">
		<div class="wrap">
			<div class="cabecera">
				<?php if ( '' !== $etiqueta ) : ?><span class="etiqueta"><?php echo esc_html( $etiqueta ); ?></span><?php endif; ?>
				<h1><?php echo ist_resaltar( ist_general( 'error_titulo' ) ?: 'Esta página no existe' ); ?></h1>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
			</div>
			<?php if ( $programas ) { ist_buscador( $programas ); } ?>
		</div>
	</section>
	<?php
}

/** Yoast deja el título de esta página en el idioma con el que se instaló. */
add_filter( 'wpseo_title', static fn( $titulo ) => is_404() ? 'Página no encontrada | InterStudies' : $titulo );
