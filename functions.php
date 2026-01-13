<?php
// ===== Enqueue Assets =====
function internship_enqueue_assets() {
    wp_enqueue_style('internship-main', get_template_directory_uri() . '/assets/css/main.css'); 
    wp_enqueue_script('internship-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true); 
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');
}
add_action('wp_enqueue_scripts', 'internship_enqueue_assets');

// ===== Theme Setup =====
function internship_theme_setup() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'internship-theme'),
    ));
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'internship_theme_setup');

// ===== Register Product CPT =====
function internship_register_products_cpt() {
    $labels = array(
        'name'               => 'Products',
        'singular_name'      => 'Product',
        'menu_name'          => 'Products',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Product',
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
        'capability_type'    => 'product',   // custom caps
        'map_meta_cap'       => true,        // map caps properly
    );

    register_post_type('product', $args);
}
add_action('init', 'internship_register_products_cpt');

// ===== Register Product Taxonomy =====
function internship_register_product_taxonomy() {
    register_taxonomy(
        'product_category',
        'product',
        array(
            'label' => __('Product Categories', 'internship-theme'),
            'rewrite' => array('slug' => 'product-category'),
            'hierarchical' => true,
            'show_admin_column' => true,
        )
    );
} 
add_action('init', 'internship_register_product_taxonomy');

// ===== Metabox: Price =====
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

// ===== Metabox: Stock =====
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

// ===== Metabox: Rating =====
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

// ===== Custom Roles =====
function mytheme_add_custom_roles() {
    // Customer role
    add_role(
        'customer',
        'Customer',
        array(
            'read' => true,
        )
    );

    // Seller role
    add_role(
        'seller',
        'Seller',
        array(
            'read' => true,
            'upload_files' => true, // allow product images
        )
    );

    // Add product + taxonomy capabilities to seller
    $role = get_role('seller');
    if ($role) {
        $caps = array(
            // product post type caps
            'edit_product',
            'read_product',
            'delete_product',
            'edit_products',
            'edit_others_products',
            'publish_products',
            'read_private_products',
            'delete_products',
            'delete_private_products',
            'delete_published_products',
            'delete_others_products',
            'edit_private_products',
            'edit_published_products',
            // taxonomy caps
            'manage_product_terms',
            'edit_product_terms',
            'delete_product_terms',
            'assign_product_terms',
        );
        foreach ($caps as $cap) {
            $role->add_cap($cap);
        }
    }
}
add_action('init', 'mytheme_add_custom_roles');

// ===== Helper: Unique Products Query =====
function get_unique_products($count, $exclude_ids = array(), $category = '') {
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $count,
        'post__not_in' => $exclude_ids
    );
    
    if(!empty($category)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_category',
                'field' => 'slug',
                'terms' => $category
            ),
        );
    }
    return new WP_Query($args);
}
// Redirect non-logged-in users away from checkout
function internship_protect_checkout() {
    if ( is_page('checkout') && ! is_user_logged_in() ) {
        wp_safe_redirect( site_url('/login') ); // send them to your custom login page
        exit;
    }
}
add_action('template_redirect', 'internship_protect_checkout');

?>
