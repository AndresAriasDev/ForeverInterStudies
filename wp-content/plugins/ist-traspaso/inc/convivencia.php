<?php
/**
 * Decide qué tema sirve cada dirección. El tema activo de WordPress no se cambia nunca:
 * si este plugin se desactiva, vuelve a mandar el que estaba.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_tr_modos(): array {
	return array(
		'privado'   => array( 'Solo la landing', 'La gente ve la landing, como hoy. El sitio nuevo lo ves tú, con la sesión iniciada.' ),
		'publico'   => array( 'La landing y el sitio nuevo', 'La landing sigue en la portada. El sitio nuevo ya se puede visitar en /inicio/, /programas/, /destinos/, /nosotros/, /blog/ y /contacto/.' ),
		'publicado' => array( 'El sitio nuevo es el principal', 'La portada pasa a ser el inicio nuevo. La landing queda en /landing/.' ),
	);
}

/** modo, landing (template y stylesheet), propias (páginas que ya estaban), inicio y blog (ID). */
function ist_tr_ajustes(): array {
	return (array) get_option( 'ist_traspaso', array() ) + array( 'modo' => 'privado', 'landing' => array(), 'propias' => array(), 'inicio' => 0, 'blog' => 0 );
}

function ist_tr_guardar_ajustes( array $cambios ): void {
	update_option( 'ist_traspaso', array_merge( ist_tr_ajustes(), $cambios ) );
}

/** Guarda cuál es la landing y qué páginas ya existían. Solo la primera vez. */
function ist_tr_activar(): void {
	if ( ist_tr_ajustes()['landing'] ) {
		return;
	}
	$tema = wp_get_theme();
	if ( IST_TR_TEMA === $tema->get_stylesheet() ) {
		$tema = wp_get_theme( 'forever-interstudies' );
	}
	if ( ! $tema->exists() ) {
		return; // Sitio sin landing (el local): solo sirve para exportar.
	}
	ist_tr_guardar_ajustes(
		array(
			'landing' => array( 'template' => $tema->get_template(), 'stylesheet' => $tema->get_stylesheet() ),
			'propias' => get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ),
		)
	);
}

/** Primera parte de la dirección pedida: "programas" en /programas/idiomas/. */
function ist_tr_tramo(): string {
	$ruta = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH );
	$base = (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH );
	if ( '' !== $base && str_starts_with( $ruta, $base ) ) {
		$ruta = substr( $ruta, strlen( $base ) );
	}

	return sanitize_title( explode( '/', trim( $ruta, '/' ) )[0] );
}

/** Si una entrada es del sitio nuevo: todo menos las páginas que ya estaban con la landing. */
function ist_tr_es_nueva( int $id ): bool {
	$post = $id ? get_post( $id ) : null;
	if ( ! $post ) {
		return false;
	}
	if ( 'revision' === $post->post_type ) {
		return ist_tr_es_nueva( (int) $post->post_parent );
	}

	return in_array( $post->post_type, array( 'programa', 'destino', 'post' ), true )
		|| ( 'page' === $post->post_type && 'gracias' !== $post->post_name && ! in_array( $post->ID, array_map( 'intval', ist_tr_ajustes()['propias'] ), true ) );
}

/** 'landing', 'nuevo' o '' (el tema activo, sin tocar nada). */
function ist_tr_tema(): string {
	static $tema = null;
	if ( null === $tema ) {
		$tema = ''; // Evita que la consulta de abajo se llame a sí misma.
		$tema = ist_tr_calcular_tema();
	}

	return $tema;
}

