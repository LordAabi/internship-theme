<?php
/**
 * Template Name: Single Product
 * Description: Displays individual product details
 */

get_header();

if (have_posts()) :
  while (have_posts()) : the_post();
    $price    = get_post_meta(get_the_ID(), '_product_price', true);
    $stock    = get_post_meta(get_the_ID(), '_product_stock', true);
    $rating   = get_post_meta(get_the_ID(), '_product_rating', true);
    $discount = get_post_meta(get_the_ID(), '_product_discount', true);
?>
<main id="single-product">

  <div class="container single-product-layout">

    <!-- Product Image -->
    <div class="product-image-large">
      <?php
      if (has_post_thumbnail()) {
        the_post_thumbnail('large', ['alt' => get_the_title()]);
      } else {
        echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/default-product.jpg') . '" alt="Default Product">';
      }
      ?>
    </div>

    <!-- Product Details -->
    <div class="product-details">
      <h1 class="product-title"><?php the_title(); ?></h1>

      <p class="product-price">
        USD <?php echo esc_html($price); ?>
        <?php if ($discount) : ?>
          <span class="discount-pill">-<?php echo esc_html($discount); ?>% OFF</span>
        <?php endif; ?>
      </p>

      <p class="stock">
        <?php echo $stock ? 'In Stock: ' . esc_html($stock) : 'Stock info unavailable'; ?>
      </p>

      <p class="rating">
        <?php echo $rating ? 'Rating: ' . esc_html($rating) . '/5' : 'No rating yet'; ?>
      </p>

      <div class="product-description">
        <?php the_content(); ?>
      </div>

      <!-- Add to Cart -->
      <?php
if (!session_id()) {
    session_start();
}

if (isset($_POST['add_to_cart'])) {
    $product_id = get_the_ID();
    $qty = intval($_POST['quantity']);

    // Initialize cart if not set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add to cart
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $qty;

    // Reduce stock dynamically
    $current_stock = get_post_meta($product_id, '_product_stock', true);
    if ($current_stock && $current_stock >= $qty) {
        $new_stock = $current_stock - $qty;
        update_post_meta($product_id, '_product_stock', $new_stock);
    }

    // Confirmation message with link to cart
    echo '<div class="success">✅ Product added to cart! <a href="' . site_url('/cart') . '" class="btn">View Cart</a></div>';
}
?>
      <form method="post" class="add-to-cart-form">
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit" name="add_to_cart" class="btn-add">Add to Cart</button>
      </form>

    </div><!-- /.product-details -->

  </div><!-- /.container -->

  <!-- Related Products -->
  <section class="related-products">
    <div class="container">
      <h2>Related Products</h2>
      <div class="related-grid">
        <?php
        $related_args = array(
          'post_type'      => 'product',
          'posts_per_page' => 4,
          'post__not_in'   => array(get_the_ID()),
        );
        $related = new WP_Query($related_args);
        if ($related->have_posts()) :
          while ($related->have_posts()) : $related->the_post();
        ?>
          <a href="<?php the_permalink(); ?>" class="related-card">
            <div class="related-image">
              <?php
              if (has_post_thumbnail()) {
                the_post_thumbnail('medium', ['alt' => get_the_title()]);
              } else {
                echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/default-product.jpg') . '" alt="Default Product">';
              }
              ?>
            </div>
            <h3><?php the_title(); ?></h3>
          </a>
        <?php
          endwhile;
          wp_reset_postdata();
        endif;
        ?>
      </div>
    </div>
  </section>

</main>
<?php
  endwhile;
endif;

get_footer();
?>