<?php get_header(); ?>

<main id="single-product">
    <div class="container product-detail">
        
        <div class="product-image">
            <?php if ( has_post_thumbnail() ) {
                the_post_thumbnail('large');
            } ?>
        </div>

        <div class="product-info">
            <h2><?php the_title(); ?></h2>
            <div class="description">
                <?php the_content(); ?>
            </div>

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

            <a href="#" class="btn">Add to Cart</a>
        </div>
        
    </div>
</main>

<?php get_footer(); ?>