function ist_tr_calcular_tema(): string {
	$ajustes = ist_tr_ajustes();
	if ( ! $ajustes['landing'] || wp_installing() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return '';
	}
	foreach ( array( IST_TR_TEMA, $ajustes['landing']['stylesheet'], $ajustes['landing']['template'] ) as $carpeta ) {
		if ( ! is_file( WP_CONTENT_DIR . '/themes/' . $carpeta . '/style.css' ) ) {
			return '';
		}
	}
	$publicado = 'publicado' === $ajustes['modo'];
	$pantalla  = basename( (string) ( $_SERVER['SCRIPT_NAME'] ?? '' ) );

	// Personalizar: cada tema se edita por separado, sin que guardar lo active.
	if ( is_admin() || isset( $_REQUEST['customize_changeset_uuid'] ) ) {
		$pedido = $_REQUEST['customize_theme'] ?? ( 'customize.php' === $pantalla ? ( $_GET['theme'] ?? '' ) : '' );
		if ( IST_TR_TEMA === $pedido ) {
			return 'nuevo';
		}
		if ( $ajustes['landing']['stylesheet'] === $pedido ) {
			return 'landing';
		}
	}

	if ( is_admin() ) {
		if ( 'customize.php' === $pantalla ) {
			return $publicado ? 'nuevo' : 'landing';
		}
		if ( 'admin-ajax.php' === $pantalla ) {
			$accion = is_string( $_REQUEST['action'] ?? null ) ? $_REQUEST['action'] : '';
			return 'inline-save' === $accion || str_starts_with( $accion, 'ist_tr_' ) ? 'nuevo' : '';
		}
		// Donde se edita contenido manda el tema nuevo: sin él, guardar Inicio le quitaría su plantilla.
		return in_array( $pantalla, array( 'post.php', 'post-new.php', 'edit.php', 'edit-tags.php', 'term.php' ), true )
			|| ( 'admin.php' === $pantalla && str_starts_with( (string) ( $_GET['page'] ?? '' ), 'ist-' ) ) ? 'nuevo' : '';
	}

	$tramo = ist_tr_tramo();
	if ( rest_get_url_prefix() === $tramo || isset( $_GET['rest_route'] ) ) {
		return 'nuevo';
	}
	if ( 'gracias' === $tramo ) {
		return 'landing';
	}
	if ( $publicado ) {
		return 'landing' === $tramo ? 'landing' : 'nuevo';
	}
	if ( '' === $tramo ) {
		return ist_tr_es_nueva( absint( $_GET['preview_id'] ?? $_GET['p'] ?? $_GET['page_id'] ?? 0 ) ) ? 'nuevo' : 'landing';
	}
	if ( in_array( $tramo, array( 'programas', 'destinos', 'blog' ), true ) ) {
		return 'nuevo';
	}
	global $wpdb;
	$pagina = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_parent = 0 AND post_status <> 'trash' AND post_name = %s LIMIT 1", $tramo ) );

	return ist_tr_es_nueva( $pagina ) ? 'nuevo' : 'landing';
}

foreach ( array( 'template', 'stylesheet' ) as $ist_tr_opcion ) {
	add_filter(
		"pre_option_{$ist_tr_opcion}",
		static function ( $valor ) use ( $ist_tr_opcion ) {
			$tema = ist_tr_tema();

			return '' === $tema ? $valor : ( 'nuevo' === $tema ? IST_TR_TEMA : ist_tr_ajustes()['landing'][ $ist_tr_opcion ] );
		}
	);
}

/** Portada y blog del sitio nuevo. La landing y Ajustes → Lectura siguen con los valores reales. */
function ist_tr_lectura( $valor, string $opcion ) {
	$ajustes = ist_tr_ajustes();
	if ( 'nuevo' !== ist_tr_tema() || ! $ajustes['blog'] || ! $ajustes['inicio'] ) {
		return $valor;
	}
	if ( 'show_on_front' === $opcion ) {
		return 'page';
	}
	if ( 'page_for_posts' === $opcion ) {
		return (int) $ajustes['blog'];
	}

	// Mientras la portada sea la landing, Inicio es una página más; si no, WordPress llevaría /inicio/ a la landing.
	return 'publicado' === $ajustes['modo'] ? (int) $ajustes['inicio'] : 0;
}
foreach ( array( 'show_on_front', 'page_on_front', 'page_for_posts' ) as $ist_tr_opcion ) {
	add_filter( "pre_option_{$ist_tr_opcion}", 'ist_tr_lectura', 10, 2 );
}

/**
 * WordPress guarda el logo en una opción común a todos los temas (site_logo).
 * El del sitio nuevo se lee y se guarda solo en su tema, para no cambiar el de la landing.
 */
