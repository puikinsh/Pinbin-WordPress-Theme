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
 * Give classic [gallery] shortcodes a usable default image size.
 *
 * Core defaults to the 150px "thumbnail", which is soft once the theme lays
 * galleries out as a real grid. Only the default is changed: a shortcode that
 * names its own size is left alone.
 *
 * @param array $out   Parsed shortcode attributes.
 * @param array $pairs Supported attributes and their defaults.
 * @param array $atts  Attributes as written by the author.
 * @return array
 */
function pinbin_gallery_default_size( $out, $pairs, $atts ) {
	if ( ! empty( $atts['size'] ) ) {
		return $out;
	}

	$columns = isset( $out['columns'] ) ? (int) $out['columns'] : 3;

	// Dense galleries have small cells, so they do not need the larger file.
	$out['size'] = $columns >= 5 ? 'medium' : 'medium_large';

	return $out;
}
add_filter( 'shortcode_atts_gallery', 'pinbin_gallery_default_size', 10, 3 );

/**
 * Give gallery links an accessible name when the image has no alt text.
 *
 * Core wraps each gallery thumbnail in a link containing nothing but the image.
 * If that image has an empty alt -- which is common, and correct for a
 * decorative image -- the link ends up with no accessible name at all.
 *
 * @param string $html Anchor markup produced by core.
 * @param int    $id   Attachment ID.
 * @return string
 */
function pinbin_attachment_link_accessible_name( $html, $id ) {
	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) || false === strpos( $html, '<a ' ) ) {
		return $html;
	}

	// An image that already carries alt text names the link for us.
	$img = new WP_HTML_Tag_Processor( $html );
	if ( $img->next_tag( 'img' ) && '' !== trim( (string) $img->get_attribute( 'alt' ) ) ) {
		return $html;
	}

	$label = trim( (string) get_the_title( $id ) );
	if ( '' === $label ) {
		$label = __( 'View image', 'pinbin' );
	}

	$link = new WP_HTML_Tag_Processor( $html );
	if ( $link->next_tag( 'a' ) && null === $link->get_attribute( 'aria-label' ) ) {
		$link->set_attribute( 'aria-label', $label );
		return $link->get_updated_html();
	}

	return $html;
}
add_filter( 'wp_get_attachment_link', 'pinbin_attachment_link_accessible_name', 10, 2 );

/**
 * Name the links inside a gallery block.
 *
 * The gallery block stores its own anchors in post content, so the
 * wp_get_attachment_link filter above never sees them. An anchor wrapping an
 * image with an empty alt has no accessible name at all.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function pinbin_gallery_block_link_names( $content, $block ) {
	if ( 'core/gallery' !== ( $block['blockName'] ?? '' ) ) {
		return $content;
	}
	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) || false === strpos( $content, '<a ' ) ) {
		return $content;
	}

	$tags     = new WP_HTML_Tag_Processor( $content );
	$bookmark = null;
	$changed  = false;

	while ( $tags->next_tag() ) {
		$tag = $tags->get_tag();

		if ( 'A' === $tag ) {
			// Remember this anchor in case the next tag is its image.
			$bookmark = null === $tags->get_attribute( 'aria-label' ) ? 'pinbin_a' : null;
			if ( $bookmark ) {
				$tags->set_bookmark( $bookmark );
			}
			continue;
		}

		if ( 'IMG' !== $tag || null === $bookmark ) {
			$bookmark = null;
			continue;
		}

		$alt = trim( (string) $tags->get_attribute( 'alt' ) );
		if ( '' !== $alt ) {
			$bookmark = null;
			continue;
		}

		// Recover the attachment from the wp-image-<id> class core writes.
		$label   = '';
		$classes = (string) $tags->get_attribute( 'class' );
		if ( preg_match( '/wp-image-(\d+)/', $classes, $m ) ) {
			$label = trim( (string) get_the_title( (int) $m[1] ) );
		}
		if ( '' === $label ) {
			$label = __( 'View image', 'pinbin' );
		}

		$tags->seek( $bookmark );
		$tags->set_attribute( 'aria-label', $label );
		$tags->release_bookmark( $bookmark );
		$bookmark = null;
		$changed  = true;
	}

	return $changed ? $tags->get_updated_html() : $content;
}
add_filter( 'render_block', 'pinbin_gallery_block_link_names', 10, 2 );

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
