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
	<div class="wrap site-footer__grid">
		<div class="site-footer__marca">
			<?php $fis_logo_footer = get_theme_mod( 'fis_logo_footer' ); ?>
			<?php if ( $fis_logo_footer ) : ?>
			<img class="site-footer__logo-img" src="<?php echo esc_url( $fis_logo_footer ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php else : ?>
			<p class="site-footer__logo"><?php bloginfo( 'name' ); ?></p>
			<?php endif; ?>
			<p>Idiomas, estudios y experiencias internacionales desde Guayaquil.</p>
		</div>

		<div class="site-footer__col">
			<p class="site-footer__titulo">Explora</p>
			<ul>
				<li><a href="#programas">Programas</a></li>
				<li><a href="#proceso">Cómo funciona</a></li>
				<li><a href="#faq">Preguntas frecuentes</a></li>
				<li><a href="#formulario">Asesoría gratuita</a></li>
			</ul>
		</div>

		<div class="site-footer__col">
			<p class="site-footer__titulo">Contacto</p>
			<ul>
				<li><a href="<?php echo esc_url( fis_whatsapp_url() ); ?>" rel="noopener">+<?php echo esc_html( FIS_WHATSAPP ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( FIS_EMAIL ); ?>"><?php echo esc_html( FIS_EMAIL ); ?></a></li>
				<li>Guayaquil, Ecuador</li>
			</ul>
		</div>

		<div class="site-footer__col">
			<p class="site-footer__titulo">Asesoría gratuita</p>
			<p>Cuéntanos qué quieres lograr y te orientamos.</p>
			<a class="btn btn--pequeno" href="#formulario">Solicitar asesoría</a>
		</div>
	</div>

	<p class="site-footer__legal wrap">
		&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Todos los derechos reservados.
		<span>Desarrollado por JeykDigital</span>
	</p>

	<p class="site-footer__fondo" aria-hidden="true">Estudia. Trabaja. Viaja. Vive.</p>
</footer>

<a class="wa-float" href="<?php echo esc_url( fis_whatsapp_url( 'Hola, quiero asesoría sobre los programas de InterStudies.' ) ); ?>" rel="noopener" aria-label="Escríbenos por WhatsApp">
	WhatsApp
</a>

<?php wp_footer(); ?>
</body>
</html>
