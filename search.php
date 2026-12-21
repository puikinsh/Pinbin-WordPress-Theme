<?php
/**
 * Search results, rendered in the same grid as the archive.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main">

	<header class="page-header pinbin-panel">
		<h1 class="page-title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Search results for %s', 'pinbin' ),
				'<span class="search-term">' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
		<?php get_search_form( array( 'aria_label' => __( 'Search again', 'pinbin' ) ) ); ?>
	</header>

	<?php if ( have_posts() ) : ?>

		<div class="pinbin-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			?>
		</div>

		<?php pinbin_pagination(); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content', 'none' ); ?>

	<?php endif; ?>

</main>

<?php
get_footer();
