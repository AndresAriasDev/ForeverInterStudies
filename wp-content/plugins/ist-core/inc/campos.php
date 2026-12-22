<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'use_block_editor_for_post',
	static fn( $usar, $post ) => '' !== ist_tipo_ficha( $post ) ? false : $usar,
	10,
	2
);

function ist_ficha_en_pantalla( WP_Screen $pantalla ): string {
	if ( 'post' !== $pantalla->base ) {
		return '';
	}
	if ( 'page' !== $pantalla->post_type ) {
		return in_array( $pantalla->post_type, array( 'programa', 'destino' ), true ) ? $pantalla->post_type : '';
	}
	$id = absint( $_GET['post'] ?? 0 );

	return $id ? ist_tipo_ficha( get_post( $id ) ) : '';
}

// Los textos se editan dentro de las pestañas, no en el editor de WordPress.
add_action(
	'current_screen',
	static function ( WP_Screen $pantalla ) {
		if ( '' !== ist_ficha_en_pantalla( $pantalla ) ) {
			remove_post_type_support( $pantalla->post_type, 'editor' );
		}
	}
);

add_action(
	'add_meta_boxes',
	static function ( string $tipo, $post ) {
		if ( $post instanceof WP_Post && '' !== ist_tipo_ficha( $post ) ) {
			remove_meta_box( 'postcustom', $tipo, 'normal' );
		}
	},
	10,
	2
);

add_filter(
	'enter_title_here',
	static function ( $texto, WP_Post $post ) {
		$nombres = array( 'programa' => 'Nombre del programa', 'destino' => 'Nombre del país' );
		return $nombres[ $post->post_type ] ?? $texto;
	},
	10,
	2
);

add_action( 'edit_form_after_title', 'ist_pintar_ficha' );

// Nosotros y Blog se editan en sus pantallas del menú InterStudies; en la página solo quedan la dirección y Yoast.
function ist_pantalla_de_pagina( ?WP_Post $post ): array {
	if ( ! $post || 'page' !== $post->post_type ) {
		return array();
	}
	if ( (int) get_option( 'page_for_posts' ) === $post->ID ) {
		return array( 'ist-datos-blog', 'Página Blog' );
	}

	return 'nosotros' === $post->post_name ? array( 'ist-datos-nosotros', 'Página Nosotros' ) : array();
}

add_filter( 'use_block_editor_for_post', static fn( $usar, $post ) => ist_pantalla_de_pagina( $post ) ? false : $usar, 10, 2 );

add_action(
	'current_screen',
	static function ( WP_Screen $pantalla ) {
		if ( 'post' === $pantalla->base && 'page' === $pantalla->post_type && ist_pantalla_de_pagina( get_post( absint( $_GET['post'] ?? 0 ) ?: -1 ) ) ) {
			remove_post_type_support( 'page', 'editor' );
		}
	}
);

add_action(
	'edit_form_after_title',
	static function ( WP_Post $post ) {
		$destino = ist_pantalla_de_pagina( $post );
		if ( $destino ) {
			printf( '<p class="ist-nota">Los textos y las fotos de esta página se cambian en <a href="%s">InterStudies → %s</a>. Aquí se edita solo lo que sale en Google (Yoast SEO).</p>', esc_url( admin_url( 'admin.php?page=' . $destino[0] ) ), esc_html( $destino[1] ) );
		}
	}
);

