<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_hay_asesoria(): bool {
	return is_singular( array( 'programa', 'destino' ) ) || is_post_type_archive( array( 'programa', 'destino' ) ) || ist_es_inicio() || ist_es_nosotros() || ist_es_blog();
}

function ist_url_asesoria(): string {
	return ist_hay_asesoria() ? '#formulario' : home_url( '/programas/#formulario' );
}

function ist_boton_asesoria( string $rotulo, bool $centrado = false ): void {
	if ( '' !== $rotulo ) {
		printf( '<div class="botones botones--cierre%s"><a class="btn" href="%s">%s</a></div>', $centrado ? ' botones--centro' : '', esc_url( ist_url_asesoria() ), esc_html( $rotulo ) );
	}
}

/**
 * Los textos salen de Datos generales. Una página puede pasar los suyos.
 *
 * @param array $propios titulo, texto, rotulo y lista (la lista reemplaza a los pasos). Lo vacío sale de Datos generales.
 */
function ist_seccion_asesoria( array $propios = array() ): void {
	$propios    = array_filter( $propios );
	$etiqueta   = ist_general( 'asesoria_etiqueta' );
	$titulo     = $propios['titulo'] ?? ist_general( 'asesoria_titulo' );
	$texto      = $propios['texto'] ?? ist_general( 'asesoria_texto' );
	$lista      = $propios['lista'] ?? array();
	$pasos      = $lista ? array() : ist_pasos( 'asesoria_pasos' );
	$formulario = function_exists( 'ist_forms_formulario' ) ? ist_forms_formulario() : '';
	?>
	<section class="section asesoria" id="formulario">
		<div class="wrap asesoria__grid">
			<div>
				<?php if ( '' !== $etiqueta ) : ?><span class="asesoria__etiqueta"><?php echo esc_html( $etiqueta ); ?></span><?php endif; ?>
				<h2><?php echo ist_resaltar( $titulo ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
				<?php if ( $lista ) : ?>
					<?php if ( isset( $propios['rotulo'] ) ) : ?><h3 class="asesoria__rotulo"><?php echo esc_html( $propios['rotulo'] ); ?></h3><?php endif; ?>
					<ul class="asesoria__lista">
						<?php foreach ( $lista as $punto ) : ?><li><?php echo ist_icono( '' ); ?><span><?php echo esc_html( $punto ); ?></span></li><?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $pasos ) : ?>
					<ol class="asesoria__pasos">
						<?php foreach ( $pasos as $i => list( $titulo, $detalle ) ) : ?>
							<li>
								<span class="asesoria__numero" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
								<div>
									<?php if ( '' !== $titulo ) : ?><strong><?php echo esc_html( $titulo ); ?></strong><?php endif; ?>
									<p><?php echo esc_html( $detalle ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
			</div>
			<div class="asesoria__tarjeta">
				<h3><?php echo esc_html( ist_general( 'asesoria_tarjeta' ) ); ?></h3>
				<?php if ( '' !== $formulario ) : ?>
					<?php echo $formulario; ?>
				<?php else : ?>
					<a class="btn" href="<?php echo esc_url( ist_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">Escribir por WhatsApp</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ist_hay_asesoria() ) {
			wp_enqueue_style( 'ist-asesoria', get_theme_file_uri( 'assets/css/asesoria.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/asesoria.css' ) );
		}
	},
	25
);
