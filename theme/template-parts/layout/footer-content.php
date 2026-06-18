<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package _tw
 */

?>

<footer id="colophon" class="mt-auto border-t border-neutral-200 bg-neutral-50">
	<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
		<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
			<aside role="complementary" aria-label="<?php esc_attr_e( 'Footer', '_tw' ); ?>" class="mb-8">
				<?php dynamic_sidebar( 'sidebar-1' ); ?>
			</aside>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'menu-2' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Footer Menu', '_tw' ); ?>" class="mb-6">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-2',
						'menu_class'     => 'footer-menu flex flex-wrap gap-4 text-sm text-neutral-600',
						'depth'          => 1,
						'container'      => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div class="text-sm text-neutral-500">
			<?php
			$_tw_blog_info = get_bloginfo( 'name' );
			if ( ! empty( $_tw_blog_info ) ) :
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="font-medium text-foreground hover:text-primary">
					<?php bloginfo( 'name' ); ?>
				</a>
				<span class="mx-1">·</span>
				<?php
			endif;

			printf(
				'<a href="%1$s" class="hover:text-primary">%2$s</a>',
				esc_url( __( 'https://wordpress.org/', '_tw' ) ),
				esc_html__( 'Powered by WordPress', '_tw' )
			);
			?>
		</div>
	</div>
</footer>
