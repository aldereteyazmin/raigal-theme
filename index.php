<?php
/**
 * Plantilla general (entradas, búsquedas y cualquier caso no cubierto).
 *
 * @package raigal
 */

get_header();
?>
<section class="cabecera-pagina cabecera-pagina--chica">
	<h1 class="cabecera-pagina__titulo">
		<?php
		if ( is_search() ) {
			/* translators: %s: búsqueda */
			printf( esc_html__( 'Resultados para “%s”', 'raigal' ), esc_html( get_search_query() ) );
		} elseif ( is_archive() ) {
			the_archive_title();
		} else {
			esc_html_e( 'Novedades', 'raigal' );
		}
		?>
	</h1>
</section>

<div class="pagina pagina--generica">
	<?php if ( have_posts() ) : ?>
		<div class="lista-entradas">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'entrada' ); ?>>
					<h2 class="entrada__titulo"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="contenido-editor"><?php is_singular() ? the_content() : the_excerpt(); ?></div>
				</article>
				<?php
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="grilla-vacia"><?php esc_html_e( 'No encontramos nada por acá.', 'raigal' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
