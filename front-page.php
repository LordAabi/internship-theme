<?php
/**
 * Template Name: Front Page
 * Description: Custom Home Page Template for Internship Project
 */
get_header();
?>
<?php
$shown_products = array();
?>
<main id="home">

  <!-- Banner Layout -->
  <section class="banner-layout">
    <div class="container">

      <!-- Floating Banner Card -->
      <div class="banner-card">

        <!-- Left Sidebar -->
        <aside class="sidebar-categories">
          <ul>
            <li class="active">Automobiles</li>
            <li>Clothes and wear</li>
            <li>Home interiors</li>
            <li>Computer and tech</li>
            <li>Tools, equipments</li>
            <li>Sports and outdoor</li>
            <li>Animal and pets</li>
            <li>Machinery tools</li>
            <li>More category</li>
          </ul>
        </aside>

        <!-- Center Hero -->
        <section class="hero">
          <div class="hero-content">
            <h1>Latest trending<br>Electronic items</h1>
            <a href="<?php echo site_url('/products'); ?>" class="btn">Learn more</a>
          </div>
          <div class="hero-bg"
               style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-banner.jpg');">
          </div>
        </section>

<!-- Right Sidebar -->
<!-- Right Sidebar -->
<aside class="sidebar-actions">
  <div class="user-greeting">
    <?php if ( is_user_logged_in() ) : 
      $user = wp_get_current_user(); ?>
      <p>Hi, <?php echo esc_html( $user->display_name ); ?><br>Welcome back!</p>

      <?php if ( in_array( 'seller', (array) $user->roles ) ) : ?>
        <a href="<?php echo admin_url('edit.php?post_type=product'); ?>" class="btn-join">Manage Products</a>
      <?php endif; ?>

      <a href="<?php echo wp_logout_url( home_url() ); ?>" class="btn-login">Log out</a>

    <?php else : ?>
      <p>Hi, user<br>let’s get started</p>
      <a href="<?php echo site_url('/Signup'); ?>" class="btn-join">Join now</a>
      <a href="<?php echo site_url('/Login'); ?>" class="btn-login">Log in</a>
    <?php endif; ?>
  </div>

  <div class="promo-box orange">
    Get US $10 off<br>with a new supplier
  </div>
  <div class="promo-box teal">
    Send quotes with<br>supplier preferences
  </div>
