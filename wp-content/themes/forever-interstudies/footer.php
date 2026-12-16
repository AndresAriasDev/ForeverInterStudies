<?php
/**
 * Pie de página y botón flotante de WhatsApp.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Fuera de la landing, los enlaces a sus secciones deben llevar primero al inicio.
$fis_ancla_base = is_front_page() ? '' : home_url( '/' );
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__inner">
		<div class="site-footer__grid">
			<div class="site-footer__marca">
				<?php $fis_logo_footer = get_theme_mod( 'fis_logo_footer' ); ?>
				<?php if ( $fis_logo_footer ) : ?>
				<a class="site-footer__logo-enlace" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>, inicio">
					<img class="site-footer__logo-img" src="<?php echo esc_url( $fis_logo_footer ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				</a>
				<?php else : ?>
				<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
				<?php endif; ?>
				<p class="site-footer__tagline">Idiomas, estudios y experiencias internacionales desde Guayaquil.</p>
			</div>

			<div class="site-footer__col">
				<p class="site-footer__titulo">Explora</p>
				<a class="site-footer__link" href="<?php echo esc_url( $fis_ancla_base . '#programas' ); ?>">Programas</a>
				<a class="site-footer__link" href="<?php echo esc_url( $fis_ancla_base . '#proceso' ); ?>">Cómo funciona</a>
				<a class="site-footer__link" href="<?php echo esc_url( $fis_ancla_base . '#faq' ); ?>">Preguntas frecuentes</a>
				<a class="site-footer__link" href="<?php echo esc_url( $fis_ancla_base . '#formulario' ); ?>">Asesoría gratuita</a>
			</div>

			<div class="site-footer__col">
				<p class="site-footer__titulo">Contacto</p>
				<a class="site-footer__link site-footer__link--icono" href="<?php echo esc_url( fis_whatsapp_url() ); ?>" rel="noopener">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12.04 2.002c-5.523 0-10 4.477-10 10 0 1.763.46 3.49 1.333 5.005L2 22l5.142-1.348a9.945 9.945 0 004.898 1.247h.005c5.522 0 9.998-4.477 9.998-9.999 0-2.67-1.04-5.179-2.929-7.07a9.935 9.935 0 00-7.074-2.828zm0 18.264h-.004a8.27 8.27 0 01-4.213-1.155l-.302-.18-3.125.82.834-3.047-.198-.313a8.264 8.264 0 01-1.269-4.389c0-4.568 3.717-8.285 8.285-8.285a8.233 8.233 0 015.858 2.428 8.233 8.233 0 012.425 5.86c0 4.568-3.717 8.26-8.291 8.26z"/></svg>
					<span>+<?php echo esc_html( FIS_WHATSAPP ); ?></span>
				</a>
				<a class="site-footer__link site-footer__link--icono" href="mailto:<?php echo esc_attr( FIS_EMAIL ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2z M3 7l9 6 9-6"/></svg>
					<span><?php echo esc_html( FIS_EMAIL ); ?></span>
				</a>
				<a class="site-footer__link site-footer__link--icono site-footer__link--direccion" href="<?php echo esc_url( FIS_MAPA_URL ); ?>" target="_blank" rel="noopener noreferrer">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z M12 12a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/></svg>
					<span><?php echo esc_html( FIS_DIRECCION ); ?><br>Guayaquil, Ecuador</span>
				</a>
			</div>

			<div class="site-footer__col">
				<p class="site-footer__titulo">Asesoría gratuita</p>
				<p class="site-footer__tagline">Cuéntanos qué quieres lograr y te orientamos.</p>
				<a class="btn btn--pequeno site-footer__cta" href="<?php echo esc_url( $fis_ancla_base . '#formulario' ); ?>">
					Solicitar asesoría
					<span class="btn__icono" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
					</span>
				</a>
			</div>
		</div>

		<p class="site-footer__fondo" aria-hidden="true">Estudia. Trabaja. Viaja. Vive.</p>

		<p class="site-footer__legal">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Todos los derechos reservados.</span>
			<span>Desarrollado por <a class="site-footer__legal-link" href="https://www.jeykdigital.com/" target="_blank" rel="noopener noreferrer">Jeyk Digital</a></span>
		</p>
	</div>
</footer>

<a class="wa-float" href="<?php echo esc_url( fis_whatsapp_url( 'Hola, quiero asesoría sobre los programas de InterStudies.' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Escríbenos por WhatsApp">
	<img src="/wp-content/uploads/2026/12/icono-de-whatsapp-interstudies.png" alt="" width="32" height="32">
	<span class="wa-float__tooltip" aria-hidden="true">Escríbenos por WhatsApp</span>
</a>

<?php wp_footer(); ?>
</body>
</html>
