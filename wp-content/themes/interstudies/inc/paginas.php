<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_meta( string $clave, ?int $id = null ) {
	return get_post_meta( $id ?? get_the_ID(), $clave, true );
}

function ist_general( string $clave ): string {
	return function_exists( 'ist_dato' ) ? ist_dato( $clave ) : '';
}

function ist_titulo_pagina( int $id ): string {
	return (string) ist_meta( 'ist_titulo', $id ) ?: get_the_title( $id );
}

function ist_titulo_html( int $id ): string {
	return ist_resaltar( ist_titulo_pagina( $id ) );
}

function ist_resaltar( string $texto ): string {
	return preg_replace( '/\*([^*]+)\*/', '<span class="resalte">$1</span>', esc_html( $texto ) );
}

function ist_bandera_url( int $destino_id ): string {
	$slug = (string) get_post_field( 'post_name', $destino_id );
	$ruta = "assets/img/banderas/{$slug}.svg";

	return '' !== $slug && file_exists( get_theme_file_path( $ruta ) ) ? get_theme_file_uri( $ruta ) : '';
}

function ist_bandera( int $destino_id ): void {
	$url = $destino_id ? ist_bandera_url( $destino_id ) : '';
	if ( '' !== $url ) {
		printf( '<img class="bandera" src="%s" alt="" width="54" height="36">', esc_url( $url ) );
	}
}

function ist_foto( int $id, string $clave ): int {
	$img = 'ist_foto_principal' === $clave ? (int) get_post_thumbnail_id( $id ) : (int) ist_meta( $clave, $id );

	return $img && wp_attachment_is_image( $img ) ? $img : 0;
}

