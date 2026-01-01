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
            <div class="container">
                <h1 class="site-logo">
                    <a href="<?php echo home_url('/'); ?>">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" 
                            alt="<?php bloginfo('name'); ?>">
                    </a>
                </h1>
                <button id="nav-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="Toggle navigation">
                    ☰ Menu
                </button>
                <nav id="site-nav" role="navigation" aria-label="Main Menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'nav-menu',
                    ));
                    ?>
                </nav>
            </div>
        </header>