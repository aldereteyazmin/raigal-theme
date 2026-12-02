<?php
/**
 * Plantilla de WooCommerce: categorías, búsqueda de productos y ficha de producto.
 *
 * @package raigal
 */

get_header();

if ( is_singular( 'product' ) ) :
	?>
	<div class="pagina pagina--producto">
		<?php woocommerce_breadcrumb(); ?>
		<?php woocommerce_content(); ?>
	</div>
	<?php
else :
	$termino = get_queried_object();
	$activa  = ( $termino instanceof WP_Term && 'product_cat' === $termino->taxonomy ) ? $termino->slug : 'todo';
	?>
	<section class="cabecera-pagina">
		<?php raigal_icon( 'sol', 'cabecera-pagina__sol' ); ?>
		<h1 class="cabecera-pagina__titulo">
			<?php
			if ( is_search() ) {
				/* translators: %s: búsqueda */
				printf( esc_html__( 'Resultados para “%s”', 'raigal' ), esc_html( get_search_query() ) );
			} else {
				woocommerce_page_title();
			}
			?>
		</h1>
		<?php if ( $termino instanceof WP_Term && $termino->description ) : ?>
			<p class="cabecera-pagina__bajada"><?php echo esc_html( $termino->description ); ?></p>
		<?php endif; ?>
	</section>

	<div class="pagina pagina--tienda">
		<?php raigal_filtros( $activa ); ?>

		<?php if ( have_posts() ) : ?>
			<div class="grilla-productos">
				<?php
				while ( have_posts() ) :
					the_post();
					raigal_card_producto( wc_get_product( get_the_ID() ) );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => __( 'Anterior', 'raigal' ),
					'next_text' => __( 'Siguiente', 'raigal' ),
				)
			);
			?>
		<?php else : ?>
			<p class="grilla-vacia"><?php esc_html_e( 'No encontramos productos. Probá con otra búsqueda o categoría.', 'raigal' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
endif;

get_footer();
