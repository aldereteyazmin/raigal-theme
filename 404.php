<?php
/**
 * Página no encontrada.
 *
 * @package raigal
 */

get_header();
?>
<section class="cabecera-pagina">
	<?php raigal_icon( 'sol', 'cabecera-pagina__sol' ); ?>
	<h1 class="cabecera-pagina__titulo"><?php esc_html_e( 'Esta página se fue a cebar', 'raigal' ); ?></h1>
	<p class="cabecera-pagina__bajada"><?php esc_html_e( 'No encontramos lo que buscabas, pero la ronda sigue.', 'raigal' ); ?></p>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/#productos' ) ); ?>"><?php esc_html_e( 'Ir a la tienda', 'raigal' ); ?></a></p>
</section>
<?php
get_footer();
