<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ist_pasos( string $clave = 'acompanamos_pasos' ): array {
	$pasos = array();
	foreach ( array_filter( array_map( 'trim', preg_split( '/\R/', ist_general( $clave ) ) ), 'strlen' ) as $linea ) {
		$partes  = explode( ': ', $linea, 2 );
		$pasos[] = isset( $partes[1] ) ? $partes : array( '', $linea );
	}

	return $pasos;
}

function ist_seccion_acompanamos( bool $arena = true ): void {
	$pasos = ist_pasos();
	if ( ! $pasos ) {
		return;
	}
	$texto = ist_general( 'acompanamos_texto' );
	?>
	<section class="section<?php echo $arena ? ' section--arena' : ''; ?>">
		<div class="wrap">
			<div class="cabecera">
				<h2><?php echo esc_html( ist_general( 'acompanamos_titulo' ) ); ?></h2>
				<?php if ( '' !== $texto ) : ?><p class="lead"><?php echo esc_html( $texto ); ?></p><?php endif; ?>
			</div>
			<div class="pasos" style="--ist-pasos: <?php echo count( $pasos ); ?>">
				<svg class="pasos__ruta" viewBox="0 0 1000 64" preserveAspectRatio="none" aria-hidden="true"><path d="M0 32C130 -5 230 67 396 32S660 -5 810 32 940 57 1000 32" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="2 10" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>
				<ol>
					<?php foreach ( $pasos as $i => list( $titulo, $detalle ) ) : ?>
						<li>
							<span class="pasos__numero" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
							<?php if ( '' !== $titulo ) : ?><h3><?php echo esc_html( $titulo ); ?></h3><?php endif; ?>
							<p><?php echo esc_html( $detalle ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</div>
	</section>
	<?php
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_singular( 'programa' ) || is_post_type_archive( 'programa' ) ) {
			wp_enqueue_style( 'ist-pasos', get_theme_file_uri( 'assets/css/pasos.css' ), array( 'ist-main' ), ist_asset_version( 'assets/css/pasos.css' ) );
		}
	},
	25
);
