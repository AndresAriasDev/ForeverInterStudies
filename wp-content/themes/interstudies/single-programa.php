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
						<div class="portada__texto">
							<?php
							// Sin los párrafos en blanco del final, que dejan un hueco antes del boleto.
							echo preg_replace( '#(?:<p[^>]*>(?:\s|&nbsp;|\x{00A0})*</p>\s*)+$#u', '', trim( apply_filters( 'the_content', get_the_content() ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
							?>
						</div>
					<?php endif; ?>
					<div class="botones">
						<a class="btn" href="<?php echo esc_url( ist_url_asesoria() ); ?>"><?php echo esc_html( $boton ); ?></a>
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
	$arena   = ! $hijos;
	$derecha = false;
	$hay     = false;
	foreach (
		array(
			'vivir'      => 'Lo que *ganas*',
			'incluye'    => 'Qué *incluye*',
			'requisitos' => 'Requisitos para *aplicar*',
		) as $clave => $titulo
	) {
		$grupos = array( '' => array_filter( (array) ist_meta( "ist_{$clave}" ) ) );
		if ( 'requisitos' === $clave ) {
			$grupos['Requisitos migratorios'] = array_filter( (array) ist_meta( 'ist_requisitos_migratorios' ) );
		}
		$grupos = array_filter( $grupos );
		if ( ! $grupos ) {
			continue;
		}
		$img = ist_foto( $id, "ist_foto_{$clave}" );
		ist_seccion_incluye( (string) ist_meta( "ist_{$clave}_titulo" ) ?: $titulo, (string) ist_meta( "ist_{$clave}_texto" ), $grupos, $img, $arena, $derecha );
		$hay     = true;
		$arena   = ! $arena;
		$derecha = $img ? ! $derecha : $derecha;
	}
	$arena = ist_seccion_bloques( $id, ! $hay || $arena, $derecha );
	$arena = ist_seccion_vive( $id, $lugar, $arena );
	ist_seccion_acompanamos( $arena );
	ist_seccion_faq( $id );
	ist_seccion_asesoria();

	$relacionados = $padre ? array_filter( ist_hijos( $padre ), static fn( $p ) => $p->ID !== $id ) : array();
	if ( $relacionados ) {
		ist_seccion_opciones( 'Otras opciones de *' . get_post_field( 'post_title', $padre ) . '*', '', array_map( 'ist_opcion_programa', array_values( $relacionados ) ), false );
	}
endwhile;

get_footer();
