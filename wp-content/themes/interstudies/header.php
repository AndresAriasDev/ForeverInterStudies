<?php
/**
 * Cabecera: barra superior (correo + WhatsApp) y header blanco.
 *
 * @package interstudies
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
	<!-- Meta Pixel Code -->
	<script>
	!function(f,b,e,v,n,t,s)
	{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
	n.callMethod.apply(n,arguments):n.queue.push(arguments)};
	if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
	n.queue=[];t=b.createElement(e);t.async=!0;
	t.src=v;s=b.getElementsByTagName(e)[0];
	s.parentNode.insertBefore(t,s)}(window, document,'script',
	'https://connect.facebook.net/en_US/fbevents.js');
	fbq('init', '2919497275060563');
	fbq('track', 'PageView');
	</script>
	<noscript><img height="1" width="1" style="display:none"
	src="https://www.facebook.com/tr?id=2919497275060563&ev=PageView&noscript=1"
	/></noscript>
	<!-- End Meta Pixel Code -->
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-NJK475MC');</script>
	<!-- End Google Tag Manager -->
</head>
<body <?php body_class(); ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NJK475MC"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<div class="topbar">
	<div class="wrap topbar__inner">
		<a class="topbar__enlace" href="mailto:<?php echo esc_attr( IST_EMAIL ); ?>" aria-label="Correo: <?php echo esc_attr( IST_EMAIL ); ?>">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2z M3 7l9 6 9-6"/></svg>
			<span><?php echo esc_html( IST_EMAIL ); ?></span>
		</a>
		<a class="topbar__enlace" href="<?php echo esc_url( ist_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp: <?php echo esc_attr( IST_WHATSAPP_VISIBLE ); ?>">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12.04 2.002c-5.523 0-10 4.477-10 10 0 1.763.46 3.49 1.333 5.005L2 22l5.142-1.348a9.945 9.945 0 004.898 1.247h.005c5.522 0 9.998-4.477 9.998-9.999 0-2.67-1.04-5.179-2.929-7.07a9.935 9.935 0 00-7.074-2.828zm0 18.264h-.004a8.27 8.27 0 01-4.213-1.155l-.302-.18-3.125.82.834-3.047-.198-.313a8.264 8.264 0 01-1.269-4.389c0-4.568 3.717-8.285 8.285-8.285a8.233 8.233 0 015.858 2.428 8.233 8.233 0 012.425 5.86c0 4.568-3.717 8.26-8.291 8.26z"/></svg>
			<span><?php echo esc_html( IST_WHATSAPP_VISIBLE ); ?></span>
		</a>
	</div>
</div>

<header class="site-header">
	<div class="wrap site-header__inner">
		<div class="site-header__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-header__brand-texto" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>

		<button class="site-header__hamburguesa" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Menú">
			<span></span><span></span><span></span>
		</button>

		<nav class="site-nav" id="menu-principal" aria-label="Principal">
			<ul class="menu">
				<?php foreach ( ist_menu_items() as $ist_item ) : ?>
					<?php $ist_activo = ist_ruta_activa( $ist_item['ruta'] ); ?>
					<li class="menu__item<?php echo $ist_activo ? ' es-activo' : ''; ?>">
						<?php if ( ! empty( $ist_item['hijos'] ) ) : ?>
							<button class="menu__enlace menu__enlace--panel" type="button" aria-expanded="false" aria-controls="panel-<?php echo esc_attr( $ist_item['id'] ); ?>">
								<span class="menu__texto"><?php echo esc_html( $ist_item['label'] ); ?></span>
							</button>
							<div class="menu__panel" id="panel-<?php echo esc_attr( $ist_item['id'] ); ?>">
								<ul class="menu__lista">
									<?php foreach ( $ist_item['hijos'] as $ist_slug => $ist_nombre ) : ?>
										<li>
											<a href="<?php echo esc_url( home_url( $ist_item['ruta'] . $ist_slug . '/' ) ); ?>">
												<?php if ( ! empty( $ist_item['banderas'] ) ) : ?>
													<img src="<?php echo esc_url( get_theme_file_uri( "assets/img/banderas/{$ist_slug}.svg" ) ); ?>" alt="" width="27" height="18" loading="lazy">
												<?php endif; ?>
												<?php echo esc_html( $ist_nombre ); ?>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
								<a class="menu__todos" href="<?php echo esc_url( home_url( $ist_item['ruta'] ) ); ?>"><?php echo esc_html( $ist_item['todos'] ); ?></a>
							</div>
						<?php else : ?>
							<a class="menu__enlace" href="<?php echo esc_url( home_url( $ist_item['ruta'] ) ); ?>"<?php echo $ist_activo ? ' aria-current="page"' : ''; ?>>
								<span class="menu__texto"><?php echo esc_html( $ist_item['label'] ); ?></span>
							</a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn--compacto site-nav__cta" href="<?php echo esc_url( ist_es_contacto() ? '#formulario' : home_url( '/contacto/' ) ); ?>">Asesoría gratuita</a>
		</nav>
	</div>
</header>

<main id="contenido">
