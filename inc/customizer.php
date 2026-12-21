<?php
/**
 * Customizer settings.
 *
 * Replaces the 1.x "Pinbin Options" admin page, which used a deprecated
 * Thickbox uploader and wrote unsanitised values straight to the database.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function pinbin_customize_register( $wp_customize ) {

	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

	$wp_customize->add_section(
		'pinbin_options',
		array(
			'title'    => __( 'Pinbin Options', 'pinbin' ),
			'priority' => 30,
		)
	);

	// Colour scheme.
	$wp_customize->add_setting(
		'pinbin_color_scheme',
		array(
			'default'           => 'auto',
			'sanitize_callback' => 'pinbin_sanitize_color_scheme',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'pinbin_color_scheme',
		array(
			'label'       => __( 'Colour scheme', 'pinbin' ),
			'description' => __( '"Auto" follows the visitor\'s system setting.', 'pinbin' ),
			'section'     => 'pinbin_options',
			'type'        => 'radio',
			'choices'     => array(
				'auto'  => __( 'Auto', 'pinbin' ),
				'light' => __( 'Light', 'pinbin' ),
				'dark'  => __( 'Dark', 'pinbin' ),
			),
		)
	);

	// Grid density.
	$wp_customize->add_setting(
		'pinbin_grid_max_columns',
		array(
			'default'           => 4,
			'sanitize_callback' => 'pinbin_sanitize_grid_columns',
		)
	);
	$wp_customize->add_control(
		'pinbin_grid_max_columns',
		array(
			'label'       => __( 'Maximum grid columns', 'pinbin' ),
			'description' => __( 'How many columns the grid grows to on wide screens.', 'pinbin' ),
			'section'     => 'pinbin_options',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 2,
				'max'  => 6,
				'step' => 1,
			),
		)
	);

	// Excerpts on cards.
	$wp_customize->add_setting(
		'pinbin_show_excerpts',
		array(
			'default'           => true,
			'sanitize_callback' => 'pinbin_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'pinbin_show_excerpts',
		array(
			'label'   => __( 'Show excerpts on grid cards', 'pinbin' ),
			'section' => 'pinbin_options',
			'type'    => 'checkbox',
		)
	);

	// Category ribbon -- the signature Pinbin detail.
	$wp_customize->add_setting(
		'pinbin_show_category_ribbon',
		array(
			'default'           => true,
			'sanitize_callback' => 'pinbin_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'pinbin_show_category_ribbon',
		array(
			'label'       => __( 'Show the category ribbon on images', 'pinbin' ),
			'description' => __( 'The translucent label that sits along the bottom of each image.', 'pinbin' ),
			'section'     => 'pinbin_options',
			'type'        => 'checkbox',
		)
	);

	// Footer credit.
	$wp_customize->add_setting(
		'pinbin_footer_credit',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'pinbin_footer_credit',
		array(
			'label'       => __( 'Footer credit text', 'pinbin' ),
			'description' => __( 'Leave empty to use the default.', 'pinbin' ),
			'section'     => 'pinbin_options',
			'type'        => 'textarea',
		)
	);

	// Selective refresh for the title and description.
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'pinbin_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'pinbin_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'pinbin_customize_register' );

/**
 * Render the site title for selective refresh.
 */
function pinbin_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site description for selective refresh.
 */
function pinbin_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Sanitize the colour scheme choice.
 *
 * @param string $value Raw value.
 * @return string
 */
function pinbin_sanitize_color_scheme( $value ) {
	return in_array( $value, array( 'auto', 'light', 'dark' ), true ) ? $value : 'auto';
}

/**
 * Sanitize the maximum grid columns: a whole number from 2 to 6.
 *
 * absint() let 0 or 40 be saved, which the front end then quietly clamped, so
 * the Customizer showed a value the site was not using.
 *
 * @param mixed $value Raw value.
 * @return int
 */
function pinbin_sanitize_grid_columns( $value ) {
	return max( 2, min( 6, absint( $value ) ) );
}

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function pinbin_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Emit the Customizer-driven custom properties.
 *
 * Attached to main.css, and only when the column count differs from the
 * stylesheet's own default of 4.
 */
function pinbin_customizer_css() {
	$columns = pinbin_sanitize_grid_columns( get_theme_mod( 'pinbin_grid_max_columns', 4 ) );

	if ( 4 === $columns ) {
		return;
	}

	wp_add_inline_style( 'pinbin-main', ':root{--pinbin-grid-max-columns:' . $columns . '}' );
}
add_action( 'wp_enqueue_scripts', 'pinbin_customizer_css', 20 );