add_filter(
	'pre_option_site_logo',
	static fn( $valor ) => 'nuevo' === ist_tr_tema() ? (int) ( ( (array) get_option( 'theme_mods_' . IST_TR_TEMA, array() ) )['custom_logo'] ?? 0 ) : $valor
);
add_action(
	'plugins_loaded',
	static function (): void {
		if ( 'nuevo' === ist_tr_tema() ) {
			remove_filter( 'pre_set_theme_mod_custom_logo', '_sync_custom_logo_to_site_logo' );
			remove_action( 'setup_theme', '_delete_site_logo_on_remove_custom_logo_on_setup_theme', 11 );
		}
	}
);

/** /landing/ se atiende como si fuera la portada, que es lo que el tema de la landing espera. */
function ist_tr_en_landing(): bool {
	static $es = null;
	$es ??= ! is_admin() && 'publicado' === ist_tr_ajustes()['modo'] && 'landing' === ist_tr_tramo() && 'landing' === ist_tr_tema();

	return $es;
}
add_action(
	'plugins_loaded',
	static function (): void {
		if ( ist_tr_en_landing() ) {
			$consulta               = (string) wp_parse_url( (string) $_SERVER['REQUEST_URI'], PHP_URL_QUERY );
			unset( $_SERVER['PATH_INFO'] );
			$_SERVER['REQUEST_URI'] = trailingslashit( (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH ) ) . ( '' === $consulta ? '' : '?' . $consulta );
		}
	},
	0
);

/** Con el sitio nuevo en privado, lo ve quien puede editar. */
function ist_tr_oculto(): bool {
	$ajustes = ist_tr_ajustes();

	return $ajustes['landing'] && 'privado' === $ajustes['modo'] && ! current_user_can( 'edit_posts' );
}

add_action(
	'template_redirect',
	static function (): void {
		$ajustes = ist_tr_ajustes();
		if ( ! $ajustes['landing'] ) {
			return;
		}
		if ( 'privado' === $ajustes['modo'] && 'nuevo' === ist_tr_tema() ) {
			nocache_headers();
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
		}
		if ( ist_tr_oculto() && ( 'nuevo' === ist_tr_tema() || is_search() || is_feed() || is_archive() || is_attachment() ) ) {
			wp_safe_redirect( home_url( '/' ), 302 );
			exit;
		}
		// Para Google, la portada es una sola: ni la landing apartada ni el inicio en espera.
		if ( ist_tr_en_landing() || ( 'publicado' !== $ajustes['modo'] && $ajustes['inicio'] && is_page( (int) $ajustes['inicio'] ) ) ) {
			header( 'X-Robots-Tag: noindex' );
		}
	},
	0
);

/** En privado, la API pública tampoco entrega el contenido nuevo. */
add_filter(
	'rest_pre_dispatch',
	static function ( $respuesta, $servidor, WP_REST_Request $peticion ) {
		$cerradas = '#^/(wp/v2/(programa|destino|posts|pages|media|categories|tags|search)|oembed/|yoast/v1/get_head)#';

		return preg_match( $cerradas, $peticion->get_route() ) && ist_tr_oculto()
			? new WP_Error( 'rest_forbidden', 'Este contenido todavía no está publicado.', array( 'status' => 401 ) )
			: $respuesta;
	},
	10,
	3
);

