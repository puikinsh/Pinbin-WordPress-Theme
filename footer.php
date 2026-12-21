<?php
/**
 * The footer.
 *
 * @package Pinbin
 */

defined( 'ABSPATH' ) || exit;
?>
	</div><!-- #content -->

	<footer id="colophon" class="site-footer">

		<?php if ( is_active_sidebar( 'pinbin_footer' ) ) : ?>
			<div class="footer-widgets">
				<?php dynamic_sidebar( 'pinbin_footer' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'social' ) ) : ?>
			<nav class="social-navigation" aria-label="<?php esc_attr_e( 'Social links', 'pinbin' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'social',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div class="site-footer__bottom">
			<?php pinbin_footer_credit(); ?>
		</div>

	</footer>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
