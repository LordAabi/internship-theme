<section class="footer-newsletter">
  <div class="container">
    <h2>Subscribe to our newsletter</h2>
    <p>Get daily news on upcoming offers from many suppliers all over the world</p>
    <form class="newsletter-form">
      <input type="email" placeholder="Enter your email" required>
      <button type="submit">Subscribe</button>
    </form>
  </div>
</section>

<footer class="site-footer">
  <div class="container footer-grid">

    <div class="footer-brand">
      <a href="<?php echo home_url(); ?>" class="brand-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="Site Logo">
      </a>
      <p class="brand-tagline">Best information about the company<br>goes here but now lorem ipsum is</p>
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
    </div>

    <div class="footer-menus">
      <div class="footer-column">
        <h4>About</h4>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Find store</a></li>
          <li><a href="#">Categories</a></li>
          <li><a href="#">Blogs</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h4>Partnership</h4>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Find store</a></li>
          <li><a href="#">Categories</a></li>
          <li><a href="#">Blogs</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h4>Information</h4>
        <ul>
          <li><a href="#">Help Center</a></li>
          <li><a href="#">Money Refund</a></li>
          <li><a href="#">Shipping</a></li>
          <li><a href="#">Contact us</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h4>For users</h4>
        <ul>
          <li><a href="#">Login</a></li>
          <li><a href="#">Register</a></li>
          <li><a href="#">Settings</a></li>
          <li><a href="#">My Orders</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-apps">
      <h4>Get apps</h4>
      <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/appstore.png" alt="App Store"></a>
      <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/googleplay.png" alt="Google Play"></a>
    </div>

  </div>

  <div class="footer-bottom">
    <p>©<?php echo date('Y'); ?> Ecommerce.</p>
    <div class="language-selector">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flag-us.png" alt="US Flag">
      <span>English</span>
    </div>
  </div>
</footer>
