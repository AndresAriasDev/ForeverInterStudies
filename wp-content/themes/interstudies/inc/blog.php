<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Portada del blog, sus categorías y etiquetas, y cada entrada. */
function ist_es_blog(): bool {
	return is_home() || is_category() || is_tag() || is_singular( 'post' );
}

function ist_blog_url(): string {
	$pagina = (int) get_option( 'page_for_posts' );

	return $pagina ? (string) get_permalink( $pagina ) : home_url( '/blog/' );
}

function ist_blog_foto( int $id ): int {
	return ist_foto( $id, 'ist_foto_principal' ) ?: ist_foto_ejemplo();
}

/** La principal de Yoast si la entrada tiene varias; si no, la primera. */
function ist_blog_categoria( int $id ): ?WP_Term {
	$categorias = get_the_category( $id );
	$principal  = (int) get_post_meta( $id, '_yoast_wpseo_primary_category', true );
	foreach ( $categorias as $categoria ) {
		if ( $categoria->term_id === $principal ) {
			return $categoria;
		}
	}

	return $categorias[0] ?? null;
}

function ist_blog_fecha( int $id, bool $cambio = false ): string {
	return sprintf(
		'<time datetime="%s">%s</time>',
		esc_attr( $cambio ? get_the_modified_date( 'c', $id ) : get_the_date( 'c', $id ) ),
		esc_html( $cambio ? get_the_modified_date( 'j \d\e F \d\e Y', $id ) : get_the_date( 'j \d\e F \d\e Y', $id ) )
	);
}

/** Solo las categorías con entradas publicadas. Son enlaces: cada una tiene su página. */
function ist_blog_temas(): void {
	$categorias = get_categories( array( 'orderby' => 'name' ) );
	if ( count( $categorias ) < 2 ) {
		return;
	}
	$actual = is_category() ? (int) get_queried_object_id() : 0;
	?>
	<nav class="temas" aria-label="Temas del blog">
		<a href="<?php echo esc_url( ist_blog_url() ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>Todos</a>
		<?php foreach ( $categorias as $categoria ) : ?>
			<a href="<?php echo esc_url( get_category_link( $categoria ) ); ?>"<?php echo $categoria->term_id === $actual ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $categoria->name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

/** Boleto horizontal; en móvil, la foto va arriba. La primera del listado se ve al abrir la página y no espera al scroll. */
function ist_blog_tarjeta( WP_Post $entrada, bool $primera = false ): void {
	$id        = $entrada->ID;
	$img       = ist_blog_foto( $id );
	$categoria = ist_blog_categoria( $id );
	$extracto  = wp_trim_words( get_the_excerpt( $entrada ), 40 );
	?>
	<li>
		<a class="entrada" href="<?php echo esc_url( get_permalink( $entrada ) ); ?>">
			<div class="entrada__foto">
				<?php echo $img ? wp_get_attachment_image( $img, 'large', false, array( 'alt' => '', 'loading' => $primera ? 'eager' : 'lazy', 'fetchpriority' => $primera ? 'high' : 'auto', 'sizes' => '(max-width: 760px) 92vw, (max-width: 1212px) 54vw, 661px' ) ) : ''; ?>
			</div>
			<div class="entrada__texto">
				<?php if ( $categoria ) : ?><span class="entrada__tema"><?php echo esc_html( $categoria->name ); ?></span><?php endif; ?>
				<h3><?php echo esc_html( get_the_title( $entrada ) ); ?></h3>
				<?php if ( '' !== $extracto ) : ?><p><?php echo esc_html( $extracto ); ?></p><?php endif; ?>
				<div class="entrada__pie">
					<?php echo ist_blog_fecha( $id ); ?>
					<span class="entrada__accion">Leer artículo</span>
				</div>
			</div>
		</a>
	</li>
	<?php
}

/** Cuántas entradas salen por página se elige en Ajustes → Lectura. */
function ist_blog_lista( array $entradas ): void {
	$termino = is_home() ? null : get_queried_object();
	$titulo  = $termino instanceof WP_Term ? $termino->name : ( ist_general( 'blog_titulo' ) ?: 'Blog' );
	$texto   = $termino instanceof WP_Term ? wp_strip_all_tags( $termino->description ) : ist_general( 'blog_texto' );
	?>
	<section class="section section--arena listado">
		<div class="wrap">
			<div class="cabecera">
				<h1><?php echo ist_resaltar( $titulo ); ?></h1>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
			</div>
			<?php ist_blog_temas(); ?>
			<?php if ( $entradas ) : ?>
				<h2 class="solo-lector">Artículos</h2>
				<ul class="entradas">
					<?php foreach ( $entradas as $i => $entrada ) { ist_blog_tarjeta( $entrada, 0 === $i ); } ?>
				</ul>
				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 1,
						'prev_text'          => 'Anterior',
						'next_text'          => 'Siguiente',
						'screen_reader_text' => 'Páginas del blog',
						'aria_label'         => 'Páginas del blog',
					)
				);
				?>
			<?php else : ?>
				<p class="lead listado__vacio">Todavía no hay artículos publicados aquí.</p>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

