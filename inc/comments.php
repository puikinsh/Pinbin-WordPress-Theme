<?php
/**
 * Comment rendering.
 *
 * 1.x hid avatars and the reply link with `display: none`, which quietly broke
 * threading. 2.0 renders a proper threaded list.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render a single comment.
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    Formatting args.
 * @param int        $depth   Current depth.
 */
function pinbin_comment( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment-body' ); ?>>
		<article class="comment-article">
			<footer class="comment-header">
				<?php if ( 0 !== (int) $args['avatar_size'] ) : ?>
					<div class="comment-avatar"><?php echo get_avatar( $comment, $args['avatar_size'] ); ?></div>
				<?php endif; ?>

				<div class="comment-identity">
					<span class="comment-author"><?php comment_author_link(); ?></span>
					<a class="comment-permalink" href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
						<time datetime="<?php comment_time( 'c' ); ?>"><?php comment_date(); ?></time>
					</a>
				</div>
			</footer>

			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'pinbin' ); ?></p>
			<?php endif; ?>

			<div class="comment-content"><?php comment_text(); ?></div>

			<div class="comment-actions">
				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'add_below' => 'comment',
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
							'before'    => '<span class="comment-reply">',
							'after'     => '</span>',
						)
					)
				);
				edit_comment_link( __( 'Edit', 'pinbin' ), '<span class="comment-edit">', '</span>' );
				?>
			</div>
		</article>
	<?php
	// WordPress closes the tag itself when the walker ends the element.
}

/**
 * Nudge the comment form fields into the theme's markup conventions.
 *
 * @param array $defaults Comment form defaults.
 * @return array
 */
function pinbin_comment_form_defaults( $defaults ) {
	return array_merge(
		$defaults,
		array(
			'title_reply'          => __( 'Leave a comment', 'pinbin' ),
			/* translators: %s: name of the comment author being replied to. */
			'title_reply_to'       => __( 'Reply to %s', 'pinbin' ),
			// Core's h3 skips a level under the h1 when a post has no comments yet.
			'title_reply_before'   => '<h2 id="reply-title" class="comment-reply-title">',
			'title_reply_after'    => '</h2>',
			'cancel_reply_link'    => __( 'Cancel', 'pinbin' ),
			'label_submit'         => __( 'Post comment', 'pinbin' ),
			'class_submit'         => 'pinbin-button',
			'comment_notes_before' => '',
		)
	);
}
add_filter( 'comment_form_defaults', 'pinbin_comment_form_defaults' );
