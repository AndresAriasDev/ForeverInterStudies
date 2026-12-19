<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_forms_contexto(): array {
	$id       = is_singular() ? (int) get_queried_object_id() : 0;
	$programa = 0;
	$destino  = 0;
	if ( is_singular( 'programa' ) ) {
		$padres   = get_post_ancestors( $id );
		$programa = $padres ? (int) end( $padres ) : $id;
		$destino  = (int) get_post_meta( $id, 'ist_destino', true );
	} elseif ( is_singular( 'destino' ) ) {
		$destino = $id;
	}

	return array( 'pagina' => $id, 'programa' => $programa, 'destino' => $destino );
}

function ist_forms_campo( string $prefijo, array $campo, string $elegida ): void {
	$id    = $prefijo . $campo['clave'];
	$attrs = 'id="' . esc_attr( $id ) . '" name="ist_' . esc_attr( $campo['clave'] ) . '" aria-describedby="' . esc_attr( $id ) . '-error"' . ( $campo['obligatorio'] ? ' required' : '' );
	$auto  = array( 'nombre' => 'given-name', 'apellidos' => 'family-name', 'whatsapp' => 'tel', 'correo' => 'email', 'institucion' => 'organization' );
	$tipos = array( 'telefono' => 'tel', 'correo' => 'email' );
	?>
	<div class="ist-form__campo<?php echo $campo['completo'] ? ' ist-form__campo--completo' : ''; ?>" data-error="<?php echo esc_attr( ist_forms_mensaje( $campo ) ); ?>" data-campo="<?php echo esc_attr( $campo['clave'] ); ?>">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $campo['etiqueta'] ); ?><?php echo $campo['obligatorio'] ? ' <span aria-hidden="true">*</span>' : ''; ?></label>
		<?php if ( ist_forms_es_lista( $campo ) ) : ?>
			<select <?php echo $attrs; ?>>
				<option value=""><?php echo esc_html( $campo['ejemplo'] ?: 'Selecciona' ); ?></option>
				<?php foreach ( $campo['valores'] as $valor => $texto ) : ?>
					<option value="<?php echo esc_attr( $valor ); ?>"<?php selected( (string) $valor, $elegida ); ?>><?php echo esc_html( $texto ); ?></option>
				<?php endforeach; ?>
			</select>
		<?php else : ?>
			<input type="<?php echo esc_attr( $tipos[ $campo['tipo'] ] ?? 'text' ); ?>" <?php echo $attrs; ?> maxlength="120" autocomplete="<?php echo esc_attr( $auto[ $campo['clave'] ] ?? 'on' ); ?>" placeholder="<?php echo esc_attr( $campo['ejemplo'] ); ?>">
		<?php endif; ?>
		<span class="ist-form__error" id="<?php echo esc_attr( $id ); ?>-error"></span>
	</div>
	<?php
}

function ist_forms_formulario( array $atts = array() ): string {
	static $n = 0;
	++$n;
	$config    = ist_forms_config();
	$atts      = shortcode_atts( array( 'titulo' => $config['titulo'], 'boton' => $config['boton'] ), $atts, 'ist_formulario' );
	$prefijo   = "ist-form-{$n}-";
	$contexto  = ist_forms_contexto();
	$resultado = is_string( $_GET['solicitud'] ?? null ) ? sanitize_key( wp_unslash( $_GET['solicitud'] ) ) : '';
	$politica  = get_privacy_policy_url();

	wp_enqueue_script( 'ist-form', IST_FORMS_URL . 'assets/formulario.js', array(), IST_FORMS_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_register_style( 'ist-form', IST_FORMS_URL . 'assets/formulario.css', array(), IST_FORMS_VERSION );

	ob_start();
	wp_print_styles( 'ist-form' );
	?>
	<div class="ist-form">
		<div class="ist-form__exito" tabindex="-1"<?php echo 'ok' === $resultado ? '' : ' hidden'; ?>>
			<h3><?php echo esc_html( ist_forms_ajuste( 'exito_titulo' ) ); ?></h3>
			<p><?php echo nl2br( esc_html( ist_forms_ajuste( 'exito_texto' ) ) ); ?></p>
		</div>
		<?php if ( 'ok' !== $resultado ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php if ( '' !== $atts['titulo'] ) : ?><h3><?php echo esc_html( $atts['titulo'] ); ?></h3><?php endif; ?>
				<input type="hidden" name="action" value="ist_solicitud">
				<input type="hidden" name="ist_pagina" value="<?php echo (int) $contexto['pagina']; ?>">
				<input type="hidden" name="ist_nonce" value="<?php echo esc_attr( wp_create_nonce( 'ist_solicitud' ) ); ?>">
				<div class="ist-form__trampa" aria-hidden="true"><label>No llenes este campo<input type="text" name="ist_web" tabindex="-1" autocomplete="off"></label></div>
				<div class="ist-form__campos">
					<?php
					foreach ( ist_forms_activos() as $clave => $campo ) {
						ist_forms_campo( $prefijo, $campo, (string) ( $contexto[ $clave ] ?? '' ) );
					}
					?>
					<div class="ist-form__campo ist-form__campo--completo ist-form__campo--casilla" data-campo="acepta" data-error="Marca la casilla para que podamos contactarte.">
						<label><input type="checkbox" name="ist_acepta" value="1" required aria-describedby="<?php echo esc_attr( $prefijo ); ?>acepta-error"><span><?php echo esc_html( $config['consentimiento'] ); ?></span></label>
						<?php if ( $politica ) : ?><a href="<?php echo esc_url( $politica ); ?>" target="_blank" rel="noopener">Leer la política de privacidad</a><?php endif; ?>
						<span class="ist-form__error" id="<?php echo esc_attr( $prefijo ); ?>acepta-error"></span>
					</div>
				</div>
				<p class="ist-form__aviso" role="alert"<?php echo 'error' === $resultado ? '' : ' hidden'; ?>><?php echo esc_html( ist_forms_ajuste( 'error' ) ); ?></p>
				<button class="btn" type="submit"><?php echo esc_html( $atts['boton'] ); ?></button>
			</form>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

add_shortcode( 'ist_formulario', static fn( $atts ) => ist_forms_formulario( (array) $atts ) );

add_action(
	'template_redirect',
	static function (): void {
		if ( ! isset( $_GET['ist_vista_formulario'] ) || ! current_user_can( 'edit_pages' ) ) {
			return;
		}
		nocache_headers();
		show_admin_bar( false );
		?>
		<!doctype html>
		<html <?php language_attributes(); ?>>
		<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><?php wp_head(); ?></head>
		<body style="background:#fff;padding:24px"><div inert><?php echo ist_forms_formulario(); ?></div><?php wp_footer(); ?></body>
		</html>
		<?php
		exit;
	}
);
