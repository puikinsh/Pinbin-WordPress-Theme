<?php
/**
 * Comments template.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-area pinbin-panel">

	<?php if ( have_comments() ) : ?>

		<h2 class="comments-title">
			<?php
			$pinbin_count = get_comments_number();
			printf(
				esc_html(
					/* translators: %s: comment count. */
					_n( '%s comment', '%s comments', $pinbin_count, 'pinbin' )
				),
				esc_html( number_format_i18n( $pinbin_count ) )
			);
			?>
		</h2>

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'callback'    => 'pinbin_comment',
					'style'       => 'ol',
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'pinbin' ); ?></p>
		<?php endif; ?>

	<?php endif; ?>

	<?php comment_form(); ?>

</section>
