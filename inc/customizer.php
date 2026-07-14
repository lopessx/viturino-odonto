<?php
/**
 * viturino-odonto Theme Customizer
 *
 * @package viturino-odonto
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function viturino_odonto_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'viturino_odonto_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'viturino_odonto_customize_partial_blogdescription',
			)
		);
	}

	/* Front page / hero settings */
	$wp_customize->add_section( 'viturino_frontpage', array(
		'title'    => __( 'Front Page', 'viturino-odonto' ),
		'priority' => 30,
	) );

	// Hero title
	$wp_customize->add_setting( 'viturino_hero_title', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'viturino_hero_title', array(
		'label'    => __( 'Hero Title', 'viturino-odonto' ),
		'section'  => 'viturino_frontpage',
		'type'     => 'text',
	) );

	// Hero text
	$wp_customize->add_setting( 'viturino_hero_text', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'viturino_hero_text', array(
		'label'    => __( 'Hero Text', 'viturino-odonto' ),
		'section'  => 'viturino_frontpage',
		'type'     => 'textarea',
	) );

	// Phone
	$wp_customize->add_setting( 'viturino_phone', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'viturino_phone', array(
		'label'   => __( 'Phone', 'viturino-odonto' ),
		'section' => 'viturino_frontpage',
		'type'    => 'text',
	) );

	// Address
	$wp_customize->add_setting( 'viturino_address', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'viturino_address', array(
		'label'   => __( 'Address', 'viturino-odonto' ),
		'section' => 'viturino_frontpage',
		'type'    => 'text',
	) );

	// Hours
	$wp_customize->add_setting( 'viturino_hours', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'viturino_hours', array(
		'label'   => __( 'Opening Hours', 'viturino-odonto' ),
		'section' => 'viturino_frontpage',
		'type'    => 'textarea',
	) );

	// Selective refresh partials for hero and address
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'viturino_hero_title', array(
			'selector'        => '.hero-title',
			'render_callback' => function () {
				echo wp_kses_post( get_theme_mod( 'viturino_hero_title', esc_html__( 'Excelência clínica e estética para o seu sorriso mais radiante.', 'viturino-odonto' ) ) );
			},
		) );

		$wp_customize->selective_refresh->add_partial( 'viturino_hero_text', array(
			'selector'        => '.hero-description',
			'render_callback' => function () {
				echo wp_kses_post( get_theme_mod( 'viturino_hero_text', esc_html__( 'Combinando tecnologia de ponta e um olhar artístico refinado, a Dra. Eduarda Viturino oferece tratamentos personalizados para realçar sua beleza natural e saúde bucal.', 'viturino-odonto' ) ) );
			},
		) );

		$wp_customize->selective_refresh->add_partial( 'viturino_address', array(
			'selector'        => '#location-address',
			'render_callback' => function () {
				echo esc_html( get_theme_mod( 'viturino_address', 'Av. Exemplo de Luxo, 1234. Sala 501. Centro Empresarial Prime.' ) );
			},
		) );
	}
}
add_action( 'customize_register', 'viturino_odonto_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function viturino_odonto_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function viturino_odonto_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function viturino_odonto_customize_preview_js() {
	wp_enqueue_script( 'viturino-odonto-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'viturino_odonto_customize_preview_js' );
