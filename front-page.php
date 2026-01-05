<?php
/**
 * Template Name: Front Page
 * Description: Custom Home Page Template for Internship Project
 */
get_header();
?>

<main id="home">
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
    <section class="featured-products">
        <div class="container">
            <h2>Featured Products</h2>
            <div class="product-grid">
                <?php
                $args = array(
                'post_type'      => 'product',
                'posts_per_page' => 4,
                );
                $products = new WP_Query($args);

                if ($products->have_posts()) :
                    while ($products->have_posts()) : $products->the_post(); ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail('medium');
                                } else {
                                    echo '<img src="' . get_template_directory_uri() . '/assets/images/default-product.jpg" alt="Default Product">';
                                }  
                                ?>
                            </div>
                            <div class="product-info">
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo wp_trim_words(get_the_content(), 15, '...'); ?></p>
                                <p class="price">
                                    <?php
                                    $price = get_post_meta(get_the_ID(), '_product_price', true);
                                    echo $price ? '$' . esc_html($price) : 'Contact for price';
                                    ?>
                                </p>
                                <p class="stock">
                                    <?php
                                    $stock = get_post_meta(get_the_ID(), '_product_stock', true);
                                    echo $stock ? 'In Stock: ' . esc_html($stock) : 'Stock info unavailable';
                                    ?>
                                </p>
                                <p class="rating">
                                <?php
                                $rating = get_post_meta(get_the_ID(), '_product_rating', true);
                                echo $rating ? 'Rating: ' . esc_html($rating) . '/5' : 'No rating yet';
                                ?>
                                </p>
                                <a href="<?php the_permalink(); ?>" class="btn">View Product</a>
                            </div>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>No featured products found.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>