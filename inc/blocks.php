<?php
/**
 * Block styles and patterns built from the theme's visual language.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the theme's block styles.
 *
 * These back the `is-style-pinbin-*` classes used by the patterns and the
 * stylesheet, and put them in the editor's style picker.
 */
function pinbin_register_block_styles() {

	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/quote',
		array(
			'name'  => 'pinbin-quote',
			'label' => __( 'Centred pull quote', 'pinbin' ),
		)
	);

	register_block_style(
		'core/gallery',
		array(
			'name'  => 'pinbin-grid',
			'label' => __( 'Pinbin grid', 'pinbin' ),
		)
	);

	register_block_style(
		'core/image',
		array(
			'name'  => 'pinbin-frame',
			'label' => __( 'Framed', 'pinbin' ),
		)
	);
}
add_action( 'init', 'pinbin_register_block_styles' );

/**
 * Register the Pinbin pattern category and patterns.
 */
function pinbin_register_block_patterns() {

	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category(
		'pinbin',
		array( 'label' => __( 'Pinbin', 'pinbin' ) )
	);

	register_block_pattern(
		'pinbin/image-grid',
		array(
			'title'      => __( 'Image grid', 'pinbin' ),
			'categories' => array( 'pinbin', 'gallery' ),
			'content'    => '<!-- wp:gallery {"columns":3,"linkTo":"none","className":"is-style-pinbin-grid"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-style-pinbin-grid"></figure>
<!-- /wp:gallery -->',
		)
	);

	register_block_pattern(
		'pinbin/full-bleed-image',
		array(
			'title'      => __( 'Full-bleed image with caption', 'pinbin' ),
			'categories' => array( 'pinbin' ),
			'content'    => '<!-- wp:image {"align":"wide","sizeSlug":"large"} -->
<figure class="wp-block-image alignwide size-large"><img alt=""/><figcaption class="wp-element-caption">' . esc_html__( 'Add a caption', 'pinbin' ) . '</figcaption></figure>
<!-- /wp:image -->',
		)
	);

	register_block_pattern(
		'pinbin/pull-quote',
		array(
			'title'      => __( 'Pull quote', 'pinbin' ),
			'categories' => array( 'pinbin', 'text' ),
			'content'    => '<!-- wp:quote {"className":"is-style-pinbin-quote"} -->
<blockquote class="wp-block-quote is-style-pinbin-quote"><!-- wp:paragraph -->
<p>' . esc_html__( 'A short line worth pulling out of the body copy.', 'pinbin' ) . '</p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->',
		)
	);
}
add_action( 'init', 'pinbin_register_block_patterns' );
