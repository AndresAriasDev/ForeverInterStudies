<?php
/**
 * Página de gracias: destino de la redirección de Zoho tras enviar un formulario.
 * WordPress la usa automáticamente en la página con slug "gracias".
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="asesoria gracias section">
	<span class="asesoria__franja" aria-hidden="true"></span>
	<div class="wrap gracias__contenido">
		<?php if ( has_custom_logo() ) : ?>
		<div class="gracias__logo"><?php the_custom_logo(); ?></div>
		<?php endif; ?>

		<div class="asesoria__form gracias__tarjeta">
			<span class="gracias__icono" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
			</span>
			<p class="etiqueta">Solicitud enviada</p>
			<h1>¡Gracias! Tu próximo destino <span class="resalte">ya está más cerca</span></h1>
			<p class="section__lead">Recibimos tus datos. Esto es lo que sigue:</p>

			<ol class="asesoria__pasos gracias__pasos">
				<li>
					<span class="asesoria__numero">1</span>
					<span class="asesoria__paso-texto">
						<strong>Revisamos tu solicitud</strong>
						<span>Vemos el programa y el destino que te interesan.</span>
					</span>
				</li>
				<li>
					<span class="asesoria__numero">2</span>
					<span class="asesoria__paso-texto">
						<strong>Un asesor te escribe</strong>
						<span>Te contactamos por WhatsApp o correo.</span>
					</span>
				</li>
				<li>
					<span class="asesoria__numero asesoria__numero--destacado">3</span>
					<span class="asesoria__paso-texto">
						<strong>Eliges tu programa</strong>
						<span>Te orientamos hacia tu destino ideal.</span>
					</span>
				</li>
			</ol>

			<div class="gracias__acciones">
				<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio</a>
				<a class="btn gracias__secundario" href="<?php echo esc_url( fis_whatsapp_url( 'Hola, acabo de solicitar una asesoría en la web de InterStudies.' ) ); ?>" target="_blank" rel="noopener noreferrer">Escríbenos por WhatsApp</a>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
