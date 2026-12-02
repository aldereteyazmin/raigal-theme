<?php
/**
 * Ajustes de WooCommerce para el tema.
 *
 * @package raigal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Sin barra lateral de WooCommerce: el tema usa todo el ancho.
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

// Los envoltorios de contenido los pone woocommerce.php del tema.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

/**
 * Productos por página en la tienda y categorías.
 */
add_filter(
	'loop_shop_per_page',
	function () {
		return 12;
	}
);

/**
 * Productos relacionados: 4 en una fila.
 */
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

/**
 * Texto corto debajo del nombre (ej. "1 kg", "Virola de alpaca").
 * Sale de la "Descripción corta" del producto.
 *
 * @param WC_Product $product Producto.
 * @return string
 */
function raigal_detalle_producto( $product ) {
	return trim( wp_strip_all_tags( $product->get_short_description() ) );
}

/**
 * Card de producto (home, tienda, categorías y respuestas AJAX).
 *
 * @param WC_Product $product Producto.
 */
function raigal_card_producto( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$link    = $product->get_permalink();
	$nombre  = $product->get_name();
	$detalle = raigal_detalle_producto( $product );
	$imagen  = $product->get_image(
		'woocommerce_thumbnail',
		array(
			'class'   => 'card-producto__foto',
			'loading' => 'lazy',
			'alt'     => $nombre,
		)
	);
	?>
	<article class="card-producto">
		<a class="card-producto__img" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo $imagen; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="etiqueta"><?php esc_html_e( 'Oferta', 'raigal' ); ?></span>
			<?php endif; ?>
		</a>
		<div class="card-producto__info">
			<h3 class="card-producto__titulo"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $nombre ); ?></a></h3>
			<?php if ( $detalle ) : ?>
				<p class="card-producto__detalle"><?php echo esc_html( $detalle ); ?></p>
			<?php endif; ?>
			<div class="card-producto__pie">
				<span class="card-producto__precio"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				<?php raigal_boton_carrito( $product ); ?>
			</div>
		</div>
	</article>
	<?php
}

/**
 * Botón redondo de carrito. Si el producto se puede comprar directo, agrega por AJAX;
 * si no (variable, sin stock), lleva a la página del producto.
 *
 * @param WC_Product $product Producto.
 */
function raigal_boton_carrito( $product ) {
	$label = sprintf( /* translators: %s: producto */ __( 'Agregar %s al carrito', 'raigal' ), $product->get_name() );
	if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		printf(
			'<a href="%1$s" class="btn-carrito js-agregar" data-product-id="%2$d" rel="nofollow" aria-label="%3$s">%4$s</a>',
			esc_url( $product->add_to_cart_url() ),
			absint( $product->get_id() ),
			esc_attr( $label ),
			raigal_get_icon( 'carrito' ) // phpcs:ignore
		);
	} else {
		printf(
			'<a href="%1$s" class="btn-carrito" aria-label="%2$s">%3$s</a>',
			esc_url( $product->get_permalink() ),
			esc_attr( sprintf( /* translators: %s: producto */ __( 'Ver %s', 'raigal' ), $product->get_name() ) ),
			raigal_get_icon( 'carrito' ) // phpcs:ignore
		);
	}
}

/**
 * Contador del carrito del header.
 *
 * @return string
 */
function raigal_contador_carrito() {
	$n = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	return sprintf(
		'<span class="contador-carrito%s" data-cantidad="%d">%s</span>',
		$n ? '' : ' is-vacio',
		$n,
		$n ? esc_html( $n ) : ''
	);
}

/**
 * Actualiza el contador cuando se agrega algo por AJAX.
 *
 * @param array $fragments Fragmentos.
 * @return array
 */
function raigal_fragmento_carrito( $fragments ) {
	$fragments['span.contador-carrito'] = raigal_contador_carrito();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'raigal_fragmento_carrito' );

/**
 * Categorías del filtro (las de la home y la tienda).
 *
 * @return array slug => nombre
 */
function raigal_categorias_filtro() {
	return array(
		'todo'       => __( 'Todo', 'raigal' ),
		'yerba'      => __( 'Yerba', 'raigal' ),
		'mates'      => __( 'Mates', 'raigal' ),
		'termos'     => __( 'Termos', 'raigal' ),
		'bombillas'  => __( 'Bombillas', 'raigal' ),
		'accesorios' => __( 'Accesorios', 'raigal' ),
	);
}

/**
 * Botones de filtro. En la home filtran por AJAX; sin JavaScript, son links normales.
 *
 * @param string $activa Slug activo.
 */
function raigal_filtros( $activa = 'todo' ) {
	echo '<div class="filtros" role="group" aria-label="' . esc_attr__( 'Filtrar productos por categoría', 'raigal' ) . '">';
	foreach ( raigal_categorias_filtro() as $slug => $nombre ) {
		$url = 'todo' === $slug ? home_url( '/#productos' ) : raigal_cat_url( $slug );
		printf(
			'<a class="filtro%1$s" href="%2$s" data-cat="%3$s" aria-pressed="%4$s">%5$s</a>',
			$slug === $activa ? ' is-activo' : '',
			esc_url( $url ),
			esc_attr( $slug ),
			$slug === $activa ? 'true' : 'false',
			esc_html( $nombre )
		);
	}
	echo '</div>';
}

/**
 * El botón "Volver a la tienda" del carrito vacío lleva a los productos de la home.
 */
add_filter(
	'woocommerce_return_to_shop_redirect',
	function () {
		return home_url( '/#productos' );
	}
);

/**
 * La página "Tienda" de WooCommerce lleva a la sección de productos de la home,
 * porque la home es la tienda del sitio.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_shop() && ! is_search() && ! isset( $_GET['orderby'] ) && ! is_paged() ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/#productos' ) );
			exit;
		}
	}
);

/**
 * Tienda de práctica: el checkout no pide método de pago.
 * Al tocar "Realizar el pedido", WooCommerce registra el pedido directamente
 * (queda "Procesando" en WooCommerce > Pedidos) y muestra la página de confirmación.
 * Para cobrar de verdad, se borran estas dos líneas y se activa un método en
 * WooCommerce > Ajustes > Pagos.
 */
add_filter( 'woocommerce_cart_needs_payment', '__return_false' );
add_filter( 'woocommerce_order_needs_payment', '__return_false' );
