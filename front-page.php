<?php
/**
 * Template Name: Front Page
 * Description: Custom Home Page Template for Internship Project
 */
get_header();
?>

<main id="home">
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1><?php bloginfo('name'); ?> — Your Trusted Store</h1>
                <p>Discover the latest products hand‑picked just for you.</p>
                <a href="<?php echo site_url('/products'); ?>" class="btn">Shop Now</a>
            </div>
            <div class="hero-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-banner.jpg" 
                     alt="Hero Banner">
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="container">
            <h2>Featured Products</h2>
            <div class="product-grid">
                <?php
                $products = [
                    [
                        'title' => 'Smartwatch',
                        'image' => get_template_directory_uri() . '/assets/images/tech/8.jpg',
                        'link'  => site_url('/products/smartwatch'),
                        'desc'  => 'Track your health and stay connected with this sleek smartwatch.',
                    ],
                    [
                        'title' => 'Laptop',
                        'image' => get_template_directory_uri() . '/assets/images/tech/7.jpg',
                        'link'  => site_url('/products/laptop'),
                        'desc'  => 'Powerful laptop with vibrant display and fast performance.',
                    ],
                    [
                        'title' => 'Digital Camera',
                        'image' => get_template_directory_uri() . '/assets/images/tech/6.jpg',
                        'link'  => site_url('/products/digital-camera'),
                        'desc'  => 'Capture stunning photos with this high-resolution digital camera.',
                    ],
                    [
                        'title' => 'Colorful Smartphone',
                        'image' => get_template_directory_uri() . '/assets/images/tech/3.jpg',
                        'link'  => site_url('/products/colorful-smartphone'),
                        'desc'  => 'Vibrant display and smooth performance in a stylish smartphone.',
                    ],
                ];

                foreach ($products as $product) {
                    (function($args) {
                        include get_template_directory() . '/templates/product-card.php';
                    })($product);
                }
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>