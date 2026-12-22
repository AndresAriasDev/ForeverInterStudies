<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_es_contacto(): bool {
	return is_page( 'contacto' );
}

function ist_contacto_portada(): void {
	ist_banner(
		array(
			'fotos'    => array_map( 'intval', explode( ',', ist_general( 'contacto_foto' ) ) ),
			'etiqueta' => ist_general( 'contacto_etiqueta' ),
			'titulo'   => ist_general( 'contacto_titulo' ) ?: get_the_title(),
			'texto'    => ist_general( 'contacto_texto' ),
			'botones'  => array(
				array( ist_general( 'contacto_boton' ) ?: 'Dejar mis datos', '#formulario' ),
				array( ist_general( 'contacto_whatsapp' ) ?: 'Ir a WhatsApp', ist_whatsapp_url() ),
			),
			'datos'    => ist_lineas( 'contacto_datos' ),
		)
	);
}

/** WhatsApp, correo y oficina. El mapa es un enlace: incrustarlo cargaría scripts de Google en la página. */
function ist_contacto_vias(): void {
	$titulo = ist_general( 'contacto_vias_titulo' );
	if ( '' === $titulo ) {
		return;
	}
	$horario = ist_general( 'contacto_horario' );
	$vias    = array(
		array( 'idioma', 'WhatsApp', IST_WHATSAPP_VISIBLE, ist_general( 'contacto_via_whatsapp' ), ist_general( 'contacto_whatsapp_boton' ) ?: 'Escribir por WhatsApp', ist_whatsapp_url() ),
		array( 'sobre', 'Correo', IST_EMAIL, ist_general( 'contacto_via_correo' ), ist_general( 'contacto_correo_boton' ) ?: 'Enviar un correo', 'mailto:' . IST_EMAIL ),
		array( 'pin', 'Oficina en Guayaquil', IST_DIRECCION, $horario, ist_general( 'contacto_oficina_boton' ) ?: 'Ver en Google Maps', IST_MAPA_URL ),
	);
	?>
	<section class="section section--arena">
		<div class="wrap">
			<?php ist_inicio_cabecera( $titulo, ist_general( 'contacto_vias_texto' ) ); ?>
			<ul class="boletos vias" style="--ist-columnas: 3">
				<?php foreach ( $vias as list( $icono, $nombre, $dato, $detalle, $boton, $enlace ) ) : ?>
					<li class="boleto">
						<div class="boleto__cuerpo">
							<div class="boleto__talon"><span class="boleto__icono"><?php echo ist_icono( $icono ); ?></span></div>
							<div class="boleto__texto">
								<h3><?php echo esc_html( $nombre ); ?></h3>
								<p class="vias__dato"><?php echo str_replace( '@', '@<wbr>', esc_html( $dato ) ); ?></p>
								<?php if ( '' !== $detalle ) : ?><p><?php echo esc_html( $detalle ); ?></p><?php endif; ?>
								<a class="vias__enlace" href="<?php echo esc_url( $enlace ); ?>"<?php echo str_starts_with( $enlace, 'https' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $boton ); ?></a>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
}