</aside>


      </div><!-- /.banner-card -->
    </div><!-- /.container -->
  </section><!-- /.banner-layout -->

  <!-- Featured Products -->
  <section class="featured-products">
    <div class="container">
      <div class="featured-card">
        <div class="six-part-grid">

          <!-- First Column: Deals & Offers -->
          <div class="deal-panel">
            <h2 class="deal-title">Deals and offers</h2>
            <p class="deal-category">Hygiene products</p>
            <div class="countdown">
              <div class="time-box"><span class="number">04</span><span class="label">Days</span></div>
              <div class="time-box"><span class="number">13</span><span class="label">Hours</span></div>
              <div class="time-box"><span class="number">34</span><span class="label">Minutes</span></div>
              <div class="time-box"><span class="number">56</span><span class="label">Seconds</span></div>
            </div>
          </div>

          <!-- Next 5 Columns: Product Cells -->
          <?php
          $args = array(
            'post_type' => 'product',
            'posts_per_page' => 5,
          );
          $products = new WP_Query($args);
          if ($products->have_posts()) :
            while ($products->have_posts()) : $products->the_post();
            ?>
              <a href="<?php the_permalink(); ?>" class="product-cell">
                <div class="product-image">
                  <?php
                  if (has_post_thumbnail()) {
                    the_post_thumbnail('medium', ['alt' => get_the_title()]);
                  } else {
                    echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/default-product.jpg') . '" alt="Default Product">';
                  }
                  ?>
                </div>
                <span class="discount-pill">
                  <?php
                  $discount = get_post_meta(get_the_ID(), '_product_discount', true) ?: '';
                  echo $discount !== '' ? esc_html(floatval($discount)) . '% OFF' : 'Sale';
                  ?>
                </span>
              </a>
            <?php endwhile;
            wp_reset_postdata();
          else :
            echo '<p>No featured products found.</p>';
          endif;
          ?>
        </div><!-- /.six-part-grid -->
      </div><!-- /.featured-card -->
    </div><!-- /.container -->
  </section>

  <!-- First Section -->
  <section class="featured-products">
    <div class="container">
      <div class="featured-card stacked-card">
        <div class="stacked-grid">

          <!-- Sidebar Hero -->
          <div class="sidebar-hero"
               style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-banner2.png');">
            <h2 class="hero-title">Home and<br>Outdoor</h2>
            <a href="<?php echo site_url('/products'); ?>" class="btn">Shop Now</a>
          </div>

          <?php
          global $shown_products;
          if (!isset($shown_products)) $shown_products = array();
          $products = get_unique_products(8,$shown_products);

          if ($products->have_posts()) :
            $count = 0;
            while ($products->have_posts()) : $products->the_post();
            $shown_products[] = get_the_ID();
              if ($count % 2 == 0) echo '<div class="product-column">';
              ?>
              <a href="<?php the_permalink(); ?>" class="product-card">
                <div class="card-left">
                  <h3><?php the_title(); ?></h3>
                  <div class="price">
                    From USD <?php echo esc_html(get_post_meta(get_the_ID(), '_product_price', true)); ?>
                  </div>
                </div>
                <div class="card-right">
                  <?php
                  if (has_post_thumbnail()) {
                    the_post_thumbnail('medium', ['alt' => get_the_title()]);
                  } else {
                    echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/default-product.jpg') . '" alt="Default Product">';
                  }
                  ?>
                </div>
              </a>
              <?php
              $count++;
              if ($count % 2 == 0) echo '</div>';
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
        </div><!-- /.stacked-grid -->
      </div><!-- /.featured-card -->
    </div><!-- /.container -->
  </section>

  <!-- Second Section -->
  <section class="featured-products">
    <div class="container">
      <div class="featured-card stacked-card">
        <div class="stacked-grid">

          <!-- Sidebar Hero -->
          <div class="sidebar-hero"
               style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-banner3.png');">
            <h2 class="hero-title">Electronics<br>Specials</h2>
            <a href="<?php echo site_url('/products/electronics'); ?>" class="btn">Shop Now</a>
          </div>

          <?php
          global $shown_products;
          if (!isset($shown_products)) $shown_products = array();
          $products = get_unique_products(8, $shown_products);

          if ($products->have_posts()) :
            $count = 0;
            while ($products->have_posts()) : $products->the_post();
              $shown_products[] = get_the_ID();
              if ($count % 2 == 0) echo '<div class="product-column">';
              ?>
              <a href="<?php the_permalink(); ?>" class="product-card">
                <div class="card-left">
                  <h3><?php the_title(); ?></h3>
                  <div class="price">
                    From USD <?php echo esc_html(get_post_meta(get_the_ID(), '_product_price', true)); ?>
                  </div>
                </div>
                <div class="card-right">
                  <?php
                  if (has_post_thumbnail()) {
                    the_post_thumbnail('medium', ['alt' => get_the_title()]);
                  } else {
                    echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/default-product.jpg') . '" alt="Default Product">';
                  }
                  ?>
                </div>
              </a>
              <?php
              $count++;
              if ($count % 2 == 0) echo '</div>';
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
        </div><!-- /.stacked-grid -->
      </div><!-- /.featured-card -->
    </div><!-- /.container -->
  </section>

  <!-- Quote Card -->
  <div class="quote-card">
    <div class="card-background"
         style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/quote-bg.png');">
    </div>
    <div class="card-content">
      <div class="card-left">
        <h2 class="headline">An easy way to send requests<br>to all suppliers</h2>
        <p class="subtext">Lorem ipsum</p>
      </div>
      <div class="card-right">
        <div class="form-card">
          <h3>Send Quotes to Suppliers</h3>
                    <form>
            <label for="item">What item do you need?</label>
            <select id="item" name="item">
              <option value="">Select item</option>
              <option value="widget">Widget</option>
              <option value="gadget">Gadget</option>
            </select>

            <label for="details">Type more details</label>
            <textarea id="details" name="details" rows="3" placeholder="Enter details..."></textarea>

            <div class="quantity-row">
              <div class="quantity-group">
                <label for="quantity">Quantity</label>
                <select id="quantity" name="quantity">
                  <option value="">Select quantity</option>
                  <option value="100">100</option>
                  <option value="500">500</option>
                </select>
              </div>

              <div class="unit-group">
                <label for="unit">Units</label>
                <select id="unit" name="unit">
                  <option value="pcs">Pcs</option>
                  <option value="kg">Kg</option>
                  <option value="box">Box</option>
                </select>
              </div>
            </div>

            <button type="submit" class="btn-submit">Send Inquiry</button>
          </form>
        </div><!-- /.form-card -->
      </div><!-- /.card-right -->
    </div><!-- /.card-content -->
  </div><!-- /.quote-card -->
