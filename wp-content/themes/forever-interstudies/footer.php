<?php
/**
 * Pie de página y botón flotante de WhatsApp.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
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
				<a class="site-footer__link" href="#programas">Programas</a>
				<a class="site-footer__link" href="#proceso">Cómo funciona</a>
				<a class="site-footer__link" href="#faq">Preguntas frecuentes</a>
				<a class="site-footer__link" href="#formulario">Asesoría gratuita</a>
			</div>

			<div class="site-footer__col">
				<p class="site-footer__titulo">Contacto</p>
				<a class="site-footer__link site-footer__link--icono" href="<?php echo esc_url( fis_whatsapp_url() ); ?>" rel="noopener">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z M8.5 12h.01 M12 12h.01 M15.5 12h.01"/></svg>
					<span>+<?php echo esc_html( FIS_WHATSAPP ); ?></span>
				</a>
				<a class="site-footer__link site-footer__link--icono" href="mailto:<?php echo esc_attr( FIS_EMAIL ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2z M3 7l9 6 9-6"/></svg>
					<span><?php echo esc_html( FIS_EMAIL ); ?></span>
				</a>
				<span class="site-footer__link site-footer__link--icono">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z M12 12a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/></svg>
					<span>Guayaquil, Ecuador</span>
				</span>
			</div>

			<div class="site-footer__col">
				<p class="site-footer__titulo">Asesoría gratuita</p>
				<p class="site-footer__tagline">Cuéntanos qué quieres lograr y te orientamos.</p>
				<a class="btn btn--pequeno site-footer__cta" href="#formulario">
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
			<span>Desarrollado por <a class="site-footer__legal-link" href="https://www.jeykdigital.com/" target="_blank" rel="noopener noreferrer">JeykDigital</a></span>
		</p>
	</div>
</footer>

<a class="wa-float" href="<?php echo esc_url( fis_whatsapp_url( 'Hola, quiero asesoría sobre los programas de InterStudies.' ) ); ?>" rel="noopener" aria-label="Escríbenos por WhatsApp">
	WhatsApp
</a>

<?php wp_footer(); ?>
</body>
</html>
