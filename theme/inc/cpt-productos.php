<?php
/**
 * Custom Post Type: Productos
 *
 * @package _tw
 */

/**
 * Register the Productos custom post type.
 */
function vgs_register_productos_cpt() {
	$labels = array(
		'name'                  => __( 'Productos', '_tw' ),
		'singular_name'         => __( 'Producto', '_tw' ),
		'menu_name'             => __( 'Productos', '_tw' ),
		'name_admin_bar'        => __( 'Producto', '_tw' ),
		'add_new'               => __( 'Añadir nuevo', '_tw' ),
		'add_new_item'          => __( 'Añadir nuevo producto', '_tw' ),
		'new_item'              => __( 'Nuevo producto', '_tw' ),
		'edit_item'             => __( 'Editar producto', '_tw' ),
		'view_item'             => __( 'Ver producto', '_tw' ),
		'all_items'             => __( 'Todos los productos', '_tw' ),
		'search_items'          => __( 'Buscar productos', '_tw' ),
		'not_found'             => __( 'No se encontraron productos.', '_tw' ),
		'not_found_in_trash'    => __( 'No hay productos en la papelera.', '_tw' ),
		'featured_image'        => __( 'Imagen del producto', '_tw' ),
		'set_featured_image'    => __( 'Establecer imagen del producto', '_tw' ),
		'remove_featured_image' => __( 'Quitar imagen del producto', '_tw' ),
		'use_featured_image'    => __( 'Usar como imagen del producto', '_tw' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'productos' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-cart',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest'       => true,
	);

	register_post_type( 'producto', $args );
}
add_action( 'init', 'vgs_register_productos_cpt' );
