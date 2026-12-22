<?php
/**
 * Trae el paquete por partes, para no depender del límite de subida ni del tiempo máximo de PHP.
 * Solo agrega: no borra entradas ni archivos, y lo ya importado no se pisa salvo que se pida.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Qué ID tiene aquí cada elemento del paquete. */
function ist_tr_mapa(): array {
	return (array) get_option( 'ist_traspaso_mapa', array() ) + array( 'entrada' => array(), 'adjunto' => array(), 'termino' => array(), 'renombrados' => array() );
}

function ist_tr_guardar_mapa( array $mapa ): void {
	update_option( 'ist_traspaso_mapa', $mapa, false );
}

/** Importación en curso: ruta del ZIP, si actualiza lo ya importado y los avisos. */
function ist_tr_curso( ?array $cambios = null ): array {
	$curso = (array) get_option( 'ist_traspaso_curso', array() ) + array( 'zip' => '', 'actualizar' => false, 'avisos' => array() );
	if ( null !== $cambios ) {
		$curso = array_merge( $curso, $cambios );
		update_option( 'ist_traspaso_curso', $curso, false );
	}

	return $curso;
}

function ist_tr_avisar( string $aviso ): void {
	$avisos = ist_tr_curso()['avisos'];
	if ( ! in_array( $aviso, $avisos, true ) ) {
		ist_tr_curso( array( 'avisos' => array_merge( $avisos, array( $aviso ) ) ) );
	}
}

function ist_tr_abrir(): ZipArchive {
	$zip = new ZipArchive();
	if ( ! is_file( ist_tr_curso()['zip'] ) || true !== $zip->open( ist_tr_curso()['zip'] ) ) {
		throw new RuntimeException( 'El archivo no llegó completo o no es un ZIP. Vuelve a elegirlo.' );
	}

	return $zip;
}

function ist_tr_paquete(): array {
	$paquete = json_decode( (string) ist_tr_abrir()->getFromName( 'contenido.json' ), true );
	if ( ! is_array( $paquete ) || 1 !== ( $paquete['formato'] ?? 0 ) ) {
		throw new RuntimeException( 'Este ZIP no es el paquete de contenido de InterStudies. Elige el que se llama contenido-interstudies.' );
	}

	return $paquete;
}

/** Pone los ID y la dirección de este sitio donde el paquete trae marcas. */
function ist_tr_resolver( $valor, array $mapa ) {
	if ( is_array( $valor ) ) {
		return array_map( static fn( $v ) => ist_tr_resolver( $v, $mapa ), $valor );
	}
	if ( ! is_string( $valor ) ) {
		return $valor;
	}
	if ( preg_match( '/^\{\{#(entrada|adjunto|termino):(\d+)\}\}$/', $valor, $m ) ) {
		return (int) ( $mapa[ $m[1] ][ $m[2] ] ?? 0 );
	}
	$valor = preg_replace_callback( '/\{\{#?(entrada|adjunto|termino):(\d+)\}\}/', static fn( $m ) => (string) ( $mapa[ $m[1] ][ $m[2] ] ?? 0 ), $valor );
	$valor = str_replace( array( '{{sitio}}', '{{sitio-json}}' ), array( untrailingslashit( home_url() ), str_replace( '/', '\\/', untrailingslashit( home_url() ) ) ), $valor );
	foreach ( $mapa['renombrados'] as $antes => $ahora ) {
		$a     = pathinfo( $antes );
		$b     = pathinfo( $ahora );
		$valor = preg_replace(
			'#' . preg_quote( $a['dirname'] . '/' . $a['filename'], '#' ) . '((?:-scaled|-\d+x\d+)?\.' . preg_quote( $a['extension'], '#' ) . ')#',
			str_replace( '$', '\$', $b['dirname'] . '/' . $b['filename'] ) . '$1',
			$valor
		);
	}

	return $valor;
}

