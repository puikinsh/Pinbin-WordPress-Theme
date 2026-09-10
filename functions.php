<?php
/**
 * Pinbin theme functions and definitions.
 *
 * @package Pinbin
 * @since   2.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'PINBIN_VERSION', '2.0.0' );

/**
 * Load theme modules.
 */
$pinbin_modules = array(
	'setup',        // Theme supports, menus, image sizes.
	'enqueue',      // Front-end and editor assets.
	'template-tags', // Reusable output helpers.
	'customizer',   // Customizer controls (replaces the old options page).
	'comments',     // Comment list walker and form tweaks.
	'blocks',       // Block styles and patterns.
	'migrate',      // One-time 1.x -> 2.0 data migration.
);

foreach ( $pinbin_modules as $pinbin_module ) {
	require_once get_template_directory() . '/inc/' . $pinbin_module . '.php';
}
unset( $pinbin_modules, $pinbin_module );
