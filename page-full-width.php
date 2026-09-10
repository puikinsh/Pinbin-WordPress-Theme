<?php
/**
 * Template Name: Full Width
 *
 * Drops the reading-width constraint so galleries, wide images and full-bleed
 * blocks can use the whole viewport. Useful for portfolio and gallery pages.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main site-main--full">

	<?php
	while ( have_posts() ) :
		the_post();
		?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'pinbin-single pinbin-single--full' ); ?>>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="pinbin-single__media">
					<?php the_post_thumbnail( 'full', array( 'fetchpriority' => 'high' ) ); ?>
				</figure>
			<?php endif; ?>

			<div class="pinbin-single__body">

				<header class="entry-header">
					<h1 class="entry-title"><?php pinbin_the_title(); ?></h1>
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

			</div>

		</article>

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