/** Lo que impide empezar. Se revisa antes de escribir nada. */
function ist_tr_problemas( array $paquete ): array {
	global $wpdb;
	$problemas = array();
	if ( ! ist_tr_ajustes()['landing'] ) {
		$problemas[] = 'No se encontró la landing: su tema tiene que estar instalado y activo. Desactiva y vuelve a activar este plugin.';
	}
	if ( ! wp_get_theme( IST_TR_TEMA )->exists() ) {
		$problemas[] = 'Falta el tema InterStudies. Súbelo en Apariencia → Temas → Añadir, sin activarlo.';
	}
	foreach ( array( 'IST Core' => 'ist_tipo_ficha', 'IST Forms' => 'ist_forms_tipos', 'Yoast SEO' => 'wpseo_init' ) as $nombre => $funcion ) {
		if ( ! function_exists( $funcion ) ) {
			$problemas[] = "Falta activar el plugin {$nombre}.";
		}
	}
	$mapa = ist_tr_mapa();
	foreach ( $paquete['entradas'] as $entrada ) {
		if ( isset( $mapa['entrada'][ $entrada['id'] ] ) || $entrada['padre'] || '' === $entrada['slug'] ) {
			continue;
		}
		$ocupa = $wpdb->get_row( $wpdb->prepare( "SELECT ID, post_title, post_type FROM {$wpdb->posts} WHERE post_name = %s AND post_parent = 0 AND post_status <> 'trash' AND post_type IN ( %s, 'attachment' ) LIMIT 1", $entrada['slug'], $entrada['tipo'] ) );
		if ( $ocupa && ! in_array( (int) $ocupa->ID, array_map( 'intval', $mapa['entrada'] ), true ) ) {
			$problemas[] = sprintf( 'La dirección "%s" ya la usa "%s" (%s). Cámbiale la dirección o mándala a la papelera, y vuelve a importar.', $entrada['slug'], $ocupa->post_title, 'attachment' === $ocupa->post_type ? 'una foto de Medios' : 'Páginas o entradas' );
		}
	}
	foreach ( array( 'programas', 'destinos' ) as $slug ) {
		if ( get_page_by_path( $slug ) ) {
			$problemas[] = "Ya existe una página con la dirección /{$slug}/, que usa el sitio nuevo. Cámbiale la dirección o mándala a la papelera.";
		}
	}

	return $problemas;
}