function ist_blog_asesoria(): void {
	ist_seccion_asesoria(
		array(
			'titulo' => ist_general( 'blog_asesoria_titulo' ),
			'texto'  => ist_general( 'blog_asesoria_texto' ),
		)
	);
}

function ist_blog_migas( ?WP_Term $categoria ): void {
	?>
	<nav class="migas" aria-label="Ruta de navegación">
		<ol>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
			<li><a href="<?php echo esc_url( ist_blog_url() ); ?>">Blog</a></li>
			<?php if ( $categoria ) : ?><li><a href="<?php echo esc_url( get_category_link( $categoria ) ); ?>"><?php echo esc_html( $categoria->name ); ?></a></li><?php endif; ?>
		</ol>
	</nav>
	<?php
}

function ist_blog_cabecera( int $id ): void {
	$img = ist_blog_foto( $id );
	// Una corrección del mismo día no cuenta como actualización.
	$cambio = get_the_modified_date( 'Ymd', $id ) > get_the_date( 'Ymd', $id );
	?>
	<header class="articulo__cabecera section--oscura">
		<div class="wrap">
			<?php ist_blog_migas( ist_blog_categoria( $id ) ); ?>
			<h1><?php echo esc_html( get_the_title( $id ) ); ?></h1>
			<?php if ( has_excerpt( $id ) ) : ?><p class="lead"><?php echo esc_html( get_the_excerpt( $id ) ); ?></p><?php endif; ?>
			<ul class="articulo__datos">
				<li>Por InterStudies</li>
				<li><?php echo $cambio ? 'Actualizado el ' . ist_blog_fecha( $id, true ) : ist_blog_fecha( $id ); ?></li>
			</ul>
		</div>
	</header>
	<?php if ( $img ) : ?>
		<div class="wrap articulo__foto"><?php echo wp_get_attachment_image( $img, 'full', false, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1212px) 94vw, 1180px' ) ); ?></div>
	<?php endif; ?>
	<?php
}

/** Invitación al final de la entrada. El mensaje de WhatsApp lleva el título de lo que leyó. */
function ist_blog_invitacion( int $id ): void {
	$titulo = ist_general( 'blog_invita_titulo' );
	if ( '' === $titulo ) {
		return;
	}
	$texto   = ist_general( 'blog_invita_texto' );
	$whats   = ist_general( 'blog_invita_whatsapp' );
	$mensaje = sprintf( 'Hola, InterStudies. Leí "%s" y quiero más información.', html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) );
	?>
	<aside class="invitacion section--oscura" aria-label="Asesoría gratuita">
		<h2><?php echo ist_resaltar( $titulo ); ?></h2>
		<?php if ( '' !== $texto ) : ?><p><?php echo esc_html( $texto ); ?></p><?php endif; ?>
		<div class="botones">
			<a class="btn" href="#formulario"><?php echo esc_html( ist_general( 'blog_boton' ) ?: 'Quiero asesoría' ); ?></a>
			<?php if ( '' !== $whats ) : ?><a class="btn btn--terciario" href="<?php echo esc_url( ist_whatsapp_url( $mensaje ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $whats ); ?></a><?php endif; ?>
		</div>
	</aside>
	<?php
}

