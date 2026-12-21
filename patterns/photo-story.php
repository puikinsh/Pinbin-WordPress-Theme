<?php
/**
 * Title: Photo story
 * Slug: pinbin/photo-story
 * Categories: pinbin, featured
 * Keywords: story, essay, photo essay, series
 * Post Types: post
 * Description: A short photo essay: an introduction, a wide lead image, text, a pull quote and a square image grid.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'One or two sentences that set the scene: where you were, what the light was doing, and why you kept shooting.', 'pinbin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"align":"wide","sizeSlug":"large"} -->
<figure class="wp-block-image alignwide size-large"><img alt=""/><figcaption class="wp-element-caption"><?php esc_html_e( 'The lead image, with the place and the time it was taken.', 'pinbin' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tell the story behind the series. A paragraph or two is plenty: the pictures carry the rest.', 'pinbin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"is-style-pinbin-quote"} -->
<blockquote class="wp-block-quote is-style-pinbin-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The line from the story you would put on the wall.', 'pinbin' ); ?></p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:gallery {"columns":3,"linkTo":"none","align":"wide","className":"is-style-pinbin-grid"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-3 is-cropped is-style-pinbin-grid"></figure>
<!-- /wp:gallery -->
