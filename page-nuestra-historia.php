<?php
/**
 * Página estática "Nuestra historia" (slug: nuestra-historia).
 *
 * @package raigal
 */

get_header();
?>

<section class="hero hero--pagina hero--historia">
	<img class="hero__fondo" data-parallax="hero" src="<?php echo esc_url( raigal_img( 'hero-historia.webp' ) ); ?>" alt="" width="1802" height="1120" fetchpriority="high">
	<div class="hero__texto">
		<h1 class="hero__titulo"><?php esc_html_e( 'Nuestra historia', 'raigal' ); ?></h1>
		<p class="hero__bajada"><?php esc_html_e( 'Raíces que nos inspiran.', 'raigal' ); ?></p>
	</div>
</section>

<div class="pagina pagina--historia">
	<section class="historia" aria-label="<?php esc_attr_e( 'Quiénes somos', 'raigal' ); ?>">
		<figure class="foto-redondeada historia__foto">
			<img data-parallax src="<?php echo esc_url( raigal_img( 'jinete.webp' ) ); ?>" alt="<?php esc_attr_e( 'Gaucho a caballo en la pradera al atardecer', 'raigal' ); ?>" width="900" height="1255" loading="lazy">
		</figure>
		<div class="historia__texto">
			<p>
				<strong>RAIGAL</strong> <?php esc_html_e( 'nace en el corazón', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'del campo Argentino, con la', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'idea de compartir lo nuestro:', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'la tierra, sus costumbres y', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'el mate.', 'raigal' ); ?>
			</p>
			<p>
				<?php esc_html_e( 'Somos una marca que honra', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'nuestras raíces, que valora', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'lo hecho con compromiso y', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'cree en la tradición como', 'raigal' ); ?> <br class="br-escritorio">
				<?php esc_html_e( 'forma de vida.', 'raigal' ); ?>
			</p>
			<div class="historia__firma">
				<?php raigal_icon( 'sol', 'historia__sol' ); ?>
				<?php raigal_icon( 'raigal-wordmark', 'historia__palabra' ); ?>
				<p><?php esc_html_e( 'Tradición Argentina, siempre', 'raigal' ); ?></p>
			</div>
		</div>
	</section>
</div>

<div class="banner banner--historia" role="presentation">
	<img data-parallax src="<?php echo esc_url( raigal_img( 'banner-mesa.webp' ) ); ?>" alt="" width="1920" height="739" loading="lazy">
</div>

<?php
get_footer();