function ist_blog_articulo( int $id ): void {
	$contenido = (string) apply_filters( 'the_content', get_the_content( null, false, $id ) );
	?>
	<article class="articulo">
		<?php ist_blog_cabecera( $id ); ?>
		<div class="wrap articulo__cuerpo">
			<div class="articulo__columna">
				<div class="prosa"><?php echo $contenido; // phpcs:ignore WordPress.Security.EscapeOutput -- Contenido del editor, ya filtrado por the_content. ?></div>
				<?php ist_blog_invitacion( $id ); ?>
			</div>
		</div>
	</article>
	<?php
}

/** Tres entradas de la misma categoría; si faltan, se completa con las más recientes. */
function ist_blog_relacionadas( int $id ): void {
	$titulo = ist_general( 'blog_relacionadas_titulo' );
	if ( '' === $titulo ) {
		return;
	}
	$categoria = ist_blog_categoria( $id );
	$entradas  = $categoria ? get_posts( array( 'numberposts' => 3, 'category' => $categoria->term_id, 'exclude' => array( $id ) ) ) : array();
	if ( count( $entradas ) < 3 ) {
		$entradas = array_merge( $entradas, get_posts( array( 'numberposts' => 3 - count( $entradas ), 'exclude' => array_merge( array( $id ), wp_list_pluck( $entradas, 'ID' ) ) ) ) );
	}
	if ( ! $entradas ) {
		return;
	}
	?>
	<section class="section section--arena">
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, '' ); ?>
			<ul class="entradas"><?php foreach ( $entradas as $entrada ) { ist_blog_tarjeta( $entrada ); } ?></ul>
		</div>
	</section>
	<?php
}

/**
 * Prepara las tablas del editor para el móvil: cada celda lleva el nombre de su columna y,
 * con tres columnas o más, el CSS muestra cada fila como tarjeta. Los `role` conservan la tabla
 * para los lectores de pantalla cuando el CSS le cambia el `display`.
 */
function ist_blog_tabla( string $html ): string {
	$tabla    = new WP_HTML_Tag_Processor( $html );
	$rotulos  = array();
	$columnas = 0;
	$columna  = -1;
	$cabecera = false;
	$en_celda = false;
	$unidas   = false;

	while ( $tabla->next_token() ) {
		$nombre = $tabla->get_token_name();
		$cierra = $tabla->is_tag_closer();

		if ( $cabecera && $en_celda && '#text' === $nombre ) {
			$rotulos[ $columna ] .= $tabla->get_modifiable_text();
		} elseif ( $cabecera && $en_celda && 'BR' === $nombre ) {
			$rotulos[ $columna ] .= ' ';
		} elseif ( 'THEAD' === $nombre ) {
			$cabecera = ! $cierra;
		} elseif ( 'TH' === $nombre || 'TD' === $nombre ) {
			$en_celda = ! $cierra;
			if ( $cierra ) {
				continue;
			}
			++$columna;
			$columnas = max( $columnas, $columna + 1 );
			$unidas   = $unidas || (int) $tabla->get_attribute( 'colspan' ) > 1 || (int) $tabla->get_attribute( 'rowspan' ) > 1;
			$tabla->set_attribute( 'role', $cabecera ? 'columnheader' : ( 'TH' === $nombre ? 'rowheader' : 'cell' ) );
			if ( $cabecera ) {
				$rotulos[ $columna ] = '';
			} elseif ( $columna > 0 && '' !== trim( $rotulos[ $columna ] ?? '' ) ) {
				$tabla->set_attribute( 'data-columna', trim( $rotulos[ $columna ] ) );
			}
		} elseif ( ! $cierra && 'TR' === $nombre ) {
			$columna = -1;
			$tabla->set_attribute( 'role', 'row' );
		} elseif ( ! $cierra && 'TABLE' === $nombre ) {
			$tabla->set_attribute( 'role', 'table' );
		}
		if ( ! $cierra && in_array( $nombre, array( 'THEAD', 'TBODY', 'TFOOT' ), true ) ) {
			$tabla->set_attribute( 'role', 'rowgroup' );
		}
	}

	$html = $tabla->get_updated_html();
	// Con celdas unidas, una fila suelta perdería datos: esas tablas siguen siendo tablas y ajustan el texto.
	if ( $columnas < 3 || $unidas ) {
		return $html;
	}
	$figura = new WP_HTML_Tag_Processor( $html );
	if ( $figura->next_tag( array( 'class_name' => 'wp-block-table' ) ) ) {
		$figura->add_class( 'tabla-tarjetas' );
	}

	return $figura->get_updated_html();
}
add_filter( 'render_block_core/table', static fn( $html ) => ist_es_blog() ? ist_blog_tabla( (string) $html ) : $html );

