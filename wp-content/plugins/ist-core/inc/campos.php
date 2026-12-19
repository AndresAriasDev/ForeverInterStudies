<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const IST_TIPOS_FICHA = array( 'programa', 'destino' );

add_filter(
	'use_block_editor_for_post_type',
	static fn( $usar, $tipo ) => in_array( $tipo, IST_TIPOS_FICHA, true ) ? false : $usar,
	10,
	2
);

// El texto de entrada se edita dentro de la pestaña Portada, no en el editor de WordPress.
add_action(
	'current_screen',
	static function ( WP_Screen $pantalla ) {
		if ( 'post' === $pantalla->base && in_array( $pantalla->post_type, IST_TIPOS_FICHA, true ) ) {
			remove_post_type_support( $pantalla->post_type, 'editor' );
		}
	}
);

add_action(
	'add_meta_boxes',
	static function () {
		foreach ( IST_TIPOS_FICHA as $tipo ) {
			remove_meta_box( 'postcustom', $tipo, 'normal' );
		}
	}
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

function ist_pintar_ficha( WP_Post $post ): void {
	if ( ! in_array( $post->post_type, IST_TIPOS_FICHA, true ) ) {
		return;
	}
	$pestanas = ist_pestanas( $post->post_type );
	$activa   = array_key_first( $pestanas );

	wp_nonce_field( 'ist_campos', 'ist_campos_nonce' );
	echo '<p class="ist-nota">El nombre de arriba sale en los menús y las tarjetas. El título de la página se escribe en Portada.</p>';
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
		} else {
			ist_pintar_campos( $post, $slug );
		}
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
			echo '<div class="ist-foto' . ( $img ? ' tiene-foto' : '' ) . '"><span class="ist-foto__nombre">' . esc_html( $nombre ) . '</span>';
			echo '<div class="ist-foto__vista">' . ( $img ? wp_get_attachment_image( $img, 'thumbnail' ) : '' ) . '</div>';
			echo '<input type="hidden" name="ist_fotos[' . esc_attr( $clave ) . ']" value="' . ( $img ?: '' ) . '">';
			echo '<div class="ist-foto__acciones"><button type="button" class="button" data-ist-elegir>Elegir foto</button><button type="button" class="button-link-delete" data-ist-quitar-foto>Quitar</button></div></div>';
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

function ist_pintar_bloque_fila( $i, array $bloque ): void {
	$nombre = 'ist_campos[ist_bloques][' . $i . ']';
	?>
	<div class="ist-faq__fila">
		<label>Título<input type="text" name="<?php echo esc_attr( $nombre ); ?>[titulo]" value="<?php echo esc_attr( $bloque['titulo'] ?? '' ); ?>"></label>
		<label>Texto<textarea rows="3" name="<?php echo esc_attr( $nombre ); ?>[texto]"><?php echo esc_textarea( $bloque['texto'] ?? '' ); ?></textarea></label>
		<label>Puntos, uno por línea<textarea rows="4" name="<?php echo esc_attr( $nombre ); ?>[puntos]"><?php echo esc_textarea( $bloque['puntos'] ?? '' ); ?></textarea></label>
		<p class="description">Si todos los puntos llevan "Nombre: dato", salen como tarjetas. Ejemplo: España: 18 a 34 años · español</p>
		<button type="button" class="button-link-delete" data-ist-quitar>Quitar bloque</button>
	</div>
	<?php
}

function ist_pintar_campos( WP_Post $post, string $pestana ): void {
	echo '<div class="ist-campos">';
	foreach ( ist_campos( $post->post_type ) as $clave => $campo ) {
		if ( $campo['pestana'] !== $pestana ) {
			continue;
		}
		$valor  = get_post_meta( $post->ID, $clave, true );
		$nombre = 'ist_campos[' . $clave . ']';
		$id     = 'ist-campo-' . $clave;
		$solo   = ! empty( $campo['solo_principal'] );
		echo '<div class="ist-campo"' . ( $solo ? ' data-ist-solo-principal' : '' ) . ( $solo && $post->post_parent ? ' hidden' : '' ) . '>';
		if ( in_array( $campo['tipo'], array( 'filtros', 'faq', 'bloques' ), true ) ) {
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
				echo '</template><button type="button" class="button" data-ist-agregar>Añadir bloque</button></div>';
				break;
			default:
				echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( (string) $valor ) . '">';
		}
		if ( ! empty( $campo['ayuda'] ) ) {
			echo '<p class="description">' . esc_html( $campo['ayuda'] ) . '</p>';
		}
		echo '</div>';
		if ( 'ist_titulo' === $clave ) {
			ist_pintar_entrada( $post );
		}
	}
	echo '</div>';
}

add_action(
	'save_post',
	static function ( int $id, WP_Post $post ) {
		if ( ! in_array( $post->post_type, IST_TIPOS_FICHA, true ) ) {
			return;
		}
		if ( ! isset( $_POST['ist_campos_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ist_campos_nonce'] ), 'ist_campos' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$datos = isset( $_POST['ist_campos'] ) ? (array) wp_unslash( $_POST['ist_campos'] ) : array();
		foreach ( ist_campos( $post->post_type ) as $clave => $campo ) {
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
		foreach ( ist_fotos( $post->post_type ) as $espacios ) {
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
		if ( ! $pantalla || 'post' !== $pantalla->base || ! in_array( $pantalla->post_type, IST_TIPOS_FICHA, true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'ist-campos', IST_CORE_URL . 'assets/campos.css', array(), IST_CORE_VERSION );
		wp_enqueue_script( 'ist-campos', IST_CORE_URL . 'assets/campos.js', array(), IST_CORE_VERSION, true );
	}
);
