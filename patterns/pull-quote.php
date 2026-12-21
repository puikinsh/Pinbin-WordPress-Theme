<?php
/**
 * Title: Pull quote
 * Slug: pinbin/pull-quote
 * Categories: pinbin, text
 * Keywords: quote, pull quote, testimonial
 * Block Types: core/quote
 * Description: A centred serif quote for a line worth pulling out of the body copy.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:quote {"className":"is-style-pinbin-quote"} -->
<blockquote class="wp-block-quote is-style-pinbin-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( 'A short line worth pulling out of the body copy.', 'pinbin' ); ?></p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->