function ist_pase( int $id, int $destino, string $lugar, array $datos ): void {
	$principal = ist_foto( $id, 'ist_foto_principal' );
	?>
	<div class="pase-caja">
		<?php foreach ( array( 1, 2 ) as $n ) : ?>
			<?php $img = ist_foto( $id, "ist_foto_polaroid_{$n}" ); ?>
			<?php if ( $img ) : ?>
				<?php echo wp_get_attachment_image( $img, 'medium', false, array( 'class' => "polaroid polaroid--{$n}", 'loading' => 'eager', 'sizes' => '(max-width: 900px) 140px, 190px' ) ); ?>
			<?php endif; ?>
		<?php endforeach; ?>
		<div class="pase">
			<div class="pase__cuerpo">
				<?php if ( $principal ) : ?>
					<?php echo wp_get_attachment_image( $principal, 'medium_large', false, array( 'class' => 'pase__foto', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 320px, 350px' ) ); ?>
				<?php endif; ?>
				<div class="pase__marca"><span>InterStudies</span><span>Pase de abordar</span></div>
				<div class="pase__ruta">
					<div class="pase__punto">
						<span class="pase__rotulo">Origen</span>
						<strong>GYE</strong>
						<span>Guayaquil</span>
					</div>
					<span class="pase__vuelo" aria-hidden="true"></span>
					<div class="pase__punto pase__punto--fin">
						<span class="pase__rotulo">Destino</span>
						<?php ist_bandera( $destino ); ?>
						<span><?php echo esc_html( $lugar ); ?></span>
					</div>
				</div>
			</div>
			<div class="pase__talon">
				<?php if ( $datos ) : ?>
					<ul class="pase__datos">
						<?php foreach ( $datos as $dato ) : ?>
							<li><?php echo esc_html( $dato ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<span class="pase__codigo" aria-hidden="true"></span>
			</div>
		</div>
	</div>
	<?php
}

function ist_seccion_vive( int $id, string $lugar ): void {
	$fotos = array();
	for ( $n = 1; $n <= 5; $n++ ) {
		$img = ist_foto( $id, "ist_foto_vive_{$n}" );
		if ( $img ) {
			$fotos[] = $img;
		}
	}
	if ( ! $fotos ) {
		return;
	}
	?>
	<section class="section">
		<div class="wrap">
			<div class="cabecera"><h2>Así se vive<?php if ( '' !== $lugar ) : ?> en <span class="resalte"><?php echo esc_html( $lugar ); ?></span><?php endif; ?></h2></div>
			<div class="mosaico mosaico--<?php echo count( $fotos ); ?>">
				<?php foreach ( $fotos as $i => $img ) : ?>
					<button type="button" class="mosaico__foto" popovertarget="ist-foto-<?php echo (int) $i; ?>" aria-label="Ver foto <?php echo (int) $i + 1; ?> en grande">
						<?php echo wp_get_attachment_image( $img, 0 === $i ? 'large' : 'medium_large', false, array( 'loading' => 'lazy', 'sizes' => 0 === $i ? '(max-width: 760px) 82vw, 590px' : '(max-width: 760px) 82vw, 290px' ) ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $fotos as $i => $img ) : ?>
				<div class="visor" popover id="ist-foto-<?php echo (int) $i; ?>">
					<?php echo wp_get_attachment_image( $img, 'full', false, array( 'loading' => 'lazy', 'sizes' => '92vw' ) ); ?>
					<button type="button" class="visor__cerrar" popovertarget="ist-foto-<?php echo (int) $i; ?>" popovertargetaction="hide" aria-label="Cerrar">&times;</button>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}

function ist_hijos( int $id ): array {
	return get_posts(
		array(
			'post_type'   => 'programa',
			'post_parent' => $id,
			'numberposts' => -1,
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
}

function ist_seccion_bloques( int $id ): void {
	$bloques = array_filter( (array) ist_meta( 'ist_bloques', $id ) );
	if ( ! $bloques ) {
		return;
	}
	echo '<section class="section"><div class="wrap bloques">';
	foreach ( $bloques as $bloque ) {
		$puntos   = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $bloque['puntos'] ?? '' ) ), 'strlen' ) );
		$pares    = array_map( static fn( $punto ) => array_map( 'trim', explode( ': ', $punto, 2 ) ), $puntos );
		$tarjetas = $pares && ! array_filter( $pares, static fn( $par ) => 2 !== count( $par ) );
		echo '<div class="bloques__bloque"><div class="cabecera"><h2>' . ist_resaltar( $bloque['titulo'] ) . '</h2>';
		if ( '' !== ( $bloque['texto'] ?? '' ) ) {
			echo '<p class="lead">' . nl2br( esc_html( $bloque['texto'] ) ) . '</p>';
		}
		echo '</div>';
		if ( $tarjetas ) {
			echo '<div class="grilla">';
			foreach ( $pares as list( $nombre, $dato ) ) {
				echo '<div class="tarjeta"><h3>' . esc_html( $nombre ) . '</h3><p>' . esc_html( $dato ) . '</p></div>';
			}
			echo '</div>';
		} elseif ( $puntos ) {
			echo '<ul class="lista-check">';
			foreach ( $puntos as $punto ) {
				echo '<li>' . esc_html( $punto ) . '</li>';
			}
			echo '</ul>';
		}
		echo '</div>';
	}
	echo '</div></section>';
}

function ist_seccion_faq( int $id ): void {
	$faq = array_values( array_filter( (array) ist_meta( 'ist_faq', $id ) ) );
	if ( ! $faq ) {
		return;
	}
	$columnas = count( $faq ) > 3 ? array_chunk( $faq, (int) ceil( count( $faq ) / 2 ) ) : array( $faq );
	echo '<section class="section"><div class="wrap"><div class="cabecera"><h2>Preguntas <span class="resalte">frecuentes</span></h2></div>';
	echo '<div class="acordeon' . ( 1 === count( $columnas ) ? ' acordeon--una' : '' ) . '">';
	$primera = true;
	foreach ( $columnas as $columna ) {
		echo '<div class="acordeon__columna">';
		foreach ( $columna as $par ) {
			printf( '<details name="preguntas"%s><summary>%s</summary><p>%s</p></details>', $primera ? ' open' : '', esc_html( $par['pregunta'] ), nl2br( esc_html( $par['respuesta'] ) ) );
			$primera = false;
		}
		echo '</div>';
	}
	echo '</div></div></section>';

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_map(
			static fn( $par ) => array(
				'@type'          => 'Question',
				'name'           => $par['pregunta'],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $par['respuesta'] ),
			),
			$faq
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>';
}

function ist_seccion_acompanamos(): void {
	$pasos = array_filter( array_map( 'trim', preg_split( '/\R/', ist_general( 'acompanamos_pasos' ) ) ) );
	if ( ! $pasos ) {
		return;
	}
	echo '<section class="section section--arena"><div class="wrap"><div class="cabecera"><h2>' . esc_html( ist_general( 'acompanamos_titulo' ) ) . '</h2></div><ol class="pasos">';
	foreach ( $pasos as $paso ) {
		echo '<li>' . esc_html( $paso ) . '</li>';
	}
	echo '</ol></div></section>';
}

function ist_seccion_cierre( string $titulo, string $texto, string $boton ): void {
	if ( '' === $titulo ) {
		return;
	}
	?>
	<section class="section section--oscura">
		<div class="wrap">
			<div class="cabecera">
				<h2><?php echo esc_html( $titulo ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
				<div class="botones">
					<a class="btn" href="<?php echo esc_url( home_url( '/asesoria-gratuita/' ) ); ?>"><?php echo esc_html( $boton ); ?></a>
					<a class="btn btn--terciario" href="<?php echo esc_url( ist_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">Escribir por WhatsApp</a>
				</div>
			</div>
		</div>
	</section>
	<?php
}

function ist_tarjeta_foto( int $id, int $destino ): void {
	$img = ist_foto( $id, 'ist_foto_tarjeta' );
	if ( ! $img ) {
		ist_bandera( $destino );
		return;
	}
	echo '<span class="tarjeta__foto">' . wp_get_attachment_image( $img, 'medium_large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 600px) 92vw, 276px' ) );
	ist_bandera( $destino );
	echo '</span>';
}

function ist_tarjeta_programa( WP_Post $p, string $nombre = '' ): void {
	$sub     = (string) ist_meta( 'ist_subtitulo', $p->ID );
	$filtros = implode( ' ', (array) ( ist_meta( 'ist_filtros', $p->ID ) ?: array() ) );
	?>
	<a class="tarjeta tarjeta--enlace" href="<?php echo esc_url( get_permalink( $p ) ); ?>" data-filtros="<?php echo esc_attr( $filtros ); ?>">
		<?php ist_tarjeta_foto( $p->ID, (int) ist_meta( 'ist_destino', $p->ID ) ); ?>
		<h3><?php echo esc_html( $nombre ?: $p->post_title ); ?></h3>
		<?php if ( '' !== $sub ) : ?><p><?php echo esc_html( $sub ); ?></p><?php endif; ?>
		<span class="tarjeta__enlace" aria-hidden="true">Ver programa</span>
	</a>
	<?php
}

add_action(
	'pre_get_posts',
	static function ( WP_Query $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! $q->is_post_type_archive( array( 'programa', 'destino' ) ) ) {
			return;
		}
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		if ( $q->is_post_type_archive( 'programa' ) ) {
			$q->set( 'post_parent', 0 );
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_singular( array( 'programa', 'destino' ) ) || is_post_type_archive( array( 'programa', 'destino' ) ) ) {
			wp_enqueue_style( 'ist-paginas', get_theme_file_uri( 'assets/css/paginas.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/paginas.css' ) );
		}
		if ( is_post_type_archive( 'programa' ) ) {
			wp_enqueue_script( 'ist-filtro', get_theme_file_uri( 'assets/js/filtro.js' ), array(), ist_asset_version( 'assets/js/filtro.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	25
);
