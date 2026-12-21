<?php
/**
 * Shown when no posts are found.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="no-results not-found pinbin-panel">
	<?php
	/*
	 * search.php already prints the page's h1 and a search form above this
	 * panel, so on a search the panel takes an h2 and no second form.
	 */
	?>
	<?php if ( is_search() ) : ?>
		<h2 class="entry-title"><?php esc_html_e( 'Nothing found', 'pinbin' ); ?></h2>
	<?php else : ?>
		<h1 class="entry-title"><?php esc_html_e( 'Nothing found', 'pinbin' ); ?></h1>
	<?php endif; ?>

	<div class="entry-content">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'Nothing matched those terms. Try again with different keywords.', 'pinbin' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'There is nothing here yet.', 'pinbin' ); ?></p>
			<?php get_search_form( array( 'aria_label' => __( 'Search the site', 'pinbin' ) ) ); ?>
		<?php endif; ?>
	</div>
</section>
