<?php
/**
 * Plugin Name: IST Forms
 * Description: Muestra en el sitio el formulario de Zoho. El código se pega en el menú Formulario.
 * Version: 0.3.0
 * Requires PHP: 8.2
 * Text Domain: ist-forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IST_FORMS_VERSION', '0.3.0' );
define( 'IST_FORMS_URL', plugin_dir_url( __FILE__ ) );

function ist_forms_config(): array {
	return (array) get_option( 'ist_forms_zoho', array() ) + array( 'codigo' => '', 'diseno' => '1' );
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

function ist_forms_formulario(): string {
	$config = ist_forms_config();
	if ( '' === $config['codigo'] ) {
		return '';
	}

	$contexto = ist_forms_contexto();
	wp_enqueue_script( 'ist-form', IST_FORMS_URL . 'assets/formulario.js', array(), IST_FORMS_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	ob_start();
	if ( $config['diseno'] ) {
		wp_register_style( 'ist-form', IST_FORMS_URL . 'assets/formulario.css', array(), IST_FORMS_VERSION );
		wp_print_styles( 'ist-form' );
	}
	$codigo = str_replace(
		array( '{{programa}}', '{{destino}}', '{{pagina}}' ),
		array( esc_attr( $contexto['programa'] ), esc_attr( $contexto['destino'] ), esc_url( $contexto['pagina'] ) ),
		$config['codigo']
	);
	echo '<div class="' . ( $config['diseno'] ? 'ist-form ist-form--sitio' : 'ist-form' ) . '" data-programa="' . esc_attr( $contexto['programa'] ) . '" data-destino="' . esc_attr( $contexto['destino'] ) . '">' . $codigo . '</div>';

	return (string) ob_get_clean();
}

add_shortcode( 'ist_formulario', 'ist_forms_formulario' );

add_filter( 'option_page_capability_ist_forms', static fn() => 'unfiltered_html' );

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'ist_forms',
			'ist_forms_zoho',
			array(
				'type'              => 'array',
				'sanitize_callback' => static fn( $valor ): array => array(
					'codigo' => trim( (string) ( $valor['codigo'] ?? '' ) ),
					'diseno' => empty( $valor['diseno'] ) ? '' : '1',
				),
			)
		);
	}
);

add_action(
	'admin_menu',
	static function (): void {
		add_menu_page( 'Formulario de Zoho', 'Formulario', 'unfiltered_html', 'ist-formulario', 'ist_forms_pantalla', 'dashicons-email-alt', 22 );
	}
);

function ist_forms_pantalla(): void {
	$config = ist_forms_config();
	?>
	<div class="wrap">
		<h1>Formulario de Zoho</h1>
		<?php settings_errors(); ?>
		<?php if ( '' === $config['codigo'] ) : ?>
			<div class="notice notice-warning inline"><p>Todavía no hay código. Mientras tanto, la sección muestra un botón de WhatsApp.</p></div>
		<?php endif; ?>
		<p>Pega aquí el código que entrega Zoho, completo y sin cambiarlo. Aparece en la sección de asesoría de todos los programas y destinos, y lo que envíe cada persona llega directo a Zoho.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'ist_forms' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ist-codigo">Código de Zoho</label></th>
					<td><textarea class="large-text code" id="ist-codigo" name="ist_forms_zoho[codigo]" rows="20" spellcheck="false"><?php echo esc_textarea( $config['codigo'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row">Diseño</th>
					<td>
						<label><input type="checkbox" name="ist_forms_zoho[diseno]" value="1"<?php checked( $config['diseno'], '1' ); ?>> Usar el diseño del sitio</label>
						<p class="description">Desmárcalo para dejar los estilos que trae Zoho.</p>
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
			<a href="<?php echo esc_url( home_url( '/programas/#formulario' ) ); ?>" target="_blank">Ver el formulario en el sitio</a>
			<?php if ( function_exists( 'ist_datos_campos' ) ) : ?> · <a href="<?php echo esc_url( admin_url( 'admin.php?page=ist-datos' ) ); ?>">Editar el título y los textos de la sección</a><?php endif; ?>
		</p>
	</div>
	<?php
}
