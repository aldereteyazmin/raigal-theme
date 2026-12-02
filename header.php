<?php
/**
 * Header: es el mismo en todas las páginas.
 *
 * @package raigal
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url( raigal_img( 'favicon.png' ) ); ?>">
	<script>
		// Animaciones de entrada: si main.js no carga en 3 s, se muestra todo igual.
		document.documentElement.classList.add( 'js-anim' );
		setTimeout( function () { if ( ! window.RAIGAL_ANIM ) { document.documentElement.classList.remove( 'js-anim' ); } }, 3000 );
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="saltar" href="#contenido"><?php esc_html_e( 'Saltar al contenido', 'raigal' ); ?></a>

<header class="header">
	<div class="header__barra">
		<?php raigal_logo( 'horizontal' ); ?>

		<nav class="nav" id="nav-principal" aria-label="<?php esc_attr_e( 'Menú principal', 'raigal' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'principal',
					'container'      => false,
					'menu_class'     => 'nav__lista',
					'depth'          => 1,
					'fallback_cb'    => 'raigal_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header__acciones">
			<button class="header__icono js-buscar" type="button" aria-expanded="false" aria-controls="buscador" aria-label="<?php esc_attr_e( 'Buscar productos', 'raigal' ); ?>">
				<?php raigal_icon( 'buscar' ); ?>
			</button>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="header__icono" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'Mi cuenta', 'raigal' ); ?>">
					<?php raigal_icon( 'usuario' ); ?>
				</a>
				<a class="header__icono header__carrito" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Carrito', 'raigal' ); ?>">
					<?php raigal_icon( 'carrito' ); ?>
					<?php echo raigal_contador_carrito(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
			<?php endif; ?>
			<button class="header__icono header__hamburguesa js-menu" type="button" aria-expanded="false" aria-controls="nav-principal" aria-label="<?php esc_attr_e( 'Abrir menú', 'raigal' ); ?>">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

	<div class="buscador" id="buscador" hidden>
		<form class="buscador__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="buscador-campo"><?php esc_html_e( 'Buscar productos', 'raigal' ); ?></label>
			<input type="search" id="buscador-campo" name="s" placeholder="<?php esc_attr_e( 'Buscá yerba, mates, termos…', 'raigal' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<input type="hidden" name="post_type" value="product">
			<button class="btn" type="submit"><?php esc_html_e( 'Buscar', 'raigal' ); ?></button>
		</form>
	</div>
</header>

<main id="contenido" class="contenido">
