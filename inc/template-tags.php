<?php
/**
 * Funciones de ayuda para las plantillas.
 *
 * @package raigal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Imprime un ícono SVG de assets/icons (heredan el color del texto).
 *
 * @param string $name  Nombre del archivo sin .svg.
 * @param string $class Clase CSS opcional.
 */
function raigal_icon( $name, $class = '' ) {
	echo raigal_get_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG propio del tema.
}

/**
 * Devuelve el SVG como texto.
 *
 * @param string $name  Nombre del archivo sin .svg.
 * @param string $class Clase CSS opcional.
 * @return string
 */
function raigal_get_icon( $name, $class = '' ) {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = RAIGAL_DIR . '/assets/icons/' . sanitize_file_name( $name ) . '.svg';
		$cache[ $name ] = file_exists( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	$svg = $cache[ $name ];
	$cls = trim( 'icon icon-' . $name . ' ' . $class );
	return str_replace( '<svg ', '<svg class="' . esc_attr( $cls ) . '" focusable="false" ', $svg );
}

/**
 * URL de una imagen del tema (assets/img).
 *
 * @param string $file Nombre del archivo.
 * @return string
 */
function raigal_img( $file ) {
	return RAIGAL_URI . '/assets/img/' . $file;
}

/**
 * Logo de RAIGAL (sol + palabra). $variante: 'horizontal' (header) o 'vertical' (footer).
 *
 * @param string $variante Disposición del logo.
 */
function raigal_logo( $variante = 'horizontal' ) {
	printf(
		'<a class="logo logo--%1$s" href="%2$s" rel="home" aria-label="%3$s">%4$s%5$s</a>',
		esc_attr( $variante ),
		esc_url( home_url( '/' ) ),
		esc_attr__( 'RAIGAL, ir al inicio', 'raigal' ),
		raigal_get_icon( 'sol', 'logo__sol' ), // phpcs:ignore
		raigal_get_icon( 'raigal-wordmark', 'logo__palabra' ) // phpcs:ignore
	);
}

/**
 * Título de sección con líneas a los costados (como en el diseño).
 *
 * @param string $texto Título.
 * @param string $tag   Etiqueta HTML.
 * @param string $id    ID opcional del título.
 */
function raigal_titulo_seccion( $texto, $tag = 'h2', $id = '' ) {
	// Los títulos largos ocupan todo el ancho del celular: ahí se ocultan las líneas.
	$largo = mb_strlen( $texto ) > 18 ? ' titulo-seccion--largo' : '';
	printf(
		'<%1$s class="titulo-seccion%4$s"%3$s><span>%2$s</span></%1$s>',
		tag_escape( $tag ),
		esc_html( $texto ),
		$id ? ' id="' . esc_attr( $id ) . '"' : '',
		esc_attr( $largo )
	);
}

/**
 * Enlace de una página por su slug (con alternativa si no existe).
 *
 * @param string $slug Slug de la página.
 * @return string
 */
function raigal_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Enlace de una categoría de producto por slug.
 *
 * @param string $slug Slug de la categoría.
 * @return string
 */
function raigal_cat_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return home_url( '/#productos' );
}

/**
 * Menú por defecto si todavía no se armó en Apariencia > Menús.
 *
 * @param array $args Argumentos de wp_nav_menu.
 */
function raigal_menu_fallback( $args ) {
	$location = isset( $args['theme_location'] ) ? $args['theme_location'] : 'principal';
	$items    = array(
		'principal'       => array(
			__( 'Tienda', 'raigal' )           => home_url( '/#productos' ),
			__( 'Nuestra historia', 'raigal' ) => raigal_page_url( 'nuestra-historia' ),
			__( 'El mate', 'raigal' )          => raigal_page_url( 'el-mate' ),
		),
		'footer-tienda'   => array(
			__( 'Yerba', 'raigal' )      => raigal_cat_url( 'yerba' ),
			__( 'Accesorios', 'raigal' ) => raigal_cat_url( 'accesorios' ),
			__( 'Combos', 'raigal' )     => home_url( '/#combos' ),
		),
		'footer-nosotros' => array(
			__( 'Nuestra historia', 'raigal' ) => raigal_page_url( 'nuestra-historia' ),
			__( 'El mate', 'raigal' )          => raigal_page_url( 'el-mate' ),
			__( 'Contacto', 'raigal' )         => raigal_page_url( 'contacto' ),
		),
	);
	$lista = isset( $items[ $location ] ) ? $items[ $location ] : array();
	echo '<ul class="' . esc_attr( isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu' ) . '">';
	foreach ( $lista as $label => $url ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
