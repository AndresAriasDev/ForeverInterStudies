<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const IST_BLOG_PALABRAS_POR_MINUTO = 200;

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

function ist_blog_minutos( int $id ): int {
	$texto = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $id ) ) );

	return max( 1, (int) ceil( count( preg_split( '/\s+/u', $texto, -1, PREG_SPLIT_NO_EMPTY ) ) / IST_BLOG_PALABRAS_POR_MINUTO ) );
}

function ist_blog_fecha( int $id, bool $cambio = false ): string {
	return sprintf(
		'<time datetime="%s">%s</time>',
		esc_attr( $cambio ? get_the_modified_date( 'c', $id ) : get_the_date( 'c', $id ) ),
		esc_html( $cambio ? get_the_modified_date( 'j \d\e F \d\e Y', $id ) : get_the_date( 'j \d\e F \d\e Y', $id ) )
	);
}

function ist_blog_portada(): void {
	$termino = is_home() ? null : get_queried_object();
	$termino = $termino instanceof WP_Term ? $termino : null;
	ist_banner(
		array(
			'fotos'    => array_map( 'intval', explode( ',', ist_general( 'blog_foto' ) ) ),
			'etiqueta' => $termino ? 'Blog de InterStudies' : ist_general( 'blog_etiqueta' ),
			'titulo'   => $termino ? $termino->name : ist_general( 'blog_titulo' ),
			'texto'    => $termino ? wp_strip_all_tags( $termino->description ) : ist_general( 'blog_texto' ),
			'botones'  => array(
				array( ist_general( 'blog_boton' ) ?: 'Quiero asesoría', '#formulario' ),
				array( 'Ver artículos', '#articulos' ),
			),
		)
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
		<a href="<?php echo esc_url( ist_blog_url() ); ?>#articulos"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>Todos</a>
		<?php foreach ( $categorias as $categoria ) : ?>
			<a href="<?php echo esc_url( get_category_link( $categoria ) ); ?>#articulos"<?php echo $categoria->term_id === $actual ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $categoria->name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

function ist_blog_tarjeta( WP_Post $entrada, bool $destacada = false ): void {
	$id        = $entrada->ID;
	$img       = ist_blog_foto( $id );
	$categoria = ist_blog_categoria( $id );
	$extracto  = wp_trim_words( get_the_excerpt( $entrada ), $destacada ? 40 : 30 );
	?>
	<li<?php echo $destacada ? ' class="entradas__destacada"' : ''; ?>>
		<a class="entrada" href="<?php echo esc_url( get_permalink( $entrada ) ); ?>">
			<div class="entrada__foto">
				<?php echo $img ? wp_get_attachment_image( $img, 'large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => $destacada ? '(max-width: 1000px) 92vw, 640px' : '(max-width: 760px) 92vw, (max-width: 1000px) 46vw, 380px' ) ) : ''; ?>
			</div>
			<div class="entrada__texto">
				<?php if ( $categoria ) : ?><span class="entrada__tema"><?php echo esc_html( $categoria->name ); ?></span><?php endif; ?>
				<h3><?php echo esc_html( get_the_title( $entrada ) ); ?></h3>
				<?php if ( '' !== $extracto ) : ?><p><?php echo esc_html( $extracto ); ?></p><?php endif; ?>
				<div class="entrada__pie">
					<span><?php echo ist_blog_fecha( $id ); ?> · <?php echo (int) ist_blog_minutos( $id ); ?> min de lectura</span>
					<?php if ( $destacada ) : ?><span class="entrada__accion">Leer artículo</span><?php endif; ?>
				</div>
			</div>
		</a>
	</li>
	<?php
}

/** La primera entrada de cada página va en grande. En la portada del blog es la fijada o, si no hay, la más reciente. */
function ist_blog_lista( array $entradas ): void {
	$titulo = is_home() ? ist_general( 'blog_lista_titulo' ) : '';
	?>
	<section class="section section--arena blog" id="articulos">
		<div class="wrap">
			<?php if ( '' !== $titulo ) : ?>
				<?php ist_inicio_cabecera( $titulo, ist_general( 'blog_lista_texto' ) ); ?>
			<?php else : ?>
				<h2 class="solo-lector">Artículos</h2>
			<?php endif; ?>
			<?php ist_blog_temas(); ?>
			<?php if ( $entradas ) : ?>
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
				<p class="lead blog__vacio">Todavía no hay artículos publicados aquí.</p>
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

/**
 * Pone un id a cada H2 del contenido que no lo tenga y devuelve la lista para la tabla de contenido.
 *
 * @return array{0: string, 1: array<string, string>} El contenido y los títulos por id.
 */
function ist_blog_indice( string $html ): array {
	$indice = array();
	$html   = (string) preg_replace_callback(
		'#<h2\b([^>]*)>(.*?)</h2>#is',
		static function ( array $partes ) use ( &$indice ): string {
			$texto = trim( html_entity_decode( wp_strip_all_tags( $partes[2] ), ENT_QUOTES, 'UTF-8' ) );
			if ( '' === $texto ) {
				return $partes[0];
			}
			if ( preg_match( '/\sid="([^"]+)"/', $partes[1], $propio ) ) {
				$indice[ $propio[1] ] = $texto;
				return $partes[0];
			}
			$base = sanitize_title( $texto ) ?: 'seccion';
			$id   = $base;
			for ( $n = 2; isset( $indice[ $id ] ) || in_array( $id, array( 'contenido', 'formulario' ), true ); $n++ ) {
				$id = "{$base}-{$n}";
			}
			$indice[ $id ] = $texto;

			return '<h2 id="' . esc_attr( $id ) . '"' . $partes[1] . '>' . $partes[2] . '</h2>';
		},
		$html
	);

	return array( $html, $indice );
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
				<li><?php echo (int) ist_blog_minutos( $id ); ?> min de lectura</li>
			</ul>
		</div>
	</header>
	<?php if ( $img ) : ?>
		<div class="wrap articulo__foto"><?php echo wp_get_attachment_image( $img, 'full', false, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1212px) 94vw, 1180px' ) ); ?></div>
	<?php endif; ?>
	<?php
}

function ist_blog_compartir( int $id ): void {
	$url    = (string) get_permalink( $id );
	$titulo = html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' );
	$redes  = array(
		'WhatsApp' => 'https://wa.me/?text=' . rawurlencode( "{$titulo} {$url}" ),
		'Facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ),
		'LinkedIn' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $url ),
	);
	?>
	<div class="compartir">
		<h2>Compartir</h2>
		<ul>
			<?php foreach ( $redes as $red => $enlace ) : ?>
				<li><a href="<?php echo esc_url( $enlace ); ?>" target="_blank" rel="noopener noreferrer"><span class="solo-lector">Compartir en </span><?php echo esc_html( $red ); ?></a></li>
			<?php endforeach; ?>
			<li><button type="button" data-copiar="<?php echo esc_url( $url ); ?>" hidden>Copiar enlace</button></li>
		</ul>
	</div>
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
	list( $contenido, $indice ) = ist_blog_indice( (string) apply_filters( 'the_content', get_the_content( null, false, $id ) ) );
	$con_indice = count( $indice ) >= 3;
	$etiquetas  = get_the_tags( $id ) ?: array();
	?>
	<article class="articulo">
		<?php ist_blog_cabecera( $id ); ?>
		<div class="wrap articulo__cuerpo<?php echo $con_indice ? ' articulo__cuerpo--indice' : ''; ?>">
			<?php if ( $con_indice ) : ?>
				<nav class="indice" aria-label="En este artículo">
					<details open>
						<summary>En este artículo</summary>
						<ol>
							<?php foreach ( $indice as $ancla => $texto ) : ?>
								<li><a href="#<?php echo esc_attr( $ancla ); ?>"><?php echo esc_html( $texto ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</details>
				</nav>
			<?php endif; ?>
			<div class="articulo__columna">
				<div class="prosa"><?php echo $contenido; // phpcs:ignore WordPress.Security.EscapeOutput -- Contenido del editor, ya filtrado por the_content. ?></div>
				<?php if ( $etiquetas ) : ?>
					<ul class="articulo__etiquetas" aria-label="Etiquetas">
						<?php foreach ( $etiquetas as $etiqueta ) : ?><li><a href="<?php echo esc_url( get_tag_link( $etiqueta ) ); ?>"><?php echo esc_html( $etiqueta->name ); ?></a></li><?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php ist_blog_compartir( $id ); ?>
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
			<ul class="entradas"><?php array_map( 'ist_blog_tarjeta', $entradas ); ?></ul>
		</div>
	</section>
	<?php
}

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

/** Autor y tiempo de lectura de la vista previa en redes, iguales a los de la página. */
add_filter(
	'wpseo_enhanced_slack_data',
	static fn( $datos ) => is_singular( 'post' ) ? array(
		'Escrito por'       => 'InterStudies',
		'Tiempo de lectura' => ist_blog_minutos( (int) get_queried_object_id() ) . ' min',
	) : $datos
);

/** Sin descripción escrita en Yoast, sale el extracto de la entrada o la descripción de la categoría. */
add_filter(
	'wpseo_metadesc',
	static function ( $texto ) {
		if ( '' !== trim( (string) $texto ) ) {
			return $texto;
		}
		if ( is_singular( 'post' ) ) {
			return wp_trim_words( get_the_excerpt( get_queried_object_id() ), 26 );
		}

		return is_category() ? wp_strip_all_tags( category_description() ) : $texto;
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

/** Título de Google de una categoría, si no se escribió uno en Yoast. */
add_filter(
	'wpseo_title',
	static function ( $titulo ) {
		if ( ! is_category() || ( class_exists( 'WPSEO_Taxonomy_Meta' ) && WPSEO_Taxonomy_Meta::get_term_meta( get_queried_object(), 'category', 'title' ) ) ) {
			return $titulo;
		}
		$pagina = max( 1, (int) get_query_var( 'paged' ) );

		return single_cat_title( '', false ) . ': guías y consejos' . ( $pagina > 1 ? ", página {$pagina}" : '' ) . ' | InterStudies';
	}
);

// Las etiquetas agrupan pocas entradas y repiten las categorías: sirven a quien lee, no a Google.
add_filter( 'wpseo_robots_array', static fn( $robots ) => is_tag() ? array_merge( (array) $robots, array( 'index' => 'noindex' ) ) : $robots );
add_filter( 'wpseo_sitemap_exclude_taxonomy', static fn( $fuera, $taxonomia ) => 'post_tag' === $taxonomia ? true : $fuera, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ist_es_blog() ) {
			wp_enqueue_style( 'ist-blog', get_theme_file_uri( 'assets/css/blog.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/blog.css' ) );
		}
		if ( is_singular( 'post' ) ) {
			wp_enqueue_script( 'ist-blog', get_theme_file_uri( 'assets/js/blog.js' ), array(), ist_asset_version( 'assets/js/blog.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	},
	27
);
