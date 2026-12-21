<?php
/**
 * Title: About the photographer
 * Slug: pinbin/about-photographer
 * Categories: pinbin, about
 * Keywords: about, bio, portrait, contact
 * Description: A portrait beside a short bio and a contact button.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:image {"sizeSlug":"large","className":"is-style-pinbin-frame"} -->
<figure class="wp-block-image size-large is-style-pinbin-frame"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Hello, I take pictures', 'pinbin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A few lines about who you are, what you photograph and where you are based. Mention the kind of work you take on.', 'pinbin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Get in touch', 'pinbin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
