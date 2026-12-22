<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_es_gracias(): bool {
	return is_page( 'gracias-asesoria' );
}

function ist_gracias_confirmacion(): void {
	$etiqueta = ist_general( 'gracias_etiqueta' );
	$texto    = ist_general( 'gracias_texto' );
	$whats    = ist_general( 'gracias_whatsapp' );
	?>
	<section class="section section--arena aviso">
		<div class="wrap">
			<div class="cabecera">
				<span class="aviso__visto" aria-hidden="true"><?php echo ist_icono( '' ); ?></span>
				<?php if ( '' !== $etiqueta ) : ?><span class="etiqueta"><?php echo esc_html( $etiqueta ); ?></span><?php endif; ?>
				<h1><?php echo ist_resaltar( ist_general( 'gracias_titulo' ) ?: get_the_title() ); ?></h1>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
				<div class="botones">
					<a class="btn" href="<?php echo esc_url( home_url( '/programas/' ) ); ?>"><?php echo esc_html( ist_general( 'gracias_boton' ) ?: 'Ver programas' ); ?></a>
					<?php if ( '' !== $whats ) : ?><a class="btn btn--terciario" href="<?php echo esc_url( ist_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $whats ); ?></a><?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
}

function ist_gracias_blog(): void {
	$titulo   = ist_general( 'gracias_blog_titulo' );
	$entradas = '' !== $titulo ? get_posts( array( 'numberposts' => 3 ) ) : array();
	if ( ! $entradas ) {
		return;
	}
	?>
	<section class="section">
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, ist_general( 'gracias_blog_texto' ) ); ?>
			<ul class="entradas"><?php foreach ( $entradas as $entrada ) { ist_blog_tarjeta( $entrada ); } ?></ul>
		</div>
	</section>
	<?php
}

// Solo tiene sentido después de enviar un formulario: fuera de Google y del mapa del sitio, con Yoast o sin él.
add_filter( 'wpseo_robots_array', static fn( $robots ) => ist_es_gracias() ? array_merge( (array) $robots, array( 'index' => 'noindex' ) ) : $robots );
add_filter( 'wp_robots', static fn( $robots ) => ist_es_gracias() ? array( 'noindex' => true ) + (array) $robots : $robots );
add_filter(
	'wpseo_exclude_from_sitemap_by_post_ids',
	static function ( $ids ) {
		$pagina = get_page_by_path( 'gracias-asesoria' );

		return $pagina ? array_merge( (array) $ids, array( $pagina->ID ) ) : $ids;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ist_es_gracias() || is_404() ) {
			wp_enqueue_style( 'ist-aviso', get_theme_file_uri( 'assets/css/aviso.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/aviso.css' ) );
		}
		if ( ist_es_gracias() ) {
			wp_enqueue_script( 'ist-gracias', get_theme_file_uri( 'assets/js/gracias.js' ), array(), ist_asset_version( 'assets/js/gracias.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	28
);