<div class="container">
  <h2 class="section-heading">Recommender Items</h2>

  <?php
  global $shown_products;
  if (!isset($shown_products)) $shown_products = array();
  $products = get_unique_products(10, $shown_products);

  if ($products->have_posts()) :
    echo '<div class="ten-card-grid">';

    while ($products->have_posts()) : $products->the_post();
      $shown_products[] = get_the_ID();
  ?>
      <a href="<?php the_permalink(); ?>" class="product-card">
        <div class="product-image">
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
      </a>
  <?php
    endwhile;

    echo '</div>'; // close .ten-card-grid
    wp_reset_postdata();
  endif;
  ?>
</div>


<section class="extra-services">
  <div class="container">
    <h2 class="section-heading">Our Extra Services</h2>
    <div class="service-grid">

      <!-- Card 1 -->
      <a href="#" class="service-card">
        <div class="service-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-hub.png" alt="Industry Hubs">
          <div class="corner-cutout">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/service-icon.png" alt="Verified Icon">
          </div>
        </div>
        <h3>Source from<br>Industry Hubs</h3>
      </a>

      <!-- Card 2 -->
      <a href="#" class="service-card">
        <div class="service-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-customize.png" alt="Customize Products">
          <div class="corner-cutout">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/customize-icon.png" alt="Customize Icon">
          </div>
        </div>
        <h3>Customize Your<br>Products</h3>
      </a>

      <!-- Card 3 -->
      <a href="#" class="service-card">
        <div class="service-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-shipping.png" alt="Reliable Shipping">
          <div class="corner-cutout">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/shipping-icon.png" alt="Shipping Icon">
          </div>
        </div>
        <h3>Fast, Reliable Shipping<br>by Ocean or Air</h3>
      </a>

      <!-- Card 4 -->
      <a href="#" class="service-card">
        <div class="service-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-inspection.png" alt="Product Inspection">
          <div class="corner-cutout">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/inspection-icon.png" alt="Inspection Icon">
          </div>
        </div>
        <h3>Product Monitoring<br>and Inspection</h3>
      </a>

    </div>
  </div>
</section>
<section class="suppliers-region">
  <div class="container">
    <h2 class="section-heading">Suppliers by Region</h2>

    <div class="region-grid">

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/AE.png" alt="Arabic Emirates Flag">
        <div class="region-text">
          <span>Arabic Emirates</span>
          <small>shopname.ae</small>
        </div>
      </a>

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/AU.png" alt="Australia Flag">
        <div class="region-text">
          <span>Australia</span>
          <small>shopname.ae</small>
        </div>
      </a>

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/US.png" alt="United States Flag">
        <div class="region-text">
          <span>United States</span>
          <small>shopname.ae</small>
        </div>
      </a>

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/RU.png" alt="Russia Flag">
        <div class="region-text">
          <span>Russia</span>
          <small>shopname.ru</small>
        </div>
      </a>

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/IT.png" alt="Italy Flag">
        <div class="region-text">
          <span>Italy</span>
          <small>shopname.it</small>
        </div>
      </a>

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/DK.png" alt="Denmark Flag">
        <div class="region-text">
          <span>Denmark</span>
          <small>denmark.com.dk</small>
        </div>
      </a>

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/FR.png" alt="France Flag">
        <div class="region-text">
          <span>France</span>
          <small>shopname.com.fr</small>
        </div>
      </a>

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/CN.png" alt="China Flag">
        <div class="region-text">
          <span>China</span>
          <small>shopname.ae</small>
        </div>
      </a>

      <!-- Added 2 more items to make 10 total -->
      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/GB.png" alt="Great Britain Flag">
        <div class="region-text">
          <span>Great Britain</span>
          <small>shopname.co.uk</small>
        </div>
      </a>

      <a href="#" class="region-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/AE.png" alt="Arabic Emirates Flag">
        <div class="region-text">
          <span>Arabic Emirates</span>
          <small>shopname.ae</small>
        </div>
      </a>
    </div>
  </div>
</section>
</main>

<?php get_footer(); ?>
