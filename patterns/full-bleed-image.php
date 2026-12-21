<?php
/**
 * Title: Wide image with caption
 * Slug: pinbin/full-bleed-image
 * Categories: pinbin, featured
 * Keywords: image, photo, wide, caption
 * Block Types: core/image
 * Description: A wide image with a centred caption beneath it.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:image {"align":"wide","sizeSlug":"large"} -->
<figure class="wp-block-image alignwide size-large"><img alt=""/><figcaption class="wp-element-caption"><?php esc_html_e( 'Add a caption', 'pinbin' ); ?></figcaption></figure>
<!-- /wp:image -->
