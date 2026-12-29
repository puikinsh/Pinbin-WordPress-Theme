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

	/*
	 * This runs on every admin request, so the done-flag must be autoloaded:
	 * found in the options WordPress has already loaded, it costs no query.
	 * 2.0.0-2.0.2 stored the flag with autoload off, which meant one extra
	 * database query per admin page; such a flag is switched to autoload once.
	 */
	$alloptions = wp_load_alloptions();
	if ( isset( $alloptions['pinbin_migrated_to_v2'] ) ) {
		return;
	}

	if ( get_option( 'pinbin_migrated_to_v2' ) ) {
		wp_set_option_autoload( 'pinbin_migrated_to_v2', true );
		return;
	}

	$legacy = get_option( 'theme_pinbin_options' );

	// Nothing to migrate: mark done and move on.
	if ( ! is_array( $legacy ) || empty( $legacy['logo'] ) || ! is_string( $legacy['logo'] ) ) {
		update_option( 'pinbin_migrated_to_v2', time(), true );
		return;
	}

	$logo_url = $legacy['logo'];

	// The 1.x default was the bundled placeholder; that is not a real logo.
	if ( false !== strpos( $logo_url, '/images/logo.png' ) ) {
		update_option( 'pinbin_migrated_to_v2', time(), true );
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

	update_option( 'pinbin_migrated_to_v2', time(), true );
}
add_action( 'after_switch_theme', 'pinbin_maybe_migrate_from_v1' );
add_action( 'admin_init', 'pinbin_maybe_migrate_from_v1' );

/**
 * Point anyone landing on the old Appearance -> Pinbin Options URL at the
 * Customizer, where those settings now live.
 *
 * Hooked to admin_page_access_denied: wp-admin rejects an unregistered
 * ?page= in menu.php, before admin_init ever runs, so the admin_init hook
 * this used in 2.0.0-2.0.2 never fired and the old URL showed "Sorry, you
 * are not allowed to access this page."
 */
function pinbin_legacy_options_redirect() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only screen check, no state is changed.
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	if ( 'pinbin-settings' === $page && current_user_can( 'customize' ) ) {
		wp_safe_redirect( add_query_arg( 'autofocus[section]', 'pinbin_options', admin_url( 'customize.php' ) ) );
		exit;
	}
}
add_action( 'admin_page_access_denied', 'pinbin_legacy_options_redirect' );
