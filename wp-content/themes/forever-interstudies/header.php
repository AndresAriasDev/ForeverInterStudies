<?php
/**
 * Cabecera: barra superior (correo + WhatsApp) y header blanco.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<?php if ( ! is_front_page() && ! is_page( 'gracias' ) ) : ?>
<div class="topbar">
	<div class="wrap topbar__inner">
		<a href="mailto:<?php echo esc_attr( FIS_EMAIL ); ?>"><?php echo esc_html( FIS_EMAIL ); ?></a>
		<a href="<?php echo esc_url( fis_whatsapp_url() ); ?>" rel="noopener">WhatsApp</a>
	</div>
</div>

<header class="site-header">
	<div class="wrap site-header__inner">
		<div class="site-header__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-header__brand-texto" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<nav class="site-nav" aria-label="Principal">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'principal',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 2,
				)
			);
			?>
		</nav>
	</div>
</header>
<?php endif; ?>

<main id="contenido">
