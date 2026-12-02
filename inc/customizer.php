<?php
/**
 * Datos de contacto y redes, editables desde Apariencia > Personalizar > Datos de RAIGAL.
 *
 * @package raigal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores por defecto de los datos de contacto.
 *
 * @return array
 */
function raigal_datos_default() {
	return array(
		'email'     => 'hola@raigal.com.ar',
		'telefono'  => '+54 381 555-0101',
		'whatsapp'  => '5493815550101',
		'direccion' => 'Av. Pdte. Perón 2085, Yerba Buena, Tucumán',
		'horario'   => 'Lunes a viernes de 9 a 18 h · Sábados de 9 a 13 h',
		'mapa'      => 'UNSTA Campus Yerba Buena, Av. Pdte. Perón 2085, Yerba Buena, Tucumán',
		'instagram' => 'https://www.instagram.com/',
		'facebook'  => 'https://www.facebook.com/',
	);
}

/**
 * Devuelve un dato de contacto.
 *
 * @param string $clave Nombre del dato.
 * @return string
 */
function raigal_dato( $clave ) {
	$def = raigal_datos_default();
	return (string) get_theme_mod( 'raigal_' . $clave, isset( $def[ $clave ] ) ? $def[ $clave ] : '' );
}

/**
 * Campos del personalizador.
 *
 * @param WP_Customize_Manager $wp_customize Personalizador.
 */
function raigal_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'raigal_datos',
		array(
			'title'       => __( 'Datos de RAIGAL', 'raigal' ),
			'description' => __( 'Datos de contacto, mapa y redes que se muestran en el sitio.', 'raigal' ),
			'priority'    => 30,
		)
	);

	$campos = array(
		'email'     => array( __( 'Email', 'raigal' ), 'email', 'sanitize_email' ),
		'telefono'  => array( __( 'Teléfono', 'raigal' ), 'text', 'sanitize_text_field' ),
		'whatsapp'  => array( __( 'WhatsApp (solo números, con código de país)', 'raigal' ), 'text', 'raigal_solo_numeros' ),
		'direccion' => array( __( 'Dirección', 'raigal' ), 'text', 'sanitize_text_field' ),
		'horario'   => array( __( 'Horario de atención', 'raigal' ), 'text', 'sanitize_text_field' ),
		'mapa'      => array( __( 'Ubicación del mapa (lo que buscarías en Google Maps)', 'raigal' ), 'text', 'sanitize_text_field' ),
		'instagram' => array( __( 'Instagram (URL)', 'raigal' ), 'url', 'esc_url_raw' ),
		'facebook'  => array( __( 'Facebook (URL)', 'raigal' ), 'url', 'esc_url_raw' ),
	);
	$def    = raigal_datos_default();

	foreach ( $campos as $clave => $campo ) {
		$wp_customize->add_setting(
			'raigal_' . $clave,
			array(
				'default'           => $def[ $clave ],
				'sanitize_callback' => $campo[2],
			)
		);
		$wp_customize->add_control(
			'raigal_' . $clave,
			array(
				'label'   => $campo[0],
				'section' => 'raigal_datos',
				'type'    => $campo[1],
			)
		);
	}
}
add_action( 'customize_register', 'raigal_customize_register' );

/**
 * Deja solo los números (para el link de WhatsApp).
 *
 * @param string $valor Texto ingresado.
 * @return string
 */
function raigal_solo_numeros( $valor ) {
	return preg_replace( '/\D+/', '', (string) $valor );
}
