<?php
/**
 * Shown when no posts are found.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="no-results not-found pinbin-panel">
	<h1 class="entry-title"><?php esc_html_e( 'Nothing found', 'pinbin' ); ?></h1>

	<div class="entry-content">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'Nothing matched those terms. Try again with different keywords.', 'pinbin' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'There is nothing here yet.', 'pinbin' ); ?></p>
		<?php endif; ?>

		<?php get_search_form(); ?>
	</div>
</section>
