<?php
/**
 * Plantilla de respaldo.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap section">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1>No encontramos lo que buscabas</h1>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio</a></p>
	<?php endif; ?>
</div>
<?php
get_footer();
