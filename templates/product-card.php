<?php
$args = wp_parse_args($args, [
    'title' => 'Product Title',
    'image' => get_template_directory_uri() . '/assets/images/placeholder.jpg',
    'link'  => site_url('/products/sample-product'),
    'desc'  => 'Short description here',
]);
?>

<div class="product-card">
    <img src="<?php echo esc_url($args['image']); ?>" alt="<?php echo esc_attr($args['title']); ?>">
    <h3><?php echo esc_html($args['title']); ?></h3>
    <p><?php echo esc_html($args['desc']); ?></p>
    <a href="<?php echo esc_url($args['link']); ?>" class="btn">View Details</a>
</div>