<?php
/**
 * One-time migration from Pinbin 1.x to 2.0.
 *
 * 1.x stored a logo URL in the `theme_pinbin_options` option, written by a
 * bespoke Thickbox uploader. 2.0 uses core's custom-logo. This moves the value
 * across once, so upgrading sites keep their logo without touching anything.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Run the migration a single time.
 */
function pinbin_maybe_migrate_from_v1() {

	if ( get_option( 'pinbin_migrated_to_v2' ) ) {
		return;
	}

	$legacy = get_option( 'theme_pinbin_options' );

	// Nothing to migrate: mark done and move on.
	if ( ! is_array( $legacy ) || empty( $legacy['logo'] ) ) {
		update_option( 'pinbin_migrated_to_v2', time(), false );
		return;
	}

	$logo_url = $legacy['logo'];

	// The 1.x default was the bundled placeholder; that is not a real logo.
	if ( false !== strpos( $logo_url, '/images/logo.png' ) ) {
		update_option( 'pinbin_migrated_to_v2', time(), false );
		return;
	}

	// Only adopt the legacy logo if the site has not already set a core one.
	if ( ! get_theme_mod( 'custom_logo' ) ) {
		$attachment_id = attachment_url_to_postid( $logo_url );

		// Retry against the http/https counterpart -- 1.x rewrote the scheme
		// on output, so the stored URL and the attachment GUID can disagree.
		if ( ! $attachment_id ) {
			$flipped = 0 === strpos( $logo_url, 'https:' )
				? preg_replace( '/^https:/i', 'http:', $logo_url )
				: preg_replace( '/^http:/i', 'https:', $logo_url );

			$attachment_id = attachment_url_to_postid( $flipped );
		}

		if ( $attachment_id ) {
			set_theme_mod( 'custom_logo', $attachment_id );
		}
	}

	update_option( 'pinbin_migrated_to_v2', time(), false );
}
add_action( 'after_switch_theme', 'pinbin_maybe_migrate_from_v1' );
add_action( 'admin_init', 'pinbin_maybe_migrate_from_v1' );

/**
 * Point anyone landing on the old Appearance -> Pinbin Options URL at the
 * Customizer, where those settings now live.
 */
function pinbin_legacy_options_redirect() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only screen check, no state is changed.
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	if ( 'pinbin-settings' === $page ) {
		wp_safe_redirect( admin_url( 'customize.php' ) );
		exit;
	}
}
add_action( 'admin_init', 'pinbin_legacy_options_redirect' );
