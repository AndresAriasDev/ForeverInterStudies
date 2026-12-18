<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'add_meta_boxes',
	static function () {
		foreach ( array( 'programa' => 'Contenido del programa', 'destino' => 'Contenido del destino' ) as $tipo => $titulo ) {
			remove_meta_box( 'postcustom', $tipo, 'normal' );
			add_meta_box( 'ist-campos', $titulo, 'ist_pintar_campos', $tipo, 'normal', 'high' );
			add_meta_box( 'ist-fotos', 'Fotos de la página', 'ist_pintar_fotos', $tipo, 'normal', 'high' );
		}
	}
);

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
	echo '<p class="description">Un espacio sin foto no se muestra en la página. Después de elegir, pulsa Actualizar.</p></div>';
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

function ist_pintar_campos( WP_Post $post ): void {
	wp_nonce_field( 'ist_campos', 'ist_campos_nonce' );
	echo '<div class="ist-campos">';
	foreach ( ist_campos( $post->post_type ) as $clave => $campo ) {
		$valor  = get_post_meta( $post->ID, $clave, true );
		$nombre = 'ist_campos[' . $clave . ']';
		$id     = 'ist-campo-' . $clave;
		echo '<div class="ist-campo"><label class="ist-campo__label" for="' . esc_attr( $id ) . '">' . esc_html( $campo['label'] ) . '</label>';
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
			default:
				echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( (string) $valor ) . '">';
		}
		if ( ! empty( $campo['ayuda'] ) ) {
			echo '<p class="description">' . esc_html( $campo['ayuda'] ) . '</p>';
		}
		echo '</div>';
	}
	echo '</div>';
}

add_action(
	'save_post',
	static function ( int $id, WP_Post $post ) {
		if ( ! in_array( $post->post_type, array( 'programa', 'destino' ), true ) ) {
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
		if ( ! $pantalla || 'post' !== $pantalla->base || ! in_array( $pantalla->post_type, array( 'programa', 'destino' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'ist-campos', IST_CORE_URL . 'assets/campos.css', array(), IST_CORE_VERSION );
		wp_enqueue_script( 'ist-campos', IST_CORE_URL . 'assets/campos.js', array(), IST_CORE_VERSION, true );
	}
);
