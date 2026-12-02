<?php
/**
 * Filtro de productos por AJAX (sección "Nuestros productos" de la home).
 *
 * El JavaScript (assets/js/main.js) manda la categoría elegida a admin-ajax.php
 * con la acción "raigal_filtrar"; acá se buscan los productos y se devuelven
 * las cards ya armadas en HTML, sin recargar la página.
 *
 * @package raigal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Consulta de productos para la grilla.
 *
 * @param string $categoria Slug de la categoría o "todo".
 * @param int    $cantidad  Máximo de productos.
 * @return WP_Query
 */
function raigal_query_productos( $categoria = 'todo', $cantidad = 8 ) {
	$tax_query = array(
		array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => array( 'exclude-from-catalog' ),
			'operator' => 'NOT IN',
		),
	);

	if ( 'todo' === $categoria ) {
		// En "Todo" no se muestran los combos: tienen su propia sección.
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => array( 'combos' ),
			'operator' => 'NOT IN',
		);
	} else {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => array( $categoria ),
		);
	}

	return new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $cantidad,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'tax_query'      => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery
			'no_found_rows'  => true,
		)
	);
}

/**
 * Imprime la grilla de cards.
 *
 * @param string $categoria Slug de la categoría o "todo".
 */
function raigal_grilla_productos( $categoria = 'todo' ) {
	$q = raigal_query_productos( $categoria );
	if ( ! $q->have_posts() ) {
		echo '<p class="grilla-vacia">' . esc_html__( 'No hay productos en esta categoría todavía.', 'raigal' ) . '</p>';
		return;
	}
	while ( $q->have_posts() ) {
		$q->the_post();
		raigal_card_producto( wc_get_product( get_the_ID() ) );
	}
	wp_reset_postdata();
}

/**
 * Respuesta AJAX.
 */
function raigal_ajax_filtrar() {
	check_ajax_referer( 'raigal_filtro', 'nonce' );

	$validas   = array_keys( raigal_categorias_filtro() );
	$categoria = isset( $_POST['cat'] ) ? sanitize_title( wp_unslash( $_POST['cat'] ) ) : 'todo';
	if ( ! in_array( $categoria, $validas, true ) ) {
		$categoria = 'todo';
	}

	ob_start();
	raigal_grilla_productos( $categoria );
	wp_send_json_success(
		array(
			'cat'  => $categoria,
			'html' => ob_get_clean(),
		)
	);
}
add_action( 'wp_ajax_raigal_filtrar', 'raigal_ajax_filtrar' );
add_action( 'wp_ajax_nopriv_raigal_filtrar', 'raigal_ajax_filtrar' );
