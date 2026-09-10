<?php
/**
 * Search form.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

$pinbin_search_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $pinbin_search_id ); ?>" class="screen-reader-text">
		<?php esc_html_e( 'Search for:', 'pinbin' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $pinbin_search_id ); ?>"
		class="search-field"
		placeholder="<?php esc_attr_e( 'Search&hellip;', 'pinbin' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	>
	<button type="submit" class="search-submit pinbin-button">
		<?php esc_html_e( 'Search', 'pinbin' ); ?>
	</button>
</form>
