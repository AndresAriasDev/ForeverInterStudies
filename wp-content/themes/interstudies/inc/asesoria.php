<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_hay_asesoria(): bool {
	return is_singular( array( 'programa', 'destino' ) ) || is_post_type_archive( array( 'programa', 'destino' ) );
}

function ist_url_asesoria(): string {
	return ist_hay_asesoria() ? '#formulario' : home_url( '/programas/#formulario' );
}

function ist_seccion_asesoria(): void {
	$etiqueta   = ist_general( 'asesoria_etiqueta' );
	$texto      = ist_general( 'asesoria_texto' );
	$pasos      = ist_pasos( 'asesoria_pasos' );
	$formulario = function_exists( 'ist_forms_formulario' ) ? ist_forms_formulario() : '';
	?>
	<section class="section asesoria" id="formulario">
		<div class="wrap asesoria__grid">
			<div>
				<?php if ( '' !== $etiqueta ) : ?><span class="asesoria__etiqueta"><?php echo esc_html( $etiqueta ); ?></span><?php endif; ?>
				<h2><?php echo ist_resaltar( ist_general( 'asesoria_titulo' ) ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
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
					<?php if ( current_user_can( 'unfiltered_html' ) ) : ?>
						<p class="asesoria__aviso">Solo tú ves este aviso: falta <a href="<?php echo esc_url( admin_url( 'admin.php?page=ist-formulario' ) ); ?>">pegar el código de Zoho</a>.</p>
					<?php endif; ?>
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
