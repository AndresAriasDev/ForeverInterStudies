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
			'Idioma' => array( 'idioma', (string) ist_meta( 'ist_idioma' ) ),
			'Moneda' => array( 'moneda', (string) ist_meta( 'ist_moneda' ) ),
			'Visa'   => array( 'documento', (string) ist_meta( 'ist_visa' ) ),
		),
		static fn( $dato ) => '' !== $dato[1]
	);
	if ( '' !== $para || $datos ) :
		$foto_para = '' !== $para ? ist_foto( $id, 'ist_foto_para_quien' ) : 0;
		$nivel     = '' !== $para ? 'h3' : 'h2';
		?>
		<section class="section">
			<div class="wrap">
				<div class="perfil<?php echo '' !== $para && $datos ? ' perfil--doble' : ''; ?><?php echo $foto_para ? ' perfil--foto' : ''; ?>">
					<?php if ( '' !== $para ) : ?>
						<div class="perfil__cuerpo">
							<?php if ( $foto_para ) : ?>
								<?php echo wp_get_attachment_image( $foto_para, 'large', false, array( 'class' => 'perfil__foto', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 92vw, 300px' ) ); ?>
							<?php endif; ?>
							<div class="perfil__texto">
								<h2>Para quién <span class="resalte">es</span></h2>
								<p><?php echo esc_html( $para ); ?></p>
							</div>
						</div>
					<?php endif; ?>
					<?php if ( $datos ) : ?>
						<div class="perfil__talon">
							<<?php echo $nivel; ?> class="perfil__titulo">Datos <span class="resalte">rápidos</span></<?php echo $nivel; ?>>
							<dl class="perfil__datos">
								<?php foreach ( $datos as $nombre => list( $icono, $valor ) ) : ?>
									<div>
										<dt><span class="perfil__icono"><?php echo ist_icono( $icono ); ?></span><?php echo esc_html( $nombre ); ?></dt>
										<dd><?php echo esc_html( $valor ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	ist_seccion_bloques( $id );
	ist_seccion_vive( $id, get_the_title() );
	ist_seccion_faq( $id );
	ist_seccion_asesoria();
endwhile;

get_footer();
