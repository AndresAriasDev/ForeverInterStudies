<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$id        = get_the_ID();
	$programas = get_posts(
		array(
			'post_type'   => 'programa',
			'numberposts' => -1,
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'meta_key'    => 'ist_destino',
			'meta_value'  => $id,
		)
	);
	// Si el programa principal ya sale en este destino, sus opciones no se repiten.
	$programas = array_filter( $programas, static fn( $p ) => ! $p->post_parent || $id !== (int) ist_meta( 'ist_destino', $p->post_parent ) );
	?>
	<section class="section portada">
		<div class="wrap">
			<div class="portada__grid portada__grid--pase">
				<div class="cabecera">
					<span class="etiqueta">Destino</span>
					<h1><?php echo ist_titulo_html( $id ); ?></h1>
					<?php if ( '' !== trim( get_the_content() ) ) : ?>
						<div class="portada__texto"><?php the_content(); ?></div>
					<?php endif; ?>
				</div>
				<?php ist_pase( $id, $id, get_the_title(), array_values( array_filter( array( (string) ist_meta( 'ist_idioma' ), (string) ist_meta( 'ist_moneda' ) ), 'strlen' ) ) ); ?>
			</div>
		</div>
	</section>

	<?php
	ist_seccion_opciones(
		(string) ist_meta( 'ist_opciones_titulo' ) ?: '¿Qué quieres hacer en *' . get_post_field( 'post_title', $id ) . '*?',
		(string) ist_meta( 'ist_opciones_texto' ) ?: ( 1 === count( $programas ) ? 'Este es el programa disponible en este destino. Entra y mira los detalles.' : 'Estos son los programas disponibles en este destino. Entra en el que más te llame y mira los detalles.' ),
		array_map( static fn( $p ) => ist_opcion_programa( $p, $p->post_parent ? get_post_field( 'post_title', $p->post_parent ) : '' ), array_values( $programas ) )
	);
	?>

	<?php
	$para  = (string) ist_meta( 'ist_para_quien' );
	$datos = array_filter(
		array(
			'Idioma' => (string) ist_meta( 'ist_idioma' ),
			'Moneda' => (string) ist_meta( 'ist_moneda' ),
			'Visa'   => (string) ist_meta( 'ist_visa' ),
		),
		'strlen'
	);
	if ( '' !== $para || $datos ) :
		?>
		<section class="section">
			<div class="wrap">
				<?php if ( '' !== $para ) : ?>
					<?php $foto_para = ist_foto( $id, 'ist_foto_para_quien' ); ?>
					<?php if ( $foto_para ) : ?>
						<div class="listas listas--filas"><div class="listas__bloque listas__bloque--foto">
							<?php echo wp_get_attachment_image( $foto_para, 'large', false, array( 'class' => 'listas__foto', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 92vw, 570px' ) ); ?>
							<div><h2>Para quién <span class="resalte">es</span></h2><p class="lead listas__texto"><?php echo esc_html( $para ); ?></p></div>
						</div></div>
					<?php else : ?>
						<div class="cabecera"><h2>Para quién <span class="resalte">es</span></h2><p class="lead"><?php echo esc_html( $para ); ?></p></div>
					<?php endif; ?>
				<?php endif; ?>
				<?php if ( $datos ) : ?>
					<div class="cabecera"><h2>Datos <span class="resalte">rápidos</span></h2></div>
					<div class="grilla">
						<?php foreach ( $datos as $nombre => $valor ) : ?>
							<div class="tarjeta"><h3><?php echo esc_html( $nombre ); ?></h3><p><?php echo esc_html( $valor ); ?></p></div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	ist_seccion_bloques( $id );
	ist_seccion_vive( $id, get_the_title() );
	$hay_faq = ist_seccion_faq( $id );
	ist_seccion_cierre( ist_general( 'destinos_cierre_titulo' ), ist_general( 'destinos_cierre_texto' ), ist_general( 'destinos_cierre_boton' ), $hay_faq );
endwhile;

get_footer();
