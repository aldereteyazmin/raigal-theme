<?php
/**
 * Footer: es el mismo en todas las páginas.
 *
 * @package raigal
 */

?>
</main>

<footer class="footer">
	<div class="footer__grilla">
		<div class="footer__marca">
			<?php raigal_logo( 'vertical' ); ?>
		</div>

		<nav class="footer__col" aria-labelledby="footer-tienda">
			<h2 class="footer__titulo" id="footer-tienda"><?php esc_html_e( 'Tienda', 'raigal' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-tienda',
					'container'      => false,
					'menu_class'     => 'footer__lista',
					'depth'          => 1,
					'fallback_cb'    => 'raigal_menu_fallback',
				)
			);
			?>
		</nav>

		<nav class="footer__col" aria-labelledby="footer-nosotros">
			<h2 class="footer__titulo" id="footer-nosotros"><?php esc_html_e( 'Nosotros', 'raigal' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-nosotros',
					'container'      => false,
					'menu_class'     => 'footer__lista',
					'depth'          => 1,
					'fallback_cb'    => 'raigal_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="footer__col footer__redes">
			<p class="footer__seguinos"><?php esc_html_e( 'Seguinos', 'raigal' ); ?></p>
			<div class="redes">
				<a href="<?php echo esc_url( raigal_dato( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php raigal_icon( 'instagram' ); ?></a>
				<a href="<?php echo esc_url( raigal_dato( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php raigal_icon( 'facebook' ); ?></a>
			</div>
		</div>
	</div>

	<div class="footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> RAIGAL · <?php esc_html_e( 'Tradición Argentina, siempre', 'raigal' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