/** Páginas que no van en el mapa del sitio. */
function ist_tr_fuera_del_mapa(): array {
	$ajustes = ist_tr_ajustes();
	if ( ! $ajustes['landing'] ) {
		return array();
	}
	$fuera = array( (int) ( get_page_by_path( 'gracias' )->ID ?? 0 ) );
	if ( 'publico' === $ajustes['modo'] ) {
		$fuera[] = (int) $ajustes['inicio'];
	} elseif ( 'privado' === $ajustes['modo'] ) {
		$fuera = array_merge( $fuera, array_filter( get_posts( array( 'post_type' => 'page', 'numberposts' => -1, 'fields' => 'ids' ) ), 'ist_tr_es_nueva' ) );
	}

	return array_values( array_filter( $fuera ) );
}
function ist_tr_mapa_cerrado(): bool {
	return ist_tr_ajustes()['landing'] && 'privado' === ist_tr_ajustes()['modo'];
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', static fn( $ids ) => array_merge( (array) $ids, ist_tr_fuera_del_mapa() ) );
add_filter( 'wpseo_sitemap_exclude_post_type', static fn( $fuera, $tipo ) => $fuera || ( ist_tr_mapa_cerrado() && in_array( $tipo, array( 'programa', 'destino', 'post' ), true ) ), 10, 2 );
add_filter( 'wpseo_sitemap_exclude_taxonomy', static fn( $fuera ) => $fuera || ist_tr_mapa_cerrado() );
add_filter( 'wp_sitemaps_post_types', static fn( $tipos ) => ist_tr_mapa_cerrado() ? array_intersect_key( $tipos, array( 'page' => 1 ) ) : $tipos );
add_filter( 'wp_sitemaps_taxonomies', static fn( $taxonomias ) => ist_tr_mapa_cerrado() ? array() : $taxonomias );
add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( $args ) {
		$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), ist_tr_fuera_del_mapa() );

		return $args;
	}
);

/** Mientras la portada sea la landing, los enlaces "Inicio" y el logo del sitio nuevo van a /inicio/. */
add_action(
	'wp_head',
	static function (): void {
		$ajustes = ist_tr_ajustes();
		if ( 'nuevo' !== ist_tr_tema() || 'publicado' === $ajustes['modo'] || ! $ajustes['inicio'] ) {
			return;
		}
		$inicio = get_permalink( (int) $ajustes['inicio'] );
		if ( $inicio ) {
			add_filter( 'home_url', static fn( $url, $ruta ) => '/' === $ruta ? $inicio : $url, 10, 2 );
		}
	},
	PHP_INT_MAX
);

add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $barra ): void {
		$ajustes = ist_tr_ajustes();
		if ( is_admin() || ! $ajustes['landing'] || ! $ajustes['inicio'] || ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		$nuevo  = 'nuevo' === ist_tr_tema();
		$titulo = $nuevo ? ( 'privado' === $ajustes['modo'] ? 'Sitio nuevo: solo lo ves tú' : 'Sitio nuevo' ) : 'Landing · Ver el sitio nuevo';
		$url    = $nuevo ? admin_url( 'tools.php?page=ist-traspaso' ) : get_permalink( (int) $ajustes['inicio'] );
		$personalizar = $barra->get_node( 'customize' );
		if ( $nuevo && $personalizar ) {
			// Sin esto, el botón Personalizar abriría el tema de la landing.
			$barra->add_node( array( 'id' => 'customize', 'href' => add_query_arg( 'theme', IST_TR_TEMA, $personalizar->href ) ) );
		}
		$barra->add_node( array( 'id' => 'ist-traspaso', 'title' => $titulo, 'href' => $url ) );
	},
	90
);

add_action(
	'admin_notices',
	static function (): void {
		if ( 'themes' === ( get_current_screen()->id ?? '' ) && ist_tr_ajustes()['landing'] ) {
			echo '<div class="notice notice-warning"><p><strong>Este sitio usa dos temas a la vez:</strong> el de la landing y el del sitio nuevo. No actives ni borres ninguno aquí. Lo que ve la gente se cambia en <a href="' . esc_url( admin_url( 'tools.php?page=ist-traspaso' ) ) . '">Herramientas → Landing y sitio nuevo</a>.</p></div>';
		}
	}
);

/** Vacía las cachés que pueden seguir mostrando lo anterior, y la copia de Yoast de títulos y direcciones, que se rehace sola. */
function ist_tr_vaciar_cache(): void {
	global $wpdb;
	foreach ( array( 'yoast_indexable', 'yoast_indexable_hierarchy' ) as $tabla ) {
		$tabla = $wpdb->prefix . $tabla;
		if ( $tabla === $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $tabla ) ) ) ) {
			$wpdb->query( "DELETE FROM {$tabla}" ); // phpcs:ignore WordPress.DB.PreparedSQL
		}
	}
	wp_cache_flush();
	do_action( 'litespeed_purge_all' );
	if ( ! headers_sent() ) {
		header( 'X-LiteSpeed-Purge: *' );
	}
}
