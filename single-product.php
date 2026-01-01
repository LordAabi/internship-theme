<?php get_header(); ?>

<main id="single-product">
    <div class="container product-detail">
        
        <div class="product-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product-shoes.jpg" 
                 alt="Red Running Shoes product image">
        </div>

        <div class="product-info">
            <h2>Red Running Shoes</h2>
            <p>Lightweight and breathable running shoes designed for comfort and performance.</p>
            <p class="price">$99.99</p>
            <a href="#" class="btn">Add to Cart</a>
        </div>
        
    </div>
</main>

<?php get_footer(); ?>