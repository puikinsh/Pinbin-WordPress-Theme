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
		'pinbin-style',
		get_stylesheet_uri(),
		array(),
		PINBIN_VERSION
	);

	wp_enqueue_style(
		'pinbin-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'pinbin-style' ),
		PINBIN_VERSION
	);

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

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'pinbin_scripts' );

/**
 * Inline the colour scheme resolution so a dark-mode preference paints on the
 * first frame instead of flashing white.
 */
function pinbin_color_scheme_inline() {
	$scheme = get_theme_mod( 'pinbin_color_scheme', 'auto' );

	if ( 'auto' === $scheme ) {
		return;
	}

	printf(
		'<style id="pinbin-scheme">:root{color-scheme:%1$s}</style>',
		'dark' === $scheme ? 'dark' : 'light'
	);
}
add_action( 'wp_head', 'pinbin_color_scheme_inline', 1 );
