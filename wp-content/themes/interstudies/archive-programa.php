<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ist_usados = array();
foreach ( $wp_query->posts as $ist_p ) {
	$ist_usados = array_merge( $ist_usados, (array) ( ist_meta( 'ist_filtros', $ist_p->ID ) ?: array() ) );
}
$ist_filtros = function_exists( 'ist_filtros' ) ? array_intersect_key( ist_filtros(), array_flip( $ist_usados ) ) : array();
?>
<section class="section portada">
	<div class="wrap">
		<div class="cabecera">
			<h1><?php echo esc_html( ist_general( 'programas_titulo' ) ); ?></h1>
			<p class="lead"><?php echo esc_html( ist_general( 'programas_texto' ) ); ?></p>
		</div>
		<?php if ( $ist_filtros ) : ?>
			<div class="filtro" role="group" aria-label="Filtrar programas">
				<button type="button" aria-pressed="true" data-filtro="">Todos</button>
				<?php foreach ( $ist_filtros as $ist_clave => $ist_texto ) : ?>
					<button type="button" aria-pressed="false" data-filtro="<?php echo esc_attr( $ist_clave ); ?>"><?php echo esc_html( $ist_texto ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php ist_opciones( array_map( 'ist_opcion_programa', $wp_query->posts ), false ); ?>
	</div>
</section>
<?php
ist_seccion_asesoria();
get_footer();
