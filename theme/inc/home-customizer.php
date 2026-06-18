<?php
/**
 * Home page Customizer settings (hero slider).
 *
 * @package _tw
 */

/**
 * Number of slides available in the customizer.
 */
define( 'VGS_HOME_SLIDE_COUNT', 3 );

/**
 * Register home slider settings in the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function vgs_home_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'vgs_home_slider',
		array(
			'title'       => __( 'Slider de inicio', '_tw' ),
			'description' => __( 'Configura las diapositivas del slider de la página de inicio.', '_tw' ),
			'priority'    => 30,
		)
	);

	for ( $i = 1; $i <= VGS_HOME_SLIDE_COUNT; $i++ ) {
		$prefix = "vgs_slide_{$i}_";

		$wp_customize->add_setting(
			$prefix . 'image',
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$prefix . 'image',
				array(
					'label'     => sprintf(
						/* translators: %d: slide number */
						__( 'Imagen — diapositiva %d', '_tw' ),
						$i
					),
					'section'   => 'vgs_home_slider',
					'mime_type' => 'image',
				)
			)
		);

		$text_fields = array(
			'title'       => __( 'Título', '_tw' ),
			'subtitle'    => __( 'Subtítulo', '_tw' ),
			'button_text' => __( 'Texto del botón', '_tw' ),
			'button_url'  => __( 'URL del botón', '_tw' ),
		);

		foreach ( $text_fields as $field => $label ) {
			$wp_customize->add_setting(
				$prefix . $field,
				array(
					'default'           => '',
					'sanitize_callback' => ( 'button_url' === $field ) ? 'esc_url_raw' : 'sanitize_text_field',
				)
			);

			$wp_customize->add_control(
				$prefix . $field,
				array(
					'label'   => sprintf(
						/* translators: 1: field label, 2: slide number */
						__( '%1$s — diapositiva %2$d', '_tw' ),
						$label,
						$i
					),
					'section' => 'vgs_home_slider',
					'type'    => 'text',
				)
			);
		}
	}

	$wp_customize->add_setting(
		'vgs_products_section_title',
		array(
			'default'           => __( 'Nuestros productos', '_tw' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'vgs_products_section_title',
		array(
			'label'   => __( 'Título de la sección de productos', '_tw' ),
			'section' => 'vgs_home_slider',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'vgs_home_customize_register' );

/**
 * Get configured home slider slides.
 *
 * @return array<int, array<string, string>>
 */
function vgs_get_home_slides() {
	$slides = array();

	for ( $i = 1; $i <= VGS_HOME_SLIDE_COUNT; $i++ ) {
		$image_id = (int) get_theme_mod( "vgs_slide_{$i}_image", 0 );

		if ( ! $image_id ) {
			continue;
		}

		$image_url = wp_get_attachment_image_url( $image_id, 'full' );

		if ( ! $image_url ) {
			continue;
		}

		$slides[] = array(
			'image'       => $image_url,
			'image_id'    => $image_id,
			'title'       => (string) get_theme_mod( "vgs_slide_{$i}_title", '' ),
			'subtitle'    => (string) get_theme_mod( "vgs_slide_{$i}_subtitle", '' ),
			'button_text' => (string) get_theme_mod( "vgs_slide_{$i}_button_text", '' ),
			'button_url'  => (string) get_theme_mod( "vgs_slide_{$i}_button_url", '' ),
		);
	}

	return $slides;
}
