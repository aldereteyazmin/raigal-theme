<?php
/**
 * Páginas comunes (Carrito, Finalizar compra, Mi cuenta y cualquier página nueva).
 *
 * @package raigal
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="cabecera-pagina cabecera-pagina--chica">
		<?php the_title( '<h1 class="cabecera-pagina__titulo">', '</h1>' ); ?>
	</section>

	<div class="pagina pagina--generica">
		<div class="contenido-editor">
			<?php the_content(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
