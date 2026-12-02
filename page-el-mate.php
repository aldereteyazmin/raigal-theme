<?php
/**
 * Página estática "El mate" (slug: el-mate).
 *
 * @package raigal
 */

get_header();

// Cada paso en dos renglones, como en el diseño (en celular se juntan).
$pasos = array(
	array( __( 'Llená el mate con yerba', 'raigal' ), __( 'hasta 3/4 de su capacidad.', 'raigal' ) ),
	array( __( 'Tapá la boca del mate con', 'raigal' ), __( 'tu mano y agitalo suavemente.', 'raigal' ) ),
	array( __( 'Incliná el mate y volcá un poco', 'raigal' ), __( 'de agua tibia en un costado.', 'raigal' ) ),
	array( __( 'Dejá reposar unos segundos', 'raigal' ), __( 'y agregá agua caliente.', 'raigal' ) ),
);
?>

<section class="hero hero--pagina hero--mate">
	<img class="hero__fondo" data-parallax="hero" src="<?php echo esc_url( raigal_img( 'hero-el-mate.webp' ) ); ?>" alt="" width="1805" height="871" fetchpriority="high">
	<div class="hero__texto">
		<h1 class="hero__titulo"><?php esc_html_e( 'El ritual del mate', 'raigal' ); ?></h1>
		<p class="hero__bajada"><?php esc_html_e( 'Una tradición que nos une.', 'raigal' ); ?></p>
	</div>
</section>

<div class="pagina pagina--mate">
	<section class="mate-preparar" aria-labelledby="titulo-preparar">
		<div class="mate-preparar__texto">
			<h2 class="titulo-pagina" id="titulo-preparar"><?php esc_html_e( '¿Cómo prepararlo?', 'raigal' ); ?></h2>
			<ol class="pasos">
				<?php foreach ( $pasos as $paso ) : ?>
					<li class="paso"><p><?php echo esc_html( $paso[0] ); ?> <br class="br-escritorio"><?php echo esc_html( $paso[1] ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</div>
		<figure class="foto-redondeada mate-preparar__foto">
			<img data-parallax src="<?php echo esc_url( raigal_img( 'mate-en-mano.webp' ) ); ?>" alt="<?php esc_attr_e( 'Mano sosteniendo un mate con bombilla en el campo', 'raigal' ); ?>" width="1000" height="1033" loading="lazy">
		</figure>
	</section>

	<section class="mate-yerbas" aria-labelledby="titulo-yerbas">
		<figure class="foto-redondeada mate-yerbas__foto">
			<img data-parallax src="<?php echo esc_url( raigal_img( 'yerba-cuenco.webp' ) ); ?>" alt="<?php esc_attr_e( 'Yerba mate en un cuenco de madera', 'raigal' ); ?>" width="1200" height="831" loading="lazy">
		</figure>
		<div class="mate-yerbas__texto">
			<h2 class="titulo-pagina" id="titulo-yerbas"><?php esc_html_e( 'Tipos de yerba', 'raigal' ); ?></h2>
			<p class="texto-grande">
				<?php esc_html_e( 'Clásica, suave o estacionada.', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'Elegí la que más se adapte', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'a vos y disfrutá cada mate.', 'raigal' ); ?>
			</p>
			<a class="link-flecha" href="<?php echo esc_url( raigal_cat_url( 'yerba' ) ); ?>"><?php esc_html_e( 'Ver más', 'raigal' ); ?> <?php raigal_icon( 'flecha' ); ?></a>
		</div>
	</section>
</div>

<?php
get_footer();
