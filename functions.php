<?php
function internship_enqueue_assets() {
    wp_enqueue_style('internship-main', get_template_directory_uri() . '/assets/css/main.css'); 
    wp_enqueue_script('internship-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true); 
}
add_action('wp_enqueue_scripts', 'internship_enqueue_assets');

function internship_theme_setup() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'internship-theme'),
    ));
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'internship_theme_setup');

function internship_register_products_cpt() {
    $labels = array(
        'name'               => 'Products',
        'singular_name'      => 'Product',
        'menu_name'          => 'Products',
        'name_admin_bar'     => 'Product',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Product',
        'new_item'           => 'New Product',
        'edit_item'          => 'Edit Product',
        'view_item'          => 'View Product',
        'all_items'          => 'All Products',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'products'),
        'supports'           => array('title', 'editor', 'thumbnail'),
        'menu_icon'          => 'dashicons-cart',
    );

    register_post_type('product', $args);
}
add_action('init', 'internship_register_products_cpt');


function internship_add_price_metabox() {
    add_meta_box(
        'internship_product_price',
        'Product Price',
        'internship_product_price_callback',
        'product',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'internship_add_price_metabox');

function internship_product_price_callback($post) {
    $value = get_post_meta($post->ID, '_product_price', true);
    echo '<label for="internship_product_price_field">Price ($)</label>';
    echo '<input type="text" id="internship_product_price_field" name="internship_product_price_field" value="' . esc_attr($value) . '" />';
}

function internship_save_product_price($post_id) {
    if (array_key_exists('internship_product_price_field', $_POST)) {
        update_post_meta(
            $post_id,
            '_product_price',
            sanitize_text_field($_POST['internship_product_price_field'])
        );
    }
}
add_action('save_post', 'internship_save_product_price');


function internship_add_stock_metabox() {
    add_meta_box(
        'internship_product_stock',
        'Product Stock',
        'internship_product_stock_callback',
        'product',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'internship_add_stock_metabox');

function internship_product_stock_callback($post) {
    $value = get_post_meta($post->ID, '_product_stock', true);
    echo '<label for="internship_product_stock_field">Stock Quantity</label>';
    echo '<input type="number" id="internship_product_stock_field" name="internship_product_stock_field" value="' . esc_attr($value) . '" />';
}

function internship_save_product_stock($post_id) {
    if (array_key_exists('internship_product_stock_field', $_POST)) {
        update_post_meta(
            $post_id,
            '_product_stock',
            intval($_POST['internship_product_stock_field'])
        );
    }
}
add_action('save_post', 'internship_save_product_stock');


function internship_add_rating_metabox() {
    add_meta_box(
        'internship_product_rating',
        'Product Rating',
        'internship_product_rating_callback',
        'product',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'internship_add_rating_metabox');

function internship_product_rating_callback($post) {
    $value = get_post_meta($post->ID, '_product_rating', true);
    echo '<label for="internship_product_rating_field">Rating (1–5)</label>';
    echo '<input type="number" min="1" max="5" id="internship_product_rating_field" name="internship_product_rating_field" value="' . esc_attr($value) . '" />';
}

function internship_save_product_rating($post_id) {
    if (array_key_exists('internship_product_rating_field', $_POST)) {
        update_post_meta(
            $post_id,
            '_product_rating',
            intval($_POST['internship_product_rating_field'])
        );
    }
}
add_action('save_post', 'internship_save_product_rating');
?>