function ist_pintar_ficha( WP_Post $post ): void {
	$ficha = ist_tipo_ficha( $post );
	if ( '' === $ficha ) {
		return;
	}
	$pestanas = ist_pestanas( $ficha );
	$activa   = array_key_first( $pestanas );

	wp_nonce_field( 'ist_campos', 'ist_campos_nonce' );
	echo '<p class="ist-nota">' . ( 'inicio' === $ficha ? 'El nombre de arriba solo sirve para reconocer la página aquí.' : 'El nombre de arriba sale en los menús y las tarjetas.' ) . ' El título de la página se escribe en Portada.</p>';
	echo '<div class="ist-ficha" data-ist-ficha="' . (int) $post->ID . '"><div class="ist-ficha__pestanas" role="tablist" aria-label="Partes de la página">';
	foreach ( $pestanas as $slug => $nombre ) {
		printf(
			'<button type="button" role="tab" id="ist-tab-%1$s" aria-controls="ist-panel-%1$s" aria-selected="%2$s"%3$s>%4$s</button>',
			esc_attr( $slug ),
			$slug === $activa ? 'true' : 'false',
			$slug === $activa ? '' : ' tabindex="-1"',
			esc_html( $nombre )
		);
	}
	echo '</div>';
	foreach ( array_keys( $pestanas ) as $slug ) {
		printf( '<div class="ist-ficha__panel" role="tabpanel" id="ist-panel-%1$s" aria-labelledby="ist-tab-%1$s"%2$s>', esc_attr( $slug ), $slug === $activa ? '' : ' hidden' );
		if ( 'fotos' === $slug ) {
			ist_pintar_fotos( $post );
		}
		ist_pintar_campos( $post, $slug );
		echo '</div>';
	}
	echo '<p class="ist-ficha__pie">Lo que dejes vacío no se muestra en la página.</p></div>';
}

function ist_pintar_entrada( WP_Post $post ): void {
	echo '<div class="ist-campo"><label class="ist-campo__label" for="content">Texto de entrada</label>';
	wp_editor(
		$post->post_content,
		'content',
		array(
			'media_buttons' => false,
			'quicktags'     => false,
			'textarea_rows' => 8,
			'tinymce'       => array(
				'toolbar1' => 'bold,italic,link,unlink,bullist,numlist,undo,redo',
				'toolbar2' => '',
			),
		)
	);
	echo '<p class="description">Uno o dos párrafos. Salen debajo del título grande.</p></div>';
}

function ist_pintar_fotos( WP_Post $post ): void {
	echo '<div class="ist-fotos">';
	foreach ( ist_fotos( $post->post_type ) as $grupo => $espacios ) {
		echo '<fieldset><legend>' . esc_html( $grupo ) . '</legend><div class="ist-fotos__grilla">';
		foreach ( $espacios as $clave => $nombre ) {
			$img = 'ist_foto_principal' === $clave ? (int) get_post_thumbnail_id( $post ) : (int) get_post_meta( $post->ID, $clave, true );
			ist_pintar_selector_foto( 'ist_fotos[' . $clave . ']', $img, $nombre );
		}
		echo '</div></fieldset>';
	}
	echo '<p class="description">Después de elegir una foto, pulsa Actualizar.</p></div>';
}

function ist_pintar_faq_fila( $i, array $par ): void {
	?>
	<div class="ist-faq__fila">
		<label>Pregunta<input type="text" name="ist_campos[ist_faq][<?php echo esc_attr( $i ); ?>][pregunta]" value="<?php echo esc_attr( $par['pregunta'] ?? '' ); ?>"></label>
		<label>Respuesta<textarea rows="3" name="ist_campos[ist_faq][<?php echo esc_attr( $i ); ?>][respuesta]"><?php echo esc_textarea( $par['respuesta'] ?? '' ); ?></textarea></label>
		<button type="button" class="button-link-delete" data-ist-quitar>Quitar pregunta</button>
	</div>
	<?php
}

function ist_pintar_orden( string $que ): void {
	?>
	<span class="ist-orden">
		<button type="button" class="button" data-ist-mover="-1" aria-label="Subir <?php echo esc_attr( $que ); ?>">&uarr;</button>
		<button type="button" class="button" data-ist-mover="1" aria-label="Bajar <?php echo esc_attr( $que ); ?>">&darr;</button>
		<button type="button" class="button-link-delete" data-ist-quitar>Quitar <?php echo esc_html( $que ); ?></button>
	</span>
	<?php
}

