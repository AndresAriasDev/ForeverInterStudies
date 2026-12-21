<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_foto_general( string $clave ): int {
	$img = (int) ist_general( $clave );

	return $img && wp_attachment_is_image( $img ) ? $img : 0;
}

function ist_lineas( string $clave ): array {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', ist_general( $clave ) ) ), 'strlen' ) );
}

function ist_programas_portada(): void {
	$img      = ist_foto_general( 'programas_foto' );
	$etiqueta = ist_general( 'programas_etiqueta' );
	$texto    = ist_general( 'programas_texto' );
	$datos    = ist_lineas( 'programas_datos' );
	?>
	<section class="section section--oscura banner<?php echo $img ? ' banner--foto' : ''; ?>">
		<?php
		if ( $img ) {
			echo wp_get_attachment_image( $img, 'large', false, array( 'class' => 'banner__foto', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) );
		}
		?>
		<div class="wrap">
			<div class="banner__texto">
				<?php if ( '' !== $etiqueta ) : ?><span class="etiqueta"><?php echo esc_html( $etiqueta ); ?></span><?php endif; ?>
				<h1><?php echo ist_resaltar( ist_general( 'programas_titulo' ) ); ?></h1>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
				<div class="botones">
					<a class="btn" href="#formulario"><?php echo esc_html( ist_general( 'programas_boton' ) ?: 'Quiero asesoría' ); ?></a>
					<a class="btn btn--terciario" href="#programas">Ver programas</a>
				</div>
				<?php if ( $datos ) : ?>
					<ul class="banner__datos"><?php foreach ( $datos as $dato ) : ?><li><?php echo esc_html( $dato ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

function ist_programas_etapas( array $programas ): void {
	$por_slug = array_column( $programas, null, 'post_name' );
	$etapas   = array();
	for ( $n = 1; $n <= 4; $n++ ) {
		$titulo  = ist_general( "programas_etapa_{$n}_titulo" );
		$enlaces = array_intersect_key( $por_slug, array_flip( explode( ',', ist_general( "programas_etapa_{$n}_programas" ) ) ) );
		if ( '' !== $titulo && $enlaces ) {
			$etapas[] = array( $titulo, ist_general( "programas_etapa_{$n}_texto" ), $enlaces );
		}
	}
	if ( ! $etapas ) {
		return;
	}
	$texto = ist_general( 'programas_etapas_texto' );
	?>
	<section class="section section--arena">
		<div class="wrap">
			<div class="cabecera">
				<h2><?php echo ist_resaltar( ist_general( 'programas_etapas_titulo' ) ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
			</div>
			<ul class="salidas">
				<?php foreach ( $etapas as list( $titulo, $detalle, $enlaces ) ) : ?>
					<li>
						<h3><?php echo esc_html( $titulo ); ?></h3>
						<p><?php echo esc_html( $detalle ); ?></p>
						<ul class="salidas__enlaces" aria-label="<?php echo esc_attr( $titulo ); ?>">
							<?php foreach ( $enlaces as $p ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( $p->post_title ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
}

function ist_programa_destinos( WP_Post $p ): array {
	$ids = array_map( static fn( $x ) => (int) ist_meta( 'ist_destino', $x->ID ), array_merge( array( $p ), ist_hijos( $p->ID ) ) );

	return array_values( array_unique( array_filter( $ids, static fn( $id ) => $id && 'publish' === get_post_status( $id ) ) ) );
}

function ist_programa_tarjeta( WP_Post $p ): void {
	$img      = ist_foto( $p->ID, 'ist_foto_tarjeta' );
	$url      = get_permalink( $p );
	$resumen  = (string) ist_meta( 'ist_resumen', $p->ID );
	$datos    = array_map( static fn( $d ) => array_pad( explode( ': ', $d, 2 ), 2, '' ), array_filter( (array) ist_meta( 'ist_comparar', $p->ID ) ) );
	$destinos = ist_programa_destinos( $p );
	?>
	<li>
		<article class="programa">
			<div class="programa__foto">
				<?php
				if ( $img ) {
					echo wp_get_attachment_image( $img, 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 80vw, (max-width: 1000px) 260px, 220px' ) );
				}
				?>
			</div>
			<div class="programa__texto">
				<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $p->post_title ); ?></a></h3>
				<?php if ( $destinos ) : ?>
					<ul class="programa__destinos" aria-label="Destinos">
						<?php foreach ( $destinos as $d ) : ?>
							<li title="<?php echo esc_attr( get_the_title( $d ) ); ?>"><?php ist_bandera( $d ); ?><span<?php echo count( $destinos ) > 1 ? ' class="solo-lector"' : ''; ?>><?php echo esc_html( get_the_title( $d ) ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( '' !== $resumen ) : ?><p><?php echo esc_html( $resumen ); ?></p><?php endif; ?>
				<?php if ( $datos ) : ?>
					<dl>
						<?php foreach ( $datos as list( $rotulo, $valor ) ) : ?>
							<div><dt><?php echo esc_html( $rotulo ); ?></dt><dd><?php echo esc_html( $valor ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
				<div class="programa__acciones">
					<span class="btn btn--compacto" aria-hidden="true">Ver programa</span>
					<a href="#formulario" aria-label="<?php echo esc_attr( 'Quiero asesoría sobre ' . $p->post_title ); ?>">Quiero asesoría</a>
				</div>
			</div>
		</article>
	</li>
	<?php
}

function ist_programas_grupos( array $programas ): void {
	$grupos = array( 'estudiar' => array(), 'trabajar' => array() );
	foreach ( $programas as $p ) {
		$es_trabajo = array_intersect( array( 'trabajar', 'practicas' ), (array) ist_meta( 'ist_filtros', $p->ID ) );
		$grupos[ $es_trabajo ? 'trabajar' : 'estudiar' ][] = $p;
	}
	$grupos = array_filter( $grupos );
	$ancla  = ' id="programas"';
	foreach ( $grupos as $clave => $lista ) {
		$texto = ist_general( "programas_{$clave}_texto" );
		?>
		<section class="section<?php echo 'trabajar' === $clave ? ' section--arena' : ''; ?>"<?php echo $ancla; ?>>
			<div class="wrap">
				<div class="cabecera">
					<h2><?php echo ist_resaltar( ist_general( "programas_{$clave}_titulo" ) ); ?></h2>
					<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
				</div>
				<ul class="programas carrusel" data-carrusel><?php array_map( 'ist_programa_tarjeta', $lista ); ?></ul>
				<?php
				if ( array_key_last( $grupos ) === $clave ) {
					ist_programas_duda();
				}
				?>
			</div>
		</section>
		<?php
		$ancla = '';
	}
}

function ist_programas_duda(): void {
	$titulo = ist_general( 'programas_duda_titulo' );
	if ( '' === $titulo ) {
		return;
	}
	?>
	<div class="duda section--oscura">
		<div>
			<h3><?php echo esc_html( $titulo ); ?></h3>
			<p><?php echo esc_html( ist_general( 'programas_duda_texto' ) ); ?></p>
		</div>
		<div class="botones">
			<a class="btn" href="#formulario"><?php echo esc_html( ist_general( 'programas_boton' ) ?: 'Quiero asesoría' ); ?></a>
			<a class="btn btn--terciario" href="<?php echo esc_url( ist_whatsapp_url( 'Hola, InterStudies. Quiero información sobre sus programas en el extranjero.' ) ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
		</div>
	</div>
	<?php
}

function ist_programas_porque(): void {
	$razones = ist_lineas( 'programas_porque_lista' );
	if ( $razones ) {
		ist_seccion_incluye( ist_general( 'programas_porque_titulo' ), ist_general( 'programas_porque_texto' ), array( '' => $razones ), ist_foto_general( 'programas_porque_foto' ), false );
	}
}

function ist_programas_preguntas(): void {
	$faq = array();
	foreach ( ist_lineas( 'programas_faq' ) as $linea ) {
		if ( preg_match( '/^(.+?\?)\s+(.+)$/u', $linea, $par ) ) {
			$faq[] = array( 'pregunta' => $par[1], 'respuesta' => $par[2] );
		}
	}
	ist_seccion_preguntas( $faq );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_post_type_archive( 'programa' ) ) {
			wp_enqueue_style( 'ist-programas', get_theme_file_uri( 'assets/css/programas.css' ), array( 'ist-paginas' ), ist_asset_version( 'assets/css/programas.css' ) );
		}
	},
	26
);
