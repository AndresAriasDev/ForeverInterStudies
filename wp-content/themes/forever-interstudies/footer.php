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
	<div class="wrap">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		<p><a href="mailto:<?php echo esc_attr( FIS_EMAIL ); ?>"><?php echo esc_html( FIS_EMAIL ); ?></a></p>
	</div>
</footer>

<a class="wa-float" href="<?php echo esc_url( fis_whatsapp_url( 'Hola, quiero asesoría sobre los programas de InterStudies.' ) ); ?>" rel="noopener" aria-label="Escríbenos por WhatsApp">
	WhatsApp
</a>

<?php wp_footer(); ?>
</body>
</html>
