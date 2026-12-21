<?php
/**
 * Single page.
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
