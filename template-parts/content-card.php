<?php
/**
 * The grid card -- Pinbin's signature unit.
 *
 * Image first, translucent category ribbon on the image's bottom edge, then
 * title, date, excerpt and the arrow affordance.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

// Use the same filtered classes for the article and the audible sticky label.
$pinbin_card_classes = get_post_class( 'pinbin-card' );
?>
<article id="post-<?php the_ID(); ?>" class="<?php echo esc_attr( implode( ' ', $pinbin_card_classes ) ); ?>">

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="pinbin-card__media">
			<a class="pinbin-card__media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php
				the_post_thumbnail(
					'pinbin-card',
					/*
					 * No explicit loading attribute: core leaves the first
					 * cards (above the fold) eager, gives the first one
					 * fetchpriority="high", and lazy-loads the rest.
					 */
					array(
						'decoding' => 'async',
						'sizes'    => pinbin_card_image_sizes(),
					)
				);
				?>
			</a>
			<?php pinbin_category_ribbon(); ?>
		</div>
	<?php endif; ?>

	<div class="pinbin-card__body">

		<h2 class="pinbin-card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark">
				<?php
				// The accent ring marks a sticky post visually; say it for screen readers too.
				if ( in_array( 'sticky', $pinbin_card_classes, true ) ) :
					?>
					<span class="screen-reader-text"><?php echo esc_html_x( 'Featured:', 'prefix to a sticky post title', 'pinbin' ); ?></span>
				<?php endif; ?>
				<?php pinbin_the_title(); ?>
			</a>
		</h2>

		<?php pinbin_card_date(); ?>

		<?php if ( get_theme_mod( 'pinbin_show_excerpts', true ) ) : ?>
			<div class="pinbin-card__excerpt"><?php the_excerpt(); ?></div>
		<?php endif; ?>

		<span class="pinbin-card__arrow" aria-hidden="true">&rarr;</span>

	</div>

</article>
