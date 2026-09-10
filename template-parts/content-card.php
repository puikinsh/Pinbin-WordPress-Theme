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
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'pinbin-card' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="pinbin-card__media">
			<a class="pinbin-card__media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php
				the_post_thumbnail(
					'pinbin-card',
					array(
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			</a>
			<?php pinbin_category_ribbon(); ?>
		</div>
	<?php endif; ?>

	<div class="pinbin-card__body">

		<h2 class="pinbin-card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark"><?php pinbin_the_title(); ?></a>
		</h2>

		<?php pinbin_card_date(); ?>

		<?php if ( get_theme_mod( 'pinbin_show_excerpts', true ) ) : ?>
			<div class="pinbin-card__excerpt"><?php the_excerpt(); ?></div>
		<?php endif; ?>

		<span class="pinbin-card__arrow" aria-hidden="true">&rarr;</span>

	</div>

</article>
