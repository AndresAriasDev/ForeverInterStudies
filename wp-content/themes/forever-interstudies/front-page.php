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
		'paises'      => array(
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-estados-unidos-programas-internacionales-interstudies.avif', 'pais' => 'Estados Unidos' ),
		),
		'descripcion' => 'Programa de intercambio cultural dirigido a estudiantes universitarios que desean trabajar legalmente en Estados Unidos durante sus vacaciones académicas. Combina empleo temporal con una inmersión cultural completa, normalmente en áreas turísticas y de servicios.',
		'grupos'      => array(
			array(
				'titulo' => 'Áreas de trabajo',
				'items'  => array( 'Hoteles y resorts', 'Restaurantes y cafeterías', 'Parques de diversiones', 'Centros turísticos y recreativos' ),
			),
			array(
				'titulo' => 'Incluye',
				'items'  => array( 'Contrato de trabajo previo al viaje', 'Empleo legal y remunerado', 'Orientación antes, durante y después del viaje' ),
			),
			array(
				'titulo' => 'Beneficios',
				'items'  => array( 'Mejora real del inglés', 'Experiencia laboral internacional', 'Crecimiento personal e independencia', 'Posibilidad de viajar por EE. UU. al terminar' ),
			),
		),
	),
	array(
		'id'          => 'pasantias',
		'etiqueta'    => 'Pasantías',
		'icono'       => 'M5 7h14a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2',
		'numero'      => '02 DE 07',
		'titulo'      => 'Pasantías Internacionales',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'ESP · USA · EAU',
		'ruta_destino_fs' => '1.375rem',
		'paises'      => array(
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-espana-programas-internacionales-interstudies.avif', 'pais' => 'España' ),
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-estados-unidos-programas-internacionales-interstudies.avif', 'pais' => 'Estados Unidos' ),
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-emiratos-arabes-unidos-dubai-interstudies.avif', 'pais' => 'Emiratos Árabes' ),
		),
		'descripcion' => 'Programas para estudiantes universitarios o recién graduados que quieren adquirir experiencia profesional en el exterior. Dirigido a estudiantes, egresados o graduados de institutos, tecnológicos o universidades: permite vivir y trabajar legalmente en el área de estudios o áreas afines.',
		'grupos'      => array(
			array(
				'titulo' => 'Destinos disponibles',
				'items'  => array( 'España', 'Estados Unidos', 'Emiratos Árabes' ),
			),
			array(
				'titulo' => 'Incluye',
				'items'  => array( 'Vinculación con empresas internacionales', 'Orientación durante la aplicación' ),
			),
			array(
				'titulo' => 'Beneficios',
				'items'  => array( 'Experiencia profesional internacional', 'Mejora del idioma', 'Perfil laboral diferenciado' ),
			),
		),
	),
	array(
		'id'          => 'camps',
		'etiqueta'    => 'Camps',
		'icono'       => 'M3 20L12 4l9 16z M9 20l3-6 3 6',
		'numero'      => '03 DE 07',
		'titulo'      => 'Camps – Estados Unidos',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'USA',
		'paises'      => array(
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-estados-unidos-programas-internacionales-interstudies.avif', 'pais' => 'Estados Unidos' ),
		),
		'descripcion' => 'Un camp counselor guía y garantiza la seguridad de los niños mientras participan en las actividades del campamento. Ayuda con la planificación de actividades y recibe capacitación especial para apoyar las necesidades de los niños durante su estadía.',
		'grupos'      => array(
			array(
				'titulo' => 'Tipos de posiciones',
				'items'  => array( 'General Counselor', 'Specialist Counselor', 'Camps Support' ),
			),
			array(
				'titulo' => 'Incluye',
				'items'  => array( 'Contrato en campamentos certificados', 'Hospedaje y alimentación', 'Estipendio económico', 'Seguro médico durante el programa' ),
			),
			array(
				'titulo' => 'Beneficios',
				'items'  => array( 'Práctica constante del inglés', 'Liderazgo y trabajo en equipo', 'Experiencia cultural única' ),
			),
		),
	),
	array(
		'id'          => 'australia',
		'etiqueta'    => 'Australia',
		'icono'       => 'M12 3a9 9 0 100 18 9 9 0 000-18z M3 12h18 M12 3c3 3 3 15 0 18 M12 3c-3 3-3 15 0 18',
		'numero'      => '04 DE 07',
		'titulo'      => 'Estudia y trabaja en Australia',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'AUS',
		'paises'      => array(
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-australia-programas-internacionales-interstudies.avif', 'pais' => 'Australia' ),
		),
		'descripcion' => 'Combina estudios de inglés con la posibilidad de trabajar legalmente. Con la visa de estudiante puedes inscribirte en cursos de inglés general e intensivo y acceder al mercado laboral australiano bajo las condiciones de inmigración.',
		'grupos'      => array(
			array(
				'titulo' => 'Opciones de estudio',
				'items'  => array( 'Inglés general e intensivo', 'Certificados y diplomados' ),
			),
			array(
				'titulo' => 'Beneficios',
				'items'  => array( 'Permiso de trabajo durante los estudios', 'Alta calidad educativa', 'Entorno multicultural y seguro' ),
			),
		),
	),
	array(
		'id'          => 'canada',
		'etiqueta'    => 'Canadá',
		'icono'       => 'M2 9l10-5 10 5-10 5z M6 11v5c3 2 9 2 12 0v-5',
		'numero'      => '05 DE 07',
		'titulo'      => 'Canadá – Idiomas, Diplomados y Maestrías',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'CAN',
		'paises'      => array(
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-canada-programas-internacionales-interstudies.avif', 'pais' => 'Canadá' ),
		),
		'descripcion' => 'Canadá es uno de los destinos educativos más valorados gracias a la calidad de su sistema académico, su entorno multicultural y sus oportunidades para estudiantes internacionales. Hay programas desde mejorar tu idioma hasta avanzar con estudios superiores.',
		'grupos'      => array(
			array(
				'titulo' => 'Programas disponibles',
				'items'  => array( 'Idiomas (enfoque académico)', 'Diplomados (con opción de experiencia laboral)', 'Maestrías (nivel universitario)' ),
			),
			array(
				'titulo' => 'Beneficios',
				'items'  => array( 'Educación reconocida internacionalmente', 'Posibles oportunidades laborales' ),
			),
		),
	),
	array(
		'id'          => 'espana',
		'etiqueta'    => 'España',
		'icono'       => 'M2 9l10-5 10 5-10 5z M6 11v5c3 2 9 2 12 0v-5',
		'numero'      => '06 DE 07',
		'titulo'      => 'España – Pregrados, Diplomados y Maestrías',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'ESP',
		'paises'      => array(
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-espana-programas-internacionales-interstudies.avif', 'pais' => 'España' ),
		),
		'descripcion' => 'España es uno de los destinos educativos más atractivos de Europa gracias a su sistema universitario, su amplia oferta académica y su riqueza cultural. Hay programas desde estudios iniciales hasta especialización avanzada.',
		'grupos'      => array(
			array(
				'titulo' => 'Áreas destacadas',
				'items'  => array( 'Negocios y administración', 'Turismo y hospitalidad', 'Marketing y comunicación', 'Tecnología' ),
			),
			array(
				'titulo' => 'Beneficios',
				'items'  => array( 'Experiencia académica europea', 'Oportunidades de prácticas profesionales' ),
			),
		),
	),
	array(
		'id'          => 'nueva-zelanda',
		'etiqueta'    => 'Nueva Zelanda',
		'icono'       => 'M12 3a9 9 0 100 18 9 9 0 000-18z M3 12h18 M12 3c3 3 3 15 0 18 M12 3c-3 3-3 15 0 18',
		'numero'      => '07 DE 07',
		'titulo'      => 'Nueva Zelanda – Estudia y trabaja',
		'ruta_origen' => 'GYE',
		'ruta_destino' => 'NZL',
		'paises'      => array(
			array( 'bandera' => '/wp-content/uploads/2026/12/bandera-nueva-zelanda-programas-internacionales-interstudies.avif', 'pais' => 'Nueva Zelanda' ),
		),
		'descripcion' => 'Estudia inglés y trabaja legalmente mientras vives una experiencia educativa y cultural en uno de los países más seguros y acogedores del mundo. Para quienes quieren mejorar su inglés y adquirir experiencia laboral internacional.',
		'grupos'      => array(
			array(
				'titulo' => 'Beneficios',
				'items'  => array( 'Educación de alta calidad', 'Permiso de trabajo según el programa', 'Excelente calidad de vida' ),
			),
		),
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
$fis_faq_columnas = array_chunk( $fis_faqs, (int) ceil( count( $fis_faqs ) / 2 ), true );

$fis_hero_imagen     = get_theme_mod( 'fis_landing_hero_imagen' );
$fis_hero_estilo     = $fis_hero_imagen ? 'background-image:url(' . esc_url( $fis_hero_imagen ) . ')' : '';
$fis_programa_imagen = get_theme_mod( 'fis_landing_programa_imagen' );

foreach ( $fis_programas_tabs as &$fis_tab_ref ) {
	$fis_tab_imagen             = get_theme_mod( "fis_landing_programa_imagen_{$fis_tab_ref['id']}" ) ?: $fis_programa_imagen;
	$fis_tab_ref['foto_estilo'] = $fis_tab_imagen ? 'background-image:url(' . esc_url( $fis_tab_imagen ) . ')' : '';
}
unset( $fis_tab_ref );

$fis_galeria_fotos = array();
for ( $fis_gi = 1; $fis_gi <= 10; $fis_gi++ ) {
	$fis_galeria_url = get_theme_mod( "fis_landing_galeria_{$fis_gi}" );
	if ( $fis_galeria_url ) {
		$fis_galeria_fotos[] = $fis_galeria_url;
	}
}
$fis_galeria_total    = count( $fis_galeria_fotos );
$fis_galeria_visibles = array_slice( $fis_galeria_fotos, 0, 9 );
$fis_galeria_ocultas  = $fis_galeria_total - count( $fis_galeria_visibles );
$fis_galeria_columnas = $fis_galeria_visibles
	? array_chunk( $fis_galeria_visibles, (int) ceil( count( $fis_galeria_visibles ) / 3 ) )
	: array();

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

		<div class="razones__puntos" role="tablist" aria-label="Seleccionar razón">
			<?php foreach ( $fis_razones as $i => $razon ) : ?>
			<button type="button" class="razones__punto<?php echo 0 === $i ? ' is-activo' : ''; ?>" data-indice="<?php echo (int) $i; ?>" aria-label="Ver razón <?php echo esc_attr( $i + 1 ); ?>"></button>
			<?php endforeach; ?>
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
				<div class="programas__foto" aria-hidden="true"<?php echo $tab['foto_estilo'] ? ' style="' . esc_attr( $tab['foto_estilo'] ) . '"' : ''; ?>></div>
				<div class="programas__info">
					<p class="eyebrow">Programa <?php echo esc_html( $tab['numero'] ); ?></p>
					<h3><?php echo esc_html( $tab['titulo'] ); ?></h3>
					<p><?php echo esc_html( $tab['descripcion'] ); ?></p>

					<?php if ( $tab['grupos'] ) : ?>
					<div class="programas__columnas" style="grid-template-columns: repeat(<?php echo count( $tab['grupos'] ); ?>, minmax(0, 1fr));">
						<?php foreach ( $tab['grupos'] as $grupo ) : ?>
						<div>
							<p class="programas__columna-titulo"><?php echo esc_html( $grupo['titulo'] ); ?></p>
							<ul class="lista-check">
								<?php foreach ( $grupo['items'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<?php endforeach; ?>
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
					<p class="programas__ruta-codigo"<?php echo ! empty( $tab['ruta_destino_fs'] ) ? ' style="font-size:' . esc_attr( $tab['ruta_destino_fs'] ) . '"' : ''; ?>><?php echo esc_html( $tab['ruta_destino'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $tab['paises'] ) ) : $fis_varios_paises = count( $tab['paises'] ) > 1; ?>
					<div class="programas__ruta-paises<?php echo $fis_varios_paises ? ' programas__ruta-paises--varios' : ''; ?>" style="grid-template-columns: repeat(<?php echo $fis_varios_paises ? 3 : 1; ?>, minmax(0, 1fr));">
						<?php foreach ( $tab['paises'] as $pais ) : ?>
						<img class="programas__ruta-bandera" src="<?php echo esc_url( $pais['bandera'] ); ?>" alt="<?php echo esc_attr( $pais['pais'] ); ?>" loading="lazy">
						<?php endforeach; ?>
					</div>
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
		<div class="proceso__intro">
			<p class="eyebrow">Cómo funciona</p>
			<h2>¿Cómo es el proceso?</h2>
			<p class="section__lead">Cinco pasos claros, de la primera conversación al día del viaje.</p>
		</div>

		<div class="proceso__pasos-wrap">
			<svg class="proceso__linea" width="100%" height="60" viewBox="0 0 1240 60" preserveAspectRatio="none" aria-hidden="true">
				<path d="M120 30C250 -5 350 65 516 30S780 -5 930 30 1060 55 1120 30" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="2 10" stroke-linecap="round" />
			</svg>
			<ol class="proceso__pasos">
				<?php foreach ( $fis_pasos as $i => $paso ) : ?>
				<li class="proceso__paso<?php echo ( $i === count( $fis_pasos ) - 1 ) ? ' proceso__paso--destacado' : ''; ?>">
					<span class="proceso__numero"><?php echo (int) $i + 1; ?></span>
					<h3><?php echo esc_html( $paso['titulo'] ); ?></h3>
					<p><?php echo esc_html( $paso['texto'] ); ?></p>
				</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<section class="galeria section">
	<div class="wrap galeria__grid">
		<?php if ( $fis_galeria_visibles ) : ?>
		<div class="galeria__fotos" role="group" aria-label="Galería de fotos de participantes" data-fotos="<?php echo esc_attr( wp_json_encode( array_values( $fis_galeria_fotos ) ) ); ?>">
			<?php
			$fis_indice = 0;
			foreach ( $fis_galeria_columnas as $fis_columna ) :
				?>
			<div class="galeria__columna">
				<?php
				foreach ( $fis_columna as $fis_foto_url ) :
					$fis_es_ultima = ( $fis_indice === count( $fis_galeria_visibles ) - 1 );
					?>
				<a
					href="<?php echo esc_url( $fis_foto_url ); ?>"
					class="galeria__foto<?php echo $fis_es_ultima && $fis_galeria_ocultas > 0 ? ' galeria__foto--mas' : ''; ?>"
					data-indice="<?php echo (int) $fis_indice; ?>"
					aria-label="<?php echo esc_attr( sprintf( 'Ver foto %1$d de %2$d de la galería', $fis_indice + 1, $fis_galeria_total ) ); ?>"
				>
					<img
						src="<?php echo esc_url( $fis_foto_url ); ?>"
						alt="<?php echo esc_attr( sprintf( 'Foto %d de participantes de InterStudies en el extranjero', $fis_indice + 1 ) ); ?>"
						loading="lazy"
						decoding="async"
					>
					<?php if ( $fis_es_ultima && $fis_galeria_ocultas > 0 ) : ?>
					<span class="galeria__foto-overlay" aria-hidden="true">
						<span class="galeria__foto-overlay-num">+<?php echo (int) $fis_galeria_ocultas; ?></span>
						<span class="galeria__foto-overlay-texto">fotos más</span>
					</span>
					<?php endif; ?>
				</a>
					<?php
					++$fis_indice;
				endforeach;
				?>
			</div>
				<?php
			endforeach;
			?>
		</div>
		<?php endif; ?>
		<p class="galeria__lema">
			<span class="galeria__palabra galeria__palabra--1">Estudia.</span>
			<span class="galeria__palabra galeria__palabra--2">Trabaja.</span>
			<span class="galeria__palabra galeria__palabra--3">Viaja.</span>
			<span
				class="galeria__palabra galeria__palabra--4"
				<?php if ( $fis_galeria_fotos ) : ?>
				style="background-image:url(<?php echo esc_url( $fis_galeria_fotos[0] ); ?>)"
				<?php endif; ?>
			>Vive.</span>
		</p>
	</div>
</section>

<?php if ( $fis_galeria_fotos ) : ?>
<dialog class="galeria-modal">
	<button type="button" class="galeria-modal__cerrar" aria-label="Cerrar galería">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
	</button>
	<button type="button" class="galeria-modal__flecha galeria-modal__flecha--prev" aria-label="Foto anterior">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
	</button>
	<img class="galeria-modal__img" src="" alt="">
	<button type="button" class="galeria-modal__flecha galeria-modal__flecha--next" aria-label="Foto siguiente">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
	</button>
	<p class="galeria-modal__contador"></p>
</dialog>
<?php endif; ?>

<section class="faq section" id="faq">
	<span class="faq__marca" aria-hidden="true">?</span>
	<div class="wrap">
		<div class="faq__intro">
			<p class="eyebrow">Preguntas frecuentes</p>
			<h2>Lo que necesitas saber <span class="resalte">antes de irte</span></h2>
		</div>

		<div class="faq__lista">
			<?php foreach ( $fis_faq_columnas as $fis_faq_columna ) : ?>
			<div class="faq__columna">
				<?php foreach ( $fis_faq_columna as $i => $faq ) : ?>
				<details class="faq__item" name="faq-acordeon">
					<summary>
						<span class="faq__pregunta">
							<span class="faq__numero"><?php echo str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ); ?></span>
							<?php echo esc_html( $faq['pregunta'] ); ?>
						</span>
						<span class="faq__toggle" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
						</span>
					</summary>
					<p><?php echo esc_html( $faq['respuesta'] ); ?></p>
				</details>
				<?php endforeach; ?>
			</div>
			<?php endforeach; ?>
		</div>

		<div class="faq__cta">
			<span class="faq__cta-sombra" aria-hidden="true"></span>
			<div class="faq__cta-tarjeta">
				<div class="faq__cta-texto">
					<p class="eyebrow">¿Tu duda no está aquí?</p>
					<h3>Cuéntanos tu caso y te orientamos gratis.</h3>
					<a class="btn" href="<?php echo esc_url( fis_whatsapp_url( 'Hola, tengo una duda sobre los programas de InterStudies.' ) ); ?>" rel="noopener">Escríbenos por WhatsApp</a>
				</div>
				<div class="faq__cta-talon" aria-hidden="true"></div>
			</div>
		</div>
	</div>
</section>

<section class="asesoria section" id="formulario">
	<span class="asesoria__franja" aria-hidden="true"></span>
	<div class="wrap asesoria__grid">
		<div class="asesoria__texto">
			<p class="etiqueta">Asesoría gratuita</p>
			<h2>Tu próximo destino <span class="resalte">empieza aquí</span></h2>
			<p class="section__lead">Déjanos tus datos y uno de nuestros asesores se comunicará contigo.</p>
			<ol class="asesoria__pasos">
				<li>
					<span class="asesoria__numero">1</span>
					<span class="asesoria__paso-texto">
						<strong>Déjanos tus datos</strong>
						<span>Completa el formulario, solo toma un momento.</span>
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
		</div>

		<div class="asesoria__form">
			<?php $fis_estado_asesoria = isset( $_GET['asesoria'] ) ? sanitize_text_field( wp_unslash( $_GET['asesoria'] ) ) : ''; ?>
			<?php if ( 'ok' === $fis_estado_asesoria ) : ?>
			<p class="aviso aviso--ok" role="status">Gracias. Recibimos tus datos y un asesor te escribirá pronto.</p>
			<?php elseif ( 'error' === $fis_estado_asesoria ) : ?>
			<p class="aviso aviso--error" role="alert">No pudimos enviar el formulario. Revisa los datos e inténtalo de nuevo.</p>
			<?php endif; ?>

			<h3>Solicita tu asesoría gratuita</h3>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="fis-asesoria-form" data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="fis_asesoria">
				<input type="hidden" name="fis_ts" value="<?php echo esc_attr( time() ); ?>">
				<p class="campo-trampa" aria-hidden="true">
					<label for="fis_web">Sitio web</label>
					<input type="text" id="fis_web" name="fis_web" tabindex="-1" autocomplete="off">
				</p>
				<?php wp_nonce_field( 'fis_asesoria', 'fis_asesoria_nonce' ); ?>

				<div class="campo-fila">
					<p class="campo">
						<label for="fis_nombres">Nombre *</label>
						<input type="text" id="fis_nombres" name="fis_nombres" placeholder="Tu nombre" required>
						<span class="campo__error" id="fis_nombres_error" role="alert"></span>
					</p>
					<p class="campo">
						<label for="fis_apellidos">Apellidos *</label>
						<input type="text" id="fis_apellidos" name="fis_apellidos" placeholder="Tus apellidos" required>
						<span class="campo__error" id="fis_apellidos_error" role="alert"></span>
					</p>
				</div>

				<div class="campo-fila">
					<p class="campo">
						<label for="fis_celular">Celular / WhatsApp *</label>
						<input type="tel" id="fis_celular" name="fis_celular" placeholder="099 XXX XXXX" required>
						<span class="campo__error" id="fis_celular_error" role="alert"></span>
					</p>
					<p class="campo">
						<label for="fis_correo">Correo electrónico *</label>
						<input type="email" id="fis_correo" name="fis_correo" placeholder="tucorreo@ejemplo.com" required>
						<span class="campo__error" id="fis_correo_error" role="alert"></span>
					</p>
				</div>

				<p class="campo">
					<label for="fis_programa">Programa de interés *</label>
					<select id="fis_programa" name="fis_programa" required>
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
					<span class="campo__error" id="fis_programa_error" role="alert"></span>
				</p>

				<p class="campo">
					<label for="fis_mensaje">Cuéntanos un poco más (opcional)</label>
					<textarea id="fis_mensaje" name="fis_mensaje" rows="3" placeholder="¿Tienes alguna duda?"></textarea>
				</p>

				<p class="campo campo--check">
					<label>
						<input type="checkbox" id="fis_acepta" name="fis_acepta" value="1" required>
						Acepto que InterStudies me contacte. *
					</label>
					<span class="campo__error" id="fis_acepta_error" role="alert"></span>
				</p>

				<p class="campo__general-error" id="fis_general_error" role="alert"></p>

				<button type="submit" class="btn btn--ancho">
					Solicita tu asesoría gratuita
					<span class="btn__icono" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7Z"/></svg>
					</span>
				</button>
			</form>
		</div>
	</div>

	<dialog class="asesoria-modal" id="fis-asesoria-modal">
		<button type="button" class="asesoria-modal__cerrar" aria-label="Cerrar">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
		</button>
		<span class="asesoria-modal__icono" aria-hidden="true">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
		</span>
		<p class="asesoria-modal__titulo">Formulario enviado con éxito</p>
		<p class="asesoria-modal__texto">Recibimos tus datos. Un asesor te escribirá muy pronto por WhatsApp o correo.</p>
		<button type="button" class="btn asesoria-modal__boton">Entendido</button>
	</dialog>
</section>

<?php
get_footer();
