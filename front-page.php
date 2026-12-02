<?php
/**
 * Home / Tienda (página dinámica).
 *
 * - "Todo para tu mate": accesos a las categorías.
 * - "Nuestros productos": se cargan desde WooCommerce y se filtran por AJAX.
 * - "Combos para compartir": productos de la categoría Combos.
 *
 * @package raigal
 */

get_header();

$beneficios = array(
	'envios'        => __( 'Envíos a todo el país', 'raigal' ),
	'compra-segura' => __( 'Compra segura', 'raigal' ),
	'pago'          => __( 'Pagá como quieras', 'raigal' ),
	'atencion'      => __( 'Atención personalizada', 'raigal' ),
);

$categorias = array(
	'yerba'      => __( 'Yerba', 'raigal' ),
	'mates'      => __( 'Mates', 'raigal' ),
	'termos'     => __( 'Termos', 'raigal' ),
	'bombillas'  => __( 'Bombillas', 'raigal' ),
	'accesorios' => __( 'Accesorios', 'raigal' ),
	'combos'     => __( 'Combos', 'raigal' ),
);
?>

<section class="hero hero--home">
	<img class="hero__fondo" data-parallax="hero" src="<?php echo esc_url( raigal_img( 'hero-home.webp' ) ); ?>" alt="" width="1920" height="900" fetchpriority="high">
	<div class="hero__texto">
		<h1 class="hero__titulo"><?php esc_html_e( 'Tradición que se comparte', 'raigal' ); ?></h1>
		<p class="hero__bajada"><?php esc_html_e( 'Yerba, mate y todo lo que necesitas para tu ronda', 'raigal' ); ?></p>
		<a class="btn btn--claro" href="#productos"><?php esc_html_e( 'Ver tienda', 'raigal' ); ?> <?php raigal_icon( 'flecha' ); ?></a>
	</div>
</section>

<section class="beneficios" aria-label="<?php esc_attr_e( 'Beneficios', 'raigal' ); ?>">
	<ul class="beneficios__lista">
		<?php foreach ( $beneficios as $icono => $texto ) : ?>
			<li class="beneficio">
				<?php raigal_icon( $icono, 'beneficio__icono' ); ?>
				<span><?php echo esc_html( $texto ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>

<section class="seccion categorias" aria-labelledby="titulo-categorias">
	<?php raigal_icon( 'sol', 'seccion__sol' ); ?>
	<?php raigal_titulo_seccion( __( 'Todo para tu mate', 'raigal' ), 'h2', 'titulo-categorias' ); ?>
	<div class="carrusel js-carrusel">
		<button class="carrusel__flecha carrusel__flecha--prev" type="button" aria-label="<?php esc_attr_e( 'Ver categorías anteriores', 'raigal' ); ?>" aria-controls="lista-categorias" disabled>
			<?php raigal_icon( 'flecha' ); ?>
		</button>
		<ul class="categorias__lista" id="lista-categorias">
			<?php foreach ( $categorias as $slug => $nombre ) : ?>
				<li>
					<a class="categoria js-categoria" href="<?php echo esc_url( 'combos' === $slug ? '#combos' : raigal_cat_url( $slug ) ); ?>" data-cat="<?php echo esc_attr( $slug ); ?>">
						<img src="<?php echo esc_url( raigal_img( 'cat-' . $slug . '.webp' ) ); ?>" alt="" width="420" height="420" loading="lazy">
						<span><?php echo esc_html( $nombre ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<button class="carrusel__flecha carrusel__flecha--next" type="button" aria-label="<?php esc_attr_e( 'Ver más categorías', 'raigal' ); ?>" aria-controls="lista-categorias">
			<?php raigal_icon( 'flecha' ); ?>
		</button>
	</div>
</section>

<section class="seccion productos" id="productos" aria-labelledby="titulo-productos">
	<?php raigal_titulo_seccion( __( 'Nuestros productos', 'raigal' ), 'h2', 'titulo-productos' ); ?>
	<?php if ( function_exists( 'raigal_filtros' ) ) : ?>
		<?php raigal_filtros( 'todo' ); ?>
		<div class="grilla-productos js-grilla" aria-live="polite">
			<?php raigal_grilla_productos( 'todo' ); ?>
		</div>
	<?php else : ?>
		<p class="grilla-vacia"><?php esc_html_e( 'Activá WooCommerce para ver los productos.', 'raigal' ); ?></p>
	<?php endif; ?>
</section>

<div class="banner" role="presentation">
	<img data-parallax src="<?php echo esc_url( raigal_img( 'banner-mate-campo.webp' ) ); ?>" alt="" width="1920" height="853" loading="lazy">
</div>

<?php if ( function_exists( 'raigal_combos' ) ) : ?>
	<?php $combos = raigal_combos( 3 ); ?>
	<?php if ( $combos ) : ?>
		<section class="seccion combos" id="combos" aria-labelledby="titulo-combos">
			<?php raigal_titulo_seccion( __( 'Combos para compartir', 'raigal' ), 'h2', 'titulo-combos' ); ?>
			<div class="grilla-combos">
				<?php
				foreach ( $combos as $combo ) {
					raigal_card_combo( $combo );
				}
				?>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>

<section class="newsletter" id="newsletter" aria-labelledby="titulo-newsletter">
	<h2 class="newsletter__titulo" id="titulo-newsletter"><?php esc_html_e( 'Sumate a la ronda', 'raigal' ); ?></h2>
	<p class="newsletter__bajada"><?php esc_html_e( 'Recibí novedades, ofertas y recetas para tu mate.', 'raigal' ); ?></p>
	<?php
	raigal_aviso(
		array(
			'suscripto'      => __( '¡Listo! Ya sos parte de la ronda.', 'raigal' ),
			'email-invalido' => __( 'Revisá el email: parece que no es válido.', 'raigal' ),
			'error'          => __( 'Algo salió mal. Probá de nuevo.', 'raigal' ),
		)
	);
	?>
	<form class="newsletter__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="raigal_newsletter">
		<?php wp_nonce_field( 'raigal_newsletter', 'raigal_nonce' ); ?>
		<label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Tu email', 'raigal' ); ?></label>
		<input type="email" id="newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Tu email', 'raigal' ); ?>" required autocomplete="email">
		<button class="btn" type="submit"><?php esc_html_e( 'Suscribirme', 'raigal' ); ?></button>
	</form>
</section>

<?php
get_footer();
