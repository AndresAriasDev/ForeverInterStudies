<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_forms_temporadas(): array {
	return array( 'Primavera', 'Verano', 'Invierno', 'No aplica' );
}

function ist_forms_opciones( string $tipo ): array {
	if ( ! post_type_exists( $tipo ) ) {
		return array();
	}

	return array_column(
		get_posts(
			array(
				'post_type'   => $tipo,
				'post_parent' => 0,
				'numberposts' => -1,
				'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			)
		),
		'post_title',
		'ID'
	);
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

	return array( $id, $programa, $destino );
}

function ist_forms_campo( string $prefijo, string $nombre, string $etiqueta, string $control, bool $obligatorio ): void {
	$id = $prefijo . $nombre;
	?>
	<div class="ist-form__campo" data-campo="<?php echo esc_attr( $nombre ); ?>">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $etiqueta ); ?><?php echo $obligatorio ? ' <span aria-hidden="true">*</span>' : ''; ?></label>
		<?php echo str_replace( '%attrs%', 'id="' . esc_attr( $id ) . '" name="ist_' . esc_attr( $nombre ) . '" aria-describedby="' . esc_attr( $id ) . '-error"' . ( $obligatorio ? ' required' : '' ), $control ); ?>
		<span class="ist-form__error" id="<?php echo esc_attr( $id ); ?>-error"></span>
	</div>
	<?php
}

function ist_forms_select( array $opciones, string $vacio, string $elegida ): string {
	$html = '<select %attrs%><option value="">' . esc_html( $vacio ) . '</option>';
	foreach ( $opciones as $valor => $texto ) {
		$html .= '<option value="' . esc_attr( $valor ) . '"' . selected( (string) $valor, $elegida, false ) . '>' . esc_html( $texto ) . '</option>';
	}

	return $html . '</select>';
}

function ist_forms_formulario( array $atts = array() ): string {
	static $n = 0;
	++$n;
	$atts    = shortcode_atts( array( 'titulo' => 'Solicita tu asesoría gratuita', 'boton' => 'Solicita tu asesoría gratuita' ), $atts, 'ist_formulario' );
	$prefijo = "ist-form-{$n}-";

	list( $pagina, $programa, $destino ) = ist_forms_contexto();

	$programas = ist_forms_opciones( 'programa' );
	$destinos  = ist_forms_opciones( 'destino' );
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
				<input type="hidden" name="ist_pagina" value="<?php echo (int) $pagina; ?>">
				<input type="hidden" name="ist_nonce" value="<?php echo esc_attr( wp_create_nonce( 'ist_solicitud' ) ); ?>">
				<div class="ist-form__trampa" aria-hidden="true"><label>No llenes este campo<input type="text" name="ist_web" tabindex="-1" autocomplete="off"></label></div>
				<div class="ist-form__campos">
					<?php
					ist_forms_campo( $prefijo, 'nombre', 'Nombre', '<input type="text" %attrs% maxlength="60" autocomplete="given-name" placeholder="Tu nombre">', true );
					ist_forms_campo( $prefijo, 'apellidos', 'Apellidos', '<input type="text" %attrs% maxlength="80" autocomplete="family-name" placeholder="Tus apellidos">', true );
					ist_forms_campo( $prefijo, 'whatsapp', 'Celular / WhatsApp', '<input type="tel" %attrs% maxlength="30" autocomplete="tel" placeholder="099 XXX XXXX">', true );
					ist_forms_campo( $prefijo, 'correo', 'Correo electrónico', '<input type="email" %attrs% maxlength="100" autocomplete="email" placeholder="tucorreo@ejemplo.com">', true );
					if ( $programas ) {
						ist_forms_campo( $prefijo, 'programa', 'Programa de interés', ist_forms_select( $programas + array( 'no-se' => 'Todavía no sé' ), 'Elige un programa', (string) $programa ), true );
					}
					if ( $destinos ) {
						ist_forms_campo( $prefijo, 'destino', 'Destino', ist_forms_select( $destinos, 'Selecciona', (string) $destino ), false );
					}
					ist_forms_campo( $prefijo, 'temporada', 'Temporada', ist_forms_select( array_combine( ist_forms_temporadas(), ist_forms_temporadas() ), 'Selecciona', '' ), false );
					ist_forms_campo( $prefijo, 'institucion', 'Universidad / Institución', '<input type="text" %attrs% maxlength="120" autocomplete="organization" placeholder="¿Dónde estudias?">', false );
					?>
					<div class="ist-form__campo ist-form__campo--casilla" data-campo="acepta">
						<label><input type="checkbox" name="ist_acepta" value="1" required aria-describedby="<?php echo esc_attr( $prefijo ); ?>acepta-error"><span><?php echo esc_html( ist_forms_ajuste( 'consentimiento' ) ); ?></span></label>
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
