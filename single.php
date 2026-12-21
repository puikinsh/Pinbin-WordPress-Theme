<?php
/**
 * Single post.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main site-main--single">

	<?php
	while ( have_posts() ) :
		the_post();
		?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'pinbin-single' ); ?>>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="pinbin-single__media">
					<?php the_post_thumbnail( 'pinbin-detail', array( 'fetchpriority' => 'high' ) ); ?>
					<?php pinbin_category_ribbon(); ?>
				</figure>
			<?php endif; ?>

			<div class="pinbin-single__body">

				<header class="entry-header">
					<?php if ( ! has_post_thumbnail() ) : ?>
						<?php pinbin_category_ribbon(); ?>
					<?php endif; ?>

					<h1 class="entry-title"><?php pinbin_the_title(); ?></h1>
					<?php pinbin_entry_meta(); ?>
				</header>

				<div class="entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'pinbin' ),
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php if ( has_tag() ) : ?>
					<footer class="entry-footer">
						<?php the_tags( '<span class="tag-list">', '', '</span>' ); ?>
					</footer>
				<?php endif; ?>

			</div>

		</article>

		<?php pinbin_post_navigation(); ?>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>

		<?php
	endwhile;
	?>

</main>

<?php
get_footer();
