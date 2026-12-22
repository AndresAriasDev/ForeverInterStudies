<?php
/**
 * Herramientas → Landing y sitio nuevo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	static function (): void {
		add_management_page( 'Landing y sitio nuevo', 'Landing y sitio nuevo', 'manage_options', 'ist-traspaso', 'ist_tr_pantalla' );
	}
);

/** Atiende un formulario de la pantalla y vuelve a ella con el resultado. */
function ist_tr_atender( string $accion, callable $hacer ): void {
	add_action(
		"admin_post_{$accion}",
		static function () use ( $accion, $hacer ): void {
			check_admin_referer( $accion );
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 'Solo un administrador puede hacer esto.', 403 );
			}
			try {
				$resultado = array( 'success', $hacer() );
			} catch ( Throwable $error ) {
				$resultado = array( 'error', $error->getMessage() );
			}
			set_transient( 'ist_tr_resultado_' . get_current_user_id(), $resultado, 5 * MINUTE_IN_SECONDS );
			wp_safe_redirect( admin_url( 'tools.php?page=ist-traspaso' ) );
			exit;
		}
	);
}

ist_tr_atender(
	'ist_tr_modo',
	static function (): string {
		$modo    = sanitize_key( $_POST['modo'] ?? '' );
		$ajustes = ist_tr_ajustes();
		if ( ! isset( ist_tr_modos()[ $modo ] ) ) {
			throw new RuntimeException( 'Elige una de las tres opciones.' );
		}
		if ( 'privado' !== $modo && ( 'publish' !== get_post_status( (int) $ajustes['inicio'] ) || 'publish' !== get_post_status( (int) $ajustes['blog'] ) ) ) {
			throw new RuntimeException( 'Primero importa el contenido. Las páginas Inicio y Blog tienen que estar publicadas.' );
		}
		if ( 'publicado' === $modo && get_page_by_path( 'landing' ) ) {
			throw new RuntimeException( 'Ya hay una página con la dirección /landing/. Cámbiale la dirección: ahí quedará la landing.' );
		}
		ist_tr_guardar_ajustes( array( 'modo' => $modo ) );
		ist_tr_vaciar_cache();

		return 'Listo. Ahora la gente ve: ' . ist_tr_modos()[ $modo ][0] . '. Compruébalo en una ventana de incógnito.';
	}
);

ist_tr_atender(
	'ist_tr_quitar',
	static function (): string {
		if ( 'QUITAR' !== trim( (string) wp_unslash( $_POST['confirmar'] ?? '' ) ) ) {
			throw new RuntimeException( 'No se quitó nada: hay que escribir QUITAR.' );
		}
		ist_tr_quitar();

		return 'Lo importado está en la papelera y los ajustes volvieron a como estaban. Las fotos siguen en Medios.';
	}
);

ist_tr_atender(
	'ist_tr_exportar',
	static function (): string {
		$ruta = ist_tr_exportar();

		return 'Paquete listo: ' . trailingslashit( wp_get_upload_dir()['baseurl'] ) . 'ist-traspaso/' . basename( $ruta );
	}
);

add_action(
	'admin_enqueue_scripts',
	static function ( string $pantalla ): void {
		if ( 'tools_page_ist-traspaso' !== $pantalla ) {
			return;
		}
		wp_enqueue_script( 'ist-traspaso', IST_TR_URL . 'assets/traspaso.js', array(), IST_TR_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_localize_script(
			'ist-traspaso',
			'istTraspaso',
			array(
				'url'   => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'ist_traspaso' ),
				'trozo' => (string) max( 65536, min( MB_IN_BYTES, (int) ( wp_max_upload_size() / 2 ) ) ),
			)
		);
	}
);

function ist_tr_formulario( string $accion ): void {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="' . esc_attr( $accion ) . '">';
	wp_nonce_field( $accion );
}

