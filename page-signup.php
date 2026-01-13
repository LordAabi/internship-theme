<?php
/* Template Name: Signup */
get_header();

if ( isset($_POST['register_user']) ) {
    $allowed_roles = ['customer', 'seller'];
    $role = in_array($_POST['role'], $allowed_roles) ? $_POST['role'] : 'customer';

    $userdata = array(
        'user_login' => sanitize_user($_POST['username']),
        'user_email' => sanitize_email($_POST['email']),
        'user_pass'  => $_POST['password'],
        'role'       => $role,
    );
    $user_id = wp_insert_user($userdata);

    if ( is_wp_error($user_id) ) {
        $error = $user_id->get_error_message();
    } else {
        wp_safe_redirect(home_url('/Login'));
        exit;
    }
}

?>

<main id="search-results">
  <div class="container">
    <div class="checkout-card auth-container">
      <h1 class="section-heading">Sign Up</h1>
      
      <?php if (!empty($error)): ?>
        <div class="error">
          <?php echo esc_html($error); ?>
        </div>
      <?php endif; ?>
      
      <form method="post" class="auth-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <label for="role">Register as:</label>
        <select id="role" name="role" required>
          <option value="customer">Customer</option>
          <option value="seller">Seller</option>
        </select>

        <button type="submit" name="register_user" class="btn auth-btn">Sign Up</button>
      </form>
      
      <p class="auth-link">
        Already have an account? <a href="<?php echo site_url('/Login'); ?>">Log in</a>
      </p>
    </div>
  </div>
</main>

<?php get_footer(); ?>