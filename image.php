<?php
/**
 * Attachment template for images.
 *
 * Renders the image itself rather than relying on core's prepend_attachment(),
 * which wraps the image in a self-link that has no accessible name whenever the
 * image has no alt text.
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

		$pinbin_alt          = get_post_meta( get_the_ID(), '_wp_attachment_image_alt', true );
		$pinbin_fallback_alt = get_the_title();
		if ( '' === trim( (string) $pinbin_fallback_alt ) ) {
			$pinbin_fallback_alt = esc_html__( 'Attached image', 'pinbin' );
		}
		$pinbin_caption = wp_get_attachment_caption( get_the_ID() );
		$pinbin_parent  = wp_get_post_parent_id( get_the_ID() );
		?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'pinbin-single' ); ?>>

			<figure class="pinbin-single__media">
				<?php
				echo wp_get_attachment_image(
					get_the_ID(),
					'full',
					false,
					array(
						/*
						 * Fall back to the attachment title so the image is never
						 * announced as an unnamed graphic. An explicitly empty
						 * alt on a decorative upload is respected.
						 */
						'alt'           => '' !== $pinbin_alt ? $pinbin_alt : $pinbin_fallback_alt,
						'fetchpriority' => 'high',
						'decoding'      => 'async',
					)
				);
				?>
				<?php if ( $pinbin_caption ) : ?>
					<figcaption class="wp-caption-text"><?php echo wp_kses_post( $pinbin_caption ); ?></figcaption>
				<?php endif; ?>
			</figure>

			<div class="pinbin-single__body">

				<header class="entry-header">
					<h1 class="entry-title"><?php pinbin_the_title(); ?></h1>
					<?php pinbin_entry_meta(); ?>
				</header>

				<?php
				/*
				 * The caption (the attachment's excerpt) is already shown under
				 * the image; this block is for the description.
				 */
				if ( '' !== trim( get_the_content() ) ) :
					?>
					<div class="entry-content">
						<?php
						/*
						 * Drop core's prepend_attachment() for this render: the
						 * image is already displayed above.
						 */
						remove_filter( 'the_content', 'prepend_attachment' );
						the_content();
						add_filter( 'the_content', 'prepend_attachment' );
						?>
					</div>
				<?php endif; ?>

				<footer class="entry-footer">
					<p class="attachment-meta">
						<a href="<?php echo esc_url( wp_get_attachment_url( get_the_ID() ) ); ?>">
							<?php esc_html_e( 'View full-size image', 'pinbin' ); ?>
						</a>
						<?php if ( $pinbin_parent ) : ?>
							<span class="attachment-parent">
								<?php
								printf(
									/* translators: %s: parent post title. */
									esc_html__( 'Published in %s', 'pinbin' ),
									'<a href="' . esc_url( get_permalink( $pinbin_parent ) ) . '">' . esc_html( get_the_title( $pinbin_parent ) ) . '</a>'
								);
								?>
							</span>
						<?php endif; ?>
					</p>
				</footer>

			</div>

		</article>

		<nav class="post-navigation image-navigation" aria-label="<?php esc_attr_e( 'Image navigation', 'pinbin' ); ?>">
			<div class="nav-links">
				<div class="nav-previous"><?php previous_image_link( false, '<span class="nav-arrow" aria-hidden="true">&larr;</span><span class="nav-label">' . esc_html__( 'Previous image', 'pinbin' ) . '</span>' ); ?></div>
				<div class="nav-next"><?php next_image_link( false, '<span class="nav-label">' . esc_html__( 'Next image', 'pinbin' ) . '</span><span class="nav-arrow" aria-hidden="true">&rarr;</span>' ); ?></div>
			</div>
		</nav>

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
