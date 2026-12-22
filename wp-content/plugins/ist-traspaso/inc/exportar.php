<?php
/**
 * Arma el paquete: un ZIP con contenido.json y las fotos originales.
 * Los ID se guardan como marcas ({{adjunto:12}}) para que el otro sitio ponga los suyos.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_tr_marca( string $clase, $id, bool $entero = true ) {
	$id = absint( $id );

	return $id ? '{{' . ( $entero ? '#' : '' ) . $clase . ':' . $id . '}}' : ( $entero ? 0 : '' );
}

/** Marca los ID de un campo de ficha según su tipo en IST Core. */
function ist_tr_marcar_campo( string $tipo, $valor ) {
	switch ( $tipo ) {
		case 'foto':
			return ist_tr_marca( 'adjunto', $valor );
		case 'destino':
			return ist_tr_marca( 'entrada', $valor );
		case 'fotos':
			return array_map( static fn( $id ) => ist_tr_marca( 'adjunto', $id ), array_values( (array) $valor ) );
		case 'etapas':
			foreach ( (array) $valor as $i => $etapa ) {
				$valor[ $i ]['foto']      = ist_tr_marca( 'adjunto', $etapa['foto'] ?? 0 );
				$valor[ $i ]['programas'] = array_map( static fn( $id ) => ist_tr_marca( 'entrada', $id ), array_values( (array) ( $etapa['programas'] ?? array() ) ) );
			}
			return $valor;
		case 'bloques':
			foreach ( (array) $valor as $i => $bloque ) {
				$valor[ $i ]['fondo'] = ist_tr_marca( 'adjunto', $bloque['fondo'] ?? 0 );
			}
			return $valor;
	}

	return ist_tr_marcar_textos( $valor );
}

/** Cambia la dirección del sitio por una marca, en cualquier nivel. */
function ist_tr_marcar_textos( $valor ) {
	if ( is_array( $valor ) ) {
		return array_map( 'ist_tr_marcar_textos', $valor );
	}
	if ( ! is_string( $valor ) ) {
		return $valor;
	}
	$dominio = preg_quote( (string) wp_parse_url( home_url(), PHP_URL_HOST ), '#' );

	return preg_replace( array( "#https?://{$dominio}(?::\d+)?#", "#https?:\\\\/\\\\/{$dominio}(?::\d+)?#" ), array( '{{sitio}}', '{{sitio-json}}' ), $valor );
}

function ist_tr_marcar_contenido( string $html ): string {
	$html = preg_replace( '/wp-image-(\d+)/', 'wp-image-{{adjunto:$1}}', $html );
	$html = preg_replace_callback(
		'/<!-- wp:(image|cover|media-text|file|gallery|video)\s+\{.*?\} \/?-->/s',
		static fn( $m ) => preg_replace( '/"(id|mediaId)":(\d+)/', '"$1":{{adjunto:$2}}', $m[0] ),
		$html
	);

	return ist_tr_marcar_textos( $html );
}

function ist_tr_exportar_entrada( WP_Post $post ): array {
	$ficha  = ist_tipo_ficha( $post );
	$campos = $ficha ? ist_campos( $ficha ) : array();
	$metas  = array();
	foreach ( get_post_meta( $post->ID ) as $clave => $valores ) {
		if ( preg_match( '/^(_edit_|_wp_old_|_wp_trash_|_pingme|_encloseme|_ist_tr|_yoast_indexnow|_oembed)/', $clave ) ) {
			continue;
		}
		$valor = maybe_unserialize( $valores[0] );
		if ( '_thumbnail_id' === $clave || '_yoast_wpseo_opengraph-image-id' === $clave || '_yoast_wpseo_twitter-image-id' === $clave || str_starts_with( $clave, 'ist_foto_' ) ) {
			$valor = ist_tr_marca( 'adjunto', $valor );
		} elseif ( str_starts_with( $clave, '_yoast_wpseo_primary_' ) ) {
			$valor = ist_tr_marca( 'termino', $valor );
		} else {
			$valor = ist_tr_marcar_campo( $campos[ $clave ]['tipo'] ?? '', $valor );
		}
		$metas[ $clave ] = $valor;
	}
	$terminos = array();
	foreach ( array( 'category', 'post_tag' ) as $taxonomia ) {
		if ( is_object_in_taxonomy( $post->post_type, $taxonomia ) ) {
			$terminos[ $taxonomia ] = wp_get_object_terms( $post->ID, $taxonomia, array( 'fields' => 'ids' ) );
		}
	}

	return array(
		'id'        => $post->ID,
		'tipo'      => $post->post_type,
		'slug'      => $post->post_name,
		'titulo'    => $post->post_title,
		'contenido' => ist_tr_marcar_contenido( $post->post_content ),
		'extracto'  => ist_tr_marcar_textos( $post->post_excerpt ),
		'estado'    => $post->post_status,
		'fecha'     => $post->post_date,
		'orden'     => $post->menu_order,
		'padre'     => $post->post_parent,
		'comentar'  => $post->comment_status,
		'metas'     => $metas,
		'terminos'  => $terminos,
	);
}

