<?php
/**
 * Home page template helpers.
 *
 * @package _tw
 */

/**
 * Render a product card for the given post.
 *
 * @param WP_Post|int|null $post Post object or ID.
 */
function vgs_render_product_card( $post = null ) {
	$post = get_post( $post );

	if ( ! $post || 'producto' !== $post->post_type ) {
		return;
	}

	get_template_part( 'template-parts/components/product', 'card', array( 'post' => $post ) );
}

/**
 * Query the latest products for the home page.
 *
 * @param int $count Number of products to fetch.
 * @return WP_Query
 */
function vgs_get_latest_productos( $count = 6 ) {
	return new WP_Query(
		array(
			'post_type'      => 'producto',
			'posts_per_page' => $count,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);
}
