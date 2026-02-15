<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

    
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div class="top-links">
                <a href="#">Telmar</a>
                <span>|</span>
                <a href="#">Contact Us</a>
            </div>
        </div>
    </div>

    
    <div class="container header-container">

        
        <div class="site-logo">
            <?php 
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else {
            ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                </a>
            <?php } ?>
        </div>

        
        <nav class="main-navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>

        <!-- Mobile Toggle -->
        <button class="menu-toggle" aria-label="Toggle Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>
</header>
