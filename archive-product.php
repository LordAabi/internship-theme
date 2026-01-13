<?php get_header(); ?>

<main id="search-results">
  <div class="container">
    <h1 class="section-heading">Our Products</h1>

    <?php if ( have_posts() ) : ?>
      <div class="product-grid">
        <?php while ( have_posts() ) : the_post(); ?>
          <!-- Change to search-product-card and make it a link -->
          <a href="<?php the_permalink(); ?>" class="search-product-card">
            <div class="search-product-image">
              <?php
              if ( has_post_thumbnail() ) {
                the_post_thumbnail('medium', ['alt' => get_the_title()]);
              } else {
                echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/default-product.jpg') . '" alt="Default Product">';
              }
              ?>
            </div>
            <h3><?php the_title(); ?></h3>
            <p class="price">
              <?php
              $price = get_post_meta( get_the_ID(), '_product_price', true );
              echo $price ? '$' . esc_html($price) : 'Contact for price';
              ?>
            </p>
            <p class="summary">
              <?php echo wp_trim_words( get_the_content(), 20, '...' ); ?>
            </p>
            <!-- Remove stock, rating, and View Details button - they don't fit search-product-card layout -->
          </a>
        <?php endwhile; ?>
      </div>

      <div class="pagination">
        <?php 
        the_posts_pagination(array(
          'prev_text' => '&laquo;',
          'next_text' => '&raquo;',
          'mid_size' => 2
        )); 
        ?>
      </div>

    <?php else : ?>
      <p>No products found.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>