function ist_tr_importar_medio( array $medio ): void {
	$mapa = ist_tr_mapa();
	$id   = (int) ( $mapa['adjunto'][ $medio['id'] ] ?? 0 );
	if ( $id && get_post( $id ) ) {
		if ( ! wp_get_attachment_metadata( $id ) && wp_attachment_is_image( $id ) ) {
			// El intento anterior se quedó sin memoria o sin tiempo: queda la foto original, sin miniaturas.
			$medidas = wp_getimagesize( get_attached_file( $id ) );
			wp_update_attachment_metadata( $id, array( 'width' => $medidas[0] ?? 0, 'height' => $medidas[1] ?? 0, 'file' => get_post_meta( $id, '_wp_attached_file', true ), 'sizes' => array() ) );
			ist_tr_avisar( "La foto {$medio['archivo']} quedó sin tamaños pequeños: era muy grande para este servidor." );
		}
		return;
	}
	$tipo = wp_check_filetype( basename( $medio['archivo'] ) );
	if ( ! preg_match( '#^(\d{4}/\d{2}/)?[^/\\\\]+$#', $medio['archivo'] ) || ! $tipo['type'] ) {
		throw new RuntimeException( "Archivo no permitido en el paquete: {$medio['archivo']}" );
	}
	$bytes = ist_tr_abrir()->getFromName( 'medios/' . $medio['archivo'] );
	if ( false === $bytes || sha1( $bytes ) !== $medio['sha1'] ) {
		throw new RuntimeException( "La foto {$medio['archivo']} llegó dañada. Vuelve a elegir el paquete." );
	}

	$base    = trailingslashit( wp_get_upload_dir()['basedir'] );
	$carpeta = trailingslashit( dirname( $base . $medio['archivo'] ) );
	$nombre  = basename( $medio['archivo'] );
	if ( is_file( $carpeta . $nombre ) && sha1_file( $carpeta . $nombre ) === $medio['sha1'] ) {
		// Ya está aquí (por ejemplo, el logo de la landing): se usa la misma.
		$info = pathinfo( $medio['archivo'] );
		$dir  = '.' === $info['dirname'] ? '' : $info['dirname'] . '/';
		foreach ( array( $medio['archivo'], $dir . $info['filename'] . '-scaled.' . $info['extension'] ) as $relativa ) {
			$existente = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_wp_attached_file', 'meta_value' => $relativa ) );
			if ( $existente ) {
				$mapa['adjunto'][ $medio['id'] ] = $existente[0];
				ist_tr_guardar_mapa( $mapa );
				return;
			}
		}
	}

	wp_mkdir_p( $carpeta );
	$final = wp_unique_filename( $carpeta, $nombre );
	if ( false === file_put_contents( $carpeta . $final, $bytes ) ) {
		throw new RuntimeException( 'No se pudo guardar la foto. Puede que el hosting no tenga espacio.' );
	}
	unset( $bytes );
	$id = wp_insert_attachment(
		wp_slash(
			array(
				'post_mime_type' => $tipo['type'],
				'post_title'     => $medio['titulo'],
				'post_name'      => $medio['slug'],
				'post_excerpt'   => $medio['leyenda'],
				'post_content'   => ist_tr_resolver( $medio['descripcion'], $mapa ),
				'post_date'      => $medio['fecha'],
				'post_status'    => 'inherit',
			)
		),
		$carpeta . $final,
		0,
		true
	);
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( $id->get_error_message() );
	}
	$mapa['adjunto'][ $medio['id'] ] = $id;
	if ( $final !== $nombre ) {
		$mapa['renombrados'][ $medio['archivo'] ] = ltrim( str_replace( '\\', '/', dirname( $medio['archivo'] ) ) . '/' . $final, './' );
	}
	ist_tr_guardar_mapa( $mapa );
	if ( '' !== $medio['alt'] ) {
		update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $medio['alt'] ) );
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $carpeta . $final ) );
}

function ist_tr_importar_terminos( array $paquete ): void {
	$mapa       = ist_tr_mapa();
	$actualizar = ist_tr_curso()['actualizar'];
	foreach ( $paquete['terminos'] as $termino ) {
		if ( ! in_array( $termino['taxonomia'], array( 'category', 'post_tag' ), true ) ) {
			continue;
		}
		$padre  = (int) ( $mapa['termino'][ $termino['padre'] ] ?? 0 );
		$existe = get_term_by( 'slug', $termino['slug'], $termino['taxonomia'] );
		$datos  = array( 'slug' => $termino['slug'], 'description' => $termino['descripcion'], 'parent' => $padre );
		if ( ! $existe ) {
			$nuevo = wp_insert_term( wp_slash( $termino['nombre'] ), $termino['taxonomia'], wp_slash( $datos ) );
			if ( is_wp_error( $nuevo ) ) {
				throw new RuntimeException( "Categoría o etiqueta {$termino['nombre']}: " . $nuevo->get_error_message() );
			}
			$id = (int) $nuevo['term_id'];
		} else {
			$id = $existe->term_id;
			if ( $actualizar ) {
				wp_update_term( $id, $termino['taxonomia'], wp_slash( $datos + array( 'name' => $termino['nombre'] ) ) );
			}
		}
		$mapa['termino'][ $termino['id'] ] = $id;
		if ( $termino['yoast'] && ( ! $existe || $actualizar ) ) {
			$yoast = (array) get_option( 'wpseo_taxonomy_meta', array() );
			$yoast[ $termino['taxonomia'] ][ $id ] = ist_tr_resolver( $termino['yoast'], $mapa );
			update_option( 'wpseo_taxonomy_meta', $yoast );
		}
	}
	ist_tr_guardar_mapa( $mapa );
}

