<?php
/**
 * Combos: productos de la categoría "Combos" que agrupan otros productos.
 *
 * En el producto, pestaña "Productos vinculados", aparece el campo
 * "Productos incluidos en el combo". Con eso la card muestra las fotos
 * de lo que trae. El ahorro se calcula solo: precio normal − precio rebajado.
 *
 * @package raigal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Campo en el panel del producto.
 */
function raigal_campo_combo() {
	global $post;
	$ids = array_filter( array_map( 'absint', (array) get_post_meta( $post->ID, '_raigal_incluye', true ) ) );
	?>
	<div class="options_group">
		<p class="form-field">
			<label for="raigal_incluye"><?php esc_html_e( 'Productos incluidos en el combo', 'raigal' ); ?></label>
			<select class="wc-product-search" multiple="multiple" style="width: 50%;" id="raigal_incluye" name="raigal_incluye[]"
				data-placeholder="<?php esc_attr_e( 'Buscar un producto…', 'raigal' ); ?>"
				data-action="woocommerce_json_search_products" data-exclude="<?php echo absint( $post->ID ); ?>">
				<?php
				foreach ( $ids as $id ) {
					$p = wc_get_product( $id );
					if ( $p ) {
						printf( '<option value="%d" selected="selected">%s</option>', absint( $id ), esc_html( wp_strip_all_tags( $p->get_formatted_name() ) ) );
					}
				}
				?>
			</select>
			<?php echo wc_help_tip( __( 'Solo para combos: las fotos de estos productos se muestran en la card del combo.', 'raigal' ) ); // phpcs:ignore ?>
		</p>
	</div>
	<?php
}
add_action( 'woocommerce_product_options_related', 'raigal_campo_combo' );

/**
 * Guarda el campo.
 *
 * @param int $post_id ID del producto.
 */
function raigal_guardar_combo( $post_id ) {
	// WooCommerce ya verificó el nonce del formulario del producto.
	$ids = isset( $_POST['raigal_incluye'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['raigal_incluye'] ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
	update_post_meta( $post_id, '_raigal_incluye', array_values( array_filter( $ids ) ) );
}
add_action( 'woocommerce_process_product_meta', 'raigal_guardar_combo' );

/**
 * Productos incluidos en un combo.
 *
 * @param WC_Product $combo Combo.
 * @return WC_Product[]
 */
function raigal_items_combo( $combo ) {
	$ids = array_filter( array_map( 'absint', (array) $combo->get_meta( '_raigal_incluye' ) ) );
	return array_values( array_filter( array_map( 'wc_get_product', $ids ) ) );
}

/**
 * Card de combo (versión mejorada de la del diseño).
 *
 * @param WC_Product $combo Combo.
 */
function raigal_card_combo( $combo ) {
	$items   = raigal_items_combo( $combo );
	$normal  = (float) $combo->get_regular_price();
	$precio  = (float) $combo->get_price();
	$ahorro  = $normal > $precio ? $normal - $precio : 0;
	$porc    = $ahorro && $normal ? round( $ahorro * 100 / $normal ) : 0;
	$detalle = raigal_detalle_producto( $combo );
	?>
	<article class="card-combo">
		<a class="card-combo__fotos" href="<?php echo esc_url( $combo->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( $items ) : ?>
				<?php foreach ( $items as $i => $item ) : ?>
					<?php if ( $i ) : ?>
						<span class="card-combo__mas">+</span>
					<?php endif; ?>
					<span class="card-combo__item"><?php echo $item->get_image( 'woocommerce_gallery_thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore ?></span>
				<?php endforeach; ?>
			<?php else : ?>
				<?php echo $combo->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore ?>
			<?php endif; ?>
			<?php if ( $porc ) : ?>
				<span class="etiqueta etiqueta--combo">-<?php echo esc_html( $porc ); ?>%</span>
			<?php endif; ?>
		</a>

		<div class="card-combo__info">
			<h3 class="card-combo__titulo"><a href="<?php echo esc_url( $combo->get_permalink() ); ?>"><?php echo esc_html( $combo->get_name() ); ?></a></h3>
			<?php if ( $detalle ) : ?>
				<p class="card-combo__detalle"><?php echo esc_html( $detalle ); ?></p>
			<?php endif; ?>

			<?php if ( $ahorro ) : ?>
				<p class="card-combo__ahorro">
					<?php
					/* translators: %s: monto ahorrado */
					printf( esc_html__( 'Ahorrás %s', 'raigal' ), wp_kses_post( wc_price( $ahorro ) ) );
					?>
				</p>
			<?php endif; ?>

			<p class="card-combo__precio">
				<strong><?php echo wp_kses_post( wc_price( $precio ) ); ?></strong>
				<?php if ( $ahorro ) : ?>
					<del aria-label="<?php esc_attr_e( 'Precio sin combo', 'raigal' ); ?>"><?php echo wp_kses_post( wc_price( $normal ) ); ?></del>
				<?php endif; ?>
			</p>

			<?php if ( $combo->is_purchasable() && $combo->is_in_stock() ) : ?>
				<a href="<?php echo esc_url( $combo->add_to_cart_url() ); ?>" class="btn btn--bloque js-agregar" data-product-id="<?php echo absint( $combo->get_id() ); ?>" rel="nofollow">
					<?php esc_html_e( 'Agregar combo', 'raigal' ); ?>
				</a>
			<?php else : ?>
				<span class="btn btn--bloque is-desactivado"><?php esc_html_e( 'Sin stock', 'raigal' ); ?></span>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Combos para la home.
 *
 * @param int $cantidad Cantidad de combos.
 * @return WC_Product[]
 */
function raigal_combos( $cantidad = 3 ) {
	return wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => $cantidad,
			'category' => array( 'combos' ),
			'orderby'  => 'menu_order',
			'order'    => 'ASC',
		)
	);
}
