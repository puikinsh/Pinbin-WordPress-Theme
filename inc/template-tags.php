<?php
/**
 * Reusable output helpers.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Output the site branding: custom logo, or title plus description.
 */
function pinbin_site_branding() {
	echo '<div class="site-branding">';

	if ( has_custom_logo() ) {
		the_custom_logo();
	}

	$tag = ( is_front_page() && is_home() ) ? 'h1' : 'p';

	printf(
		'<%1$s class="site-title%2$s"><a href="%3$s" rel="home">%4$s</a></%1$s>',
		esc_attr( $tag ),
		has_custom_logo() ? ' screen-reader-text' : '',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);

	$description = get_bloginfo( 'description', 'display' );
	if ( $description && ! has_custom_logo() ) {
		printf( '<p class="site-description">%s</p>', esc_html( $description ) );
	}

	echo '</div>';
}

/**
 * Output the current post's title, with a fallback for untitled posts.
 *
 * WordPress allows a post to be published with an empty title. Echoing
 * the_title() straight into a link then produces a link with no accessible
 * name, and a heading with no text.
 *
 * @param string $before Markup before the title.
 * @param string $after  Markup after the title.
 */
function pinbin_the_title( $before = '', $after = '' ) {
	$title = get_the_title();

	if ( '' === trim( wp_strip_all_tags( $title ) ) ) {
		$title = esc_html_x( 'Untitled', 'placeholder for a post with no title', 'pinbin' );
	}

	echo wp_kses_post( $before . $title . $after );
}

/**
 * Output the category ribbon that rides the bottom edge of an image.
 *
 * This is the detail that makes a Pinbin grid look like Pinbin, so it survives
 * the rebuild -- just rendered as a blurred pill instead of a flat black bar.
 */
function pinbin_category_ribbon() {
	if ( ! get_theme_mod( 'pinbin_show_category_ribbon', true ) ) {
		return;
	}

	if ( 'post' !== get_post_type() ) {
		return;
	}

	$categories = get_the_category_list( ', ' );

	if ( ! $categories ) {
		return;
	}

	printf(
		'<div class="pinbin-ribbon"><span class="pinbin-ribbon__inner">%s</span></div>',
		wp_kses_post( $categories )
	);
}

/**
 * The sizes attribute for a grid card image: one grid column.
 *
 * The grid steps from one column on phones to 2, 3 and 4 across as the window
 * widens, stopping at the Customizer's maximum. A fixed four-column value let
 * a two- or three-column grid pick an image half the size it needed.
 *
 * @return string
 */
function pinbin_card_image_sizes() {
	$columns = (int) get_theme_mod( 'pinbin_grid_max_columns', 4 );

	$steps = array(
		'(max-width: 39.99em) 92vw',
		'(max-width: 63.99em) 46vw',
		'(max-width: 89.99em) 31vw',
	);

	if ( $columns <= 2 ) {
		return $steps[0] . ', 46vw';
	}
	if ( 3 === $columns ) {
		return $steps[0] . ', ' . $steps[1] . ', 31vw';
	}
	return implode( ', ', $steps ) . ', 23vw';
}

/**
 * Output post meta (author and date) for a single entry.
 */
function pinbin_entry_meta() {
	echo '<div class="entry-meta">';

	/*
	 * Orphaned posts and attachments can carry post_author 0, which would
	 * otherwise render a link with no text and no accessible name.
	 */
	$author_id   = (int) get_the_author_meta( 'ID' );
	$author_name = get_the_author();

	if ( $author_id > 0 && '' !== trim( (string) $author_name ) ) {
		printf(
			'<span class="entry-author">%s</span>',
			sprintf(
				/* translators: %s: post author name. */
				esc_html__( 'By %s', 'pinbin' ),
				'<a href="' . esc_url( get_author_posts_url( $author_id ) ) . '">' . esc_html( $author_name ) . '</a>'
			)
		);
	}

	printf(
		'<time class="entry-date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	echo '</div>';
}

/**
 * Output the compact date line used on grid cards.
 */
function pinbin_card_date() {
	printf(
		'<time class="pinbin-card__date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Output prev/next post navigation.
 */
function pinbin_post_navigation() {
	the_post_navigation(
		array(
			'prev_text'          => '<span class="nav-arrow" aria-hidden="true">&larr;</span><span class="nav-label">%title</span>',
			'next_text'          => '<span class="nav-label">%title</span><span class="nav-arrow" aria-hidden="true">&rarr;</span>',
			'screen_reader_text' => __( 'Post navigation', 'pinbin' ),
			'class'              => 'post-navigation',
		)
	);
}

/**
 * Output archive pagination.
 */
function pinbin_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => '<span class="nav-arrow" aria-hidden="true">&larr;</span><span>' . esc_html__( 'Newer', 'pinbin' ) . '</span>',
			'next_text'          => '<span>' . esc_html__( 'Older', 'pinbin' ) . '</span><span class="nav-arrow" aria-hidden="true">&rarr;</span>',
			'screen_reader_text' => __( 'Posts navigation', 'pinbin' ),
		)
	);
}

/**
 * Output the footer credit line.
 */
function pinbin_footer_credit() {
	$custom = get_theme_mod( 'pinbin_footer_credit', '' );

	if ( $custom ) {
		echo '<p class="site-credit">' . wp_kses_post( $custom ) . '</p>';
		return;
	}

	printf(
		'<p class="site-credit">&copy; %1$s %2$s &middot; %3$s</p>',
		esc_html( gmdate( 'Y' ) ),
		esc_html( get_bloginfo( 'name' ) ),
		sprintf(
			/* translators: %s: WordPress link. */
			esc_html__( 'Built with %s', 'pinbin' ),
			'<a href="' . esc_url( __( 'https://wordpress.org/', 'pinbin' ) ) . '" rel="nofollow">WordPress</a>'
		)
	);
}
