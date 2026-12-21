<?php
/**
 * The main template -- renders the masonry grid.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main">

	<?php if ( have_posts() ) : ?>

		<?php if ( ! is_front_page() && ( is_archive() || is_home() ) ) : ?>
			<header class="page-header pinbin-panel">
				<?php
				if ( is_home() ) {
					// The posts page. Core's archive title for it is a generic "Archives".
					printf( '<h1 class="page-title">%s</h1>', esc_html( (string) single_post_title( '', false ) ) );
				} else {
					the_archive_title( '<h1 class="page-title">', '</h1>' );
					the_archive_description( '<div class="archive-description">', '</div>' );
				}
				?>
			</header>
		<?php endif; ?>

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
