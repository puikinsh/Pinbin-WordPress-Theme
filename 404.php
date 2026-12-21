<?php
/**
 * 404 template.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main site-main--single">

	<section class="pinbin-panel error-404 not-found">

		<h1 class="page-title"><?php esc_html_e( 'That page has gone missing', 'pinbin' ); ?></h1>

		<p><?php esc_html_e( 'The link may be broken, or the page may have moved. Try a search instead.', 'pinbin' ); ?></p>

		<?php get_search_form( array( 'aria_label' => __( 'Search the site', 'pinbin' ) ) ); ?>

		<p class="error-404__home">
			<a class="pinbin-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to home', 'pinbin' ); ?>
			</a>
		</p>

	</section>

</main>

<?php
get_footer();
