<?php
/**
 * RelyOn Essentials functions and definitions
 */

function relyon_enqueue_assets() {
    // 1. Google Fonts
    wp_enqueue_style('relyon-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap', array(), null);
    
    // 2. Font Awesome
    wp_enqueue_style('relyon-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), null);
    
    // 3. Main Theme Styles (style.css in root)
    wp_enqueue_style('relyon-main-style', get_stylesheet_uri(), array(), '1.0');
    
    // 4. Custom Assets Styles
    wp_enqueue_style('relyon-style-assets', get_template_directory_uri() . '/assets/css/style.css', array(), '1.0');
    wp_enqueue_style('relyon-shop-assets', get_template_directory_uri() . '/assets/css/shop.css', array(), '1.0');
}
add_action('wp_enqueue_scripts', 'relyon_enqueue_assets');

function relyon_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'relyon'),
    ));
}
add_action('after_setup_theme', 'relyon_theme_setup');
