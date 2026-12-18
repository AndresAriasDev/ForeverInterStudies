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
		<div class="grilla">
			<?php foreach ( $wp_query->posts as $ist_d ) : ?>
				<a class="tarjeta tarjeta--enlace" href="<?php echo esc_url( get_permalink( $ist_d ) ); ?>">
					<?php ist_tarjeta_foto( $ist_d->ID, $ist_d->ID ); ?>
					<h3><?php echo esc_html( $ist_d->post_title ); ?></h3>
					<span class="tarjeta__enlace">Ver programas en <?php echo esc_html( $ist_d->post_title ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
ist_seccion_cierre( ist_general( 'destinos_cierre_titulo' ), ist_general( 'destinos_cierre_texto' ), ist_general( 'destinos_cierre_boton' ) );
get_footer();
