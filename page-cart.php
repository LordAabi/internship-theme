<?php
/* Template Name: Cart */
get_header();

// Start session
if ( ! session_id() ) {
    session_start();
}

// Initialize cart if not set
if ( ! isset($_SESSION['cart']) ) {
    $_SESSION['cart'] = [];
}

// Handle remove item (restore stock)
if ( isset($_GET['remove']) ) {
    $remove_id   = intval($_GET['remove']);
    $qty_removed = $_SESSION['cart'][$remove_id] ?? 0;

    if ($qty_removed > 0) {
        $current_stock = get_post_meta($remove_id, '_product_stock', true);
        $new_stock     = $current_stock + $qty_removed;
        update_post_meta($remove_id, '_product_stock', $new_stock);
    }

    unset($_SESSION['cart'][$remove_id]);
}

// Handle update quantities (adjust stock differences)
if ( isset($_POST['update_cart']) && !empty($_POST['quantities']) ) {
    foreach ($_POST['quantities'] as $product_id => $new_qty) {
        $product_id = intval($product_id);
        $new_qty    = max(1, intval($new_qty)); // ensure at least 1
        $old_qty    = $_SESSION['cart'][$product_id] ?? 0;

        $current_stock = get_post_meta($product_id, '_product_stock', true);
        $diff          = $new_qty - $old_qty;

        if ($diff > 0) {
            // Increased quantity → reduce stock
            $new_stock = max(0, $current_stock - $diff);
            update_post_meta($product_id, '_product_stock', $new_stock);
        } elseif ($diff < 0) {
            // Decreased quantity → restore stock
            $new_stock = $current_stock + abs($diff);
            update_post_meta($product_id, '_product_stock', $new_stock);
        }

        $_SESSION['cart'][$product_id] = $new_qty;
    }
}

// Handle confirm order → move to checkout
if ( isset($_POST['confirm_order']) ) {
    // Keep a copy of cart for checkout
    $_SESSION['confirmed_cart'] = $_SESSION['cart'];
    $_SESSION['cart'] = [];

    wp_safe_redirect(site_url('/checkout'));
    exit;
}
?>

<main id="cart-page">
  <div class="container">
    <h1 class="section-heading">Your Cart</h1>

    <?php if (!empty($_SESSION['cart'])) : ?>
      <form method="post">
        <table class="cart-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Total</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $grand_total = 0;
            foreach ($_SESSION['cart'] as $product_id => $qty) :
              $product = get_post($product_id);
              if (!$product) continue; // skip invalid product IDs

              $price   = floatval(get_post_meta($product_id, '_product_price', true));
              $total   = $price * $qty;
              $grand_total += $total;
            ?>
              <tr data-product-id="<?php echo $product_id; ?>" 
                  data-price="<?php echo $price; ?>" 
                  data-stock="<?php echo get_post_meta($product_id, '_product_stock', true); ?>">
                <td><?php echo esc_html($product->post_title); ?></td>
                <td>$<?php echo number_format($price, 2); ?></td>
                <td>
                  <input type="number" class="qty-input" name="quantities[<?php echo $product_id; ?>]" value="<?php echo $qty; ?>" min="1">
                </td>
                <td class="row-total">$<?php echo number_format($total, 2); ?></td>
                <td><a href="?remove=<?php echo $product_id; ?>" class="btn">Remove</a></td>
              </tr>

            <?php endforeach; ?>
          </tbody>
        </table>

        <p class="cart-total">Grand Total: $<?php echo number_format($grand_total, 2); ?></p>
        <button type="submit" name="update_cart" class="btn">Update Cart</button>
        <button type="submit" name="confirm_order" class="btn">Confirm Order</button>
      </form>
    <?php else : ?>
      <p>Your cart is empty.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
