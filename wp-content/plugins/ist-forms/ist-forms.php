<?php
/**
 * Plugin Name: IST Forms
 * Description: Muestra en el sitio los formularios de Zoho. El código se pega en el menú Formularios.
 * Version: 0.5.0
 * Requires PHP: 8.2
 * Text Domain: ist-forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IST_FORMS_VERSION', '0.5.0' );
define( 'IST_FORMS_URL', plugin_dir_url( __FILE__ ) );

require_once plugin_dir_path( __FILE__ ) . 'ejemplo.php';

function ist_forms_tipos(): array {
	return array(
		'programa' => array( 'Programas', 'Sale en todas las páginas de programas.', '/programas/' ),
		'destino'  => array( 'Destinos', 'Sale en todas las páginas de destinos.', '/destinos/' ),
		'general'  => array( 'Contacto general', 'Sale en Inicio, Nosotros, Contacto y el blog.', '/contacto/' ),
	);
}

function ist_forms_config(): array {
	return (array) get_option( 'ist_forms_zoho', array() ) + array_fill_keys( array_keys( ist_forms_tipos() ), '' ) + array( 'diseno' => '1' );
}

function ist_forms_tipo(): string {
	foreach ( array( 'programa', 'destino' ) as $tipo ) {
		if ( is_singular( $tipo ) || is_post_type_archive( $tipo ) ) {
			return $tipo;
		}
	}

	return 'general';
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

	return array(
		'programa' => $programa ? (string) get_post_field( 'post_title', $programa ) : '',
		'destino'  => $destino ? (string) get_post_field( 'post_title', $destino ) : '',
		'pagina'   => $id ? (string) get_permalink( $id ) : home_url( add_query_arg( array() ) ),
	);
}

/** Página de gracias del sitio, o vacío si no está publicada. /gracias/ es de la landing: no se usa aquí. */
function ist_forms_gracias(): string {
	$pagina = get_page_by_path( 'gracias-asesoria' );

	return $pagina && 'publish' === $pagina->post_status ? (string) get_permalink( $pagina ) : '';
}

/** El código de Zoho trae escrita la página a la que vuelve la persona (returnURL): aquí se cambia por la del sitio. */
function ist_forms_retorno( string $codigo ): string {
	$gracias = ist_forms_gracias();
	if ( '' === $gracias ) {
		return $codigo;
	}
	$html = new WP_HTML_Tag_Processor( $codigo );
	while ( $html->next_tag( 'input' ) ) {
		if ( 'returnurl' === strtolower( (string) $html->get_attribute( 'name' ) ) ) {
			$html->set_attribute( 'value', $gracias );
		}
	}

	return $html->get_updated_html();
}

function ist_forms_formulario( string $tipo = '' ): string {
	$tipo     = isset( ist_forms_tipos()[ $tipo ] ) ? $tipo : ist_forms_tipo();
	$config   = ist_forms_config();
	$codigo   = $config[ $tipo ];
	$diseno   = '' === $codigo || $config['diseno'];
	$contexto = ist_forms_contexto();

	wp_enqueue_script( 'ist-form', IST_FORMS_URL . 'assets/formulario.js', array(), IST_FORMS_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	ob_start();
	if ( $diseno ) {
		wp_register_style( 'ist-form', IST_FORMS_URL . 'assets/formulario.css', array(), IST_FORMS_VERSION );
		wp_print_styles( 'ist-form' );
	}
	$html = '' === $codigo ? ist_forms_ejemplo( $tipo ) : str_replace(
		array( '{{programa}}', '{{destino}}', '{{pagina}}' ),
		array( esc_attr( $contexto['programa'] ), esc_attr( $contexto['destino'] ), esc_url( $contexto['pagina'] ) ),
		ist_forms_retorno( $codigo )
	);
	echo '<div class="' . ( $diseno ? 'ist-form ist-form--sitio' : 'ist-form' ) . '" data-programa="' . esc_attr( $contexto['programa'] ) . '" data-destino="' . esc_attr( $contexto['destino'] ) . '">' . $html . '</div>';

	return (string) ob_get_clean();
}

add_shortcode( 'ist_formulario', static fn( $atts ) => ist_forms_formulario( (string) ( ( (array) $atts )['tipo'] ?? '' ) ) );

add_filter( 'option_page_capability_ist_forms', static fn() => 'unfiltered_html' );

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'ist_forms',
			'ist_forms_zoho',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $valor ): array {
					$out = array( 'diseno' => empty( $valor['diseno'] ) ? '' : '1' );
					foreach ( array_keys( ist_forms_tipos() ) as $tipo ) {
						$out[ $tipo ] = trim( (string) ( $valor[ $tipo ] ?? '' ) );
					}
					return $out;
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	static function (): void {
		add_menu_page( 'Formularios de Zoho', 'Formularios', 'unfiltered_html', 'ist-formulario', 'ist_forms_pantalla', 'dashicons-email-alt', 22 );
	}
);

