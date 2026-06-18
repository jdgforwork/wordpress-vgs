<?php
/**
 * Front page template.
 *
 * @package _tw
 */

get_header();

$products_query   = vgs_get_latest_productos( 6 );
$section_title    = get_theme_mod( 'vgs_products_section_title', __( 'Nuestros productos', '_tw' ) );
$has_slider       = ! empty( vgs_get_home_slides() );
?>

<main id="primary" class="vgs-front-page">
	<?php if ( $has_slider ) : ?>
		<?php get_template_part( 'template-parts/components/hero', 'slider' ); ?>
	<?php endif; ?>

	<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8" aria-labelledby="vgs-products-heading">
		<div class="mb-8 flex flex-col gap-3 sm:mb-10 sm:flex-row sm:items-end sm:justify-between">
			<h2 id="vgs-products-heading" class="text-2xl font-bold text-foreground sm:text-3xl">
				<?php echo esc_html( $section_title ); ?>
			</h2>

			<?php if ( $products_query->have_posts() ) : ?>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'producto' ) ); ?>" class="text-sm font-medium text-primary hover:underline">
					<?php esc_html_e( 'Ver todos', '_tw' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( $products_query->have_posts() ) : ?>
			<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				while ( $products_query->have_posts() ) :
					$products_query->the_post();
					vgs_render_product_card( get_post() );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="rounded-lg border border-dashed border-neutral-300 bg-neutral-50 p-8 text-center">
				<p class="text-neutral-600">
					<?php esc_html_e( 'Aún no hay productos publicados. Crea entradas en Productos desde el panel de administración.', '_tw' ); ?>
				</p>
			</div>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
