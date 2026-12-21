<?php
/**
 * Front-end and editor assets.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue front-end styles and scripts.
 *
 * jQuery, Masonry and imagesLoaded are all gone in 2.0 -- the grid is now
 * pure CSS and the navigation is ~2kb of vanilla JS.
 */
function pinbin_scripts() {

	wp_enqueue_style(
		'pinbin-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		PINBIN_VERSION
	);

	/*
	 * Pinbin's own style.css holds only the theme header, so it is not worth a
	 * request. A child theme's style.css is, and it loads after main.css so
	 * its rules win at equal specificity. (It used to load before main.css,
	 * which made a child theme's overrides lose.)
	 */
	if ( is_child_theme() ) {
		wp_enqueue_style(
			'pinbin-style',
			get_stylesheet_uri(),
			array( 'pinbin-main' ),
			(string) wp_get_theme()->get( 'Version' )
		);
	}

	wp_enqueue_script(
		'pinbin-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		PINBIN_VERSION,
		array( 'strategy' => 'defer' )
	);

	wp_localize_script(
		'pinbin-navigation',
		'pinbinL10n',
		array(
			'codeBlock' => __( 'Code block, scrollable', 'pinbin' ),
		)
	);

	// WooCommerce's colours and buttons, matched to the theme (light and dark).
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style(
			'pinbin-woocommerce',
			get_template_directory_uri() . '/assets/css/woocommerce.css',
			wp_style_is( 'woocommerce-general', 'registered' ) ? array( 'pinbin-main', 'woocommerce-general' ) : array( 'pinbin-main' ),
			PINBIN_VERSION
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'pinbin_scripts' );

/**
 * Pin the page's color-scheme when the Customizer forces one.
 *
 * color-scheme on the root decides the colour of native form controls,
 * scrollbars and the canvas behind the page. main.css declares
 * `color-scheme: light dark` on :root, so this is attached to that stylesheet
 * to print after it: printed earlier in wp_head, as it was before 2.1.0, it lost
 * to main.css and a forced scheme kept system-coloured controls.
 */
function pinbin_color_scheme_inline() {
	$scheme = get_theme_mod( 'pinbin_color_scheme', 'auto' );

	if ( ! in_array( $scheme, array( 'light', 'dark' ), true ) ) {
		return;
	}

	wp_add_inline_style( 'pinbin-main', ':root{color-scheme:' . $scheme . '}' );
}
add_action( 'wp_enqueue_scripts', 'pinbin_color_scheme_inline', 20 );
