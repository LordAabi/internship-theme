<?php
get_header();

$term = get_queried_object(); // current category
?>

<main id="search-results">
  <div class="container">
    <h1 class="section-heading">
      Category: <?php echo esc_html($term->name); ?>
    </h1>

    <?php if (have_posts()) : ?>
      <div class="product-grid">
        <?php while (have_posts()) : the_post(); ?>
          <!-- Change to search-product-card and make it a link -->
          <a href="<?php the_permalink(); ?>" class="search-product-card">
            <div class="search-product-image">
              <?php
              if (has_post_thumbnail()) {
                the_post_thumbnail('medium', ['alt' => get_the_title()]);
              } else {
                echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/default-product.jpg') . '" alt="Default Product">';
              }
              ?>
            </div>
            <h3><?php the_title(); ?></h3>
            <p class="price">
              USD <?php echo esc_html(get_post_meta(get_the_ID(), '_product_price', true)); ?>
            </p>
            <p class="summary">
              <?php echo wp_trim_words(get_the_content(), 15, '...'); ?>
            </p>
            <!-- Remove stock, rating, and View Details button - they don't fit in search-product-card -->
          </a>
        <?php endwhile; ?>
      </div>

      <div class="pagination">
        <?php
        global $wp_query;
        echo paginate_links(array(
          'total' => $wp_query->max_num_pages,
          'prev_text' => '&laquo;',
          'next_text' => '&raquo;',
          'mid_size' => 2
        ));
        ?>
      </div>
    <?php else : ?>
      <p>No products found in this category.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>