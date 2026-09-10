<?php
/**
 * The header.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'pinbin' ); ?></a>

<div id="page" class="site">

	<header id="masthead" class="site-header">
		<div class="site-header__inner">

			<?php pinbin_site_branding(); ?>

			<?php if ( has_nav_menu( 'main_nav' ) ) : ?>
				<button
					class="nav-toggle"
					id="nav-toggle"
					aria-expanded="false"
					aria-controls="primary-menu"
				>
					<span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'pinbin' ); ?></span>
				</button>

				<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'pinbin' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'main_nav',
							'menu_id'        => 'primary-menu',
							'container'      => false,
							'depth'          => 3,
						)
					);
					?>
				</nav>
			<?php endif; ?>

		</div>
	</header>

	<div id="content" class="site-content">
