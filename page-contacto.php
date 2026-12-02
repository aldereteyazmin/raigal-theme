<?php
/**
 * Página de contacto (slug: contacto).
 * Formulario + datos de contacto + mapa. Los datos se editan en
 * Apariencia > Personalizar > Datos de RAIGAL.
 *
 * @package raigal
 */

get_header();

$email     = raigal_dato( 'email' );
$telefono  = raigal_dato( 'telefono' );
$whatsapp  = raigal_dato( 'whatsapp' );
$direccion = raigal_dato( 'direccion' );
$horario   = raigal_dato( 'horario' );
$mapa      = raigal_dato( 'mapa' );
?>

<section class="cabecera-pagina">
	<?php raigal_icon( 'sol', 'cabecera-pagina__sol' ); ?>
	<h1 class="cabecera-pagina__titulo"><?php esc_html_e( 'Contacto', 'raigal' ); ?></h1>
	<p class="cabecera-pagina__bajada"><?php esc_html_e( 'Escribinos y te respondemos a la brevedad.', 'raigal' ); ?></p>
</section>

<div class="pagina pagina--contacto">
	<div class="contacto">
		<section class="contacto__form" id="formulario-contacto" aria-labelledby="titulo-form">
			<h2 class="contacto__subtitulo" id="titulo-form"><?php esc_html_e( 'Envianos tu consulta', 'raigal' ); ?></h2>
			<?php
			raigal_aviso(
				array(
					'enviado'      => __( '¡Gracias! Recibimos tu mensaje y te vamos a responder pronto.', 'raigal' ),
					'faltan-datos' => __( 'Completá tu nombre, un email válido y el mensaje.', 'raigal' ),
					'error'        => __( 'No pudimos enviar el mensaje. Probá de nuevo.', 'raigal' ),
				)
			);
			?>
			<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="raigal_contacto">
				<?php wp_nonce_field( 'raigal_contacto', 'raigal_nonce' ); ?>
				<div class="form__fila">
					<p class="form__campo">
						<label for="c-nombre"><?php esc_html_e( 'Nombre y apellido', 'raigal' ); ?> <span aria-hidden="true">*</span></label>
						<input type="text" id="c-nombre" name="nombre" required autocomplete="name">
					</p>
					<p class="form__campo">
						<label for="c-email"><?php esc_html_e( 'Email', 'raigal' ); ?> <span aria-hidden="true">*</span></label>
						<input type="email" id="c-email" name="email" required autocomplete="email">
					</p>
				</div>
				<div class="form__fila">
					<p class="form__campo">
						<label for="c-telefono"><?php esc_html_e( 'Teléfono', 'raigal' ); ?></label>
						<input type="tel" id="c-telefono" name="telefono" autocomplete="tel">
					</p>
					<p class="form__campo">
						<label for="c-asunto"><?php esc_html_e( 'Asunto', 'raigal' ); ?></label>
						<select id="c-asunto" name="asunto">
							<option><?php esc_html_e( 'Consulta sobre productos', 'raigal' ); ?></option>
							<option><?php esc_html_e( 'Estado de mi pedido', 'raigal' ); ?></option>
							<option><?php esc_html_e( 'Ventas por mayor', 'raigal' ); ?></option>
							<option><?php esc_html_e( 'Otro', 'raigal' ); ?></option>
						</select>
					</p>
				</div>
				<p class="form__campo">
					<label for="c-mensaje"><?php esc_html_e( 'Mensaje', 'raigal' ); ?> <span aria-hidden="true">*</span></label>
					<textarea id="c-mensaje" name="mensaje" rows="6" required></textarea>
				</p>
				<p class="form__trampa" aria-hidden="true">
					<label for="c-web">No completar</label>
					<input type="text" id="c-web" name="sitio_web" tabindex="-1" autocomplete="off">
				</p>
				<button class="btn" type="submit"><?php esc_html_e( 'Enviar mensaje', 'raigal' ); ?></button>
				<p class="form__nota"><?php esc_html_e( '* Campos obligatorios', 'raigal' ); ?></p>
			</form>
		</section>

		<aside class="contacto__datos" aria-labelledby="titulo-datos">
			<h2 class="contacto__subtitulo" id="titulo-datos"><?php esc_html_e( 'Datos de contacto', 'raigal' ); ?></h2>
			<dl class="datos">
				<?php if ( $email ) : ?>
					<div class="dato"><?php raigal_icon( 'email', 'dato__icono' ); ?><div><dt><?php esc_html_e( 'Email', 'raigal' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></dd></div></div>
				<?php endif; ?>
				<?php if ( $telefono ) : ?>
					<div class="dato"><?php raigal_icon( 'telefono', 'dato__icono' ); ?><div><dt><?php esc_html_e( 'Teléfono', 'raigal' ); ?></dt><dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $telefono ) ); ?>"><?php echo esc_html( $telefono ); ?></a></dd></div></div>
				<?php endif; ?>
				<?php if ( $whatsapp ) : ?>
					<div class="dato"><?php raigal_icon( 'whatsapp', 'dato__icono' ); ?><div><dt>WhatsApp</dt><dd><a href="<?php echo esc_url( 'https://wa.me/' . $whatsapp ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Escribinos por WhatsApp', 'raigal' ); ?></a></dd></div></div>
				<?php endif; ?>
				<?php if ( $direccion ) : ?>
					<div class="dato"><?php raigal_icon( 'ubicacion', 'dato__icono' ); ?><div><dt><?php esc_html_e( 'Dirección', 'raigal' ); ?></dt><dd><?php echo esc_html( $direccion ); ?></dd></div></div>
				<?php endif; ?>
				<?php if ( $horario ) : ?>
					<div class="dato"><?php raigal_icon( 'reloj', 'dato__icono' ); ?><div><dt><?php esc_html_e( 'Horario', 'raigal' ); ?></dt><dd><?php echo esc_html( $horario ); ?></dd></div></div>
				<?php endif; ?>
			</dl>
			<div class="redes redes--oscuras">
				<a href="<?php echo esc_url( raigal_dato( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php raigal_icon( 'instagram' ); ?></a>
				<a href="<?php echo esc_url( raigal_dato( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php raigal_icon( 'facebook' ); ?></a>
			</div>
		</aside>
	</div>

	<?php if ( $mapa ) : ?>
		<section class="mapa" aria-labelledby="titulo-mapa">
			<h2 class="contacto__subtitulo" id="titulo-mapa"><?php esc_html_e( 'Dónde estamos', 'raigal' ); ?></h2>
			<div class="mapa__marco">
				<iframe
					title="<?php esc_attr_e( 'Mapa: ubicación de RAIGAL', 'raigal' ); ?>"
					src="<?php echo esc_url( 'https://www.google.com/maps?q=' . rawurlencode( $mapa ) . '&z=16&output=embed' ); ?>"
					loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
			</div>
		</section>
	<?php endif; ?>
</div>

<?php
get_footer();
