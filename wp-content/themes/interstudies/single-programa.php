<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$id      = get_the_ID();
	$padre   = wp_get_post_parent_id( $id );
	$hijos   = ist_hijos( $id );
	$destino = (int) ist_meta( 'ist_destino' );
	$boton   = (string) ist_meta( 'ist_boton' ) ?: 'Asesoría gratuita';
	$sub     = (string) ist_meta( 'ist_subtitulo' );
	?>
	<?php
	$datos    = array_values( array_filter( array_map( 'trim', explode( '·', $sub ) ) ) );
	$lugar    = $destino ? get_the_title( $destino ) : '';
	$con_pase = $destino > 0 || $datos || ist_foto( $id, 'ist_foto_principal' );
	?>
	<section class="section portada">
		<div class="wrap">
			<div class="portada__grid<?php echo $con_pase ? ' portada__grid--pase' : ''; ?>">
				<div class="cabecera">
					<span class="etiqueta"><?php echo esc_html( $padre ? get_the_title( $padre ) : 'Programa' ); ?></span>
					<h1><?php echo ist_titulo_html( $id ); ?></h1>
					<?php if ( '' !== trim( get_the_content() ) ) : ?>
						<div class="portada__texto"><?php the_content(); ?></div>
					<?php endif; ?>
					<div class="botones">
						<a class="btn" href="<?php echo esc_url( home_url( '/asesoria-gratuita/' ) ); ?>"><?php echo esc_html( $boton ); ?></a>
						<a class="btn btn--terciario" href="<?php echo esc_url( ist_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
					</div>
				</div>
				<?php
				if ( $con_pase ) {
					ist_pase( $id, $destino, $lugar ?: get_the_title(), $datos );
				}
				?>
			</div>
		</div>
	</section>

	<?php
	$por_pais = $hijos && ! array_filter( $hijos, static fn( $h ) => ! (int) ist_meta( 'ist_destino', $h->ID ) );
	ist_seccion_opciones(
		(string) ist_meta( 'ist_opciones_titulo' ) ?: ( $por_pais ? '¿En qué país *te imaginas*?' : 'Encuentra la opción *para ti*' ),
		(string) ist_meta( 'ist_opciones_texto' ) ?: ( $por_pais ? 'Cada destino es una experiencia distinta. Entra en el que más te llame y mira los detalles.' : 'Hay más de una forma de vivir este programa. Entra en la que más te llame y mira los detalles.' ),
		array_map( 'ist_opcion_programa', $hijos )
	);
	?>

	<?php
	$listas    = array();
	$con_fotos = false;
	foreach (
		array(
			'ist_vivir'                  => array( 'Lo que ganas', 'ist_foto_vivir' ),
			'ist_incluye'                => array( 'Qué incluye', '' ),
			'ist_requisitos'             => array( 'Requisitos', 'ist_foto_requisitos' ),
			'ist_requisitos_migratorios' => array( 'Requisitos migratorios', '' ),
		) as $clave => $def
	) {
		$items = array_filter( (array) ist_meta( $clave ) );
		if ( $items ) {
			$img       = '' !== $def[1] ? ist_foto( $id, $def[1] ) : 0;
			$con_fotos = $con_fotos || $img;
			$listas[]  = array( $def[0], $items, $img );
		}
	}
	if ( $listas ) :
		$clase = $con_fotos ? 'filas' : ( array( 1 => 'una', 3 => 'tres' )[ count( $listas ) ] ?? 'dos' );
		?>
		<section class="section<?php echo $hijos ? '' : ' section--arena'; ?>">
			<div class="wrap">
				<div class="listas listas--<?php echo esc_attr( $clase ); ?>">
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
	<?php endif; ?>

	<?php ist_seccion_bloques( $id, $hijos || ! $listas ); ?>

	<?php
	$duracion = array_filter(
		array(
			'Duración'    => (string) ist_meta( 'ist_duracion' ),
			'Fechas'      => (string) ist_meta( 'ist_fechas' ),
			'Mínimo'      => (string) ist_meta( 'ist_duracion_min' ),
			'Más elegida' => (string) ist_meta( 'ist_duracion_opciones' ),
			'Extensión'   => (string) ist_meta( 'ist_duracion_extension' ),
		),
		'strlen'
	);
	if ( $duracion ) :
		?>
		<section class="section">
			<div class="wrap">
				<div class="cabecera"><h2>Duración y <span class="resalte">fechas</span></h2></div>
				<div class="grilla">
					<?php foreach ( $duracion as $nombre => $valor ) : ?>
						<div class="tarjeta"><h3><?php echo esc_html( $nombre ); ?></h3><p><?php echo esc_html( $valor ); ?></p></div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php ist_seccion_vive( $id, $lugar ); ?>

	<?php
	ist_seccion_acompanamos();
	$hay_faq = ist_seccion_faq( $id );

	$relacionados = $padre ? array_filter( ist_hijos( $padre ), static fn( $p ) => $p->ID !== $id ) : array();
	if ( $relacionados ) {
		ist_seccion_opciones( 'Otras opciones de *' . get_post_field( 'post_title', $padre ) . '*', '', array_map( 'ist_opcion_programa', array_values( $relacionados ) ), false );
	}
	ist_seccion_cierre( ist_general( 'cierre_titulo' ), ist_general( 'cierre_texto' ), 'Asesoría gratuita', $hay_faq && ! $relacionados );
endwhile;

get_footer();
