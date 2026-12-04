<?php
/**
 * Landing temporal (milestone "1. Landing temporal", issues #5, #6, #7).
 * Página única mientras se construyen las plantillas reales con los CPT.
 * Se reemplaza por completo cuando la home definitiva esté lista.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fis_razones = array(
	array(
		'icono'  => 'M12 3a9 9 0 100 18 9 9 0 000-18z M3 12h18 M12 3c3 3 3 15 0 18 M12 3c-3 3-3 15 0 18',
		'titulo' => 'Programas internacionales en destinos top',
		'texto'  => 'Destinos reconocidos en América, Europa, Oceanía y Medio Oriente.',
	),
	array(
		'icono'  => 'M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2z M4 21V5',
		'titulo' => 'Acompañamiento académico y migratorio',
		'texto'  => 'Te guiamos con requisitos, documentos y visa en cada etapa.',
	),
	array(
		'icono'  => 'M12 3a9 9 0 100 18 9 9 0 000-18z M15.5 8.5l-2 5-5 2 2-5z',
		'titulo' => 'Asesoría personalizada según tu perfil',
		'texto'  => 'Analizamos tus metas y tu situación antes de recomendarte un programa.',
	),
	array(
		'icono'  => 'M5 7h14a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2',
		'titulo' => 'Opciones de estudio, trabajo y prácticas',
		'texto'  => 'Elige entre idiomas, diplomados, maestrías, pasantías y experiencias laborales.',
	),
	array(
		'icono'  => 'M9 11a3 3 0 100-6 3 3 0 000 6z M3 20c0-3 3-5 6-5s6 2 6 5 M17 11a2.5 2.5 0 100-5 M16 15c3 0 5 1.6 5 4',
		'titulo' => 'Equipo especializado en educación internacional',
		'texto'  => 'Personas reales que conocen cada programa y responden cuando las necesitas.',
	),
);

$fis_programas_tabs = array(
	array(
		'id'          => 'work-and-travel',
		'etiqueta'    => 'Work and Travel',
		'icono'       => 'M21 3L3 11l7 3 3 7z',
		'numero'      => '01 DE 07',
		'titulo'      => 'Work and Travel – Estados Unidos',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'USA',
		'descripcion' => 'Programa de intercambio cultural dirigido a estudiantes universitarios que desean trabajar legalmente en Estados Unidos durante sus vacaciones académicas. Combina una inmersión cultural completa, normalmente en áreas turísticas y de servicios.',
		'areas'       => array( 'Hoteles y resorts', 'Restaurantes y cafeterías', 'Parques de diversiones', 'Centros turísticos y recreativos' ),
		'incluye'     => array( 'Contrato de trabajo previo al viaje', 'Empleo legal y remunerado', 'Orientación antes, durante y después del viaje' ),
		'beneficios'  => array( 'Mejora real del inglés', 'Experiencia laboral internacional', 'Crecimiento personal e independencia', 'Posibilidad de viajar por EE. UU. al terminar' ),
	),
	array(
		'id'          => 'pasantias',
		'etiqueta'    => 'Pasantías',
		'icono'       => 'M5 7h14a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2',
		'numero'      => '02 DE 07',
		'titulo'      => 'Pasantías profesionales',
		'ruta_origen' => 'GYE',
		'ruta_destino' => '',
		'descripcion' => 'Prácticas profesionales remuneradas en el exterior para sumar experiencia internacional a tu perfil. Revisamos contigo el país, el área y los requisitos en tu asesoría gratuita.',
		'areas'       => array(),
		'incluye'     => array(),
		'beneficios'  => array(),
	),
	array(
		'id'          => 'camps',
		'etiqueta'    => 'Camps',
		'icono'       => 'M3 20L12 4l9 16z M9 20l3-6 3 6',
		'numero'      => '03 DE 07',
		'titulo'      => 'Camp Counselor',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'USA',
		'descripcion' => 'Trabaja como consejero en campamentos de verano en Estados Unidos, acompañando actividades recreativas y educativas. Te contamos el detalle completo en tu asesoría gratuita.',
		'areas'       => array(),
		'incluye'     => array(),
		'beneficios'  => array(),
	),
	array(
		'id'          => 'australia',
		'etiqueta'    => 'Australia',
		'icono'       => 'M12 3a9 9 0 100 18 9 9 0 000-18z M3 12h18 M12 3c3 3 3 15 0 18 M12 3c-3 3-3 15 0 18',
		'numero'      => '04 DE 07',
		'titulo'      => 'Idiomas en Australia',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'SYD',
		'descripcion' => 'Estudia inglés en Australia con opción a trabajar mientras aprendes, según el tipo de visa. Revisamos contigo la escuela, la duración y el presupuesto en tu asesoría gratuita.',
		'areas'       => array(),
		'incluye'     => array(),
		'beneficios'  => array(),
	),
	array(
		'id'          => 'canada',
		'etiqueta'    => 'Canadá',
		'icono'       => 'M2 9l10-5 10 5-10 5z M6 11v5c3 2 9 2 12 0v-5',
		'numero'      => '05 DE 07',
		'titulo'      => 'Idiomas en Canadá',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'YYZ',
		'descripcion' => 'Programas de idiomas en Canadá con posibilidad de trabajo según la visa. Te orientamos sobre escuelas, ciudades y tiempos en tu asesoría gratuita.',
		'areas'       => array(),
		'incluye'     => array(),
		'beneficios'  => array(),
	),
	array(
		'id'          => 'espana',
		'etiqueta'    => 'España',
		'icono'       => 'M2 9l10-5 10 5-10 5z M6 11v5c3 2 9 2 12 0v-5',
		'numero'      => '06 DE 07',
		'titulo'      => 'Idiomas en España',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'MAD',
		'descripcion' => 'Estudia español o inglés en España con un programa adaptado a tu nivel y tus tiempos. Te damos el detalle completo en tu asesoría gratuita.',
		'areas'       => array(),
		'incluye'     => array(),
		'beneficios'  => array(),
	),
	array(
		'id'          => 'nueva-zelanda',
		'etiqueta'    => 'Nueva Zelanda',
		'icono'       => 'M12 3a9 9 0 100 18 9 9 0 000-18z M3 12h18 M12 3c3 3 3 15 0 18 M12 3c-3 3-3 15 0 18',
		'numero'      => '07 DE 07',
		'titulo'      => 'Idiomas en Nueva Zelanda',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'AKL',
		'descripcion' => 'Programas de idiomas en Nueva Zelanda, con opción a trabajar según el tipo de visa. Revisamos contigo requisitos y presupuesto en tu asesoría gratuita.',
		'areas'       => array(),
		'incluye'     => array(),
		'beneficios'  => array(),
	),
);

$fis_pasos = array(
	array(
		'titulo' => 'Asesoría personalizada',
		'texto'  => 'Conversamos sobre lo que quieres lograr.',
	),
	array(
		'titulo' => 'Evaluación de perfil',
		'texto'  => 'Revisamos tu perfil académico, tu nivel de idioma y tus objetivos.',
	),
	array(
		'titulo' => 'Elección del programa ideal',
		'texto'  => 'Te proponemos el programa y destino que mejor encajen contigo.',
	),
	array(
		'titulo' => 'Proceso de aplicación y visa',
		'texto'  => 'Te acompañamos con la postulación, los documentos y la visa.',
	),
	array(
		'titulo' => 'Preparación antes del viaje',
		'texto'  => 'Te orientamos para que llegues listo a tu destino.',
	),
);

$fis_faqs = array(
	array(
		'pregunta'  => '¿Necesito hablar inglés para aplicar?',
		'respuesta' => 'Depende del programa. Algunos piden un nivel básico o intermedio; en otros aprendes el idioma ya en el destino. Lo revisamos juntos en tu asesoría gratuita.',
	),
	array(
		'pregunta'  => '¿Cuánto cuesta estudiar o trabajar en el extranjero?',
		'respuesta' => 'El costo varía según el programa, el destino y la duración. Te damos un estimado real y sin compromiso en tu asesoría gratuita.',
	),
	array(
		'pregunta'  => '¿Me ayudan con la visa?',
		'respuesta' => 'Sí. Te acompañamos con los requisitos, los documentos y el proceso migratorio según el país y el programa que elijas.',
	),
	array(
		'pregunta'  => '¿Desde qué edad puedo aplicar?',
		'respuesta' => 'Cada programa tiene su propio rango de edad. Te decimos el rango exacto según el programa que te interese en tu asesoría gratuita.',
	),
	array(
		'pregunta'  => '¿Puedo trabajar mientras estudio?',
		'respuesta' => 'En varios programas sí, según el país y el tipo de visa. Te explicamos qué aplica a tu caso en la asesoría.',
	),
	array(
		'pregunta'  => '¿Con cuánto tiempo de anticipación debo empezar?',
		'respuesta' => 'Mientras antes empieces el proceso, más opciones de fecha y de programa tienes disponibles. Te recomendamos iniciar con varios meses de anticipación.',
	),
);

$fis_hero_imagen     = get_theme_mod( 'fis_landing_hero_imagen' );
$fis_hero_estilo     = $fis_hero_imagen ? 'background-image:url(' . esc_url( $fis_hero_imagen ) . ')' : '';
$fis_programa_imagen = get_theme_mod( 'fis_landing_programa_imagen' );
$fis_programa_estilo = $fis_programa_imagen ? 'background-image:url(' . esc_url( $fis_programa_imagen ) . ')' : '';

$fis_galeria_fotos = array();
for ( $fis_gi = 1; $fis_gi <= 7; $fis_gi++ ) {
	$fis_galeria_url = get_theme_mod( "fis_landing_galeria_{$fis_gi}" );
	if ( $fis_galeria_url ) {
		$fis_galeria_fotos[] = $fis_galeria_url;
	}
}
$fis_galeria_restantes = get_theme_mod( 'fis_landing_galeria_restantes' );

get_header();
?>

<section class="hero section" id="inicio">
	<div class="wrap hero__grid">
		<div class="hero__texto">
			<div class="hero__logo">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="hero__logo-texto" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php bloginfo( 'name' ); ?>
					</a>
				<?php endif; ?>
			</div>
			<h1>Idiomas, estudios y <span class="resalte">experiencias internacionales</span></h1>
			<p class="hero__lead">Te acompañamos a estudiar, trabajar y vivir en el exterior. Asesoría gratuita desde Guayaquil.</p>
			<a class="btn" href="#formulario">
				Solicita tu asesoría gratuita
				<span class="btn__icono" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
				</span>
			</a>
		</div>
		<div class="hero__visual" aria-hidden="true">
			<div class="pase__pila">
				<span class="pase__capa"></span>
				<div class="pase">
					<div class="pase__cuerpo">
						<div class="pase__franja">
							<span>Pase de abordar</span>
							<span>Clase: profesional</span>
						</div>
						<div class="pase__ruta">
							<div class="pase__parada">
								<span class="pase__codigo">GYE</span>
								<span class="pase__ciudad">Guayaquil</span>
							</div>
							<span class="pase__linea">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 3 3 11l7 3 3 7z"/></svg>
							</span>
							<div class="pase__parada pase__parada--destino">
								<span class="pase__codigo pase__codigo--destino">TÚ</span>
								<span class="pase__ciudad">Tu próximo destino</span>
							</div>
						</div>
						<div class="pase__foto"<?php echo $fis_hero_estilo ? ' style="' . esc_attr( $fis_hero_estilo ) . '"' : ''; ?>></div>
						<div class="pase__datos">
							<div><span>Pasajero</span><strong>Tú</strong></div>
							<div><span>Puerta</span><strong class="pase__dato--naranja">Asesoría gratuita</strong></div>
							<div><span>Estado</span><strong>Listo para despegar</strong></div>
						</div>
					</div>
					<div class="pase__talon">
						<div class="pase__talon-datos">
							<div><span>Asiento</span><strong>1A</strong></div>
							<div><span>Salida</span><strong class="pase__dato--naranja">Hoy</strong></div>
						</div>
						<div class="pase__barras--talon"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="razones section" id="por-que">
	<div class="razones__fondo" aria-hidden="true"></div>
	<div class="wrap razones__wrap">
		<div class="razones__intro">
			<h2>¿Por qué <span class="resalte">InterStudies</span>?</h2>
			<p class="section__lead">Tomar la decisión de irte es grande. Por eso te acompañamos con información clara y personas reales.</p>
		</div>

		<div class="razones__carrusel">
			<button type="button" class="razones__flecha razones__flecha--prev" aria-label="Razón anterior">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
			</button>
			<ul class="razones__lista" role="group" aria-roledescription="carrusel" aria-label="Razones para elegir InterStudies" aria-live="polite" data-razones="<?php echo esc_attr( wp_json_encode( $fis_razones ) ); ?>">
				<?php foreach ( array_slice( $fis_razones, 0, 3 ) as $i => $razon ) : ?>
				<li class="razon razon--<?php echo (int) $i; ?>">
					<div class="razon__franja">
						<span>Razón</span>
						<span class="razon__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) . ' / ' . str_pad( (string) count( $fis_razones ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					</div>
					<div class="razon__cuerpo">
						<span class="razon__icono" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo esc_attr( $razon['icono'] ); ?>"/></svg>
						</span>
						<h3><?php echo esc_html( $razon['titulo'] ); ?></h3>
						<p><?php echo esc_html( $razon['texto'] ); ?></p>
					</div>
					<div class="razon__pie">
						<div class="razon__barras" aria-hidden="true"></div>
					</div>
				</li>
				<?php endforeach; ?>
			</ul>
			<button type="button" class="razones__flecha razones__flecha--next" aria-label="Razón siguiente">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
			</button>
		</div>
	</div>
</section>

<section class="programas section" id="programas">
	<div class="wrap">
		<h2>Nuestros <span class="resalte">programas internacionales</span></h2>

		<div class="programas__tabs" role="tablist" aria-label="Programas internacionales">
			<?php foreach ( $fis_programas_tabs as $i => $tab ) : ?>
			<button
				type="button"
				class="programas__tab<?php echo 0 === $i ? ' is-active' : ''; ?>"
				role="tab"
				aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
				data-panel="<?php echo esc_attr( $tab['id'] ); ?>"
			>
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr( $tab['icono'] ); ?>"></path></svg>
				<?php echo esc_html( $tab['etiqueta'] ); ?>
			</button>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $fis_programas_tabs as $i => $tab ) : ?>
		<article
			class="programas__panel<?php echo 0 === $i ? ' is-active' : ''; ?>"
			id="panel-<?php echo esc_attr( $tab['id'] ); ?>"
			role="tabpanel"
			<?php echo 0 !== $i ? 'hidden' : ''; ?>
		>
			<div class="programas__ficha">
				<div class="programas__foto" aria-hidden="true"<?php echo $fis_programa_estilo ? ' style="' . esc_attr( $fis_programa_estilo ) . '"' : ''; ?>></div>
				<div class="programas__info">
					<p class="eyebrow">Programa <?php echo esc_html( $tab['numero'] ); ?></p>
					<h3><?php echo esc_html( $tab['titulo'] ); ?></h3>
					<p><?php echo esc_html( $tab['descripcion'] ); ?></p>

					<?php if ( $tab['areas'] || $tab['incluye'] || $tab['beneficios'] ) : ?>
					<div class="programas__columnas">
						<?php if ( $tab['areas'] ) : ?>
						<div>
							<p class="programas__columna-titulo">Áreas de trabajo</p>
							<ul class="lista-check">
								<?php foreach ( $tab['areas'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<?php endif; ?>
						<?php if ( $tab['incluye'] ) : ?>
						<div>
							<p class="programas__columna-titulo">Incluye</p>
							<ul class="lista-check">
								<?php foreach ( $tab['incluye'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<?php endif; ?>
						<?php if ( $tab['beneficios'] ) : ?>
						<div>
							<p class="programas__columna-titulo">Beneficios</p>
							<ul class="lista-check">
								<?php foreach ( $tab['beneficios'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<?php endif; ?>
					</div>
					<?php endif; ?>
				</div>
				<div class="programas__ruta">
					<?php if ( $tab['ruta_destino'] ) : ?>
					<p class="eyebrow">Ruta</p>
					<div class="programas__ruta-linea">
						<span class="programas__ruta-origen"><?php echo esc_html( $tab['ruta_origen'] ); ?></span>
						<span class="programas__ruta-flecha" aria-hidden="true">→</span>
					</div>
					<p class="programas__ruta-codigo"><?php echo esc_html( $tab['ruta_destino'] ); ?></p>
					<?php endif; ?>
					<div class="pase__barras" aria-hidden="true"></div>
					<a class="btn" href="#formulario">Solicitar información</a>
				</div>
			</div>
		</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="proceso section" id="proceso">
	<div class="wrap">
		<p class="eyebrow">Cómo funciona</p>
		<h2>¿Cómo es el proceso?</h2>
		<p class="section__lead">Cinco pasos claros, de la primera conversación al día del viaje.</p>

		<ol class="proceso__pasos">
			<?php foreach ( $fis_pasos as $i => $paso ) : ?>
			<li class="proceso__paso">
				<span class="proceso__numero"><?php echo (int) $i + 1; ?></span>
				<h3><?php echo esc_html( $paso['titulo'] ); ?></h3>
				<p><?php echo esc_html( $paso['texto'] ); ?></p>
			</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="galeria section">
	<div class="wrap galeria__grid">
		<?php if ( $fis_galeria_fotos ) : ?>
		<div class="galeria__fotos" aria-hidden="true">
			<?php foreach ( $fis_galeria_fotos as $fis_foto_url ) : ?>
			<div class="galeria__foto" style="background-image:url(<?php echo esc_url( $fis_foto_url ); ?>)"></div>
			<?php endforeach; ?>
			<?php if ( $fis_galeria_restantes ) : ?>
			<div class="galeria__foto galeria__foto--mas"><?php echo esc_html( $fis_galeria_restantes ); ?></div>
			<?php endif; ?>
		</div>
		<?php endif; ?>
		<p class="galeria__lema">
			<span class="galeria__palabra galeria__palabra--1">Estudia.</span>
			<span class="galeria__palabra galeria__palabra--2">Trabaja.</span>
			<span class="galeria__palabra galeria__palabra--3">Viaja.</span>
			<span class="galeria__palabra galeria__palabra--4">Vive.</span>
		</p>
	</div>
</section>

<section class="faq section" id="faq">
	<div class="wrap">
		<p class="eyebrow">Preguntas frecuentes</p>
		<h2>Lo que necesitas saber <span class="resalte">antes de irte</span></h2>

		<div class="faq__lista">
			<?php foreach ( $fis_faqs as $i => $faq ) : ?>
			<details class="faq__item">
				<summary>
					<span class="faq__pregunta">
						<span class="faq__numero"><?php echo str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ); ?></span>
						<?php echo esc_html( $faq['pregunta'] ); ?>
					</span>
					<span class="faq__toggle" aria-hidden="true"></span>
				</summary>
				<p><?php echo esc_html( $faq['respuesta'] ); ?></p>
			</details>
			<?php endforeach; ?>
		</div>

		<div class="faq__cta">
			<p class="eyebrow">Tu duda no está aquí</p>
			<p class="faq__cta-texto">Cuéntanos tu caso y te orientamos gratis.</p>
			<a class="btn" href="<?php echo esc_url( fis_whatsapp_url( 'Hola, tengo una duda sobre los programas de InterStudies.' ) ); ?>" rel="noopener">Escríbenos por WhatsApp</a>
		</div>
	</div>
</section>

<section class="asesoria section" id="formulario">
	<div class="wrap asesoria__grid">
		<div class="asesoria__texto">
			<p class="etiqueta">Asesoría gratuita</p>
			<h2>Tu próximo destino <span class="resalte">empieza aquí</span></h2>
			<p class="section__lead">Déjanos tus datos y uno de nuestros asesores se comunicará contigo.</p>
			<ol class="asesoria__pasos">
				<li><strong>Déjanos tus datos.</strong> Completa el formulario, solo toma un momento.</li>
				<li><strong>Un asesor te escribe.</strong> Te contactamos por WhatsApp o correo.</li>
				<li><strong>Eliges tu programa.</strong> Te orientamos hacia tu destino ideal.</li>
			</ol>
		</div>

		<div class="asesoria__form">
			<?php $fis_estado_asesoria = isset( $_GET['asesoria'] ) ? sanitize_text_field( wp_unslash( $_GET['asesoria'] ) ) : ''; ?>
			<?php if ( 'ok' === $fis_estado_asesoria ) : ?>
			<p class="aviso aviso--ok" role="status">Gracias. Recibimos tus datos y un asesor te escribirá pronto.</p>
			<?php elseif ( 'error' === $fis_estado_asesoria ) : ?>
			<p class="aviso aviso--error" role="alert">No pudimos enviar el formulario. Revisa los datos e inténtalo de nuevo.</p>
			<?php endif; ?>

			<h3>Solicita tu asesoría gratuita</h3>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fis_asesoria">
				<input type="hidden" name="fis_ts" value="<?php echo esc_attr( time() ); ?>">
				<p class="campo-trampa" aria-hidden="true">
					<label for="fis_web">Sitio web</label>
					<input type="text" id="fis_web" name="fis_web" tabindex="-1" autocomplete="off">
				</p>
				<?php wp_nonce_field( 'fis_asesoria', 'fis_asesoria_nonce' ); ?>

				<div class="campo-fila">
					<p class="campo">
						<label for="fis_nombres">Nombres *</label>
						<input type="text" id="fis_nombres" name="fis_nombres" placeholder="Tu nombre" required>
					</p>
					<p class="campo">
						<label for="fis_apellidos">Apellidos *</label>
						<input type="text" id="fis_apellidos" name="fis_apellidos" placeholder="Tus apellidos" required>
					</p>
				</div>

				<div class="campo-fila">
					<p class="campo">
						<label for="fis_celular">Celular / WhatsApp *</label>
						<input type="tel" id="fis_celular" name="fis_celular" placeholder="099 XXX XXXX" required>
					</p>
					<p class="campo">
						<label for="fis_correo">Correo electrónico *</label>
						<input type="email" id="fis_correo" name="fis_correo" placeholder="tucorreo@ejemplo.com" required>
					</p>
				</div>

				<p class="campo">
					<label for="fis_programa">Programa de interés</label>
					<select id="fis_programa" name="fis_programa">
						<option value="">Elige un programa</option>
						<option>Work and Travel</option>
						<option>Pasantías</option>
						<option>Idiomas</option>
						<option>Diplomados</option>
						<option>Maestrías</option>
						<option>Au Pair</option>
						<option>Camp Counselor</option>
						<option>Pregrados</option>
					</select>
				</p>

				<p class="campo">
					<label for="fis_mensaje">Cuéntanos un poco más (opcional)</label>
					<textarea id="fis_mensaje" name="fis_mensaje" rows="3" placeholder="¿Tienes alguna duda?"></textarea>
				</p>

				<p class="campo campo--check">
					<label>
						<input type="checkbox" name="fis_acepta" value="1" required>
						Acepto que InterStudies me contacte *
					</label>
				</p>

				<button type="submit" class="btn btn--ancho">Solicita tu asesoría gratuita</button>
			</form>
		</div>
	</div>
</section>

<?php
get_footer();
