<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <a class="skip-link screen-reader-text" href="#primary">Skip to content</a>
    <header id="site-header" role="banner">
        <div class="container navbar">

            <!-- Left: Logo -->
            <div class="nav-left">
                <a href="<?php echo home_url('/'); ?>" class="site-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="<?php bloginfo('name'); ?>">
                </a>
            </div>

            <!-- Center: Search -->
            <div class="nav-center">
                <form class="search-bar" role="search" method="get" action="<?php echo home_url('/'); ?>">
                    <input type="text" name="s" placeholder="Search products..." />
                    <select name="product_category">
                        <option value="">All Categories</option>
                        <?php
                        $categories = get_terms(array(
                        'taxonomy' => 'product_category',
                        'hide_empty' => true,
                        ));
                        foreach ($categories as $cat) {
                            echo '<option value="' . esc_attr($cat->slug) . '">' . esc_html($cat->name) . '</option>';
                        }
                        ?>
                    </select>

                    <button type="submit">Search</button>
                </form>
            </div>

            <!-- Right: Links -->
<div class="nav-right">
  <a href="#"><i class="fas fa-user"></i> Profile</a>
  <a href="#"><i class="fas fa-comment-alt"></i> Message</a>
  <a href="#"><i class="fas fa-heart"></i> Orders</a>
  <a href="<?php echo site_url('/cart'); ?>">
    <i class="fas fa-shopping-cart"></i> My Cart
  </a>
</div>




        </div><!-- /.container navbar -->

        <!-- Sub-navbar -->
        <div class="sub-navbar">
            <div class="nav-left">
                <button id="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>
                <a href="#">All Category</a>
                <a href="#">Hot Offers</a>
                <a href="#">Gift Boxes</a>
                <a href="#">Projects</a>
                <a href="#">Menu Item</a>
                <a href="#">Help <i class="fas fa-chevron-down"></i></a>
            </div>
            <div class="nav-right">
                <div class="dropdown">
                    <span>English, USD</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="dropdown">
                    <span>Ship to</span>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/flags/DE.png" alt="Germany" />
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>
        <div class="nav-menu">
            <a href="#">All Category</a>
            <a href="#">Hot Offers</a>
            <a href="#">Gift Boxes</a>
            <a href="#">Projects</a>
            <a href="#">Menu Item</a>
            <a href="#">Help</a>
        </div>
    </header>