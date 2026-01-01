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
?>