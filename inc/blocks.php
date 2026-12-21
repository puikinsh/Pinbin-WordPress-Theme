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
 * Register the Pinbin pattern category.
 *
 * The patterns themselves live in /patterns, which WordPress registers on its
 * own. They used to be registered here; the slugs are unchanged.
 */
function pinbin_register_block_patterns() {
	register_block_pattern_category(
		'pinbin',
		array( 'label' => __( 'Pinbin', 'pinbin' ) )
	);
}
add_action( 'init', 'pinbin_register_block_patterns' );

/**
 * Size the editor's layout like the column the post will render in.
 *
 * theme.json's layout sizes (46rem / 49rem) are the text and wide widths of
 * the default post and page card. A page on the Full Width template renders
 * with a 44rem measure and 72rem wide blocks instead (assets/css/main.css,
 * .pinbin-single--full), so the editor switches to those for such a page.
 *
 * @param WP_Theme_JSON_Data $theme_json The theme's theme.json data.
 * @return WP_Theme_JSON_Data
 */
function pinbin_editor_layout_sizes( $theme_json ) {
	global $pagenow;

	if ( ! is_admin() || 'post.php' !== $pagenow ) {
		return $theme_json;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only: which post the editor is open on.
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;

	if ( ! $post_id || 'page-full-width.php' !== get_page_template_slug( $post_id ) ) {
		return $theme_json;
	}

	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array(
				'layout' => array(
					'contentSize' => '44rem',
					'wideSize'    => '72rem',
				),
			),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'pinbin_editor_layout_sizes' );
