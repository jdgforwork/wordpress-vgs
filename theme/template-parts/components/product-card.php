<?php
/**
 * Product card component.
 *
 * @package _tw
 *
 * @var array $args Template arguments.
 */

$post = $args['post'] ?? null;

if ( ! $post instanceof WP_Post ) {
	return;
}

$permalink = get_permalink( $post );
$title     = get_the_title( $post );
$excerpt   = get_the_excerpt( $post );
?>

<article class="vgs-product-card group flex h-full flex-col overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-sm transition hover:shadow-md">
	<a href="<?php echo esc_url( $permalink ); ?>" class="relative block aspect-[4/3] overflow-hidden bg-neutral-100">
		<?php if ( has_post_thumbnail( $post ) ) : ?>
			<?php
			echo get_the_post_thumbnail(
				$post,
				'vgs-product-card',
				array(
					'class' => 'h-full w-full object-cover transition duration-300 group-hover:scale-105',
					'alt'   => esc_attr( $title ),
				)
			);
			?>
		<?php else : ?>
			<div class="flex h-full items-center justify-center text-sm text-neutral-400">
				<?php esc_html_e( 'Sin imagen', '_tw' ); ?>
			</div>
		<?php endif; ?>
	</a>

	<div class="flex flex-1 flex-col p-4 sm:p-5">
		<h3 class="mb-2 text-lg font-semibold leading-tight text-foreground">
			<a href="<?php echo esc_url( $permalink ); ?>" class="hover:text-primary">
				<?php echo esc_html( $title ); ?>
			</a>
		</h3>

		<?php if ( $excerpt ) : ?>
			<p class="mb-4 line-clamp-3 flex-1 text-sm text-neutral-600">
				<?php echo esc_html( wp_strip_all_tags( $excerpt ) ); ?>
			</p>
		<?php endif; ?>

		<a
			href="<?php echo esc_url( $permalink ); ?>"
			class="mt-auto inline-flex items-center text-sm font-medium text-primary hover:underline"
		>
			<?php esc_html_e( 'Ver producto', '_tw' ); ?>
			<span aria-hidden="true" class="ml-1">→</span>
		</a>
	</div>
</article>
