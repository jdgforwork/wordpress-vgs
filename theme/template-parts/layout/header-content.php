<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package _tw
 */

?>

<header id="masthead" class="border-b border-neutral-200 bg-white">
	<div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
		<div class="site-branding">
			<?php if ( is_front_page() ) : ?>
				<h1 class="text-xl font-bold tracking-tight text-foreground sm:text-2xl">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="hover:text-primary">
						<?php bloginfo( 'name' ); ?>
					</a>
				</h1>
			<?php else : ?>
				<p class="text-xl font-bold tracking-tight text-foreground sm:text-2xl">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="hover:text-primary">
						<?php bloginfo( 'name' ); ?>
					</a>
				</p>
			<?php endif; ?>

			<?php
			$_tw_description = get_bloginfo( 'description', 'display' );
			if ( $_tw_description || is_customize_preview() ) :
				?>
				<p class="mt-1 text-sm text-neutral-500"><?php echo $_tw_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
		</div>

		<nav id="site-navigation" class="site-navigation" aria-label="<?php esc_attr_e( 'Main Navigation', '_tw' ); ?>">
			<button
				type="button"
				class="vgs-nav-toggle inline-flex items-center rounded-md border border-neutral-300 px-3 py-2 text-sm font-medium text-foreground lg:hidden"
				aria-controls="primary-menu"
				aria-expanded="false"
			>
				<?php esc_html_e( 'Menú', '_tw' ); ?>
			</button>

			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-1',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'vgs-primary-menu hidden flex-col gap-2 lg:flex lg:flex-row lg:items-center lg:gap-6',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>
	</div>
</header>
