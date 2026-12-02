<?php
/**
 * Formularios de Contacto y Newsletter.
 *
 * Como en un servidor local (XAMPP) no se envían emails, cada envío queda
 * guardado en el panel: menú "Mensajes" y menú "Suscriptores".
 *
 * @package raigal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos de contenido privados para guardar los envíos.
 */
function raigal_registrar_formularios() {
	register_post_type(
		'raigal_mensaje',
		array(
			'labels'          => array(
				'name'          => __( 'Mensajes', 'raigal' ),
				'singular_name' => __( 'Mensaje', 'raigal' ),
				'edit_item'     => __( 'Ver mensaje', 'raigal' ),
				'not_found'     => __( 'Todavía no llegaron mensajes.', 'raigal' ),
				'all_items'     => __( 'Mensajes de contacto', 'raigal' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 25,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);

	register_post_type(
		'raigal_suscriptor',
		array(
			'labels'          => array(
				'name'          => __( 'Suscriptores', 'raigal' ),
				'singular_name' => __( 'Suscriptor', 'raigal' ),
				'not_found'     => __( 'Todavía no hay suscriptores.', 'raigal' ),
				'all_items'     => __( 'Suscriptores del newsletter', 'raigal' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-groups',
			'menu_position'   => 26,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'raigal_registrar_formularios' );

/**
 * Vuelve a la página del formulario con un aviso.
 *
 * @param string $estado Código del aviso.
 * @param string $ancla  Ancla para volver al formulario.
 */
function raigal_volver( $estado, $ancla ) {
	$destino = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$destino = remove_query_arg( array( 'raigal' ), $destino );
	wp_safe_redirect( add_query_arg( 'raigal', $estado, $destino ) . '#' . $ancla );
	exit;
}

/**
 * Formulario de contacto.
 */
function raigal_procesar_contacto() {
	if ( ! isset( $_POST['raigal_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['raigal_nonce'] ), 'raigal_contacto' ) ) {
		raigal_volver( 'error', 'formulario-contacto' );
	}
	// Campo trampa para bots: si viene completo, se ignora.
	if ( ! empty( $_POST['sitio_web'] ) ) {
		raigal_volver( 'enviado', 'formulario-contacto' );
	}

	$nombre   = isset( $_POST['nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['nombre'] ) ) : '';
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$telefono = isset( $_POST['telefono'] ) ? sanitize_text_field( wp_unslash( $_POST['telefono'] ) ) : '';
	$asunto   = isset( $_POST['asunto'] ) ? sanitize_text_field( wp_unslash( $_POST['asunto'] ) ) : '';
	$mensaje  = isset( $_POST['mensaje'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ) ) : '';

	if ( '' === $nombre || ! is_email( $email ) || '' === $mensaje ) {
		raigal_volver( 'faltan-datos', 'formulario-contacto' );
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'raigal_mensaje',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s', $nombre, $asunto ? $asunto : __( 'Consulta', 'raigal' ) ),
			'post_content' => $mensaje,
			'meta_input'   => array(
				'_raigal_email'    => $email,
				'_raigal_telefono' => $telefono,
			),
		)
	);

	// Si el servidor tiene email configurado, también se avisa por correo.
	if ( $id ) {
		wp_mail(
			get_option( 'admin_email' ),
			sprintf( '[RAIGAL] Nuevo mensaje de %s', $nombre ),
			"Nombre: {$nombre}\nEmail: {$email}\nTeléfono: {$telefono}\nAsunto: {$asunto}\n\n{$mensaje}",
			array( 'Reply-To: ' . $email )
		);
	}

	raigal_volver( $id ? 'enviado' : 'error', 'formulario-contacto' );
}
add_action( 'admin_post_raigal_contacto', 'raigal_procesar_contacto' );
add_action( 'admin_post_nopriv_raigal_contacto', 'raigal_procesar_contacto' );

/**
 * Newsletter "Sumate a la ronda".
 */
function raigal_procesar_newsletter() {
	if ( ! isset( $_POST['raigal_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['raigal_nonce'] ), 'raigal_newsletter' ) ) {
		raigal_volver( 'error', 'newsletter' );
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		raigal_volver( 'email-invalido', 'newsletter' );
	}

	$existe = get_posts(
		array(
			'post_type'   => 'raigal_suscriptor',
			'post_status' => 'any',
			'title'       => $email,
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( empty( $existe ) ) {
		wp_insert_post(
			array(
				'post_type'   => 'raigal_suscriptor',
				'post_status' => 'private',
				'post_title'  => $email,
			)
		);
	}
	raigal_volver( 'suscripto', 'newsletter' );
}
add_action( 'admin_post_raigal_newsletter', 'raigal_procesar_newsletter' );
add_action( 'admin_post_nopriv_raigal_newsletter', 'raigal_procesar_newsletter' );

/**
 * Aviso después de enviar un formulario.
 *
 * @param array $mensajes Códigos permitidos => texto.
 */
function raigal_aviso( $mensajes ) {
	if ( empty( $_GET['raigal'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$codigo = sanitize_key( $_GET['raigal'] ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $mensajes[ $codigo ] ) ) {
		return;
	}
	$ok = in_array( $codigo, array( 'enviado', 'suscripto' ), true );
	printf(
		'<p class="aviso %1$s" role="%2$s">%3$s</p>',
		$ok ? 'aviso--ok' : 'aviso--error',
		$ok ? 'status' : 'alert',
		esc_html( $mensajes[ $codigo ] )
	);
}

/**
 * Columnas útiles en el listado de mensajes.
 *
 * @param array $cols Columnas.
 * @return array
 */
function raigal_columnas_mensajes( $cols ) {
	return array(
		'cb'       => $cols['cb'],
		'title'    => __( 'Nombre y asunto', 'raigal' ),
		'email'    => __( 'Email', 'raigal' ),
		'telefono' => __( 'Teléfono', 'raigal' ),
		'date'     => __( 'Fecha', 'raigal' ),
	);
}
add_filter( 'manage_raigal_mensaje_posts_columns', 'raigal_columnas_mensajes' );

/**
 * Contenido de las columnas de mensajes.
 *
 * @param string $col Columna.
 * @param int    $id  ID del mensaje.
 */
function raigal_columna_mensaje( $col, $id ) {
	if ( 'email' === $col ) {
		$email = get_post_meta( $id, '_raigal_email', true );
		printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $email ) );
	}
	if ( 'telefono' === $col ) {
		echo esc_html( get_post_meta( $id, '_raigal_telefono', true ) );
	}
}
add_action( 'manage_raigal_mensaje_posts_custom_column', 'raigal_columna_mensaje', 10, 2 );

/**
 * Muestra email y teléfono al abrir un mensaje.
 */
function raigal_metabox_mensaje() {
	add_meta_box(
		'raigal_datos_mensaje',
		__( 'Datos de quien escribe', 'raigal' ),
		function ( $post ) {
			printf(
				'<p><strong>Email:</strong> <a href="mailto:%1$s">%1$s</a><br><strong>Teléfono:</strong> %2$s</p>',
				esc_attr( get_post_meta( $post->ID, '_raigal_email', true ) ),
				esc_html( get_post_meta( $post->ID, '_raigal_telefono', true ) )
			);
		},
		'raigal_mensaje',
		'side'
	);
}
add_action( 'add_meta_boxes', 'raigal_metabox_mensaje' );