function ist_pintar_selector_foto( string $nombre, int $img, string $rotulo ): void {
	?>
	<div class="ist-foto<?php echo $img ? ' tiene-foto' : ''; ?>">
		<span class="ist-foto__nombre"><?php echo esc_html( $rotulo ); ?></span>
		<div class="ist-foto__vista"><?php echo $img ? wp_get_attachment_image( $img, 'thumbnail' ) : ''; ?></div>
		<input type="hidden" name="<?php echo esc_attr( $nombre ); ?>" value="<?php echo $img ? (int) $img : ''; ?>">
		<div class="ist-foto__acciones"><button type="button" class="button" data-ist-elegir>Elegir foto</button><button type="button" class="button-link-delete" data-ist-quitar-foto>Quitar</button></div>
	</div>
	<?php
}

function ist_pintar_lista_fotos( string $nombre, array $fotos ): void {
	echo '<div class="ist-fotos__grilla">';
	for ( $n = 0; $n < 6; $n++ ) {
		ist_pintar_selector_foto( $nombre . '[]', (int) ( $fotos[ $n ] ?? 0 ), 'Foto ' . ( $n + 1 ) );
	}
	echo '</div>';
}

function ist_pintar_etapa_fila( $i, array $etapa ): void {
	static $programas = null;
	$programas ??= get_posts( array( 'post_type' => 'programa', 'post_parent' => 0, 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	$base        = 'ist_campos[ist_etapas][' . $i . ']';
	?>
	<div class="ist-faq__fila ist-bloque">
		<label>Nombre<input type="text" name="<?php echo esc_attr( $base ); ?>[nombre]" value="<?php echo esc_attr( $etapa['nombre'] ?? '' ); ?>"></label>
		<label>Texto<textarea rows="2" name="<?php echo esc_attr( $base ); ?>[texto]"><?php echo esc_textarea( $etapa['texto'] ?? '' ); ?></textarea></label>
		<?php ist_pintar_selector_foto( $base . '[foto]', (int) ( $etapa['foto'] ?? 0 ), 'Foto' ); ?>
		<fieldset class="ist-etapa__programas">
			<legend>Programas (quedan mejor hasta tres)</legend>
			<?php foreach ( $programas as $p ) : ?>
				<label><input type="checkbox" name="<?php echo esc_attr( $base ); ?>[programas][]" value="<?php echo (int) $p->ID; ?>"<?php checked( in_array( $p->ID, (array) ( $etapa['programas'] ?? array() ), true ) ); ?>> <?php echo esc_html( $p->post_title ); ?></label>
			<?php endforeach; ?>
		</fieldset>
		<?php ist_pintar_orden( 'etapa' ); ?>
	</div>
	<?php
}

function ist_pintar_elemento_fila( string $base, $i, array $elemento ): void {
	$nombre = $base . '[elementos][' . $i . ']';
	?>
	<div class="ist-faq__fila ist-elemento">
		<div class="ist-elemento__linea">
			<label>Ícono
				<select name="<?php echo esc_attr( $nombre ); ?>[icono]">
					<option value="">Automático</option>
					<?php foreach ( ist_iconos() as $slug => list( $rotulo ) ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>"<?php selected( $elemento['icono'] ?? '', $slug ); ?>><?php echo esc_html( $rotulo ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>Nombre<input type="text" name="<?php echo esc_attr( $nombre ); ?>[nombre]" value="<?php echo esc_attr( $elemento['nombre'] ?? '' ); ?>"></label>
		</div>
		<label>Detalle (opcional)<textarea rows="2" name="<?php echo esc_attr( $nombre ); ?>[detalle]"><?php echo esc_textarea( $elemento['detalle'] ?? '' ); ?></textarea></label>
		<label>Países donde aplica (opcional, separados por comas)<input type="text" name="<?php echo esc_attr( $nombre ); ?>[paises]" value="<?php echo esc_attr( $elemento['paises'] ?? '' ); ?>"></label>
		<?php ist_pintar_orden( 'elemento' ); ?>
	</div>
	<?php
}

function ist_pintar_bloque_fila( $i, array $bloque ): void {
	$base   = 'ist_campos[ist_bloques][' . $i . ']';
	$bloque = ist_bloque( $bloque );
	?>
	<div class="ist-faq__fila ist-bloque">
		<label>Título (entre asteriscos va resaltado)<input type="text" name="<?php echo esc_attr( $base ); ?>[titulo]" value="<?php echo esc_attr( $bloque['titulo'] ); ?>"></label>
		<label>Descripción<textarea rows="2" name="<?php echo esc_attr( $base ); ?>[texto]"><?php echo esc_textarea( $bloque['texto'] ); ?></textarea></label>
		<?php ist_pintar_selector_foto( $base . '[fondo]', $bloque['fondo'], 'Foto (opcional)' ); ?>
		<div class="ist-faq">
			<input type="hidden" name="<?php echo esc_attr( $base ); ?>[elementos][x]" value="">
			<div class="ist-faq__filas">
				<?php
				foreach ( $bloque['elementos'] as $j => $elemento ) {
					ist_pintar_elemento_fila( $base, $j, $elemento );
				}
				?>
			</div>
			<template><?php ist_pintar_elemento_fila( $base, '__j__', array() ); ?></template>
			<button type="button" class="button" data-ist-agregar="__j__">Añadir elemento</button>
		</div>
		<p class="description">La foto sale a la derecha si los elementos solo llevan nombre, y de fondo en los demás diseños. El diseño se elige solo: con detalles sale una comparación; solo con nombres, una lista con la foto a la derecha; con países, fichas con sus banderas. Para elegir entre dos opciones, pon solo dos elementos y en cada detalle una frase y varias líneas como "Experiencia: Mínimo 6 meses": sale una comparación de dos columnas. Usa los mismos rótulos en las dos. En Ícono, Automático pone un check, o la bandera si el nombre es un destino. Para separar varios datos en un detalle usa " · ". Ejemplo: 18 a 34 años · inglés intermedio</p>
		<?php ist_pintar_orden( 'bloque' ); ?>
	</div>
	<?php
}

function ist_pintar_campos( WP_Post $post, string $pestana ): void {
	$ficha = ist_tipo_ficha( $post );
	echo '<div class="ist-campos">';
	foreach ( ist_campos( $ficha ) as $clave => $campo ) {
		if ( $campo['pestana'] !== $pestana ) {
			continue;
		}
		$valor  = get_post_meta( $post->ID, $clave, true );
		$nombre = 'ist_campos[' . $clave . ']';
		$id     = 'ist-campo-' . $clave;
		$solo   = ! empty( $campo['solo_principal'] );
		echo '<div class="ist-campo"' . ( $solo ? ' data-ist-solo-principal' : '' ) . ( $solo && $post->post_parent ? ' hidden' : '' ) . '>';
		if ( in_array( $campo['tipo'], array( 'filtros', 'faq', 'bloques', 'fotos', 'foto', 'etapas' ), true ) ) {
			echo '<span class="ist-campo__label">' . esc_html( $campo['label'] ) . '</span>';
		} else {
			echo '<label class="ist-campo__label" for="' . esc_attr( $id ) . '">' . esc_html( $campo['label'] ) . '</label>';
		}
		switch ( $campo['tipo'] ) {
			case 'parrafo':
				echo '<textarea rows="3" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '">' . esc_textarea( (string) $valor ) . '</textarea>';
				break;
			case 'lista':
				echo '<textarea rows="5" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '">' . esc_textarea( implode( "\n", (array) ( $valor ?: array() ) ) ) . '</textarea><p class="description">Un punto por línea.</p>';
				break;
			case 'destino':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '"><option value="0">Ninguno</option>';
				foreach ( get_posts( array( 'post_type' => 'destino', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) as $d ) {
					echo '<option value="' . (int) $d->ID . '"' . selected( (int) $valor, $d->ID, false ) . '>' . esc_html( $d->post_title ) . '</option>';
				}
				echo '</select>';
				break;
			case 'filtros':
				foreach ( ist_filtros() as $k => $texto ) {
					echo '<label class="ist-campo__check"><input type="checkbox" name="' . esc_attr( $nombre ) . '[]" value="' . esc_attr( $k ) . '"' . checked( in_array( $k, (array) $valor, true ), true, false ) . '> ' . esc_html( $texto ) . '</label>';
				}
				break;
			case 'foto':
				echo '<div class="ist-campo__foto">';
				ist_pintar_selector_foto( $nombre, (int) $valor, 'Foto' );
				echo '</div>';
				break;
			case 'fotos':
				ist_pintar_lista_fotos( $nombre, (array) ( $valor ?: array() ) );
				break;
			case 'etapas':
				echo '<div class="ist-faq"><div class="ist-faq__filas">';
				foreach ( array_values( (array) ( $valor ?: array() ) ) as $i => $etapa ) {
					ist_pintar_etapa_fila( $i, (array) $etapa );
				}
				echo '</div><template>';
				ist_pintar_etapa_fila( '__i__', array() );
				echo '</template><button type="button" class="button" data-ist-agregar>Añadir etapa</button></div>';
				break;
			case 'faq':
				echo '<div class="ist-faq"><div class="ist-faq__filas">';
				foreach ( array_values( (array) ( $valor ?: array() ) ) as $i => $par ) {
					ist_pintar_faq_fila( $i, (array) $par );
				}
				echo '</div><template>';
				ist_pintar_faq_fila( '__i__', array() );
				echo '</template><button type="button" class="button" data-ist-agregar>Añadir pregunta</button></div>';
				break;
			case 'bloques':
				echo '<div class="ist-faq"><div class="ist-faq__filas">';
				foreach ( array_values( (array) ( $valor ?: array() ) ) as $i => $bloque ) {
					ist_pintar_bloque_fila( $i, (array) $bloque );
				}
				echo '</div><template>';
				ist_pintar_bloque_fila( '__i__', array() );
				echo '</template><button type="button" class="button button-primary" data-ist-agregar>Añadir bloque</button></div>';
				break;
			default:
				echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( (string) $valor ) . '">';
		}
		if ( ! empty( $campo['ayuda'] ) ) {
			echo '<p class="description">' . esc_html( $campo['ayuda'] ) . '</p>';
		}
		echo '</div>';
		if ( 'ist_titulo' === $clave && 'inicio' !== $ficha ) {
			ist_pintar_entrada( $post );
		}
	}
	echo '</div>';
}

add_action(
	'save_post',
	static function ( int $id, WP_Post $post ) {
		$ficha = ist_tipo_ficha( $post );
		if ( '' === $ficha ) {
			return;
		}
		if ( ! isset( $_POST['ist_campos_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ist_campos_nonce'] ), 'ist_campos' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$datos = isset( $_POST['ist_campos'] ) ? (array) wp_unslash( $_POST['ist_campos'] ) : array();
		foreach ( ist_campos( $ficha ) as $clave => $campo ) {
			if ( ! empty( $campo['solo_principal'] ) && $post->post_parent ) {
				continue;
			}
			$valor = ist_sanear_campo( $campo['tipo'], $datos[ $clave ] ?? '' );
			if ( '' === $valor || 0 === $valor || array() === $valor ) {
				delete_post_meta( $id, $clave );
			} else {
				update_post_meta( $id, $clave, wp_slash( $valor ) );
			}
		}
		$fotos = isset( $_POST['ist_fotos'] ) ? (array) wp_unslash( $_POST['ist_fotos'] ) : null;
		if ( null === $fotos ) {
			return;
		}
		foreach ( ist_fotos( $ficha ) as $espacios ) {
			foreach ( array_keys( $espacios ) as $clave ) {
				$img   = absint( $fotos[ $clave ] ?? 0 );
				$donde = 'ist_foto_principal' === $clave ? '_thumbnail_id' : $clave;
				if ( $img ) {
					update_post_meta( $id, $donde, $img );
				} else {
					delete_post_meta( $id, $donde );
				}
			}
		}
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	static function () {
		$pantalla = get_current_screen();
		if ( ! $pantalla || '' === ist_ficha_en_pantalla( $pantalla ) ) {
			return;
		}
		ist_cargar_campos();
	}
);

function ist_cargar_campos(): void {
	wp_enqueue_media();
	wp_enqueue_style( 'ist-campos', IST_CORE_URL . 'assets/campos.css', array(), IST_CORE_VERSION );
	wp_enqueue_script( 'ist-campos', IST_CORE_URL . 'assets/campos.js', array(), IST_CORE_VERSION, true );
}
