<?php
/**
 * Metadatos básicos de la home: title, meta description, Open Graph y el
 * schema Organization. Issue #8. Se reemplaza cuando llegue la home definitiva.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Texto real ya usado en el hero de la home (front-page.php), reutilizado
 * aquí para no duplicar copy ni inventar uno nuevo.
 */
function fis_home_titulo(): string {
	return 'Idiomas, estudios y experiencias internacionales';
}

function fis_home_descripcion(): string {
	return 'Te acompañamos a estudiar, trabajar y vivir en el exterior. Asesoría gratuita desde Guayaquil.';
}

add_filter(
	'document_title_parts',
	static function ( array $partes ): array {
		if ( is_front_page() ) {
			$partes['title'] = fis_home_titulo();
		}
		return $partes;
	}
);

add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() ) {
			return;
		}

		$titulo      = fis_home_titulo() . ' | ' . get_bloginfo( 'name' );
		$descripcion = fis_home_descripcion();
		$url         = home_url( '/' );
		$imagen      = '';

		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$imagen = wp_get_attachment_image_url( (int) $logo_id, 'full' );
		}

		echo "\n<!-- SEO básico de la home (issue #8) -->\n";

		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $descripcion ) );
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );

		printf( '<meta property="og:type" content="website">' . "\n" );
		printf( '<meta property="og:locale" content="es_EC">' . "\n" );
		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $titulo ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $descripcion ) );
		if ( $imagen ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $imagen ) );
		}

		printf( '<meta name="twitter:card" content="%s">' . "\n", $imagen ? 'summary_large_image' : 'summary' );
		printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $titulo ) );
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $descripcion ) );
		if ( $imagen ) {
			printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $imagen ) );
		}

		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => get_bloginfo( 'name' ),
			'url'      => $url,
			'email'    => FIS_EMAIL,
		);
		if ( $imagen ) {
			$schema['logo'] = $imagen;
		}

		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG )
		);
	}
);