/** Primera vuelta: crea la entrada vacía, para que todas tengan ID antes de enlazarlas entre sí. */
function ist_tr_crear_entrada( array $entrada ): void {
	$mapa = ist_tr_mapa();
	if ( isset( $mapa['entrada'][ $entrada['id'] ] ) && get_post( $mapa['entrada'][ $entrada['id'] ] ) ) {
		return;
	}
	if ( ! in_array( $entrada['tipo'], array( 'programa', 'destino', 'page', 'post' ), true ) ) {
		throw new RuntimeException( "Tipo de contenido no permitido: {$entrada['tipo']}" );
	}
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'      => $entrada['tipo'],
				'post_title'     => $entrada['titulo'],
				'post_name'      => $entrada['slug'],
				'post_status'    => 'draft',
				'post_date'      => $entrada['fecha'],
				'menu_order'     => $entrada['orden'],
				'post_parent'    => (int) ( $mapa['entrada'][ $entrada['padre'] ] ?? 0 ),
				'comment_status' => $entrada['comentar'],
				'ping_status'    => 'closed',
			)
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( "{$entrada['titulo']}: " . $id->get_error_message() );
	}
	$mapa['entrada'][ $entrada['id'] ] = $id;
	ist_tr_guardar_mapa( $mapa );
	update_post_meta( $id, '_ist_tr_pendiente', 1 );
}

/** Segunda vuelta: campos, fotos, categorías, texto y estado. */
function ist_tr_llenar_entrada( array $entrada ): void {
	$mapa = ist_tr_mapa();
	$id   = (int) ( $mapa['entrada'][ $entrada['id'] ] ?? 0 );
	if ( ! $id || ( ! ist_tr_curso()['actualizar'] && ! get_post_meta( $id, '_ist_tr_pendiente', true ) ) ) {
		return;
	}
	foreach ( $entrada['metas'] as $clave => $valor ) {
		update_post_meta( $id, $clave, wp_slash( ist_tr_resolver( $valor, $mapa ) ) );
	}
	foreach ( $entrada['terminos'] as $taxonomia => $ids ) {
		wp_set_object_terms( $id, array_values( array_filter( array_map( static fn( $t ) => (int) ( $mapa['termino'][ $t ] ?? 0 ), $ids ) ) ), $taxonomia );
	}
	$listo = wp_update_post(
		wp_slash(
			array(
				'ID'            => $id,
				'post_title'    => $entrada['titulo'],
				'post_name'     => $entrada['slug'],
				'post_content'  => ist_tr_resolver( $entrada['contenido'], $mapa ),
				'post_excerpt'  => ist_tr_resolver( $entrada['extracto'], $mapa ),
				'post_status'   => $entrada['estado'],
				'post_date'     => $entrada['fecha'],
				'post_date_gmt' => get_gmt_from_date( $entrada['fecha'] ),
				'edit_date'     => true,
				'menu_order'    => $entrada['orden'],
			)
		),
		true
	);
	if ( is_wp_error( $listo ) ) {
		throw new RuntimeException( "{$entrada['titulo']}: " . $listo->get_error_message() );
	}
	delete_post_meta( $id, '_ist_tr_pendiente' );
	if ( get_post_field( 'post_name', $id ) !== $entrada['slug'] ) {
		ist_tr_avisar( sprintf( '"%s" quedó con la dirección "%s" en lugar de "%s". Corrígela en su ficha.', $entrada['titulo'], get_post_field( 'post_name', $id ), $entrada['slug'] ) );
	}
}

