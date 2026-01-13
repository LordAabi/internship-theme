<?php
get_header();

$search_term = get_query_var('s');
$category    = get_query_var('product_category');

$args = array(
  'post_type'      => 'product',
  'posts_per_page' => 12,
  's'              => $search_term,
);

if (!empty($category)) {
  $args['tax_query'] = array(
    array(
      'taxonomy' => 'product_category',
      'field'    => 'slug',
      'terms'    => $category,
    ),
  );
}

$query = new WP_Query($args);
?>

<main id="search-results">
  <div class="container">
    <!-- Section heading matches your CSS -->
    <h1 class="section-heading">Search Results</h1>
    
    <!-- This matches the subtext class in your quote-card section -->
    <p class="subtext">
      Showing results for <strong><?php echo esc_html(get_search_query()); ?></strong>
      <?php if ($category) echo ' in <strong>' . esc_html($category) . '</strong>'; ?>
    </p>

    <?php if ($query->have_posts()) : ?>
      <!-- product-grid is correct -->
      <div class="product-grid">
        <?php while ($query->have_posts()) : $query->the_post(); ?>
          <!-- Use search-product-card (matches your CSS) -->
          <a href="<?php the_permalink(); ?>" class="search-product-card">
            <!-- Use search-product-image (matches your CSS) -->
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
            <!-- price class is correct -->
            <p class="price">
              USD <?php echo esc_html(get_post_meta(get_the_ID(), '_product_price', true)); ?>
            </p>
            <!-- summary class is correct -->
            <p class="summary">
              <?php echo wp_trim_words(get_the_content(), 15, '...'); ?>
            </p>
          </a>
        <?php endwhile; ?>
      </div>

      <!-- pagination class is correct -->
      <div class="pagination">
        <?php 
        echo paginate_links(array(
          'total' => $query->max_num_pages,
          'prev_text' => '&laquo;',
          'next_text' => '&raquo;',
          'mid_size' => 2
        )); 
        ?>
      </div>

      <?php wp_reset_postdata(); ?>
    <?php else : ?>
      <p>No products found.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>