function ist_tr_pantalla(): void {
	$ajustes   = ist_tr_ajustes();
	$resultado = get_transient( 'ist_tr_resultado_' . get_current_user_id() );
	delete_transient( 'ist_tr_resultado_' . get_current_user_id() );
	$importado = (bool) $ajustes['inicio'];
	?>
	<div class="wrap">
		<h1>Landing y sitio nuevo</h1>
		<?php if ( is_array( $resultado ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $resultado[0] ); ?>"><p><?php echo wp_kses( make_clickable( esc_html( $resultado[1] ) ), array( 'a' => array( 'href' => array() ) ) ); ?></p></div>
		<?php endif; ?>

		<?php if ( ! $ajustes['landing'] ) : ?>
			<p>Este sitio no tiene la landing temporal, así que aquí solo se prepara el paquete para llevar el contenido al otro.</p>
			<?php ist_tr_formulario( 'ist_tr_exportar' ); ?>
				<?php submit_button( 'Crear paquete de contenido' ); ?>
			</form>
		<?php else : ?>
			<h2>Qué ve la gente</h2>
			<?php ist_tr_formulario( 'ist_tr_modo' ); ?>
				<fieldset>
					<legend class="screen-reader-text">Qué ve la gente</legend>
					<?php foreach ( ist_tr_modos() as $modo => list( $nombre, $detalle ) ) : ?>
						<p>
							<label><input type="radio" name="modo" value="<?php echo esc_attr( $modo ); ?>"<?php checked( $ajustes['modo'], $modo ); ?><?php disabled( ! $importado && 'privado' !== $modo ); ?>> <strong><?php echo esc_html( $nombre ); ?></strong></label><br>
							<span class="description"><?php echo esc_html( $detalle ); ?></span>
						</p>
					<?php endforeach; ?>
				</fieldset>
				<?php submit_button( 'Guardar' ); ?>
			</form>

			<?php if ( $importado ) : ?>
				<h2>Revisar y editar</h2>
				<ul class="ul-disc">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">Ver la portada</a> · <a href="<?php echo esc_url( (string) get_permalink( (int) $ajustes['inicio'] ) ); ?>" target="_blank">Ver el inicio nuevo</a></li>
					<li>Logo y colores: <a href="<?php echo esc_url( admin_url( 'customize.php?theme=' . IST_TR_TEMA . '&url=' . rawurlencode( (string) get_permalink( (int) $ajustes['inicio'] ) ) ) ); ?>">personalizar el sitio nuevo</a> · <a href="<?php echo esc_url( admin_url( 'customize.php?theme=' . $ajustes['landing']['stylesheet'] ) ); ?>">personalizar la landing</a></li>
				</ul>
			<?php endif; ?>

			<h2>Importar el contenido</h2>
			<p>Elige el ZIP <strong>contenido-interstudies</strong>. La landing, sus fotos y sus páginas no se tocan. No cierres esta pestaña hasta que termine.</p>
			<?php if ( $importado ) : ?>
				<p>Agrega lo que falta y actualiza lo que no hayas cambiado aquí. Lo que ya editaste en este sitio se queda como está, y al terminar te dice qué fue.</p>
			<?php endif; ?>
			<form id="ist-tr-importar">
				<p><input type="file" name="paquete" accept=".zip" required aria-label="Paquete de contenido"></p>
				<?php if ( $importado ) : ?>
					<p><label><input type="checkbox" name="actualizar" value="1"> Reemplazarlo todo, también lo que cambié aquí. Se pierden tus cambios en esas páginas.</label></p>
				<?php endif; ?>
				<p><button class="button button-primary">Importar</button></p>
				<progress max="100" value="0" hidden style="width: min(100%, 480px)"></progress>
				<div role="status"></div>
			</form>

			<?php if ( $importado ) : ?>
				<h2>Quitar lo importado</h2>
				<p>Manda a la papelera los programas, destinos, páginas y artículos importados, y deja los ajustes como estaban. La landing no cambia.</p>
				<?php ist_tr_formulario( 'ist_tr_quitar' ); ?>
					<p><label>Escribe QUITAR para confirmar: <input type="text" name="confirmar" autocomplete="off"></label> <button class="button">Quitar</button></p>
				</form>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<?php
}