function ist_tr_importar_ajustes( array $paquete ): void {
	global $wp_rewrite;
	$mapa       = ist_tr_mapa();
	$actualizar = ist_tr_curso()['actualizar'];
	$titulos    = (array) get_option( 'wpseo_titles', array() );

	// Primero se guarda cómo estaba, para poder volver atrás.
	$primera = false === get_option( 'ist_traspaso_previo' );
	if ( $primera ) {
		$previo = array( 'opciones' => array(), 'yoast' => array_intersect_key( $titulos, $paquete['yoast'] ) );
		foreach ( array_merge( array_keys( $paquete['opciones'] ), array( 'ist_datos', 'theme_mods_' . IST_TR_TEMA ) ) as $clave ) {
			$previo['opciones'][ $clave ] = get_option( $clave, null );
		}
		add_option( 'ist_traspaso_previo', $previo, '', false );
	}

	foreach ( array( 'ist_datos' => $paquete['datos'], 'theme_mods_' . IST_TR_TEMA => $paquete['mods'] ) as $clave => $valor ) {
		if ( $actualizar || ! get_option( $clave ) ) {
			update_option( $clave, ist_tr_resolver( $valor, $mapa ) );
		}
	}
	if ( $primera || $actualizar ) {
		update_option( 'wpseo_titles', array_merge( $titulos, ist_tr_resolver( $paquete['yoast'], $mapa ) ) );
		foreach ( array( 'posts_per_page', 'default_category', 'default_comment_status', 'default_ping_status' ) as $clave ) {
			$valor = ist_tr_resolver( $paquete['opciones'][ $clave ], $mapa );
			if ( $valor ) {
				update_option( $clave, $valor );
			}
		}
		$wp_rewrite->set_permalink_structure( $paquete['opciones']['permalink_structure'] );
		$wp_rewrite->set_category_base( $paquete['opciones']['category_base'] );
		$wp_rewrite->set_tag_base( $paquete['opciones']['tag_base'] );
	}

	ist_tr_guardar_ajustes(
		array(
			'inicio' => (int) ( $mapa['entrada'][ $paquete['inicio'] ] ?? 0 ),
			'blog'   => (int) ( $mapa['entrada'][ $paquete['blog'] ] ?? 0 ),
		)
	);
	$otras = get_posts( array( 'post_type' => 'post', 'numberposts' => -1, 'fields' => 'ids', 'post__not_in' => array_values( $mapa['entrada'] ) ) );
	foreach ( $otras as $otra ) {
		ist_tr_avisar( sprintf( 'La entrada "%s" ya estaba en este sitio y también saldrá en el blog. Si no la quieres ahí, pásala a borrador.', get_the_title( $otra ) ) );
	}
}

add_action( 'wp_ajax_ist_tr_subir', 'ist_tr_ajax_subir' );
add_action( 'wp_ajax_ist_tr_paso', 'ist_tr_ajax_paso' );

function ist_tr_ajax_permiso(): void {
	check_ajax_referer( 'ist_traspaso' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'Solo un administrador puede importar.', 403 );
	}
}

/** Recibe el ZIP en trozos y los va uniendo. */
function ist_tr_ajax_subir(): void {
	ist_tr_ajax_permiso();
	$desde = absint( $_POST['desde'] ?? 0 );
	$trozo = $_FILES['trozo']['tmp_name'] ?? '';
	if ( ! is_uploaded_file( $trozo ) ) {
		wp_send_json_error( 'El servidor no recibió el archivo. Vuelve a intentarlo.' );
	}
	if ( 0 === $desde ) {
		ist_tr_borrar_paquete();
		ist_tr_curso( array( 'zip' => ist_tr_carpeta() . 'recibido-' . wp_generate_password( 20, false ) . '.zip', 'actualizar' => ! empty( $_POST['actualizar'] ), 'avisos' => array() ) );
	}
	$zip = ist_tr_curso()['zip'];
	clearstatcache();
	if ( '' === $zip || ( is_file( $zip ) ? filesize( $zip ) : 0 ) < $desde ) {
		wp_send_json_error( 'La subida se cortó. Elige el archivo otra vez.' );
	}
	// Si un trozo se repite tras un corte, se escribe en su sitio y no al final.
	$destino = fopen( $zip, 'c+b' );
	ftruncate( $destino, $desde );
	fseek( $destino, $desde );
	$escrito = fwrite( $destino, (string) file_get_contents( $trozo ) );
	fclose( $destino );
	if ( filesize( $trozo ) !== $escrito ) {
		wp_send_json_error( 'No se pudo guardar el archivo. Puede que el hosting no tenga espacio.' );
	}
	wp_send_json_success();
}

