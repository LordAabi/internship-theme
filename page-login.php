<?php
/* Template Name: Login */
get_header();

if ( isset($_POST['login_user']) ) {
    $creds = array(
        'user_login'    => sanitize_user($_POST['username']),
        'user_password' => $_POST['password'],
        'remember'      => true
    );
    $user = wp_signon($creds, false);

    if ( is_wp_error($user) ) {
        $error = $user->get_error_message();
    } else {
        wp_safe_redirect(home_url());
        exit;
    }
}
?>

<main id="search-results">
  <div class="container">
    <div class="checkout-card auth-container">
      <h1 class="section-heading">Login</h1>
      
      <?php if (!empty($error)): ?>
        <div class="error">
          <?php echo esc_html($error); ?>
        </div>
      <?php endif; ?>
      
      <form method="post" class="auth-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="login_user" class="btn auth-btn">Login</button>
      </form>
      
      <p class="auth-link">
        Don't have an account? <a href="<?php echo site_url('/signup'); ?>">Sign up</a>
      </p>
    </div>
  </div>
</main>

<?php get_footer(); ?>