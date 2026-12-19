<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_forms_titulos( array $args ): array {
	if ( ! post_type_exists( $args['post_type'] ) ) {
		return array();
	}

	return get_posts( $args + array( 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
}

function ist_forms_programas( int $destino ): array {
	if ( ! $destino ) {
		return array_column( ist_forms_titulos( array( 'post_type' => 'programa', 'post_parent' => 0 ) ), 'post_title' );
	}
	$titulos = array();
	foreach ( ist_forms_titulos( array( 'post_type' => 'programa', 'meta_key' => 'ist_destino', 'meta_value' => $destino ) ) as $p ) {
		$padres    = get_post_ancestors( $p );
		$titulos[] = (string) get_post_field( 'post_title', $padres ? end( $padres ) : $p );
	}

	return $titulos ? array_values( array_unique( $titulos ) ) : ist_forms_programas( 0 );
}

function ist_forms_campos_ejemplo( string $tipo ): array {
	$programas = ist_forms_programas( is_singular( 'destino' ) ? (int) get_queried_object_id() : 0 );
	$destinos  = array_column( ist_forms_titulos( array( 'post_type' => 'destino' ) ), 'post_title' );
	$persona   = array(
		array( 'Nombre *', 'text', 'Tu nombre' ),
		array( 'Apellidos *', 'text', 'Tus apellidos' ),
		array( 'Celular / WhatsApp *', 'tel', '099 XXX XXXX' ),
		array( 'Correo electrónico *', 'email', 'tu@correo.com' ),
	);

	return match ( $tipo ) {
		'programa' => array(
			...$persona,
			array( 'Programa de interés *', $programas, 'Elige un programa', true ),
			array( 'Destino', $destinos, 'Selecciona' ),
			array( 'Temporada', array( 'Primavera', 'Verano', 'Invierno', 'No aplica' ), 'Selecciona' ),
			array( 'Universidad / Institución', 'text', '¿Dónde estudias?', true ),
		),
		'destino'  => array(
			...$persona,
			array( 'Destino *', $destinos, 'Selecciona' ),
			array( 'Programa de interés *', $programas, 'Elige un programa' ),
			array( 'Universidad / Institución', 'text', '¿Dónde estudias?', true ),
		),
		default    => array(
			...$persona,
			array( 'Programa de interés *', array( ...$programas, 'Todavía no sé' ), 'Elige un programa', true ),
		),
	};
}

function ist_forms_ejemplo( string $tipo ): string {
	ob_start();
	?>
	<form data-ejemplo>
		<?php foreach ( ist_forms_campos_ejemplo( $tipo ) as $i => $campo ) : ?>
			<?php $id = "ist-ejemplo-{$tipo}-{$i}"; ?>
			<div class="zcwf_row<?php echo empty( $campo[3] ) ? '' : ' ist-completo'; ?>">
				<div class="zcwf_col_lab"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $campo[0] ); ?></label></div>
				<div class="zcwf_col_fld">
					<?php if ( is_array( $campo[1] ) ) : ?>
						<select id="<?php echo esc_attr( $id ); ?>">
							<option value=""><?php echo esc_html( $campo[2] ); ?></option>
							<?php foreach ( $campo[1] as $opcion ) : ?><option><?php echo esc_html( $opcion ); ?></option><?php endforeach; ?>
						</select>
					<?php else : ?>
						<input id="<?php echo esc_attr( $id ); ?>" type="<?php echo esc_attr( $campo[1] ); ?>" placeholder="<?php echo esc_attr( $campo[2] ); ?>">
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
		<div class="zcwf_row ist-completo"><label class="ist-casilla"><input type="checkbox"><span>Acepto que InterStudies use mis datos para contactarme.</span></label></div>
		<div class="zcwf_row ist-completo">
			<button type="submit">Solicita tu asesoría gratuita</button>
			<p class="ist-form__aviso" role="status" hidden>Este formulario es un ejemplo: todavía no envía datos. Escríbenos por WhatsApp.</p>
		</div>
	</form>
	<?php if ( current_user_can( 'unfiltered_html' ) ) : ?>
		<p class="ist-form__nota">Solo tú ves esta nota: es un ejemplo visual hasta que <a href="<?php echo esc_url( admin_url( 'admin.php?page=ist-formulario' ) ); ?>">pegues el código de Zoho</a>.</p>
	<?php endif; ?>
	<?php
	return (string) ob_get_clean();
}