// La firma es de InterStudies: las páginas de autor y de fecha repetirían el blog.
add_action(
	'template_redirect',
	static function () {
		if ( is_author() || is_date() ) {
			wp_safe_redirect( ist_blog_url(), 301 );
			exit;
		}
	}
);

add_filter( 'wpseo_schema_article_type', static fn( $tipo ) => is_singular( 'post' ) ? 'BlogPosting' : $tipo );
add_filter( 'wpseo_schema_needs_author', static fn( $lleva ) => is_singular( 'post' ) ? false : $lleva );
add_filter( 'wpseo_meta_author', static fn( $autor ) => is_singular( 'post' ) ? 'InterStudies' : $autor );

add_filter(
	'wpseo_schema_article',
	static function ( $articulo ) {
		if ( is_array( $articulo ) ) {
			$articulo['author'] = array(
				'@type' => 'Organization',
				'@id'   => home_url( '/#organization' ),
				'name'  => 'InterStudies',
				'url'   => home_url( '/' ),
			);
		}

		return $articulo;
	}
);

/** La vista previa en redes lleva el autor de la página, sin tiempo de lectura. */
add_filter(
	'wpseo_enhanced_slack_data',
	static fn( $datos ) => is_singular( 'post' ) ? array( 'Escrito por' => 'InterStudies' ) : $datos
);

/** Sin descripción escrita en Yoast, sale el extracto de la entrada o la descripción de la categoría o etiqueta. */
add_filter(
	'wpseo_metadesc',
	static function ( $texto ) {
		if ( '' !== trim( (string) $texto ) ) {
			return $texto;
		}
		if ( is_singular( 'post' ) ) {
			return wp_trim_words( get_the_excerpt( get_queried_object_id() ), 26 );
		}

		return is_category() || is_tag() ? wp_strip_all_tags( term_description() ) : $texto;
	}
);

/** La categoría, entre Blog y el artículo, como en las migas visibles. */
add_filter(
	'wpseo_breadcrumb_links',
	static function ( $migas ) {
		$categoria = is_array( $migas ) && is_singular( 'post' ) ? ist_blog_categoria( (int) get_queried_object_id() ) : null;
		if ( $categoria && ! in_array( $categoria->term_id, array_column( $migas, 'term_id' ), true ) ) {
			array_splice( $migas, -1, 0, array( array( 'url' => get_category_link( $categoria ), 'text' => $categoria->name, 'term_id' => $categoria->term_id ) ) );
		}

		return $migas;
	}
);

/** Título de Google de una categoría o etiqueta, si no se escribió uno en Yoast. */
add_filter(
	'wpseo_title',
	static function ( $titulo ) {
		$termino = is_category() || is_tag() ? get_queried_object() : null;
		if ( ! $termino instanceof WP_Term || ( class_exists( 'WPSEO_Taxonomy_Meta' ) && WPSEO_Taxonomy_Meta::get_term_meta( $termino, $termino->taxonomy, 'title' ) ) ) {
			return $titulo;
		}
		$pagina = max( 1, (int) get_query_var( 'paged' ) );

		return $termino->name . ': guías y consejos' . ( $pagina > 1 ? ", página {$pagina}" : '' ) . ' | InterStudies';
	}
);

// Una etiqueta como Work and Travel competiría en Google con la página del programa: sirve a quien lee.
add_filter( 'wpseo_robots_array', static fn( $robots ) => is_tag() ? array_merge( (array) $robots, array( 'index' => 'noindex' ) ) : $robots );
add_filter( 'wpseo_sitemap_exclude_taxonomy', static fn( $fuera, $taxonomia ) => 'post_tag' === $taxonomia ? true : $fuera, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ist_es_blog() ) {
			wp_enqueue_style( 'ist-blog', get_theme_file_uri( 'assets/css/blog.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/blog.css' ) );
		}
	},
	27
);
