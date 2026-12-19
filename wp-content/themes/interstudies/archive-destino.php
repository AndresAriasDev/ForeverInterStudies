<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="section portada">
	<div class="wrap">
		<div class="cabecera">
			<h1><?php echo esc_html( ist_general( 'destinos_titulo' ) ); ?></h1>
			<p class="lead"><?php echo esc_html( ist_general( 'destinos_texto' ) ); ?></p>
		</div>
		<?php ist_opciones( array_map( 'ist_opcion_destino', $wp_query->posts ), false ); ?>
	</div>
</section>
<?php
ist_seccion_cierre( ist_general( 'destinos_cierre_titulo' ), ist_general( 'destinos_cierre_texto' ), ist_general( 'destinos_cierre_boton' ) );
get_footer();