/** Crea el ZIP y devuelve su ruta. */
function ist_tr_exportar(): string {
	if ( ! function_exists( 'ist_tipo_ficha' ) || ! class_exists( 'ZipArchive' ) ) {
		throw new RuntimeException( 'Hacen falta IST Core activo y la extensión ZIP de PHP.' );
	}
	wp_raise_memory_limit( 'admin' );
	$inicio = (int) get_option( 'page_on_front' );
	$blog   = (int) get_option( 'page_for_posts' );
	if ( ! $inicio || ! $blog ) {
		throw new RuntimeException( 'Elige las páginas de Inicio y Blog en Ajustes → Lectura.' );
	}

	// De más arriba a más abajo: el padre siempre va antes que el hijo.
	$entradas = array();
	foreach ( array( 'destino', 'programa', 'page', 'post' ) as $tipo ) {
		$posts = get_posts( array( 'post_type' => $tipo, 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ), 'numberposts' => -1, 'orderby' => 'ID', 'order' => 'ASC' ) );
		usort( $posts, static fn( $a, $b ) => count( get_post_ancestors( $a ) ) <=> count( get_post_ancestors( $b ) ) );
		foreach ( $posts as $post ) {
			if ( 'page' === $tipo && ( 'draft' === $post->post_status || in_array( $post->post_name, array( 'pagina-ejemplo', 'sample-page', 'gracias' ), true ) ) ) {
				continue;
			}
			if ( 'auto-draft' !== $post->post_status ) {
				$entradas[] = ist_tr_exportar_entrada( $post );
			}
		}
	}

	$terminos = array();
	foreach ( array( 'category', 'post_tag' ) as $taxonomia ) {
		$lista = get_terms( array( 'taxonomy' => $taxonomia, 'hide_empty' => false ) );
		usort( $lista, static fn( $a, $b ) => count( get_ancestors( $a->term_id, $taxonomia ) ) <=> count( get_ancestors( $b->term_id, $taxonomia ) ) );
		foreach ( $lista as $termino ) {
			$terminos[] = array(
				'id'          => $termino->term_id,
				'taxonomia'   => $taxonomia,
				'slug'        => $termino->slug,
				'nombre'      => $termino->name,
				'descripcion' => $termino->description,
				'padre'       => $termino->parent,
				'yoast'       => ist_tr_marcar_textos( ( (array) get_option( 'wpseo_taxonomy_meta', array() ) )[ $taxonomia ][ $termino->term_id ] ?? array() ),
			);
		}
	}

	$base   = trailingslashit( wp_get_upload_dir()['basedir'] );
	$medios = array();
	foreach ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'orderby' => 'ID', 'order' => 'ASC' ) ) as $adjunto ) {
		$archivo = wp_attachment_is_image( $adjunto->ID ) ? wp_get_original_image_path( $adjunto->ID ) : get_attached_file( $adjunto->ID );
		if ( ! $archivo || ! is_file( $archivo ) ) {
			$archivo = get_attached_file( $adjunto->ID );
		}
		if ( ! $archivo || ! is_file( $archivo ) ) {
			continue;
		}
		$medios[] = array(
			'id'          => $adjunto->ID,
			'archivo'     => str_replace( '\\', '/', substr( wp_normalize_path( $archivo ), strlen( wp_normalize_path( $base ) ) ) ),
			'sha1'        => sha1_file( $archivo ),
			'slug'        => $adjunto->post_name,
			'titulo'      => $adjunto->post_title,
			'leyenda'     => $adjunto->post_excerpt,
			'descripcion' => ist_tr_marcar_textos( $adjunto->post_content ),
			'alt'         => (string) get_post_meta( $adjunto->ID, '_wp_attachment_image_alt', true ),
			'fecha'       => $adjunto->post_date,
		);
	}

	$datos = (array) get_option( 'ist_datos', array() );
	foreach ( ist_datos_campos() as $clave => $campo ) {
		if ( ! isset( $datos[ $clave ] ) ) {
			continue;
		}
		$datos[ $clave ] = in_array( $campo[1], array( 'foto', 'fotos' ), true )
			? implode( ',', array_map( static fn( $id ) => ist_tr_marca( 'adjunto', $id, false ), array_filter( explode( ',', (string) $datos[ $clave ] ) ) ) )
			: ist_tr_marcar_textos( $datos[ $clave ] );
	}

	$mods = array_diff_key( (array) get_option( 'theme_mods_' . IST_TR_TEMA, array() ), array_flip( array( 0, 'nav_menu_locations', 'sidebars_widgets', 'custom_css_post_id' ) ) );
	$logo = (int) get_theme_mod( 'custom_logo' ); // WordPress lo guarda en site_logo, no en el tema.
	if ( $logo ) {
		$mods['custom_logo'] = ist_tr_marca( 'adjunto', $logo );
	}

	$paquete = array(
		'formato'  => 1,
		'creado'   => current_time( 'mysql' ),
		'inicio'   => $inicio,
		'blog'     => $blog,
		'terminos' => $terminos,
		'medios'   => $medios,
		'entradas' => $entradas,
		'datos'    => $datos,
		'mods'     => ist_tr_marcar_textos( $mods ),
		'yoast'    => ist_tr_marcar_textos( array_filter( (array) get_option( 'wpseo_titles', array() ), static fn( $clave ) => (bool) preg_match( '/-(programa|destino|post|page|category|post_tag)$/', (string) $clave ), ARRAY_FILTER_USE_KEY ) ),
		'opciones' => array(
			'permalink_structure'    => get_option( 'permalink_structure' ),
			'category_base'          => get_option( 'category_base' ),
			'tag_base'               => get_option( 'tag_base' ),
			'posts_per_page'         => (int) get_option( 'posts_per_page' ),
			'default_category'       => ist_tr_marca( 'termino', get_option( 'default_category' ) ),
			'default_comment_status' => get_option( 'default_comment_status' ),
			'default_ping_status'    => get_option( 'default_ping_status' ),
		),
	);

	$ruta = ist_tr_carpeta() . 'contenido-interstudies-' . wp_generate_password( 12, false ) . '.zip';
	$zip  = new ZipArchive();
	if ( true !== $zip->open( $ruta, ZipArchive::CREATE | ZipArchive::EXCL ) ) {
		throw new RuntimeException( 'No se pudo crear el archivo en la carpeta de subidas.' );
	}
	$zip->addFromString( 'contenido.json', (string) wp_json_encode( $paquete, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
	foreach ( $medios as $medio ) {
		$zip->addFile( $base . $medio['archivo'], 'medios/' . $medio['archivo'] );
		$zip->setCompressionName( 'medios/' . $medio['archivo'], ZipArchive::CM_STORE );
	}
	if ( ! $zip->close() ) {
		throw new RuntimeException( 'No se pudo terminar el ZIP. Revisa el espacio en disco.' );
	}

	return $ruta;
}

/** Carpeta de trabajo dentro de subidas, sin listado. */
function ist_tr_carpeta(): string {
	$carpeta = trailingslashit( wp_get_upload_dir()['basedir'] ) . 'ist-traspaso/';
	wp_mkdir_p( $carpeta );
	if ( ! is_file( $carpeta . 'index.html' ) ) {
		file_put_contents( $carpeta . 'index.html', '' );
	}

	return $carpeta;
}
