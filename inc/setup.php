<?php
/**
 * Theme setup: supports, menus, image sizes, widget areas.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function pinbin_setup() {

	load_theme_textdomain( 'pinbin', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Modern markup for core-generated HTML.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	// Core custom logo replaces the theme's old hand-rolled logo uploader.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => array( 'site-title', 'site-description' ),
			'unlink-homepage-logo' => true,
		)
	);

	/*
	 * Custom background is kept for 1.x users who selected their own image.
	 * The wood texture is no longer the default, but the file still ships so
	 * anyone who explicitly picked it keeps rendering it.
	 */
	add_theme_support(
		'custom-background',
		apply_filters(
			'pinbin_custom_background_args',
			array(
				'default-color' => 'f4f2ef',
				'default-image' => '',
			)
		)
	);

	// Block editor integration.
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'appearance-tools' );
	add_editor_style( 'assets/css/editor.css' );

	// Grid card thumbnails. Cropped to a soft 4:5 portrait, which is what the
	// masonry columns read best at, plus an uncropped fallback for tall art.
	add_image_size( 'pinbin-card', 640, 9999, false );
	add_image_size( 'pinbin-detail', 1400, 9999, false );

	// Legacy sizes from 1.x, kept so existing posts keep resolving.
	add_image_size( 'summary-image', 300, 9999, false );
	add_image_size( 'detail-image', 750, 9999, false );

	register_nav_menus(
		array(
			'main_nav' => __( 'Primary Menu', 'pinbin' ),
			'social'   => __( 'Social Links', 'pinbin' ),
		)
	);
}
add_action( 'after_setup_theme', 'pinbin_setup' );

/**
 * Set the content width.
 */
function pinbin_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'pinbin_content_width', 760 );
}
add_action( 'after_setup_theme', 'pinbin_content_width', 0 );

/**
 * Register widget areas.
 */
function pinbin_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'pinbin' ),
			'id'            => 'pinbin_footer',
			'description'   => __( 'Widgets here appear in the footer columns.', 'pinbin' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'pinbin_widgets_init' );

/**
 * Add useful classes to the body element.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function pinbin_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'pinbin-grid-view';
	}

	if ( ! get_theme_mod( 'pinbin_show_excerpts', true ) ) {
		$classes[] = 'pinbin-no-excerpts';
	}

	$scheme = get_theme_mod( 'pinbin_color_scheme', 'auto' );
	if ( in_array( $scheme, array( 'light', 'dark' ), true ) ) {
		$classes[] = 'pinbin-scheme-' . $scheme;
	}

	return $classes;
}
add_filter( 'body_class', 'pinbin_body_classes' );

/**
 * Trim the excerpt with a typographic ellipsis instead of "[...]".
 *
 * @return string
 */
function pinbin_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'pinbin_excerpt_more' );

/**
 * Shorter excerpts read better in narrow grid columns.
 *
 * @param int $length Default word count.
 * @return int
 */
function pinbin_excerpt_length( $length ) {
	return is_singular() ? $length : 24;
}
add_filter( 'excerpt_length', 'pinbin_excerpt_length' );

/**
 * Let the browser size grid thumbnails correctly across the responsive columns.
 *
 * @param string $sizes Existing sizes attribute.
 * @param array  $size  Requested image size.
 * @return string
 */
function pinbin_card_image_sizes( $sizes, $size ) {
	if ( is_array( $size ) && isset( $size[0] ) && 640 === (int) $size[0] ) {
		return '(max-width: 39.99em) 92vw, (max-width: 63.99em) 46vw, (max-width: 89.99em) 31vw, 23vw';
	}
	return $sizes;
}
add_filter( 'wp_calculate_image_sizes', 'pinbin_card_image_sizes', 10, 2 );
