<?php get_header(); ?>

<main id="archive-product">
    <div class="container">
        <h1>Our Products</h1>

        <?php if ( have_posts() ) : ?>
            <div class="product-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail('medium');
                                } else {
                                    echo '<img src="' . get_template_directory_uri() . '/assets/images/default-product.jpg" alt="Default Product">';
                                }
                            ?>
                        </div>
                        <div class="product-info">
                            <h2><?php the_title(); ?></h2>
                            <p><?php echo wp_trim_words( get_the_content(), 20, '...' ); ?></p>
                            
                            <p class="price">
                                <?php
                                $price = get_post_meta( get_the_ID(), '_product_price', true );
                                echo $price ? '$' . esc_html($price) : 'Contact for price';
                                ?>
                            </p>

                            <p class="stock">
                                <?php
                                $stock = get_post_meta( get_the_ID(), '_product_stock', true );
                                echo $stock ? 'In Stock: ' . esc_html($stock) : 'Stock info unavailable';
                                ?>
                            </p>

                            <p class="rating">
                                <?php
                                $rating = get_post_meta( get_the_ID(), '_product_rating', true );
                                echo $rating ? 'Rating: ' . esc_html($rating) . '/5' : 'No rating yet';
                                ?>
                            </p>

                            <a href="<?php the_permalink(); ?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else : ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>