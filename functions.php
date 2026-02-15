<?php

function my_theme_enqueue_assets() {
    
    wp_enqueue_style('apc-main-style', get_stylesheet_uri(), [], '1.0');

   
    if (file_exists(get_template_directory() . '/assets/css/style.css')) {
        wp_enqueue_style('apc-custom-style', get_template_directory_uri() . '/assets/css/style.css', [], '1.0');
    }

    
    wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', [], '1.0', true);
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_assets');



function my_theme_setup() {
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails'); 
    add_theme_support('title-tag');

    register_nav_menus([
        'primary' => __('Primary Menu', 'apc-theme'),
        'footer'  => __('Footer Menu', 'apc-theme'),
    ]);
}
add_action('after_setup_theme', 'my_theme_setup');
