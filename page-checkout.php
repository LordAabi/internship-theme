<?php
/* Template Name: Checkout */
get_header();

if ( ! session_id() ) {
    session_start();
}

$order_confirmed = false;
if ( isset($_POST['place_order']) ) {
    $name    = sanitize_text_field($_POST['customer_name']);
    $email   = sanitize_email($_POST['customer_email']);
    $address = sanitize_text_field($_POST['customer_address']);

    unset($_SESSION['confirmed_cart']);
    $order_confirmed = true;
}
?>

<main id="cart-page"> <!-- Changed from checkout-page to cart-page -->
  <div class="container checkout-container">
    <h1 class="section-heading">Checkout</h1>

    <?php if ($order_confirmed) : ?>
      <div class="success"> <!-- Added success wrapper -->
        <p>✅ Thank you <?php echo esc_html($name); ?>! Your order has been confirmed.</p>
        <a href="<?php echo site_url('/'); ?>" class="btn">Continue Shopping</a>
      </div>
    <?php else : ?>
      <?php if (!empty($_SESSION['confirmed_cart'])) : ?>
        <form method="post" class="checkout-grid">
          <!-- Left card: user info -->
          <div class="checkout-card info-card">
            <h2>Customer Information</h2>
            <label for="customer_name">Name</label>
            <input type="text" id="customer_name" name="customer_name" required>

            <label for="customer_email">Email</label>
            <input type="email" id="customer_email" name="customer_email" required>

            <label for="customer_address">Address</label>
            <textarea id="customer_address" name="customer_address" required></textarea>
          </div>

          <!-- Right card: delivery + place order -->
          <div class="checkout-card delivery-card">
            <h2>Delivery Options</h2>
            <label>
              <input type="radio" name="delivery_type" value="normal" checked>
              Normal Delivery (ETA: 3–5 days)
            </label>
            <label>
              <input type="radio" name="delivery_type" value="express">
              Express Delivery (ETA: 1–2 days)
            </label>

            <button type="submit" name="place_order" class="place-order-btn">Place Order</button>
          </div>
        </form>
      <?php else : ?>
        <p>Your cart is empty. Please add products before checking out.</p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>