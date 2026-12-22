<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const IST_BANNER_MAX = 6;

/** Un dato que empieza con un número lo lleva destacado; los demás llevan un ícono. */
function ist_banner_dato( string $dato ): void {
	if ( preg_match( '/^(\+?\d[\d.,]*[+%]?)\s+(.+)$/u', $dato, $partes ) ) {
		echo '<li><strong class="banner__cifra">' . esc_html( $partes[1] ) . '</strong> <span>' . esc_html( $partes[2] ) . '</span></li>';
		return;
	}
	$icono = preg_match( '/documento|visa/iu', $dato ) ? 'documento' : '';
	echo '<li>' . ist_icono( $icono ) . '<span>' . esc_html( $dato ) . '</span></li>';
}

/**
 * Banner con el contenido fijo y el fondo rotativo. En otra página, agrega esa página a la condición que carga sus archivos.
 *
 * @param array $banner fotos (IDs), etiqueta, titulo, texto, botones (lista de texto y enlace) y datos (lista).
 */
function ist_banner( array $banner ): void {
	$banner += array( 'fotos' => array(), 'etiqueta' => '', 'titulo' => '', 'texto' => '', 'botones' => array(), 'datos' => array() );
	$fotos   = array_slice( array_filter( $banner['fotos'], 'wp_attachment_is_image' ), 0, IST_BANNER_MAX );
	$primera = array_shift( $fotos );
	$pintar  = static fn( int $img, array $extra ) => wp_get_attachment_image( $img, 'large', false, $extra + array( 'class' => 'banner__foto', 'alt' => '', 'sizes' => '100vw' ) );
	?>
	<section class="section section--oscura banner<?php echo $primera ? ' banner--foto' : ''; ?>">
		<?php if ( $primera ) : ?>
			<div class="banner__fondo"<?php echo $fotos ? ' data-banner="6"' : ''; ?>>
				<?php echo $pintar( $primera, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
				<?php if ( $fotos ) : ?>
					<template><?php foreach ( $fotos as $img ) { echo $pintar( $img, array( 'loading' => 'eager', 'fetchpriority' => 'low' ) ); } ?></template>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="wrap">
			<div class="banner__texto">
				<?php if ( '' !== $banner['etiqueta'] ) : ?><span class="etiqueta"><?php echo esc_html( $banner['etiqueta'] ); ?></span><?php endif; ?>
				<h1><?php echo ist_resaltar( $banner['titulo'] ); ?></h1>
				<?php if ( '' !== $banner['texto'] ) : ?><p class="lead"><?php echo esc_html( $banner['texto'] ); ?></p><?php endif; ?>
				<?php if ( $banner['botones'] ) : ?>
					<div class="botones">
						<?php foreach ( $banner['botones'] as $i => list( $rotulo, $enlace ) ) : ?>
							<a class="btn<?php echo $i ? ' btn--terciario' : ''; ?>" href="<?php echo esc_url( $enlace ); ?>"<?php echo str_starts_with( $enlace, 'https://wa.me/' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $rotulo ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php if ( $banner['datos'] ) : ?>
					<ul class="banner__datos"><?php foreach ( $banner['datos'] as $dato ) { ist_banner_dato( $dato ); } ?></ul>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_post_type_archive( array( 'programa', 'destino' ) ) || ist_es_inicio() || ist_es_nosotros() || ist_es_contacto() ) {
			wp_enqueue_style( 'ist-banner', get_theme_file_uri( 'assets/css/banner.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/banner.css' ) );
			wp_enqueue_script( 'ist-banner', get_theme_file_uri( 'assets/js/banner.js' ), array(), ist_asset_version( 'assets/js/banner.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	25
);
