<?php
/**
 * Home / landing temporal.
 * Por ahora solo estructura: las secciones reales se añaden cuando se apruebe el diseño.
 * Regla: una sección sin datos reales no se muestra.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="hero">
	<div class="wrap">
		<h1>Programas para estudiar y trabajar en el extranjero desde Ecuador</h1>
		<p class="hero__lead">Te asesoramos de forma gratuita en idiomas, pasantías pagadas, Work and Travel, Au Pair, diplomados y maestrías.</p>
		<a class="btn" href="<?php echo esc_url( fis_whatsapp_url( 'Hola, quiero asesoría sobre los programas de InterStudies.' ) ); ?>" rel="noopener">Quiero mi asesoría</a>
	</div>
</section>
<?php
get_footer();
