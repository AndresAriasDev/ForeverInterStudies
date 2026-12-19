<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'option_page_capability_ist_forms_formulario', static fn() => 'edit_pages' );

add_action(
	'admin_init',
	static function (): void {
		register_setting( 'ist_forms_formulario', 'ist_forms_formulario', array( 'type' => 'array', 'sanitize_callback' => 'ist_forms_sanear_config' ) );
	}
);

add_action(
	'admin_menu',
	static function (): void {
		$pantalla = add_submenu_page( 'edit.php?post_type=ist_solicitud', 'Formulario de asesoría', 'Formulario', 'edit_pages', 'ist-formulario', 'ist_forms_pantalla_editor' );
		add_action(
			'admin_enqueue_scripts',
			static function ( string $actual ) use ( $pantalla ): void {
				if ( $actual === $pantalla ) {
					wp_enqueue_style( 'ist-editor', IST_FORMS_URL . 'assets/editor.css', array(), IST_FORMS_VERSION );
					wp_enqueue_script( 'ist-editor', IST_FORMS_URL . 'assets/editor.js', array(), IST_FORMS_VERSION, array( 'in_footer' => true ) );
				}
			}
		);
	},
	9
);

function ist_forms_editor_fila( string $i, array $c ): void {
	$nombre = "ist_forms_formulario[campos][{$i}]";
	$fijo   = in_array( $c['clave'], IST_FORMS_FIJOS, true );
	$nuevo  = ! isset( ist_forms_campos_base()[ $c['clave'] ] );
	$lista  = ist_forms_es_lista( $c );
	$casilla = static function ( string $clave, string $texto ) use ( $nombre, $c, $fijo ): void {
		$bloqueada = $fijo && 'completo' !== $clave;
		echo '<label><input type="checkbox" value="1" name="' . esc_attr( "{$nombre}[{$clave}]" ) . '"' . checked( (bool) $c[ $clave ], true, false ) . disabled( $bloqueada, true, false ) . '> ' . esc_html( $texto ) . '</label>';
	};
	?>
	<li class="ist-editor__campo" data-tipo="<?php echo esc_attr( $c['tipo'] ); ?>">
		<input type="hidden" name="<?php echo esc_attr( $nombre ); ?>[clave]" value="<?php echo esc_attr( $c['clave'] ); ?>">
		<div class="ist-editor__linea">
			<label>Nombre del campo<input type="text" data-etiqueta name="<?php echo esc_attr( $nombre ); ?>[etiqueta]" value="<?php echo esc_attr( $c['etiqueta'] ); ?>"></label>
			<label><?php echo $lista ? 'Texto antes de elegir' : 'Texto de ejemplo'; ?><input type="text" name="<?php echo esc_attr( $nombre ); ?>[ejemplo]" value="<?php echo esc_attr( $c['ejemplo'] ); ?>"></label>
			<?php if ( $nuevo ) : ?>
				<label>Tipo<select data-tipo-campo name="<?php echo esc_attr( $nombre ); ?>[tipo]"><option value="texto"<?php selected( $c['tipo'], 'texto' ); ?>>Texto</option><option value="lista"<?php selected( $c['tipo'], 'lista' ); ?>>Lista para elegir</option></select></label>
			<?php endif; ?>
		</div>
		<?php if ( 'lista' === $c['tipo'] || $nuevo ) : ?>
			<label class="ist-editor__opciones">Opciones (una por línea)<textarea rows="4" name="<?php echo esc_attr( $nombre ); ?>[opciones]"><?php echo esc_textarea( implode( "\n", $c['opciones'] ) ); ?></textarea></label>
		<?php elseif ( $lista ) : ?>
			<p class="description">Las opciones salen solas de <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . rtrim( $c['tipo'], 's' ) ) ); ?>"><?php echo 'programas' === $c['tipo'] ? 'Programas' : 'Destinos'; ?></a>: <?php echo esc_html( implode( ', ', ist_forms_opciones_campo( $c ) ) ); ?>.</p>
		<?php endif; ?>
		<div class="ist-editor__pie">
			<?php
			$casilla( 'visible', 'Mostrar' );
			$casilla( 'obligatorio', 'Obligatorio' );
			$casilla( 'completo', 'Ocupa toda la fila' );
			?>
			<span class="ist-editor__acciones">
				<button type="button" class="button" data-mover="-1">Subir</button>
				<button type="button" class="button" data-mover="1">Bajar</button>
				<?php if ( $nuevo ) : ?><button type="button" class="button-link button-link-delete" data-quitar>Quitar</button><?php endif; ?>
			</span>
		</div>
		<?php if ( $fijo ) : ?><p class="description">Siempre visible y obligatorio, porque sin este dato no pueden contactar a la persona.</p><?php endif; ?>
	</li>
	<?php
}

function ist_forms_pantalla_editor(): void {
	$config = ist_forms_config();
	$textos = array( 'titulo' => 'Título', 'boton' => 'Botón', 'consentimiento' => 'Texto de la casilla de aceptación' );
	$vacio  = array( 'clave' => '', 'etiqueta' => '', 'tipo' => 'texto', 'ejemplo' => '', 'visible' => '1', 'obligatorio' => '', 'completo' => '1', 'opciones' => array() );
	?>
	<div class="wrap">
		<h1>Formulario de asesoría</h1>
		<?php settings_errors(); ?>
		<p>Es el formulario que se ve en todos los programas y destinos. Los envíos llegan a <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=ist_solicitud' ) ); ?>">Solicitudes</a>.<?php if ( function_exists( 'ist_datos_campos' ) ) : ?> Los textos que van al lado se editan en <a href="<?php echo esc_url( admin_url( 'admin.php?page=ist-datos' ) ); ?>">InterStudies</a>.<?php endif; ?></p>
		<div class="ist-editor">
			<form method="post" action="options.php">
				<?php settings_fields( 'ist_forms_formulario' ); ?>
				<h2>Textos</h2>
				<div class="ist-editor__textos">
					<?php foreach ( $textos as $clave => $texto ) : ?>
						<label><?php echo esc_html( $texto ); ?><input type="text" name="ist_forms_formulario[<?php echo esc_attr( $clave ); ?>]" value="<?php echo esc_attr( $config[ $clave ] ); ?>"></label>
					<?php endforeach; ?>
				</div>
				<h2>Campos</h2>
				<ol class="ist-editor__campos" data-campos>
					<?php
					foreach ( $config['campos'] as $i => $campo ) {
						ist_forms_editor_fila( (string) $i, $campo );
					}
					?>
				</ol>
				<template data-plantilla><?php ist_forms_editor_fila( '__i__', $vacio ); ?></template>
				<p><button type="button" class="button" data-agregar>Añadir campo</button></p>
				<?php submit_button( 'Guardar cambios' ); ?>
			</form>
			<div class="ist-editor__vista">
				<h2>Así se ve</h2>
				<iframe title="Vista previa del formulario" src="<?php echo esc_url( add_query_arg( 'ist_vista_formulario', '1', home_url( '/' ) ) ); ?>"></iframe>
				<p class="description">Guarda los cambios para actualizar la vista.</p>
			</div>
		</div>
	</div>
	<?php
}