function ist_forms_pantalla(): void {
	$config = ist_forms_config();
	?>
	<div class="wrap">
		<h1>Formularios de Zoho</h1>
		<?php settings_errors(); ?>
		<p>Hay tres formularios. Pega en cada uno el código que entrega Zoho, completo y sin cambiarlo. Lo que envíe cada persona llega directo a Zoho. Mientras un espacio esté vacío, el sitio muestra un <strong>ejemplo visual que no envía datos</strong>.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'ist_forms' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( ist_forms_tipos() as $tipo => list( $nombre, $donde, $ruta ) ) : ?>
					<tr>
						<th scope="row"><label for="ist-codigo-<?php echo esc_attr( $tipo ); ?>"><?php echo esc_html( $nombre ); ?></label></th>
						<td>
							<textarea class="large-text code" id="ist-codigo-<?php echo esc_attr( $tipo ); ?>" name="ist_forms_zoho[<?php echo esc_attr( $tipo ); ?>]" rows="10" spellcheck="false" placeholder="Pega aquí el código de Zoho"><?php echo esc_textarea( $config[ $tipo ] ); ?></textarea>
							<p class="description">
								<?php echo esc_html( $donde . ( '' === $config[ $tipo ] ? ' Ahora muestra el ejemplo.' : ' Usa el código de Zoho.' ) ); ?>
								<?php if ( '' !== $ruta ) : ?><a href="<?php echo esc_url( home_url( $ruta . '#formulario' ) ); ?>" target="_blank">Ver en el sitio</a><?php endif; ?>
							</p>
						</td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row">Diseño</th>
					<td>
						<label><input type="checkbox" name="ist_forms_zoho[diseno]" value="1"<?php checked( $config['diseno'], '1' ); ?>> Usar el diseño del sitio</label>
						<p class="description">Desmárcalo para dejar los estilos que trae Zoho.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Página de gracias</th>
					<td>
						<?php if ( '' !== ist_forms_gracias() ) : ?>
							<p>Al enviar, la persona vuelve a <code><?php echo esc_html( ist_forms_gracias() ); ?></code>. El sitio pone esa dirección solo en el código de Zoho (<code>returnURL</code>).</p>
							<p class="description">Escribe la misma en Zoho, como página de destino del formulario. Si el código es un <code>iframe</code>, solo cuenta la de Zoho.</p>
						<?php else : ?>
							<p>Falta publicar la página con la dirección <code>gracias-asesoria</code>. Mientras tanto, la persona vuelve a la que diga el código de Zoho.</p>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th scope="row">Programa y país</th>
					<td>
						<p>Si el formulario tiene listas de programa o destino con los mismos nombres del sitio, llegan elegidas según la página.</p>
						<p class="description">Para un campo oculto, escribe en su <code>value</code>: <code>{{programa}}</code>, <code>{{destino}}</code> o <code>{{pagina}}</code>.</p>
					</td>
				</tr>
			</table>
			<?php submit_button( 'Guardar' ); ?>
		</form>
		<p>
			<?php if ( function_exists( 'ist_datos_campos' ) ) : ?><a href="<?php echo esc_url( admin_url( 'admin.php?page=ist-datos' ) ); ?>">Editar el título y los textos de la sección</a><?php endif; ?>
		</p>
	</div>
	<?php
}
