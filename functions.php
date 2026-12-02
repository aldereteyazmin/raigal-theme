<?php
/**
 * Funciones del tema RAIGAL.
 *
 * Acá se configura el tema, se cargan estilos y scripts, y se suman
 * los archivos de la carpeta /inc (cada uno resuelve una parte del sitio).
 *
 * @package raigal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RAIGAL_VERSION', '1.0.0' );
define( 'RAIGAL_DIR', get_template_directory() );
define( 'RAIGAL_URI', get_template_directory_uri() );

/**
 * Configuración básica del tema.
 */
function raigal_setup() {
	load_theme_textdomain( 'raigal', RAIGAL_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );

	// WooCommerce: tamaños de imagen de los productos.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_columns' => 4,
				'default_rows'    => 3,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );

	// Menús que se editan desde Apariencia > Menús.
	register_nav_menus(
		array(
			'principal'       => __( 'Menú principal (header)', 'raigal' ),
			'footer-tienda'   => __( 'Footer: columna Tienda', 'raigal' ),
			'footer-nosotros' => __( 'Footer: columna Nosotros', 'raigal' ),
		)
	);
}
add_action( 'after_setup_theme', 'raigal_setup' );

/**
 * Estilos y scripts.
 */
function raigal_assets() {
	$css = RAIGAL_DIR . '/assets/css/main.css';
	$js  = RAIGAL_DIR . '/assets/js/main.js';

	wp_enqueue_style( 'raigal-main', RAIGAL_URI . '/assets/css/main.css', array(), RAIGAL_VERSION . '.' . filemtime( $css ) );

	wp_enqueue_script( 'raigal-main', RAIGAL_URI . '/assets/js/main.js', array(), RAIGAL_VERSION . '.' . filemtime( $js ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	wp_localize_script(
		'raigal-main',
		'RAIGAL',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( 'raigal_filtro' ),
			'addToCartUrl' => class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( 'add_to_cart' ) : '',
			'cartUrl'      => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
			'i18n'         => array(
				'agregado'  => __( 'Agregado al carrito', 'raigal' ),
				'verCarrito' => __( 'Ver carrito', 'raigal' ),
				'error'     => __( 'No se pudo agregar. Probá de nuevo.', 'raigal' ),
				'vacio'     => __( 'No hay productos en esta categoría todavía.', 'raigal' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'raigal_assets' );

/**
 * Precarga de las tipografías principales (mejora la primera carga).
 */
function raigal_preload_fonts() {
	foreach ( array( 'bree-serif-400', 'dm-sans-400', 'dm-sans-500' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( RAIGAL_URI . '/assets/fonts/' . $font . '.woff2' ) );
	}
}
add_action( 'wp_head', 'raigal_preload_fonts', 1 );

require RAIGAL_DIR . '/inc/template-tags.php';
require RAIGAL_DIR . '/inc/customizer.php';
require RAIGAL_DIR . '/inc/formularios.php';

if ( class_exists( 'WooCommerce' ) ) {
	require RAIGAL_DIR . '/inc/woocommerce.php';
	require RAIGAL_DIR . '/inc/ajax-productos.php';
	require RAIGAL_DIR . '/inc/combos.php';
}
