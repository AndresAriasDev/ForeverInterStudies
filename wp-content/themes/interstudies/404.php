<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="section section--404">
	<div class="wrap">
		<div class="cabecera">
			<span class="etiqueta">Error 404</span>
			<h1>Esta página no existe, pero <span class="resalte">tu próximo destino</span> sí</h1>
			<div class="botones">
				<a class="btn" href="<?php echo esc_url( home_url( '/programas/' ) ); ?>">Ver programas</a>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