function ist_tr_ajax_paso(): void {
	ist_tr_ajax_permiso();
	wp_raise_memory_limit( 'image' );
	set_time_limit( 120 );
	remove_action( 'post_updated', 'wp_save_post_revision', 10 );
	remove_action( 'publish_post', '_publish_post_hook', 5 ); // Sin avisos a otros sitios.
	$paso   = sanitize_key( $_POST['paso'] ?? '' );
	$indice = absint( $_POST['indice'] ?? 0 );
	try {
		$paquete = ist_tr_paquete();
		switch ( $paso ) {
			case 'revisar':
				$problemas = ist_tr_problemas( $paquete );
				if ( $problemas ) {
					ist_tr_borrar_paquete();
				}
				wp_send_json_success( array( 'problemas' => $problemas, 'medios' => count( $paquete['medios'] ), 'entradas' => count( $paquete['entradas'] ) ) );
				break;
			case 'medios':
				ist_tr_importar_medio( $paquete['medios'][ $indice ] );
				break;
			case 'terminos':
				ist_tr_importar_terminos( $paquete );
				break;
			case 'crear':
				ist_tr_crear_entrada( $paquete['entradas'][ $indice ] );
				break;
			case 'llenar':
				ist_tr_llenar_entrada( $paquete['entradas'][ $indice ] );
				break;
			case 'ajustes':
				ist_tr_importar_ajustes( $paquete );
				break;
			case 'terminar':
				flush_rewrite_rules( false );
				ist_tr_vaciar_cache();
				ist_tr_borrar_paquete();
				wp_send_json_success( array( 'avisos' => ist_tr_curso()['avisos'], 'inicio' => get_permalink( (int) ist_tr_ajustes()['inicio'] ) ) );
				break;
			default:
				throw new RuntimeException( 'Paso desconocido.' );
		}
		wp_send_json_success();
	} catch ( Throwable $error ) {
		wp_send_json_error( $error->getMessage() );
	}
}

/** Borra solo el ZIP recibido. */
function ist_tr_borrar_paquete(): void {
	$zip = ist_tr_curso()['zip'];
	if ( '' !== $zip && is_file( $zip ) && str_starts_with( basename( $zip ), 'recibido-' ) ) {
		wp_delete_file( $zip );
	}
	ist_tr_curso( array( 'zip' => '' ) );
}

/** Manda a la papelera lo importado y deja los ajustes como estaban. Las fotos se quedan en Medios. */
function ist_tr_quitar(): void {
	$mapa = ist_tr_mapa();
	ist_tr_guardar_ajustes( array( 'modo' => 'privado', 'inicio' => 0, 'blog' => 0 ) );
	foreach ( $mapa['entrada'] as $id ) {
		if ( get_post( $id ) ) {
			wp_trash_post( $id );
		}
	}
	$mapa['entrada'] = array();
	ist_tr_guardar_mapa( $mapa );
	$previo = get_option( 'ist_traspaso_previo' );
	if ( is_array( $previo ) ) {
		foreach ( $previo['opciones'] as $clave => $valor ) {
			null === $valor ? delete_option( $clave ) : update_option( $clave, $valor );
		}
		update_option( 'wpseo_titles', array_merge( (array) get_option( 'wpseo_titles', array() ), $previo['yoast'] ) );
		delete_option( 'ist_traspaso_previo' );
	}
	$GLOBALS['wp_rewrite']->init();
	flush_rewrite_rules( false );
	ist_tr_vaciar_cache();
}
